<?php

use App\Http\Controllers\YukkPaymentGateway;

// if (!class_exists('Yukk')) {
//     class Yukk extends BaseGateway {
//         protected $id = 'yukk';
//         private $_gatewayObject = null;

//         public function getName() {
//             return __('Yukk Payment');
//         }

//         public function getHtml() {
//             return view('Frontend::gateways.yukk', ['id' => $this->id]);
//         }

//         private function initGateway() {
//             $client_id  = get_option( 'payment_yukk_client_id' );
// 			$client_secret = get_option( 'payment_yukk_client_secret' );

// 			$this->_gatewayObject = new YukkPaymentGateway($client_id, $client_secret);
//         }

//         public function doPaymentCheckout($order_id) {
//             $model = new \App\Models\Order();
//             $order = $model->query()->findOrFail($order_id);
//             $this->initGateway();

//             // Proses pembayaran dengan menggunakan objek Yukk Payment Gateway
//             $paymentResult = $this->_gatewayObject->processPayment($order);

//             $responseData = $paymentResult->getData(); // Mendapatkan data JSON dari respons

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
// 					'id'     => 'payment_yukk_enable',
// 					'label'  => __( 'Enable' ),
// 					'type'   => 'switcher',
// 					'layout' => 'col-12 col-md-12',
// 					'std'    => 'on',
// 					'break'  => true,
// 					'tab'    => 'yukk',
// 				],
// 				[
// 					'id'          => 'payment_yukk_name',
// 					'label'       => __( 'Name' ),
// 					'type'        => 'text',
// 					'layout'      => 'col-12',
// 					'std'         => 'Yukk',
// 					'break'       => true,
// 					'translation' => true,
// 					'tab'         => 'yukk',
// 					'condition'   => 'payment_yukk_enable:on'
// 				],
// 				[
// 					'id'          => 'payment_yukk_desc',
// 					'label'       => __( 'Description' ),
// 					'type'        => 'textarea',
// 					'layout'      => 'col-12',
// 					'std'         => '',
// 					'break'       => true,
// 					'translation' => true,
// 					'tab'         => 'yukk',
// 					'condition'   => 'payment_yukk_enable:on'
// 				],
// 				[
// 					'id'        => 'payment_yukk_logo',
// 					'label'     => __( 'Logo' ),
// 					'type'      => 'image',
// 					'layout'    => 'col-12 col-md-6',
// 					'std'       => '',
// 					'break'     => true,
// 					'tab'       => 'yukk',
// 					'condition' => 'payment_yukk_enable:on'
// 				],
// 				[
// 					'id'        => 'payment_yukk_testmode',
// 					'label'     => __( 'Test Mode' ),
// 					'type'      => 'switcher',
// 					'std'       => 'on',
// 					'layout'    => 'col-12',
// 					'break'     => true,
// 					'tab'       => 'yukk',
// 					'condition' => 'payment_yukk_enable:on'
// 				],
// 				[
// 					'id'        => 'payment_yukk_client_id',
// 					'label'     => __( 'Client ID' ),
// 					'type'      => 'text',
// 					'layout'    => 'col-12 col-md-6',
// 					'tab'       => 'yukk',
// 					'condition' => 'payment_yukk_enable:on'
// 				],
// 				[
// 					'id'        => 'payment_yukk_client_secret',
// 					'label'     => __( 'Client Secret' ),
// 					'type'      => 'text',
// 					'layout'    => 'col-12 col-md-6',
// 					'break'     => true,
// 					'tab'       => 'yukk',
// 					'condition' => 'payment_yukk_enable:on'
// 				],
// 			];
// 		}
//     }
// }