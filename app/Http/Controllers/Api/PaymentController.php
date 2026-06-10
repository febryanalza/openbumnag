<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    protected $midtransService;

    public function __construct(MidtransService $midtransService)
    {
        $this->midtransService = $midtransService;
    }

    /**
     * Webhook dari Midtrans untuk notifikasi pembayaran
     */
    public function midtransNotification(Request $request)
    {
        try {
            Log::info('Midtrans Notification', $request->all());

            // Verifikasi notifikasi
            $verification = $this->midtransService->verifyNotification($request->all());

            if (!$verification['success']) {
                Log::error('Midtrans Verification Failed', $verification);
                return response()->json(['success' => false, 'message' => $verification['error']], 400);
            }

            $orderId = $request->input('order_id');
            $paymentStatus = $verification['payment_status'];

            // Cari order berdasarkan order_number
            $order = Order::where('order_number', $orderId)->firstOrFail();

            // Update order status
            $order->update([
                'status' => $paymentStatus,
                'transaction_id' => $request->input('transaction_id'),
                'payment_details' => $request->all(),
            ]);

            // Jika pembayaran berhasil
            if ($paymentStatus === 'success') {
                // Kurangi stock produk
                foreach ($order->items as $item) {
                    if ($item->catalog) {
                        $item->catalog->decrement('stock', $item->quantity);
                    }
                }

                // Clear cart dari session
                // TODO: Implementasi logic tambahan saat pembayaran berhasil
                // - Kirim email notifikasi
                // - Update status order di admin
                // - Etc
            }

            Log::info("Order {$order->order_number} status updated to {$paymentStatus}");

            return response()->json(['success' => true, 'message' => 'Notification processed']);
        } catch (\Exception $e) {
            Log::error('Midtrans Webhook Error', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Cek status pembayaran
     */
    public function checkStatus($orderId)
    {
        try {
            $order = Order::findOrFail($orderId);

            // Get status dari Midtrans
            $midtransStatus = $this->midtransService->getTransactionStatus($order->order_number);

            if (!$midtransStatus['success']) {
                return response()->json([
                    'success' => false,
                    'message' => $midtransStatus['error'],
                ], 400);
            }

            return response()->json([
                'success' => true,
                'order_status' => $order->status,
                'midtrans_status' => $midtransStatus['data'],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Refund order
     */
    public function refund(Request $request, $orderId)
    {
        try {
            $validated = $request->validate([
                'refund_amount' => 'nullable|numeric|min:0',
                'reason' => 'required|string|max:255',
            ]);

            $order = Order::findOrFail($orderId);

            if (!$order->isPaid()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Order belum dibayar',
                ], 400);
            }

            // Call Midtrans refund
            $refundResult = $this->midtransService->refundTransaction(
                $order->order_number,
                $validated['refund_amount'] ?? null
            );

            if (!$refundResult['success']) {
                return response()->json([
                    'success' => false,
                    'message' => $refundResult['error'],
                ], 400);
            }

            // Update order status
            $order->update([
                'status' => 'refunded',
                'payment_details' => array_merge(
                    $order->payment_details ?? [],
                    ['refund_reason' => $validated['reason']]
                ),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Refund berhasil diproses',
                'data' => $refundResult['data'],
            ]);
        } catch (\Exception $e) {
            Log::error('Refund Error', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get client key untuk Midtrans JS
     */
    public function getClientKey()
    {
        return response()->json([
            'client_key' => $this->midtransService->getClientKey(),
            'environment' => $this->midtransService->getEnvironment(),
        ]);
    }
}
