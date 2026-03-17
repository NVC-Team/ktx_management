<?php

namespace App\Services;

class PaymentService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function createPaymentUrl($invoiceId, $amount, $type = 'payos')
    {
        $PAYOS_CLIENT_ID = env('PAYOS_CLIENT_ID', 'test_client_id');
        $PAYOS_API_KEY = env('PAYOS_API_KEY', 'test_api_key');
        $PAYOS_CHECKSUM_KEY = env('PAYOS_CHECKSUM_KEY', 'test_checksum_key');

        $payOS = new \PayOS\PayOS($PAYOS_CLIENT_ID, $PAYOS_API_KEY, $PAYOS_CHECKSUM_KEY);

        $domain = env('APP_URL', 'http://127.0.0.1:8000');
        // PayOS orderCode must be a positive integer max 53 bit.
        $orderCode = intval($invoiceId . rand(100, 999));

        // Save the generated order code to verify later, or encode it. We can just pass the invoiceId back in description or URL.
        $data = [
            "orderCode" => $orderCode,
            "amount" => intval($amount),
            "description" => "Thanhtoan HD " . $invoiceId,
            "returnUrl" => route('student.payment.return', ['invoice_id' => $invoiceId]),
            "cancelUrl" => route('student.payment.cancel', ['invoice_id' => $invoiceId])
        ];

        try {
            $response = $payOS->createPaymentLink($data);
            
            // Log full response for debugging
            \Illuminate\Support\Facades\Log::info('PayOS Response: ' . print_r($response, true));
            
            // Handle different response formats from PayOS SDK
            $checkoutUrl = null;
            
            if (is_object($response)) {
                // Object response
                if (isset($response->checkoutUrl)) {
                    $checkoutUrl = $response->checkoutUrl;
                } elseif (isset($response->data) && isset($response->data->checkoutUrl)) {
                    $checkoutUrl = $response->data->checkoutUrl;
                }
            } elseif (is_array($response)) {
                // Array response
                if (isset($response['checkoutUrl'])) {
                    $checkoutUrl = $response['checkoutUrl'];
                } elseif (isset($response['data']['checkoutUrl'])) {
                    $checkoutUrl = $response['data']['checkoutUrl'];
                }
            }
            
            if ($checkoutUrl) {
                return $checkoutUrl;
            }
            
            throw new \Exception('PayOS không trả về checkoutUrl. Response type: ' . gettype($response) . ', Response: ' . json_encode($response));
        } catch (\Throwable $th) {
            \Illuminate\Support\Facades\Log::error('PayOS Error: ' . $th->getMessage());
            throw $th;
        }
    }
}
