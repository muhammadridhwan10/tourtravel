<?php

namespace App\Http\Controllers;
use Illuminate\Support\Str;

class OyPaymentGateway extends Controller 
{
    protected $apikey;
    protected $username;

    public function __construct($apikey, $username) {
        $this->apikey = $apikey;
        $this->username = $username;
    }

    public function processPayment($order)
    {

        $partner_tx_id = $order->sku;

        date_default_timezone_set('Asia/Jakarta');
        $currentTime = \Carbon\Carbon::now();
        $expiredTime = $currentTime->addHours(300);
        $expiration = $expiredTime->format('Y-m-d H:i:s');

        $usdToIdrExchangeRate = env('KURS_DOLLAR_TO_RUPIAH');
        $amountInIDR = round($order['total'] * $usdToIdrExchangeRate, 2);
        $amount = intval($amountInIDR);

        $data = array(
            "partner_trx_id"                => 'INV - ' . $partner_tx_id,
            "amount"                        => $amount,
            "sender_name"                   => "Sender Name",
            "is_open"                       => false,
            "include_admin_fee"             => false,
            "list_disabled_payment_methods" => "BANK_TRANSFER",
            "list_enabled_banks"                => "",
            "expiration"                    => $expiration,
            "va_display_name"               => "Payment Invoice " . $order->sku,
        );


        $request_headers = array(
            "Content-Type: application/json",
            "Accept: application/json",
            "x-oy-username: " . $this->username,
            "x-api-key: " . $this->apikey,
        );


        $curl = curl_init();
        
        curl_setopt_array($curl, [
            CURLOPT_FRESH_CONNECT  => true,
            CURLOPT_RETURNTRANSFER => 1,
            CURLOPT_POST           => 1,
            CURLOPT_URL            => "https://api-stg.oyindonesia.com/api/payment-checkout/create-v2",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER         => false,
            CURLOPT_HTTPHEADER     => $request_headers,
            CURLOPT_FAILONERROR    => false,
            CURLOPT_CUSTOMREQUEST  => "POST",
            CURLOPT_POSTFIELDS     => json_encode($data),
            CURLOPT_IPRESOLVE      => CURL_IPRESOLVE_V4
        ]);

        $response = curl_exec($curl);
        $error = curl_error($curl);

        curl_close($curl);

        $response = json_decode($response);
        return response()->json($response);
                
    }

}
