<?php

namespace App\Observers;

use App\Models\Order;
use Illuminate\Support\Facades\Log;

class OrderObserver
{
    /**
     * Handle the Order "updated" event.
     */
    public function updated(Order $order): void
    {
        $changes = $order->getChanges();

        // Log ketika status berubah
        if (isset($changes['status'])) {
            $previousStatus = $order->getOriginal('status');
            $newStatus = $order->status;

            Log::info('Order Status Updated', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'previous_status' => $previousStatus,
                'new_status' => $newStatus,
                'updated_at' => now(),
            ]);

            // Jika pembayaran berhasil, kurangi stock
            if ($newStatus === 'success' && $previousStatus === 'pending') {
                $this->decrementProductStock($order);
                $this->sendOrderConfirmationEmail($order);
            }

            // Jika pembayaran dibatalkan/gagal, kembalikan stock jika sudah dikurangi sebelumnya
            if (in_array($newStatus, ['cancelled', 'failed', 'refunded']) && in_array($previousStatus, ['success', 'paid'])) {
                $this->restoreProductStock($order);
                $this->sendOrderCancellationEmail($order);
            }
        }
    }

    /**
     * Decrement product stock ketika order berhasil
     */
    private function decrementProductStock(Order $order): void
    {
        foreach ($order->items as $item) {
            if ($item->catalog && $item->catalog->stock > 0) {
                $item->catalog->decrement('stock', $item->quantity);

                Log::info('Product Stock Decremented', [
                    'product_id' => $item->catalog_id,
                    'quantity' => $item->quantity,
                    'remaining_stock' => $item->catalog->stock,
                ]);
            }
        }
    }

    /**
     * Restore product stock ketika order dibatalkan
     */
    private function restoreProductStock(Order $order): void
    {
        foreach ($order->items as $item) {
            if ($item->catalog) {
                $item->catalog->increment('stock', $item->quantity);

                Log::info('Product Stock Restored', [
                    'product_id' => $item->catalog_id,
                    'quantity' => $item->quantity,
                    'remaining_stock' => $item->catalog->stock,
                ]);
            }
        }
    }

    /**
     * Kirim email konfirmasi ketika order berhasil dibayar
     */
    private function sendOrderConfirmationEmail(Order $order): void
    {
        try {
            // TODO: Implement email notification untuk customer
            // Contoh: Mail::to($order->customer_email)->send(new OrderConfirmation($order));

            Log::info('Order Confirmation Email', [
                'order_id' => $order->id,
                'customer_email' => $order->customer_email,
                'status' => 'pending',
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send order confirmation email', [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Kirim email pembatalan ketika order dibatalkan
     */
    private function sendOrderCancellationEmail(Order $order): void
    {
        try {
            // TODO: Implement email notification untuk customer
            // Contoh: Mail::to($order->customer_email)->send(new OrderCancellation($order));

            Log::info('Order Cancellation Email', [
                'order_id' => $order->id,
                'customer_email' => $order->customer_email,
                'status' => 'pending',
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send order cancellation email', [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
