<?php

use Omnipay\Omnipay;

// if (!class_exists('Faspay')) {
//     class Faspay extends BaseGateway
//     {
//         protected $id = 'faspay';
//         private $_gatewayObject = null;

//         public function getName()
//         {
//             return __('Faspay');
//         }

//         public function getHtml()
//         {
//             return view('Frontend::gateways.faspay', ['id' => $this->id]);
//         }

//         public function checkCompleteIsRequired()
//         {
//             return true;
//         }

//         private function initGateway()
// 		{

// 			$test_mode = get_option('payment_fastpay_testmode', 'on');
// 			if ( $test_mode == 'on' ) {
// 				$test_mode = true;
// 			} else {
// 				$test_mode = false;
// 			}

// 			$this->_gatewayObject = Omnipay::create( 'Faspay' );
// 			$this->_gatewayObject->setMerchantId( get_option('payment_faspay_merchant_id') );
// 			$this->_gatewayObject->setPassword( get_option('payment_faspay_merchant_password') );
// 			$this->_gatewayObject->setTestMode( $test_mode );
// 			$this->_gatewayObject->setMerchant( 'TEST' );
// 			$this->_gatewayObject->setUserId( 'bot50004' );

// 		}

//         public function checkCompletePurchase($order_id, $total)
//         {
//             $model = new \App\Models\Order();
//             $this->initGateway();
//             $transaction_id = request()->get('transaction_id');

//             $response = $this->_gatewayObject->completePurchase([
//                 'transactionReference' => $transaction_id,
//             ])->send();

//             if ($response->isSuccessful()) {
//                 // Payment success
//                 return [
//                     'payment_status' => true,
//                     'message' => 'Payment success',
//                     'transaction_id' => $transaction_id,
//                 ];
//             } else {
//                 // Payment failed
//                 return [
//                     'payment_status' => false,
//                     'message' => $response->getMessage(),
//                     'transaction_id' => null,
//                 ];
//             }
//         }

//         public function doPaymentCheckout($order_id)
// 		{
// 			$model = new \App\Models\Order();
// 			$order = $model->query()->find($order_id);

// 			// Inisialisasi gateway Faspay
// 			$this->initGateway();
// 			$amount = $order['total'];

// 			// Buat data transaksi
// 			$bill_no = time(); // Generate nomor tagihan unik, sesuaikan dengan kebutuhan Anda
// 			$bill_ref = 'ref_' . $bill_no;
// 			$bill_date = date('Y-m-d H:i:s');
// 			$bill_expired = date('Y-m-d H:i:s', strtotime('+1 week', strtotime($bill_date)));
// 			$bill_desc = 'Pembayaran #' . $bill_no;

// 			$response = $this->_gatewayObject->purchase( [
// 				'request' => 'Post Data Transaction',
// 				'bill_no' => $bill_no,
// 				'bill_reff' => $bill_ref,
// 				'bill_date' => $bill_date,
// 				'bill_expired' => $bill_expired,
// 				'bill_desc' => $bill_desc,
// 				'bill_currency' => config('FASPAY_CURRENCY'), // Ganti dengan mata uang yang sesuai
// 				'bill_gross' => '0',
// 				'bill_miscfee' => '0',
// 				'bill_total' => $amount,
// 				'cust_no' => '12', // Sesuaikan dengan data pelanggan Anda
// 				'cust_name' => $order['first_name'] . $order['last_name'], // Sesuaikan dengan data pelanggan Anda
// 				'payment_channel' => '500', // Sesuaikan dengan channel pembayaran yang sesuai
// 				'pay_type' => '1', // Sesuaikan dengan jenis pembayaran yang sesuai
// 				'bank_userid' => '',
// 				'msisdn' => $order['phone'], // Nomor telepon pelanggan
// 				'email' => $order['email'], // Alamat email pelanggan
// 				'terminal' => '10', // Sesuaikan dengan terminal yang sesuai
// 				'billing_name' => '0',
// 				'billing_lastname' => '0',
// 				'billing_address' => 'jalan pintu air raya', // Alamat pelanggan
// 				'billing_address_city' => 'Jakarta Pusat', // Kota pelanggan
// 				'billing_address_region' => 'DKI Jakarta', // Wilayah pelanggan
// 				'billing_address_state' => 'Indonesia', // Negara pelanggan
// 				'billing_address_poscode' => '10710', // Kode pos pelanggan
// 				'billing_msisdn' => '',
// 				'billing_address_country_code' => 'ID',
// 				'receiver_name_for_shipping' => 'Faspay Test',
// 				'shipping_lastname' => '',
// 				'shipping_address' => 'jalan pintu air raya',
// 				'shipping_address_city' => 'Jakarta Pusat',
// 				'shipping_address_region' => 'DKI Jakarta',
// 				'shipping_address_state' => 'Indonesia',
// 				'shipping_address_poscode' => '10710',
// 				'shipping_msisdn' => '',
// 				'shipping_address_country_code' => 'ID',
// 				'item' => [
// 					[
// 						'product' => 'Invoice No. inv-' . $bill_no,
// 						'qty' => '1',
// 						'amount' => $amount,
// 						'payment_plan' => '01',
// 						'tenor' => '00',
// 					],
// 				],
// 				'reserve1' => '',
// 				'reserve2' => '',
// 			] )->send();

