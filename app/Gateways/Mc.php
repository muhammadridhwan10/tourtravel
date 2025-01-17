<?php

use MCPayment\MCPayment;
use MCPayment\MCPaymentException;

// if (!class_exists('MC')) {
//     class MC extends BaseGateway
//     {
//         protected $id = 'mc';
//         private $paymentToken = null;

//         public function getName()
//         {
//             return __('MC Payment');
//         }

//         public function getHtml()
//         {
//             return view('Frontend::gateways.mc', ['id' => $this->id]);
//         }

//         public function checkCompleteIsRequired()
//         {
//             return true;
//         }

//         private function initGateway()
//         {
//             // Konfigurasi MC Payment
//             $merchantId = get_option('payment_mc_merchant_id');
//             $secretKey = get_option('payment_mc_secret_key');
//             // Konfigurasi lainnya sesuai dengan dokumentasi MC Payment

//             // Inisialisasi MCPayment
//             MCPayment::setMerchantId($merchantId);
//             MCPayment::setSecretKey($secretKey);
//             // Konfigurasi lainnya sesuai dengan dokumentasi MC Payment
//         }

//         public function checkCompletePurchase($order_id, $total)
//         {
//             // Lakukan pengecekan status pembayaran dari MC Payment
//             try {
//                 $transaction_status = MCPayment::getTransactionStatus(request()->get('transaction_id'));

//                 if ($transaction_status === 'success') {
//                     // Pembayaran sukses
//                     return [
//                         'payment_status' => true,
//                         'message' => 'Payment success',
//                         'transaction_id' => request()->get('transaction_id'),
//                     ];
//                 } else {
//                     // Pembayaran gagal
//                     return [
//                         'payment_status' => false,
//                         'message' => 'Payment failed',
//                         'transaction_id' => null,
//                     ];
//                 }
//             } catch (MCPaymentException $e) {
//                 // Penanganan kesalahan MCPayment
//                 return [
//                     'payment_status' => false,
//                     'message' => $e->getMessage(),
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
//             $transaction_id = "ORDER" . $order['sku'];

//             $amount = number_format($order['total'], 2, '.', '');

//             // Konfigurasi pembayaran MCPayment
//             $paymentData = [
//                 'transaction_id' => $transaction_id,
//                 'amount' => $amount,
//                 // Detail lainnya sesuai dengan dokumentasi MC Payment
//             ];

//             try {
//                 // Buat pembayaran menggunakan MCPayment
//                 $this->paymentToken = MCPayment::createPaymentToken($paymentData);

//                 // Redirect ke halaman pembayaran MCPayment
//                 return [
//                     'status' => true,
//                     'payment_status' => false,
//                     'redirect' => 'URL_PEMBAYARAN_MC_PAYMENT' . $this->paymentToken,
//                 ];
//             } catch (MCPaymentException $e) {
//                 // Penanganan kesalahan MCPayment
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
// 					'id'     => 'payment_mc_enable',
// 					'label'  => __( 'Enable' ),
// 					'type'   => 'switcher',
// 					'layout' => 'col-12 col-md-12',
// 					'std'    => 'on',
// 					'break'  => true,
// 					'tab'    => 'mc',
// 				],
// 				[
// 					'id'          => 'payment_mc_name',
// 					'label'       => __( 'Name' ),
// 					'type'        => 'text',
// 					'layout'      => 'col-12',
// 					'std'         => 'Mc',
// 					'break'       => true,
// 					'translation' => true,
// 					'tab'         => 'mc',
// 					'condition'   => 'payment_mc_enable:on'
// 				],
// 				[
// 					'id'          => 'payment_mc_desc',
// 					'label'       => __( 'Description' ),
// 					'type'        => 'textarea',
// 					'layout'      => 'col-12',
// 					'std'         => '',
// 					'break'       => true,
// 					'translation' => true,
// 					'tab'         => 'mc',
// 					'condition'   => 'payment_mc_enable:on'
// 				],
// 				[
// 					'id'        => 'payment_mc_logo',
// 					'label'     => __( 'Logo' ),
// 					'type'      => 'image',
// 					'layout'    => 'col-12 col-md-6',
// 					'std'       => '',
// 					'break'     => true,
// 					'tab'       => 'mc',
// 					'condition' => 'payment_mc_enable:on'
// 				],
// 				[
// 					'id'        => 'payment_mc_testmode',
// 					'label'     => __( 'Test Mode' ),
// 					'type'      => 'switcher',
// 					'std'       => 'on',
// 					'layout'    => 'col-12',
// 					'break'     => true,
// 					'tab'       => 'mc',
// 					'condition' => 'payment_mc_enable:on'
// 				],
// 				[
// 					'id'        => 'payment_mc_merchant_id',
// 					'label'     => __( 'Merchant ID' ),
// 					'type'      => 'text',
// 					'layout'    => 'col-12 col-md-6',
// 					'tab'       => 'mc',
// 					'condition' => 'payment_mc_enable:on'
// 				],
// 				[
// 					'id'        => 'payment_mc_secret_key',
// 					'label'     => __( 'Secret Key' ),
// 					'type'      => 'text',
// 					'layout'    => 'col-12 col-md-6',
// 					'tab'       => 'mc',
// 					'condition' => 'payment_mc_enable:on'
// 				],
// 			];
// 		}
//     }
// }
