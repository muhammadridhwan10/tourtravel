<?php

namespace App\Http\Controllers;
use Illuminate\Support\Str;

class YukkPaymentGateway extends Controller 
{
    protected $client_id;
    protected $client_secret;

    public function __construct($client_id, $client_secret) {
        $this->client_id = $client_id;
        $this->client_secret = $client_secret;
    }

    public function getAccessToken()
    {

        $grant_type         = "client_credentials";

        $data = array(
            'client_id'             => $this->client_id,
            'client_secret'         => $this->client_secret,
            'grant_type'            => $grant_type,
        );

        $request_headers = array(
            'Content-Type: application/json',
            'Accept: application/json',
        );

        $curl = curl_init();
        
        curl_setopt_array($curl, [
            CURLOPT_FRESH_CONNECT  => true,
            CURLOPT_RETURNTRANSFER => 1,
            CURLOPT_POST           => 1,
            CURLOPT_URL            => 'https://dev.api.yukkpay.com/api/oauth/token',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER         => false,
            CURLOPT_HTTPHEADER     => $request_headers,
            CURLOPT_FAILONERROR    => false,
            CURLOPT_CUSTOMREQUEST  => 'POST',
            CURLOPT_POSTFIELDS     => json_encode($data),
            CURLOPT_IPRESOLVE      => CURL_IPRESOLVE_V4
        ]);

        $response = curl_exec($curl);
        $error = curl_error($curl);

        curl_close($curl);

        $response = json_decode($response);

        return $response->result->access_token;
                
    }

    public function processPayment($order) {

        $access_token = $this->getAccessToken();
        $currentTime        = \Carbon\Carbon::now()->timestamp;
        $account_id         = Str::uuid()->toString();
        $user               = "DESKTOP";
        $mid                = "eyJpdiI6IitjRmY0SXpnNkNWbW5UNkY4U0d4a3c9PSIsInZhbHVlIjoiVWlUSnZHeXJaRHdzaGxKVGZaRTg3TUZjMXFmSWMrYWNiYmF1TURzaHRCWk5Ha1p3dXA3djNmTldnZWNESFNWMVp0V3NKVFYvdXhzL3ViRXdLdnc0bmJ1dHQzNTBPTTE5dE1zVzllVVlndXM9IiwibWFjIjoiNDcyYWUzOTllN2ZiMWZhYmJjY2UzOWUyMTUzNzUzYWVhMmU3NDNhZTJkNzQzMDU4ZGVlOTMzMDkwNmQ1NTQ2MCIsInRhZyI6IiJ9";


        $request_headers = array(
            'Content-Type: application/json',
            'Accept: application/json',
            'Authorization: Bearer ' . $access_token,
            'MID: ' . $mid,
            'User-device: ' . $user, 
        );

        $amount = str_replace(['.', ','], '', $order->total);
        $amount = (int)$amount;

        $data = array(
            "request_time" => $currentTime,
            "payment" => array(
                "pmt_channel_code" => "CREDIT_CARD"
            ),
            "va" => array(
                "account_id" => $account_id,
                "expires_in" => 3600
            ),
            "order_details" => array(
                "order_id" => $order->sku,
                "amount" => $amount,
                "shipping_fee" => 0
            ),
            "customer" => array(
                "name" => $order->first_name  .  ' '  .  $order->last_name,
                "phone" => $order->phone,
                "email" => $order->email
            ),
            "currency"      => 'USD',
            "session_timeout" => 36000,
        );       

        $curl = curl_init();
        
        curl_setopt_array($curl, [
            CURLOPT_FRESH_CONNECT  => true,
            CURLOPT_RETURNTRANSFER => 1,
            CURLOPT_POST           => 1,
            CURLOPT_URL            => 'https://dev.api.yukkpay.com/api/transactions/request-payment',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER         => false,
            CURLOPT_HTTPHEADER     => $request_headers,
            CURLOPT_FAILONERROR    => false,
            CURLOPT_CUSTOMREQUEST  => 'POST',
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
