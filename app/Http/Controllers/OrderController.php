<?php

namespace App\Http\Controllers;

use App\Models\Catalog;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class OrderController extends Controller
{
    protected $midtransService;

    public function __construct(MidtransService $midtransService)
    {
        $this->midtransService = $midtransService;
    }

    /**
     * Tampilkan cart
     */
    public function cart(): View
    {
        $cartItems = session()->get('cart', []);
        $total = 0;

        foreach ($cartItems as $item) {
            $total += $item['subtotal'];
        }

        return view('orders.cart', compact('cartItems', 'total'));
    }

    /**
     * Tambah produk ke cart
     *
     * BUG #1 FIX: Recalculate subtotal setiap kali quantity berubah
     */
    public function addToCart(Request $request, Catalog $catalog)
    {
        $quantity = max(1, (int) $request->input('quantity', 1));
        $cart = session()->get('cart', []);

        $cartKey = "catalog_{$catalog->id}";

        if (isset($cart[$cartKey])) {
            // FIX: Recalculate subtotal berdasarkan quantity baru
            $cart[$cartKey]['quantity'] += $quantity;
            $cart[$cartKey]['subtotal'] = $cart[$cartKey]['product_price'] * $cart[$cartKey]['quantity'];
        } else {
            $cart[$cartKey] = [
                'catalog_id'    => $catalog->id,
                'product_name'  => $catalog->name,
                'product_price' => $catalog->price,
                'unit'          => $catalog->unit,
                'featured_image'=> $catalog->featured_image,
                'quantity'      => $quantity,
                'subtotal'      => $catalog->price * $quantity,
            ];
        }

        session()->put('cart', $cart);

        if ($request->input('redirect_checkout')) {
            return redirect()
                ->route('orders.checkout')
                ->with('success', "{$catalog->name} ditambahkan ke keranjang");
        }

        return redirect()
            ->route('orders.cart')
            ->with('success', "{$catalog->name} ditambahkan ke keranjang");
    }

    /**
     * Update quantity di cart
     */
    public function updateCart(Request $request)
    {
        $cartKey  = $request->input('cart_key');
        $quantity = max(1, (int) $request->input('quantity'));

        $cart = session()->get('cart', []);

        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] = $quantity;
            // Recalculate subtotal
            $cart[$cartKey]['subtotal'] = $cart[$cartKey]['product_price'] * $quantity;
        }

        session()->put('cart', $cart);

        return redirect()->route('orders.cart')->with('success', 'Keranjang diperbarui');
    }

    /**
     * Hapus item dari cart
     */
    public function removeFromCart($cartKey)
    {
        $cart = session()->get('cart', []);
        unset($cart[$cartKey]);
        session()->put('cart', $cart);

        return redirect()->route('orders.cart')->with('success', 'Produk dihapus dari keranjang');
    }

    /**
     * Tampilkan form checkout
     */
    public function checkout(): View
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('orders.cart')->with('error', 'Keranjang kosong');
        }

        $subtotal     = collect($cart)->sum('subtotal');
        $tax          = $subtotal * 0.1; // 10% tax
        $shippingCost = 25000;           // Fixed shipping cost
        $total        = $subtotal + $tax + $shippingCost;

        return view('orders.checkout', compact('cart', 'subtotal', 'tax', 'shippingCost', 'total'));
    }

    /**
     * Buat order dan dapatkan snap token
     *
     * BUG #2 FIX: item_details harus mencakup tax & shipping agar sum == gross_amount
     * BUG #4 FIX: Idempotency – cek apakah sudah ada order pending dengan snap_token valid
     */
    public function createOrder(Request $request)
    {
        $validated = $request->validate([
            'customer_name'        => 'required|string|max:255',
            'customer_email'       => 'required|email',
            'customer_phone'       => 'required|string|max:20',
            'customer_address'     => 'required|string|max:500',
            'customer_city'        => 'required|string|max:100',
            'customer_postal_code' => 'required|string|max:10',
            'payment_method'       => 'nullable|string|in:midtrans,cod',
            'notes'                => 'nullable|string|max:500',
        ]);

        $paymentMethod = $validated['payment_method'] ?? 'midtrans';
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return response()->json([
                'success' => false,
                'message' => 'Keranjang kosong',
            ], 400);
        }

        // =====================================================================
        // BUG #4 FIX – IDEMPOTENCY GUARD (Hanya untuk pembayaran online Midtrans)
        // =====================================================================
        $cartHash = md5(serialize($cart) . $validated['customer_email']);

        if ($paymentMethod === 'midtrans') {
            $pendingOrderId = session()->get('pending_order_id');
            $pendingCartHash = session()->get('pending_cart_hash');

            if ($pendingOrderId && $pendingCartHash === $cartHash) {
                $existingOrder = Order::where('id', $pendingOrderId)
                    ->where('status', 'pending')
                    ->where('payment_method', '!=', 'cod')
                    ->whereNotNull('snap_token')
                    ->first();

                if ($existingOrder) {
                    Log::info('Idempotency: Returning existing pending order', [
                        'order_id'     => $existingOrder->id,
                        'order_number' => $existingOrder->order_number,
                    ]);

                    return response()->json([
                        'success'    => true,
                        'snap_token' => $existingOrder->snap_token,
                        'order_id'   => $existingOrder->id,
                    ]);
                }
            }
        }

        try {
            DB::beginTransaction();

            // Calculate totals – konsisten dengan checkout() method
            $subtotal    = collect($cart)->sum('subtotal');
            $tax         = round($subtotal * 0.1);
            $shippingCost = 25000;
            $totalAmount = $subtotal + $tax + $shippingCost;

            // Keterangan status awal sesuai metode pembayaran
            $initialNote = ($paymentMethod === 'cod')
                ? 'Pesanan COD (Bayar di Tempat) berhasil dibuat dan menunggu konfirmasi toko.'
                : 'Pesanan berhasil dibuat dan menunggu konfirmasi pembayaran.';

            // Buat order
            $order = Order::create([
                'order_number'         => Order::generateOrderNumber(),
                'user_id'              => auth()->id(),
                'customer_name'        => $validated['customer_name'],
                'customer_email'       => $validated['customer_email'],
                'customer_phone'       => $validated['customer_phone'],
                'customer_address'     => $validated['customer_address'],
                'customer_city'        => $validated['customer_city'],
                'customer_postal_code' => $validated['customer_postal_code'],
                'subtotal'             => $subtotal,
                'tax'                  => $tax,
                'shipping_cost'        => $shippingCost,
                'total_amount'         => $totalAmount,
                'status'               => 'pending',
                'payment_method'       => $paymentMethod,
                'tracking_status'      => 'menunggu konfirmasi',
                'status_history'       => [
                    [
                        'status' => 'menunggu konfirmasi',
                        'title'  => ($paymentMethod === 'cod') ? 'Pesanan COD Dibuat' : 'Menunggu Konfirmasi',
                        'time'   => now()->format('Y-m-d H:i:s'),
                        'note'   => $initialNote,
                        'actor'  => auth()->user()->name ?? 'Pelanggan',
                    ]
                ],
                'notes'                => $validated['notes'],
            ]);

            // Buat order items
            foreach ($cart as $cartItem) {
                OrderItem::create([
                    'order_id'      => $order->id,
                    'catalog_id'    => $cartItem['catalog_id'],
                    'product_name'  => $cartItem['product_name'],
                    'product_price' => $cartItem['product_price'],
                    'quantity'      => $cartItem['quantity'],
                    'subtotal'      => $cartItem['subtotal'],
                ]);
            }

            // =====================================================================
            // JIKA METODE PEMBAYARAN: COD (Cash On Delivery / Bayar di Tempat)
            // Tidak perlu Midtrans snap token, langsung commit & bersihkan keranjang
            // =====================================================================
            if ($paymentMethod === 'cod') {
                DB::commit();

                // Bersihkan keranjang belanja
                session()->forget(['cart', 'pending_order_id', 'pending_cart_hash']);

                Log::info('COD Order created successfully', [
                    'order_id'     => $order->id,
                    'order_number' => $order->order_number,
                    'total'        => $totalAmount,
                ]);

                return response()->json([
                    'success'      => true,
                    'is_cod'       => true,
                    'order_id'     => $order->id,
                    'order_number' => $order->order_number,
                    'redirect_url' => route('orders.show', $order->id),
                    'message'      => 'Pesanan COD (Bayar di Tempat) berhasil dibuat!',
                ]);
            }

            // =====================================================================
            // BUG #2 FIX – ITEM DETAILS HARUS MATCH GROSS_AMOUNT
            // Midtrans mensyaratkan: sum(item.price * item.qty) == gross_amount
            // Tambahkan tax dan shipping sebagai line item terpisah
            // =====================================================================
            $items = [];

            // Item produk dari cart
            foreach ($cart as $cartItem) {
                $items[] = [
                    'id'       => (string) $cartItem['catalog_id'],
                    'price'    => (int) $cartItem['product_price'],
                    'quantity' => (int) $cartItem['quantity'],
                    'name'     => substr($cartItem['product_name'], 0, 50), // Midtrans max 50 chars
                ];
            }

            // Tambahkan Tax sebagai line item
            if ($tax > 0) {
                $items[] = [
                    'id'       => 'TAX',
                    'price'    => (int) $tax,
                    'quantity' => 1,
                    'name'     => 'Pajak (10%)',
                ];
            }

            // Tambahkan Shipping sebagai line item
            $items[] = [
                'id'       => 'SHIPPING',
                'price'    => (int) $shippingCost,
                'quantity' => 1,
                'name'     => 'Ongkos Kirim',
            ];

            // Persiapkan data untuk Midtrans
            $midtransData = [
                'order_id'     => $order->order_number,
                'gross_amount' => (int) $totalAmount,
                'items'        => $items,
                'customer'     => [
                    'first_name'  => $validated['customer_name'],
                    'last_name'   => '',
                    'email'       => $validated['customer_email'],
                    'phone'       => $validated['customer_phone'],
                    'address'     => $validated['customer_address'],
                    'city'        => $validated['customer_city'],
                    'postal_code' => $validated['customer_postal_code'],
                ],
                'callbacks' => [
                    'finish'   => route('orders.finish', $order->id),
                    'unfinish' => route('orders.unfinish', $order->id),
                    'error'    => route('orders.error', $order->id),
                ],
            ];

            // Generate snap token
            $snapResponse = $this->midtransService->generateSnapToken($midtransData);

            if (!$snapResponse['success']) {
                throw new \Exception($snapResponse['error']);
            }

            // Simpan snap token
            $order->update(['snap_token' => $snapResponse['snap_token']]);

            DB::commit();

            // Simpan ke session untuk idempotency
            session()->put('pending_order_id', $order->id);
            session()->put('pending_cart_hash', $cartHash);

            return response()->json([
                'success'    => true,
                'snap_token' => $snapResponse['snap_token'],
                'order_id'   => $order->id,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Create Order Error', [
                'error'          => $e->getMessage(),
                'customer_email' => $validated['customer_email'],
            ]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Callback saat pembayaran selesai
     *
     * BUG #3 FIX: Aktif update status order dari Midtrans API saat halaman ini dibuka,
     * karena webhook tidak bisa reach localhost di development environment.
     */
    public function finish($orderId)
    {
        $order = Order::findOrFail($orderId);

        // Aktif cek & update status dari Midtrans jika order masih pending
        if ($order->status === 'pending') {
            $result = $this->midtransService->getTransactionStatus($order->order_number);

            if ($result['success']) {
                $statusData       = $result['data'];
                $transactionStatus = $statusData->transaction_status ?? null;
                $fraudStatus      = $statusData->fraud_status ?? null;

                // Map status Midtrans ke status aplikasi
                $newStatus = null;
                if ($transactionStatus === 'capture') {
                    $newStatus = ($fraudStatus === 'challenge') ? 'pending' : 'success';
                } elseif ($transactionStatus === 'settlement') {
                    $newStatus = 'success';
                } elseif ($transactionStatus === 'pending') {
                    $newStatus = 'pending';
                } elseif ($transactionStatus === 'deny') {
                    $newStatus = 'failed';
                } elseif (in_array($transactionStatus, ['cancel', 'expire'])) {
                    $newStatus = 'cancelled';
                }

                if ($newStatus && $newStatus !== 'pending') {
                    $order->updateStatus($newStatus);

                    // Update payment details
                    $order->update([
                        'transaction_id' => $statusData->transaction_id ?? null,
                        'payment_method' => $statusData->payment_type ?? 'midtrans',
                        'paid_at'        => ($newStatus === 'success') ? now() : null,
                    ]);

                    // Refresh model setelah update
                    $order->refresh();

                    // Bersihkan session cart & idempotency keys karena order sudah berhasil
                    session()->forget(['cart', 'pending_order_id', 'pending_cart_hash']);

                    Log::info('Order status updated on finish page', [
                        'order_id'     => $order->id,
                        'order_number' => $order->order_number,
                        'new_status'   => $newStatus,
                    ]);
                }
            }
        } else {
            // Order sudah berhasil sebelumnya, bersihkan session cart
            session()->forget(['cart', 'pending_order_id', 'pending_cart_hash']);
        }

        return view('orders.finish', compact('order'));
    }

    /**
     * Callback saat pembayaran belum selesai
     */
    public function unfinish($orderId)
    {
        $order = Order::findOrFail($orderId);

        return view('orders.unfinish', compact('order'));
    }

    /**
     * Callback saat pembayaran error
     */
    public function error($orderId)
    {
        $order = Order::findOrFail($orderId);

        return view('orders.error', compact('order'));
    }

    /**
     * Lihat detail lengkap pesanan beserta tracking perjalanan pesanan
     */
    public function show($orderId): View
    {
        $user = auth()->user();

        $order = Order::with('items.catalog.umkm')
            ->where(function ($q) use ($orderId) {
                $q->where('order_number', $orderId);
                if (is_numeric($orderId)) {
                    $q->orWhere('id', $orderId);
                }
            })
            ->firstOrFail();

        // Pastikan hanya pemilik pesanan, penjual terkait, atau admin yang dapat mengakses
        if ($user && !$user->isStrictAdmin()) {
            $isOwner = ($order->user_id === $user->id) || ($order->customer_email === $user->email);
            $isRelatedSeller = $user->isSeller() && $order->items->contains(function ($item) use ($user) {
                $umkm = $item->catalog?->umkm;
                return $umkm && ($umkm->manager_id === $user->id || $umkm->submitted_by === $user->id);
            });

            if (!$isOwner && !$isRelatedSeller) {
                abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
            }
        }

        return view('orders.show', compact('order'));
    }

    /**
     * Halaman Pesanan Saya (Menampilkan semua pesanan yang tersedia untuk akun ini)
     */
    public function myOrders(Request $request): View
    {
        $user = auth()->user();

        $makeBaseQuery = function () use ($user) {
            $q = Order::query();
            if (!$user->isStrictAdmin()) {
                $q->where(function ($sub) use ($user) {
                    $sub->where('user_id', $user->id)
                        ->orWhere('customer_email', $user->email);
                });
            }
            return $q;
        };

        $query = $makeBaseQuery()->with('items.catalog.umkm')->latest();

        // Filter berdasarkan status tracking
        if ($request->filled('status')) {
            $normalized = Order::normalizeTrackingStatus($request->status);
            if ($normalized === 'diproses') {
                $query->whereIn('tracking_status', ['pesanan diterima', 'pesanan di siapkan']);
            } else {
                $query->where('tracking_status', $normalized);
            }
        }

        // Pencarian (no order, resi, nama pembeli, atau nama produk)
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('tracking_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhereHas('items', function ($itemQ) use ($search) {
                      $itemQ->where('product_name', 'like', "%{$search}%");
                  });
            });
        }

        $orders = $query->paginate(10)->withQueryString();

        $stats = [
            'total'               => $makeBaseQuery()->count(),
            'menunggu_konfirmasi' => $makeBaseQuery()->where('tracking_status', 'menunggu konfirmasi')->count(),
            'diproses'            => $makeBaseQuery()->whereIn('tracking_status', ['pesanan diterima', 'pesanan di siapkan'])->count(),
            'diantar'             => $makeBaseQuery()->where('tracking_status', 'pesanan di antar')->count(),
            'selesai'             => $makeBaseQuery()->where('tracking_status', 'pesanan selesai')->count(),
        ];

        return view('orders.my_orders', compact('orders', 'stats'));
    }

    /**
     * Redirect legacy route /lacak-pesanan ke konsep baru Pesanan Saya / Detail Pesanan
     */
    public function trackOrder(Request $request, $orderNumber = null)
    {
        $orderNumber = trim((string) ($orderNumber ?: $request->input('order_number')));

        if ($orderNumber !== '') {
            $order = Order::where('order_number', $orderNumber)
                ->when(is_numeric($orderNumber), fn ($q) => $q->orWhere('id', $orderNumber))
                ->first();

            if ($order) {
                return redirect()->route('orders.show', $order->id);
            }

            return redirect()->route('pesanan-saya', ['search' => $orderNumber]);
        }

        return redirect()->route('pesanan-saya');
    }

    /**
     * Konfirmasi pesanan selesai oleh pembeli
     */
    public function confirmReceived(Request $request, Order $order)
    {
        $user = auth()->user();

        // Pastikan hanya pembeli pemilik order yang bisa konfirmasi
        if ($order->user_id !== $user->id && $order->customer_email !== $user->email && !$user->canAccessAdmin()) {
            abort(403, 'Anda tidak memiliki hak untuk mengonfirmasi pesanan ini.');
        }

        // Jika pesanan COD, tandai pembayaran lunas saat barang telah diterima
        if ($order->payment_method === 'cod' && $order->status === 'pending') {
            $order->status = 'success';
            $order->paid_at = now();
            $order->notes = ($order->notes ? $order->notes . "\n" : '') . "[COD] Pembayaran tunai telah diselesaikan saat serah terima barang.";
            $order->save();
        }

        $order->updateTrackingStatus(
            'pesanan selesai',
            'Pesanan telah dikonfirmasi diterima dengan baik oleh pembeli.',
            null,
            null,
            $user->name . ' (Pembeli)'
        );

        return back()->with('success', 'Terima kasih! Pesanan #' . $order->order_number . ' telah dikonfirmasi selesai.');
    }
}
