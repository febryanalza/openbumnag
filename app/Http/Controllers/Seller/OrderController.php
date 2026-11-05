<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Umkm;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Dapatkan toko UMKM milik user saat ini
     */
    private function getSellerUmkm(): Umkm
    {
        $umkm = auth()->user()->sellerUmkm();
        if (!$umkm) {
            abort(403, 'Akun Anda tidak terafiliasi dengan toko manapun.');
        }
        return $umkm;
    }

    /**
     * Tampilkan daftar pesanan untuk toko penjual
     */
    public function index(Request $request): View
    {
        $umkm = $this->getSellerUmkm();

        $query = Order::with(['items.catalog', 'user'])
            ->whereHas('items.catalog', function ($q) use ($umkm) {
                $q->where('umkm_id', $umkm->id);
            })
            ->latest();

        // Filter berdasarkan status tracking
        if ($request->filled('status')) {
            $normalized = Order::normalizeTrackingStatus($request->status);
            $query->where('tracking_status', $normalized);
        }

        // Pencarian (no order, nama pembeli, email, telepon)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_email', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        // Filter rentang tanggal
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $orders = $query->paginate(15)->withQueryString();

        // Statistik Toko
        $baseUmkmQuery = Order::whereHas('items.catalog', function ($q) use ($umkm) {
            $q->where('umkm_id', $umkm->id);
        });

        // Hitung total pendapatan toko dari subtotal item toko ini
        $sellerRevenue = \App\Models\OrderItem::whereHas('catalog', function ($q) use ($umkm) {
                $q->where('umkm_id', $umkm->id);
            })
            ->whereHas('order', function ($q) {
                $q->whereIn('status', ['paid', 'success']);
            })
            ->sum('subtotal');

        $stats = [
            'total'               => (clone $baseUmkmQuery)->count(),
            'menunggu_konfirmasi' => (clone $baseUmkmQuery)->where('tracking_status', 'menunggu konfirmasi')->count(),
            'pesanan_diterima'    => (clone $baseUmkmQuery)->where('tracking_status', 'pesanan diterima')->count(),
            'pesanan_disiapkan'   => (clone $baseUmkmQuery)->where('tracking_status', 'pesanan di siapkan')->count(),
            'pesanan_diantar'     => (clone $baseUmkmQuery)->where('tracking_status', 'pesanan di antar')->count(),
            'pesanan_selesai'     => (clone $baseUmkmQuery)->where('tracking_status', 'pesanan selesai')->count(),
            'revenue'             => $sellerRevenue,
        ];

        return view('seller.orders.index', compact('orders', 'stats', 'umkm'));
    }

    /**
     * Tampilkan detail pesanan toko & form update status
     */
    public function show(Order $order): View
    {
        $umkm = $this->getSellerUmkm();

        // Pastikan pesanan berisi item dari toko ini
        $hasItem = $order->items()->whereHas('catalog', function ($q) use ($umkm) {
            $q->where('umkm_id', $umkm->id);
        })->exists();

        if (!$hasItem) {
            abort(403, 'Anda tidak memiliki hak untuk mengelola pesanan ini.');
        }

        $order->load(['items.catalog', 'user']);

        // Filter items agar menampilkan produk toko ini
        $sellerItems = $order->items->filter(function ($item) use ($umkm) {
            return $item->catalog && $item->catalog->umkm_id == $umkm->id;
        });

        $sellerSubtotal = $sellerItems->sum('subtotal');

        return view('seller.orders.show', compact('order', 'umkm', 'sellerItems', 'sellerSubtotal'));
    }

    /**
     * Update status tracking pesanan oleh penjual
     */
    public function updateStatus(Request $request, Order $order)
    {
        $umkm = $this->getSellerUmkm();

        // Pastikan pesanan berisi item dari toko ini
        $hasItem = $order->items()->whereHas('catalog', function ($q) use ($umkm) {
            $q->where('umkm_id', $umkm->id);
        })->exists();

        if (!$hasItem) {
            abort(403, 'Anda tidak memiliki hak untuk mengubah status pesanan ini.');
        }

        $validated = $request->validate([
            'tracking_status'  => 'required|string|in:menunggu konfirmasi,pesanan diterima,pesanan di siapkan,pesanan di antar,pesanan selesai,dibatalkan',
            'shipping_courier' => 'nullable|string|max:100',
            'tracking_number'  => 'nullable|string|max:100',
            'tracking_notes'   => 'nullable|string|max:500',
        ], [
            'tracking_status.required' => 'Status pesanan wajib dipilih.',
            'tracking_status.in'       => 'Status pesanan tidak valid.',
        ]);

        $normalized = Order::normalizeTrackingStatus($validated['tracking_status']);

        // Jika pesanan selesai dan metode pembayaran COD, otomatis tandai pembayaran lunas
        if ($normalized === 'pesanan selesai' && $order->payment_method === 'cod' && $order->status === 'pending') {
            $order->status = 'success';
            $order->paid_at = now();
            $order->notes = ($order->notes ? $order->notes . "\n" : '') . "[COD] Pembayaran tunai telah diterima oleh kurir/penjual saat pesanan selesai.";
            $order->save();
        }

        $order->updateTrackingStatus(
            $validated['tracking_status'],
            $validated['tracking_notes'] ?? null,
            $validated['shipping_courier'] ?? null,
            $validated['tracking_number'] ?? null,
            auth()->user()->name . ' (' . $umkm->name . ')'
        );

        return redirect()->route('seller.orders.show', $order)
            ->with('success', 'Status pesanan #' . $order->order_number . ' berhasil diperbarui menjadi "' . $order->tracking_badge['label'] . '".');
    }

    /**
     * Cetak surat jalan / invoice pengiriman pesanan
     */
    public function printInvoice(Order $order): View
    {
        $umkm = $this->getSellerUmkm();

        $hasItem = $order->items()->whereHas('catalog', function ($q) use ($umkm) {
            $q->where('umkm_id', $umkm->id);
        })->exists();

        if (!$hasItem) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $order->load(['items.catalog', 'user']);

        $sellerItems = $order->items->filter(function ($item) use ($umkm) {
            return $item->catalog && $item->catalog->umkm_id == $umkm->id;
        });

        return view('seller.orders.print', compact('order', 'umkm', 'sellerItems'));
    }
}
