<?php
class Razorpay
{
    private $keyId;
    private $keySecret;
    private $apiUrl = 'https://api.razorpay.com/v1';

    public function __construct($keyId, $keySecret)
    {
        $this->keyId = $keyId;
        $this->keySecret = $keySecret;
    }

    public function createOrder($amount, $receipt, $currency = 'INR')
    {
        $data = [
            'amount' => $amount,
            'currency' => $currency,
            'receipt' => $receipt,
            'payment_capture' => 1
        ];

        return $this->request('POST', '/orders', $data);
    }

    public function verifySignature($attributes)
    {
        $actualSignature = $attributes['razorpay_signature'];
        $orderId = $attributes['razorpay_order_id'];
        $paymentId = $attributes['razorpay_payment_id'];

        $expectedSignature = hash_hmac('sha256', $orderId . '|' . $paymentId, $this->keySecret);

        return hash_equals($expectedSignature, $actualSignature);
    }

    private function request($method, $endpoint, $data = [])
    {
        $ch = curl_init();
        $url = $this->apiUrl . $endpoint;

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_USERPWD, $this->keyId . ':' . $this->keySecret);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);

        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        }

        $result = curl_exec($ch);

        if (curl_errno($ch)) {
            $error = curl_error($ch);
            curl_close($ch);
            throw new Exception("Razorpay Error: " . $error);
        }

        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $decoded = json_decode($result, true);
        if ($httpCode >= 400) {
            $message = $decoded['error']['description'] ?? 'Payment API request failed';
            throw new Exception("Razorpay Error: " . $message);
        }

        return $decoded;
    }
}
?>
