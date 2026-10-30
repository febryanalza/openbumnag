<?php

namespace App\Observers;

use App\Models\Order;
use Illuminate\Support\Facades\Log;

class OrderObserver
{
    /**
     * Handle the Order "created" event.
     */
    public function created(Order $order): void
    {
        $desc = $order->isCod()
            ? 'Pesanan berhasil dibuat dengan metode Bayar di Tempat (COD). Menunggu verifikasi toko.'
            : 'Pesanan berhasil dibuat. Silakan selesaikan pembayaran.';

        $order->addTrackingEvent(
            status: 'pending',
            title: 'Pesanan Dibuat',
            description: $desc,
            location: $order->customer_city
        );
    }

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

            // Jika status berubah ke success / paid
            if (in_array($newStatus, ['success', 'paid']) && $previousStatus === 'pending') {
                // Catat riwayat tracking
                $order->addTrackingEvent(
                    status: 'processing',
                    title: 'Pembayaran Berhasil Dikonfirmasi',
                    description: 'Pembayaran telah diterima. Penjual sedang menyiapkan dan mengemas pesanan.',
                    location: 'BUMNag Batu Hampar'
                );

                if ($order->tracking_status === 'pending') {
                    $order->updateQuietly(['tracking_status' => 'processing']);
                }

                // Untuk non-COD (seperti Midtrans), kurangi stok saat pembayaran sukses
                if (!$order->isCod()) {
                    $this->decrementProductStock($order);
                }
                $this->sendOrderConfirmationEmail($order);
            }

            // Jika status dibatalkan
            if (in_array($newStatus, ['cancelled', 'failed'])) {
                $order->addTrackingEvent(
                    status: 'cancelled',
                    title: 'Pesanan Dibatalkan',
                    description: 'Pesanan telah dibatalkan.',
                    location: null
                );
                $order->updateQuietly(['tracking_status' => 'cancelled']);
            }

            // Jika pembayaran dibatalkan/gagal, kembalikan stock jika sudah dikurangi sebelumnya
            $shouldRestoreStock = false;
            if (in_array($newStatus, ['cancelled', 'failed', 'refunded'])) {
                if ($order->isCod() && in_array($previousStatus, ['pending', 'paid', 'success'])) {
                    $shouldRestoreStock = true;
                } elseif (!$order->isCod() && in_array($previousStatus, ['success', 'paid'])) {
                    $shouldRestoreStock = true;
                }
            }

            if ($shouldRestoreStock) {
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
