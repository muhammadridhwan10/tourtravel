<?php

use Midtrans\Config;
use Midtrans\Snap;

// if (!class_exists('Midtrans')) {
//     class Midtrans extends BaseGateway
//     {
//         protected $id = 'midtrans';
//         private $snapToken = null;

//         public function getName()
//         {
//             return __('Midtrans');
//         }

//         public function getHtml()
//         {
//             return view('Frontend::gateways.midtrans', ['id' => $this->id]);
//         }
		

//         public function checkCompleteIsRequired()
//         {
//             return true;
//         }

//         private function initGateway()
// 		{

// 			$merchantId = get_option('payment_midtrans_merchant_id');
			
// 			Config::$serverKey =  get_option('payment_midtrans_server_key');
//             Config::$clientKey = get_option('payment_midtrans_client_key');

// 			$test_mode = get_option('payment_midtrans_testmode', 'on');
// 			Config::$isProduction = ($test_mode == 'on') ? false : true;
// 			Config::$isSanitized = true;
// 			Config::$is3ds = true;
// 		}


//         public function checkCompletePurchase($order_id, $total)
//         {
//             $transaction_status = request()->get('transaction_status');


//             if ($transaction_status === 'capture') {
//                 // Payment success
//                 return [
//                     'payment_status' => true,
//                     'message' => 'Payment success',
//                     'transaction_id' => request()->get('transaction_id'),
//                 ];
//             } else {
//                 // Payment failed
//                 return [
//                     'payment_status' => false,
//                     'message' => 'Payment failed',
//                     'transaction_id' => null,
//                 ];
//             }
//         }

//         public function doPaymentCheckout($order_id)
//         {
//             $model = new \App\Models\Order();
//             $order = $model->query()->find($order_id);
//             $this->initGateway();

//             // Data pesanan
//             $transaction_id = "ORDER" . $order['sku'] . date('Ymdhis');

// 			$usdToIdrExchangeRate = env('KURS_DOLLAR_TO_RUPIAH');
// 			$amountInIDR = round($order['total'] * $usdToIdrExchangeRate, 2);
// 			$amount = intval($amountInIDR);

// 			$returnUrl = $this->getLinkPaymentChecking( $order_id );

//             // $amount = number_format($order['total'], 2, '.', '');

//             $params = array(
//                 'transaction_details' => array(
//                     'order_id' => $transaction_id,
//                     'gross_amount' => $amount
//                 ),
//                 'credit_card' => array(
//                     'secure' => true
//                 ),
// 				'callbacks' => array(
//                     'finish' => $returnUrl
//                 )
                
//             );

//             try {
//                 $this->snapToken = Snap::getSnapToken($params);
//                 // Redirect ke halaman pembayaran Midtrans
//                 return [
//                     'status' => true,
//                     'payment_status' => false,
//                     'redirect' => 'https://app.sandbox.midtrans.com/snap/v3/redirection/' . $this->snapToken,
//                 ];
//             } catch (\Exception $e) {
//                 // Pembuatan snapToken gagal
//                 return [
//                     'status' => false,
//                     'payment_status' => false,
//                     'message' => $e->getMessage(),
//                 ];
//             }
//         }

//         public function settingFields() {
// 			return [
// 				[
// 					'id'     => 'payment_midtrans_enable',
// 					'label'  => __( 'Enable' ),
// 					'type'   => 'switcher',
// 					'layout' => 'col-12 col-md-12',
// 					'std'    => 'on',
// 					'break'  => true,
// 					'tab'    => 'midtrans',
// 				],
// 				[
// 					'id'          => 'payment_midtrans_name',
// 					'label'       => __( 'Name' ),
// 					'type'        => 'text',
// 					'layout'      => 'col-12',
// 					'std'         => 'Midtrans',
// 					'break'       => true,
// 					'translation' => true,
// 					'tab'         => 'midtrans',
// 					'condition'   => 'payment_midtrans_enable:on'
// 				],
// 				[
// 					'id'          => 'payment_midtrans_desc',
// 					'label'       => __( 'Description' ),
// 					'type'        => 'textarea',
// 					'layout'      => 'col-12',
// 					'std'         => '',
// 					'break'       => true,
// 					'translation' => true,
// 					'tab'         => 'midtrans',
// 					'condition'   => 'payment_midtrans_enable:on'
// 				],
// 				[
// 					'id'        => 'payment_midtrans_logo',
// 					'label'     => __( 'Logo' ),
// 					'type'      => 'image',
// 					'layout'    => 'col-12 col-md-6',
// 					'std'       => '',
// 					'break'     => true,
// 					'tab'       => 'midtrans',
// 					'condition' => 'payment_midtrans_enable:on'
// 				],
// 				[
// 					'id'        => 'payment_midtrans_testmode',
// 					'label'     => __( 'Test Mode' ),
// 					'type'      => 'switcher',
// 					'std'       => 'on',
// 					'layout'    => 'col-12',
// 					'break'     => true,
// 					'tab'       => 'midtrans',
// 					'condition' => 'payment_midtrans_enable:on'
// 				],
// 				[
// 					'id'        => 'payment_midtrans_merchant_id',
// 					'label'     => __( 'Merchant ID' ),
// 					'type'      => 'text',
// 					'layout'    => 'col-12 col-md-6',
// 					'tab'       => 'midtrans',
// 					'condition' => 'payment_midtrans_enable:on'
// 				],
// 				[
// 					'id'        => 'payment_midtrans_client_key',
// 					'label'     => __( 'Client Key' ),
// 					'type'      => 'text',
// 					'layout'    => 'col-12 col-md-6',
// 					'tab'       => 'midtrans',
// 					'condition' => 'payment_midtrans_enable:on'
// 				],
// 				[
// 					'id'        => 'payment_midtrans_server_key',
// 					'label'     => __( 'Server key' ),
// 					'type'      => 'text',
// 					'layout'    => 'col-12 col-md-6',
// 					'break'     => true,
// 					'tab'       => 'midtrans',
// 					'condition' => 'payment_midtrans_enable:on'
// 				],
// 			];
// 		}
//     }
// }