// 			if ( $response->isRedirect() ) {
// 				//is success
// 				return [
// 					'status'         => true,
// 					'payment_status' => false,
// 					'redirect'       => $response->getRedirectUrl(),
// 				];
// 			} else {
// 				//is failed
// 				return array(
// 					'status'         => false,
// 					'payment_status' => false,
// 					'message'        => $response->getMessage()
// 				);
// 			}
// 		}


//         public function settingFields() {
// 			return [
// 				[
// 					'id'     => 'payment_faspay_enable',
// 					'label'  => __( 'Enable' ),
// 					'type'   => 'switcher',
// 					'layout' => 'col-12 col-md-12',
// 					'std'    => 'on',
// 					'break'  => true,
// 					'tab'    => 'faspay',
// 				],
// 				[
// 					'id'          => 'payment_faspay_name',
// 					'label'       => __( 'Name' ),
// 					'type'        => 'text',
// 					'layout'      => 'col-12',
// 					'std'         => 'Faspay',
// 					'break'       => true,
// 					'translation' => true,
// 					'tab'         => 'faspay',
// 					'condition'   => 'payment_faspay_enable:on'
// 				],
// 				[
// 					'id'          => 'payment_faspay_desc',
// 					'label'       => __( 'Description' ),
// 					'type'        => 'textarea',
// 					'layout'      => 'col-12',
// 					'std'         => '',
// 					'break'       => true,
// 					'translation' => true,
// 					'tab'         => 'faspay',
// 					'condition'   => 'payment_faspay_enable:on'
// 				],
// 				[
// 					'id'        => 'payment_faspay_logo',
// 					'label'     => __( 'Logo' ),
// 					'type'      => 'image',
// 					'layout'    => 'col-12 col-md-6',
// 					'std'       => '',
// 					'break'     => true,
// 					'tab'       => 'faspay',
// 					'condition' => 'payment_faspay_enable:on'
// 				],
// 				[
// 					'id'        => 'payment_faspay_testmode',
// 					'label'     => __( 'Test Mode' ),
// 					'type'      => 'switcher',
// 					'std'       => 'on',
// 					'layout'    => 'col-12',
// 					'break'     => true,
// 					'tab'       => 'faspay',
// 					'condition' => 'payment_faspay_enable:on'
// 				],
// 				[
// 					'id'        => 'payment_faspay_merchant_id',
// 					'label'     => __( 'Merchant ID' ),
// 					'type'      => 'text',
// 					'layout'    => 'col-12 col-md-6',
// 					'tab'       => 'faspay',
// 					'condition' => 'payment_faspay_enable:on'
// 				],
// 				[
// 					'id'        => 'payment_faspay_merchant_password',
// 					'label'     => __( 'Merchant Password' ),
// 					'type'      => 'text',
// 					'layout'    => 'col-12 col-md-6',
// 					'break'     => true,
// 					'tab'       => 'faspay',
// 					'condition' => 'payment_faspay_enable:on'
// 				],
// 			];
// 		}
//     }
// }
