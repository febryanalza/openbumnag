<?php

namespace App\Services;

use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;
use Exception;

class MidtransService
{
    protected $serverKey;
    protected $clientKey;
    protected $environment;
    protected $merchantId;

    public function __construct()
    {
        $this->serverKey = config('midtrans.server_key');
        $this->clientKey = config('midtrans.client_key');
        $this->environment = config('midtrans.environment');
        $this->merchantId = config('midtrans.merchant_id');

        // Konfigurasi Midtrans
        Config::$serverKey = $this->serverKey;
        Config::$clientKey = $this->clientKey;
        Config::$isProduction = $this->environment === 'production';
        Config::$isSanitized = config('midtrans.enable_sanitizer', false);
        Config::$is3ds = true;
    }

    /**
     * Generate Snap Token untuk pembayaran
     *
     * @param array $orderData Data pesanan
     * @return array|string Snap token atau error
     */
    public function generateSnapToken($orderData)
    {
        try {
            $transactionDetails = [
                'order_id' => $orderData['order_id'],
                'gross_amount' => (int) $orderData['gross_amount'],
            ];

            $itemDetails = $orderData['items'] ?? [];

            $customerDetails = [
                'first_name' => $orderData['customer']['first_name'] ?? '',
                'last_name' => $orderData['customer']['last_name'] ?? '',
                'email' => $orderData['customer']['email'] ?? '',
                'phone' => $orderData['customer']['phone'] ?? '',
                'billing_address' => [
                    'first_name' => $orderData['customer']['first_name'] ?? '',
                    'email' => $orderData['customer']['email'] ?? '',
                    'phone' => $orderData['customer']['phone'] ?? '',
                    'address' => $orderData['customer']['address'] ?? '',
                    'city' => $orderData['customer']['city'] ?? '',
                    'postal_code' => $orderData['customer']['postal_code'] ?? '',
                    'country_code' => 'IDN',
                ],
            ];

            $payload = [
                'transaction_details' => $transactionDetails,
                'customer_details' => $customerDetails,
                'item_details' => $itemDetails,
            ];

            // Optional: Callback URLs
            if (isset($orderData['callbacks'])) {
                $payload['callbacks'] = $orderData['callbacks'];
            }

            // Generate Snap Token
            $snapToken = Snap::getSnapToken($payload);

            return [
                'success' => true,
                'snap_token' => $snapToken,
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Dapatkan status transaksi dari Midtrans
     *
     * @param string $orderId Order ID
     * @return array Status transaksi
     */
    public function getTransactionStatus($orderId)
    {
        try {
            $status = Transaction::status($orderId);

            return [
                'success' => true,
                'data' => $status,
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Verifikasi notifikasi dari Midtrans
     *
     * @param array $notification Data notifikasi dari Midtrans
     * @return array Hasil verifikasi
     */
    public function verifyNotification($notification)
    {
        try {
            $orderId = $notification['order_id'];
            $statusCode = $notification['status_code'];
            $serverKey = $this->serverKey;
            $signatureKey = $notification['signature_key'];

            // Buat signature
            $mySignatureKey = hash('sha512', $orderId . $statusCode . $serverKey);

            // Verifikasi signature
            if ($signatureKey !== $mySignatureKey) {
                return [
                    'success' => false,
                    'error' => 'Invalid signature',
                ];
            }

            return [
                'success' => true,
                'payment_status' => $this->mapPaymentStatus($notification),
                'data' => $notification,
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Map status Midtrans ke status aplikasi
     *
     * @param array $notification Data notifikasi
     * @return string Status pembayaran
     */
    protected function mapPaymentStatus($notification)
    {
        $transactionStatus = $notification['transaction_status'];
        $fraudStatus = $notification['fraud_status'] ?? null;

        if ($transactionStatus === 'capture') {
            if ($fraudStatus === 'challenge') {
                return 'pending';
            } elseif ($fraudStatus === 'accept') {
                return 'success';
            }
        } elseif ($transactionStatus === 'settlement') {
            return 'success';
        } elseif ($transactionStatus === 'pending') {
            return 'pending';
        } elseif ($transactionStatus === 'deny') {
            return 'failed';
        } elseif ($transactionStatus === 'cancel' || $transactionStatus === 'expire') {
            return 'cancelled';
        } elseif ($transactionStatus === 'refund') {
            return 'refunded';
        }

        return 'unknown';
    }

    /**
     * Refund transaksi
     *
     * @param string $orderId Order ID
     * @param int $refundAmount Jumlah refund (opsional)
     * @return array Hasil refund
     */
    public function refundTransaction($orderId, $refundAmount = null)
    {
        try {
            $params = [];
            if ($refundAmount) {
                $params['refund_amount'] = $refundAmount;
            }

            $result = Transaction::refund($orderId, $params);

            return [
                'success' => true,
                'data' => $result,
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Cancel transaksi
     *
     * @param string $orderId Order ID
     * @return array Hasil cancel
     */
    public function cancelTransaction($orderId)
    {
        try {
            $result = Transaction::cancel($orderId);

            return [
                'success' => true,
                'data' => $result,
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Get Client Key
     */
    public function getClientKey()
    {
        return $this->clientKey;
    }

    /**
     * Get environment
     */
    public function getEnvironment()
    {
        return $this->environment;
    }
}
