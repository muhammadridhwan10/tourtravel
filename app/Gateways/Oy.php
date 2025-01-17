<?php

use App\Http\Controllers\OyPaymentGateway;

// if (!class_exists('Oy')) {
//     class Oy extends BaseGateway {
//         protected $id = 'oy';
//         private $_gatewayObject = null;

//         public function getName() {
//             return __('Oy Payment');
//         }

//         public function getHtml() {
//             return view('Frontend::gateways.oy', ['id' => $this->id]);
//         }

//         private function initGateway() {
//             $apikey  = get_option( 'payment_oy_api_key' );
// 			$username = get_option( 'payment_oy_username' );

// 			$this->_gatewayObject = new OyPaymentGateway($apikey, $username);
//         }

//         public function doPaymentCheckout($order_id) {
//             $model = new \App\Models\Order();
//             $order = $model->query()->findOrFail($order_id);
//             $this->initGateway();

//             // Proses pembayaran dengan menggunakan objek Yukk Payment Gateway
//             $paymentResult = $this->_gatewayObject->processPayment($order);

//             $responseData = $paymentResult->getData(); // Mendapatkan data JSON dari respons

// 			dd($responseData);

//             if ($responseData->status_message === 'Successful, request has created.') {
//                 $redirectUrl = $responseData->result->redirect_url;
            
//                 return [
//                     'status' => true,
//                     'payment_status' => false,
//                     'redirect' => $redirectUrl,
//                 ];
//             } else {
//                 // Pembayaran gagal
//                 return [
//                     'status' => false,
//                     'payment_status' => false,
//                     'message' => $responseData->status_message
//                 ];
//             }

//         }

//         public function settingFields() {
// 			return [
// 				[
// 					'id'     => 'payment_oy_enable',
// 					'label'  => __( 'Enable' ),
// 					'type'   => 'switcher',
// 					'layout' => 'col-12 col-md-12',
// 					'std'    => 'on',
// 					'break'  => true,
// 					'tab'    => 'oy',
// 				],
// 				[
// 					'id'          => 'payment_oy_name',
// 					'label'       => __( 'Name' ),
// 					'type'        => 'text',
// 					'layout'      => 'col-12',
// 					'std'         => 'Oy',
// 					'break'       => true,
// 					'translation' => true,
// 					'tab'         => 'oy',
// 					'condition'   => 'payment_oy_enable:on'
// 				],
// 				[
// 					'id'          => 'payment_oy_desc',
// 					'label'       => __( 'Description' ),
// 					'type'        => 'textarea',
// 					'layout'      => 'col-12',
// 					'std'         => '',
// 					'break'       => true,
// 					'translation' => true,
// 					'tab'         => 'oy',
// 					'condition'   => 'payment_oy_enable:on'
// 				],
// 				[
// 					'id'        => 'payment_oy_logo',
// 					'label'     => __( 'Logo' ),
// 					'type'      => 'image',
// 					'layout'    => 'col-12 col-md-6',
// 					'std'       => '',
// 					'break'     => true,
// 					'tab'       => 'oy',
// 					'condition' => 'payment_oy_enable:on'
// 				],
// 				[
// 					'id'        => 'payment_oy_testmode',
// 					'label'     => __( 'Test Mode' ),
// 					'type'      => 'switcher',
// 					'std'       => 'on',
// 					'layout'    => 'col-12',
// 					'break'     => true,
// 					'tab'       => 'oy',
// 					'condition' => 'payment_oy_enable:on'
// 				],
// 				[
// 					'id'        => 'payment_oy_api_key',
// 					'label'     => __( 'Api Key' ),
// 					'type'      => 'text',
// 					'layout'    => 'col-12 col-md-6',
// 					'tab'       => 'oy',
// 					'condition' => 'payment_oy_enable:on'
// 				],
// 				[
// 					'id'        => 'payment_oy_username',
// 					'label'     => __( 'Username' ),
// 					'type'      => 'text',
// 					'layout'    => 'col-12 col-md-6',
// 					'break'     => true,
// 					'tab'       => 'oy',
// 					'condition' => 'payment_oy_enable:on'
// 				],
// 			];
// 		}
//     }
// }