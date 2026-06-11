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
     * 
     * Endpoint ini dipanggil oleh Midtrans server saat ada perubahan status pembayaran.
     * Webhook ini otomatis mengupdate status order di dashboard admin.
     */
    public function midtransNotification(Request $request)
    {
        try {
            Log::info('Midtrans Notification Received', [
                'order_id' => $request->input('order_id'),
                'transaction_status' => $request->input('transaction_status'),
                'timestamp' => now(),
            ]);

            // Verifikasi notifikasi dari Midtrans
            $verification = $this->midtransService->verifyNotification($request->all());

            if (!$verification['success']) {
                Log::error('Midtrans Verification Failed', [
                    'order_id' => $request->input('order_id'),
                    'error' => $verification['error'],
                ]);
                return response()->json(['success' => false, 'message' => $verification['error']], 400);
            }

            $orderId = $request->input('order_id');
            $paymentStatus = $verification['payment_status'];
            $transactionId = $request->input('transaction_id');

            // Cari order berdasarkan order_number
            $order = Order::where('order_number', $orderId)->firstOrFail();

            // Simpan status lama untuk logging
            $previousStatus = $order->status;

            // Update order dengan method updateStatus (trigger observer)
            $order->updateStatus($paymentStatus, $request->all());
            
            // Simpan transaction ID dan payment details
            $order->update([
                'transaction_id' => $transactionId,
                'payment_method' => $request->input('payment_type', 'midtrans'),
                'payment_details' => $request->all(),
            ]);

            // Jika pembayaran berhasil, set paid_at timestamp
            if ($paymentStatus === 'success' && !$order->paid_at) {
                $order->update(['paid_at' => now()]);
            }

            // Log perubahan status
            Log::info('Order Status Updated Successfully', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'previous_status' => $previousStatus,
                'new_status' => $paymentStatus,
                'transaction_id' => $transactionId,
                'customer_email' => $order->customer_email,
                'total_amount' => $order->total_amount,
                'timestamp' => now(),
            ]);

            // Response success ke Midtrans
            return response()->json([
                'success' => true,
                'message' => 'Notification processed successfully',
                'order_number' => $order->order_number,
                'status' => $order->status,
            ], 200);

        } catch (\Exception $e) {
            Log::error('Midtrans Webhook Error', [
                'error' => $e->getMessage(),
                'order_id' => $request->input('order_id'),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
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
