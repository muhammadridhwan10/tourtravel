<?php

use Xendit\Xendit as XenditFacade;
use Xendit\Invoice;

if (!class_exists('XenditPayment')) {
    class XenditPayment extends BaseGateway
    {
        protected $id = 'xendit';

        public function getName()
        {
            return __('Xendit');
        }

        public function getHtml()
        {
            return view('Frontend::gateways.xendit', ['id' => $this->id]);
        }

        public function checkCompleteIsRequired()
        {
            return true;
        }

		private function initGateway()
		{
			XenditFacade::setApiKey(get_option('payment_xendit_api_key'));
		}

        public function checkCompletePurchase($order_id, $total)
        {
            XenditFacade::setApiKey(get_option('payment_xendit_api_key'));
            $model = new \App\Models\Order();
            $order = $model->query()->find($order_id);

            $external_id = "ORDER-" . $order['sku'];
            $invoice_id = $order['payment_id'];

            try {
                $invoice = Invoice::retrieve($invoice_id);

                // Check if the invoice is paid
                if ($invoice['status'] === 'PAID') {
                    // Payment success
                    return [
                        'payment_status' => true,
                        'message' => 'Payment success',
                        'transaction_id' => $invoice_id,
                    ];
                } else {
                    // Payment failed
                    return [
                        'payment_status' => false,
                        'message' => 'Payment failed',
                        'transaction_id' => null,
                    ];
                }
            } catch (\Xendit\Exceptions\ApiException $e) {
                // Handle API exception (e.g., invalid invoice ID, connection issues)
                return [
                    'payment_status' => false,
                    'message' => 'Error checking payment status: ' . $e->getMessage(),
                    'transaction_id' => null,
                ];
            }
        }



        public function doPaymentCheckout($order_id)
        {
            $model = new \App\Models\Order();
            $order = $model->query()->find($order_id);

			$this->initGateway();

            // Data pesanan
            $external_id = "ORDER-" . $order['sku'];
            $usdToIdrExchangeRate = env('KURS_DOLLAR_TO_RUPIAH');
			$amountInIDR = round($order['total'] * $usdToIdrExchangeRate, 2);
			$amount = intval($amountInIDR);

            $returnUrl = $this->getLinkPaymentChecking( $order_id );

            // Membuat invoice di Xendit
            try {
                $invoice = Invoice::create([
                    'external_id' => $external_id,
                    'amount' => $amount,
                    'payer_email' => 'customer@example.com', // Ganti dengan email pelanggan
                    'description' => 'Pembayaran pesanan', // Ganti dengan deskripsi pesanan Anda
                    'should_send_email' => true, // Kirim email ke pelanggan
                    'success_redirect_url' => $returnUrl
                ]);

                App\Models\Order::where('id', $order_id)->update([
                    'payment_id' => $invoice['id'],
                ]);

                // Redirect ke halaman pembayaran Xendit
                return [
                    'status' => true,
                    'payment_status' => false,
                    'redirect' => $invoice['invoice_url'],
                ];
            } catch (\Exception $e) {
                // Penanganan kesalahan jika pembuatan invoice gagal
                return [
                    'status' => false,
                    'payment_status' => false,
                    'message' => $e->getMessage(),
                ];
            }
        }

        public function settingFields() {
			return [
				[
					'id'     => 'payment_xendit_enable',
					'label'  => __( 'Enable' ),
					'type'   => 'switcher',
					'layout' => 'col-12 col-md-12',
					'std'    => 'on',
					'break'  => true,
					'tab'    => 'xendit',
				],
				[
					'id'          => 'payment_xendit_name',
					'label'       => __( 'Name' ),
					'type'        => 'text',
					'layout'      => 'col-12',
					'std'         => 'Xendit',
					'break'       => true,
					'translation' => true,
					'tab'         => 'xendit',
					'condition'   => 'payment_xendit_enable:on'
				],
				[
					'id'          => 'payment_xendit_desc',
					'label'       => __( 'Description' ),
					'type'        => 'textarea',
					'layout'      => 'col-12',
					'std'         => '',
					'break'       => true,
					'translation' => true,
					'tab'         => 'xendit',
					'condition'   => 'payment_xendit_enable:on'
				],
				[
					'id'        => 'payment_xendit_logo',
					'label'     => __( 'Logo' ),
					'type'      => 'image',
					'layout'    => 'col-12 col-md-6',
					'std'       => '',
					'break'     => true,
					'tab'       => 'xendit',
					'condition' => 'payment_xendit_enable:on'
				],
				[
					'id'        => 'payment_xendit_api_key',
					'label'     => __( 'Api Key' ),
					'type'      => 'text',
					'layout'    => 'col-12 col-md-6',
					'tab'       => 'xendit',
					'condition' => 'payment_xendit_enable:on'
				],
			];
		}
    }
}
