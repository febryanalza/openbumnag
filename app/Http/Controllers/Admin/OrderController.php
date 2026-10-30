<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    protected $midtransService;

    public function __construct(MidtransService $midtransService)
    {
        $this->midtransService = $midtransService;
    }

    /**
     * Dapatkan umkm_id untuk manager
     */
    private function getManagerUmkmId(): ?int
    {
        $user = auth()->user();
        if ($user && $user->hasRole('manager') && !$user->hasAnyRole(['super_admin', 'admin', 'content_manager'])) {
            return $user->managedUmkm()?->id ?? $user->umkm?->id;
        }
        return null;
    }

    /**
     * Tampilkan daftar semua pesanan
     */
    public function index(Request $request)
    {
        $query = Order::with('items.catalog')->latest();

        // Scope to manager's UMKM
        $managerUmkmId = $this->getManagerUmkmId();
        if ($managerUmkmId) {
            $query->whereHas('items.catalog', function ($q) use ($managerUmkmId) {
                $q->where('umkm_id', $managerUmkmId);
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by payment method
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        // Filter by search (order number or customer name)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_email', 'like', "%{$search}%");
            });
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $orders = $query->paginate(20)->withQueryString();

        // Statistics (scoped for manager)
        $statsQuery = Order::query();
        if ($managerUmkmId) {
            $statsQuery->whereHas('items.catalog', function ($q) use ($managerUmkmId) {
                $q->where('umkm_id', $managerUmkmId);
            });
        }

        $stats = [
            'total'   => (clone $statsQuery)->count(),
            'pending' => (clone $statsQuery)->where('status', 'pending')->count(),
            'success' => (clone $statsQuery)->whereIn('status', ['paid', 'success'])->count(),
            'failed'  => (clone $statsQuery)->whereIn('status', ['failed', 'cancelled'])->count(),
            'revenue' => (clone $statsQuery)->whereIn('status', ['paid', 'success'])->sum('total_amount'),
        ];

        return view('admin.orders.index', compact('orders', 'stats'));
    }

    /**
     * Tampilkan detail pesanan
     */
    public function show(Order $order)
    {
        $managerUmkmId = $this->getManagerUmkmId();
        if ($managerUmkmId) {
            $hasItem = $order->items()->whereHas('catalog', function ($q) use ($managerUmkmId) {
                $q->where('umkm_id', $managerUmkmId);
            })->exists();

            if (!$hasItem) {
                abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
            }
        }

        $order->load('items.catalog', 'user');

        // Cek status realtime dari Midtrans jika pending dan bukan pesanan COD
        $midtransStatus = null;
        if ($order->status === 'pending' && $order->order_number && !$order->isCod()) {
            $result = $this->midtransService->getTransactionStatus($order->order_number);
            if ($result['success']) {
                $midtransStatus = $result['data'];
            }
        }

        return view('admin.orders.show', compact('order', 'midtransStatus'));
    }

    /**
     * Update status pesanan secara manual (hanya untuk admin & manager terkait)
     * 
     * Route: PATCH /admin/orders/{order}/status
     */
    public function updateStatus(Request $request, Order $order)
    {
        $this->authorize('update', $order);

        $managerUmkmId = $this->getManagerUmkmId();
        if ($managerUmkmId) {
            $hasItem = $order->items()->whereHas('catalog', function ($q) use ($managerUmkmId) {
                $q->where('umkm_id', $managerUmkmId);
            })->exists();

            if (!$hasItem) {
                abort(403, 'Anda tidak memiliki akses untuk mengubah status pesanan ini.');
            }
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,paid,success,failed,cancelled,refunded',
            'notes'  => 'nullable|string|max:500',
        ]);

        $oldStatus = $order->status;
        $newStatus = $validated['status'];

        // Update status menggunakan method updateStatus (trigger observer)
        $order->updateStatus($newStatus);
        
        // Tambahkan notes admin
        if ($request->filled('notes')) {
            $adminNotes = "[Admin] " . $validated['notes'];
            $order->notes = ($order->notes ? $order->notes . "\n" : '') . $adminNotes;
        }

        $order->save();

        \Log::info("Admin updated order status", [
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'previous_status' => $oldStatus,
            'new_status' => $newStatus,
            'admin_id' => auth()->id(),
            'admin_email' => auth()->user()->email,
        ]);

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', "Status pesanan #{$order->order_number} berhasil diubah dari {$oldStatus} menjadi {$newStatus}.");
    }

    /**
     * Update status pengiriman & pelacakan ala e-commerce Shopee
     */
    public function updateTracking(Request $request, Order $order)
    {
        $this->authorize('update', $order);

        $managerUmkmId = $this->getManagerUmkmId();
        if ($managerUmkmId) {
            $hasItem = $order->items()->whereHas('catalog', function ($q) use ($managerUmkmId) {
                $q->where('umkm_id', $managerUmkmId);
            })->exists();

            if (!$hasItem) {
                abort(403, 'Anda tidak memiliki akses untuk mengubah pelacakan pesanan ini.');
            }
        }

        $validated = $request->validate([
            'tracking_status' => 'required|in:pending,processing,shipped,in_transit,delivered,cancelled',
            'courier_name'    => 'nullable|string|max:100',
            'tracking_number' => 'nullable|string|max:100',
            'title'           => 'nullable|string|max:255',
            'description'     => 'nullable|string|max:1000',
            'location'        => 'nullable|string|max:255',
        ]);

        $newStatus = $validated['tracking_status'];

        $order->tracking_status = $newStatus;
        if (!empty($validated['courier_name'])) {
            $order->courier_name = $validated['courier_name'];
        }
        if (!empty($validated['tracking_number'])) {
            $order->tracking_number = $validated['tracking_number'];
        }

        if ($newStatus === 'shipped' && !$order->shipped_at) {
            $order->shipped_at = now();
        }

        if ($newStatus === 'delivered' && !$order->delivered_at) {
            $order->delivered_at = now();
            if ($order->isCod() && $order->status === 'pending') {
                $order->status = 'paid';
                $order->paid_at = now();
            }
        }

        $order->save();

        $defaultTitles = [
            'pending'    => 'Pesanan Menunggu Diproses',
            'processing' => 'Pesanan Sedang Dikemas',
            'shipped'    => 'Pesanan Telah Diserahkan ke Kurir',
            'in_transit' => 'Pesanan Sedang Dalam Perjalanan',
            'delivered'  => 'Pesanan Telah Sampai di Tujuan',
            'cancelled'  => 'Pengiriman Dibatalkan',
        ];

        $courierDisplay = $order->courier_name ?: 'Kurir Rekanan';
        $defaultDescriptions = [
            'pending'    => 'Pesanan menunggu diproses oleh penjual.',
            'processing' => 'Penjual sedang menyiapkan dan mengemas barang belanjaan Anda.',
            'shipped'    => "Paket telah diserahkan kepada {$courierDisplay}" . ($order->tracking_number ? " dengan nomor resi {$order->tracking_number}" : '') . '.',
            'in_transit' => 'Paket sedang bergerak menuju alamat penerima.',
            'delivered'  => 'Paket telah sampai di alamat tujuan dan diterima dengan baik.',
            'cancelled'  => 'Proses pengiriman pesanan telah dibatalkan.',
        ];

        $title = !empty($validated['title']) ? $validated['title'] : ($defaultTitles[$newStatus] ?? 'Status Pengiriman Diperbarui');
        $desc = !empty($validated['description']) ? $validated['description'] : ($defaultDescriptions[$newStatus] ?? null);

        $order->addTrackingEvent(
            status: $newStatus,
            title: $title,
            description: $desc,
            location: $validated['location'] ?? ($newStatus === 'processing' ? 'Gudang BUMNag Batu Hampar' : null)
        );

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', "Status pengiriman berhasil diperbarui.");
    }

    /**
     * Tambahkan catatan / checkpoint perjalanan paket manual
     */
    public function addTrackingEvent(Request $request, Order $order)
    {
        $this->authorize('update', $order);

        $managerUmkmId = $this->getManagerUmkmId();
        if ($managerUmkmId) {
            $hasItem = $order->items()->whereHas('catalog', function ($q) use ($managerUmkmId) {
                $q->where('umkm_id', $managerUmkmId);
            })->exists();

            if (!$hasItem) {
                abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
            }
        }

        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'location'    => 'nullable|string|max:255',
        ]);

        $order->addTrackingEvent(
            status: $order->tracking_status ?? 'in_transit',
            title: $validated['title'],
            description: $validated['description'] ?? null,
            location: $validated['location'] ?? null
        );

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'Riwayat perjalanan paket berhasil ditambahkan.');
    }

    /**
     * Export orders ke CSV (mengikuti filter yang sama dengan halaman index)
     */
    public function export(Request $request)
    {
        $query = Order::with('items.catalog')->latest();

        $managerUmkmId = $this->getManagerUmkmId();
        if ($managerUmkmId) {
            $query->whereHas('items.catalog', function ($q) use ($managerUmkmId) {
                $q->where('umkm_id', $managerUmkmId);
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by payment method
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        // Filter by search (order number or customer name/email)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_email', 'like', "%{$search}%");
            });
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $orders = $query->get();

        // Buat nama file yang mencerminkan filter aktif
        $filenameParts = ['orders'];
        if ($request->filled('status'))    $filenameParts[] = $request->status;
        if ($request->filled('date_from')) $filenameParts[] = 'from' . $request->date_from;
        if ($request->filled('date_to'))   $filenameParts[] = 'to' . $request->date_to;
        $filenameParts[] = date('Ymd_His');
        $filename = implode('_', $filenameParts) . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($orders, $request) {
            $file = fopen('php://output', 'w');

            // Tulis info filter aktif sebagai komentar di baris pertama
            $filterInfo = [];
            if ($request->filled('search'))         $filterInfo[] = 'Pencarian: ' . $request->search;
            if ($request->filled('status'))         $filterInfo[] = 'Status: ' . $request->status;
            if ($request->filled('payment_method'))  $filterInfo[] = 'Metode: ' . strtoupper($request->payment_method);
            if ($request->filled('date_from'))      $filterInfo[] = 'Dari: ' . $request->date_from;
            if ($request->filled('date_to'))        $filterInfo[] = 'Sampai: ' . $request->date_to;
            if (!empty($filterInfo)) {
                fputcsv($file, ['Filter Aktif: ' . implode(' | ', $filterInfo)]);
            }
            fputcsv($file, ['Total Data: ' . $orders->count() . ' pesanan']);
            fputcsv($file, []); // baris kosong pemisah

            // Header kolom
            fputcsv($file, [
                'No. Pesanan', 'Nama Pelanggan', 'Email', 'Telepon',
                'Kota', 'Subtotal', 'Pajak', 'Ongkir', 'Total',
                'Metode Pembayaran', 'Status', 'Tanggal',
            ]);

            foreach ($orders as $order) {
                fputcsv($file, [
                    $order->order_number,
                    $order->customer_name,
                    $order->customer_email,
                    $order->customer_phone,
                    $order->customer_city,
                    $order->subtotal,
                    $order->tax,
                    $order->shipping_cost,
                    $order->total_amount,
                    $order->isCod() ? 'COD (Bayar di Tempat)' : strtoupper($order->payment_method ?? 'Midtrans'),
                    $order->status,
                    $order->created_at->format('Y-m-d H:i:s'),
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
