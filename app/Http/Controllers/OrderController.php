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
     * Buat order dan dapatkan snap token (atau konfirmasi COD)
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
        // ALUR CASH ON DELIVERY (COD)
        // =====================================================================
        if ($paymentMethod === 'cod') {
            try {
                DB::beginTransaction();

                $subtotal     = collect($cart)->sum('subtotal');
                $tax          = round($subtotal * 0.1);
                $shippingCost = 25000;
                $totalAmount  = $subtotal + $tax + $shippingCost;

                // Buat order COD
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
                    'payment_method'       => 'cod',
                    'notes'                => $validated['notes'] ?? null,
                ]);

                // Buat order items & kurangi stok katalog untuk COD
                foreach ($cart as $cartItem) {
                    OrderItem::create([
                        'order_id'      => $order->id,
                        'catalog_id'    => $cartItem['catalog_id'],
                        'product_name'  => $cartItem['product_name'],
                        'product_price' => $cartItem['product_price'],
                        'quantity'      => $cartItem['quantity'],
                        'subtotal'      => $cartItem['subtotal'],
                    ]);

                    $catalog = Catalog::find($cartItem['catalog_id']);
                    if ($catalog && $catalog->stock > 0) {
                        $catalog->decrement('stock', $cartItem['quantity']);
                    }
                }

                DB::commit();

                // Bersihkan session cart & idempotency keys
                session()->forget(['cart', 'pending_order_id', 'pending_cart_hash']);

                Log::info('COD Order Created Successfully', [
                    'order_id'     => $order->id,
                    'order_number' => $order->order_number,
                    'customer'     => $order->customer_email,
                    'total'        => $order->total_amount,
                ]);

                return response()->json([
                    'success'        => true,
                    'payment_method' => 'cod',
                    'order_id'       => $order->id,
                    'redirect_url'   => route('orders.finish', $order->id),
                    'message'        => 'Pesanan COD berhasil dibuat!',
                ]);

            } catch (\Exception $e) {
                DB::rollBack();

                Log::error('Create COD Order Error', [
                    'error'          => $e->getMessage(),
                    'customer_email' => $validated['customer_email'],
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Gagal membuat pesanan COD: ' . $e->getMessage(),
                ], 500);
            }
        }

        // =====================================================================
        // ALUR MIDTRANS (ONLINE PAYMENT)
        // =====================================================================
        // BUG #4 FIX – IDEMPOTENCY GUARD
        // Cek apakah sudah ada order pending dengan snap_token untuk cart ini
        // =====================================================================
        $cartHash = md5(serialize($cart) . $validated['customer_email']);

        // Cek session apakah ada pending order yang sesuai cart & customer ini
        $pendingOrderId = session()->get('pending_order_id');
        $pendingCartHash = session()->get('pending_cart_hash');

        if ($pendingOrderId && $pendingCartHash === $cartHash) {
            $existingOrder = Order::where('id', $pendingOrderId)
                ->where('status', 'pending')
                ->whereNotNull('snap_token')
                ->first();

            if ($existingOrder) {
                Log::info('Idempotency: Returning existing pending order', [
                    'order_id'     => $existingOrder->id,
                    'order_number' => $existingOrder->order_number,
                ]);

                return response()->json([
                    'success'        => true,
                    'payment_method' => 'midtrans',
                    'snap_token'     => $existingOrder->snap_token,
                    'order_id'       => $existingOrder->id,
                ]);
            }
        }

        try {
            DB::beginTransaction();

            // Calculate totals – konsisten dengan checkout() method
            $subtotal    = collect($cart)->sum('subtotal');
            $tax         = round($subtotal * 0.1);
            $shippingCost = 25000;
            $totalAmount = $subtotal + $tax + $shippingCost;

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
                'payment_method'       => 'midtrans',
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
                'success'        => true,
                'payment_method' => 'midtrans',
                'snap_token'     => $snapResponse['snap_token'],
                'order_id'       => $order->id,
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

        // Jika pesanan menggunakan metode COD, langsung tampilkan halaman finish
        if ($order->isCod()) {
            session()->forget(['cart', 'pending_order_id', 'pending_cart_hash']);
            return view('orders.finish', compact('order'));
        }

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

        if ($order->isCod()) {
            return redirect()->route('orders.show', $order->id);
        }

        return view('orders.unfinish', compact('order'));
    }

    /**
     * Callback saat pembayaran error
     */
    public function error($orderId)
    {
        $order = Order::findOrFail($orderId);

        if ($order->isCod()) {
            return redirect()->route('orders.show', $order->id);
        }

        return view('orders.error', compact('order'));
    }

    /**
     * Lihat detail order
     */
    public function show($orderId): View
    {
        $order = Order::with(['items.catalog', 'trackings'])->findOrFail($orderId);

        return view('orders.show', compact('order'));
    }

    /**
     * Form pelacakan pesanan publik (seperti Shopee Tracking)
     * Otomatis memuat pesanan milik akun user jika sedang login tanpa perlu input manual.
     */
    public function trackForm(Request $request): View
    {
        $order = null;
        $search = trim($request->query('q', ''));
        $myOrders = collect();

        if (auth()->check()) {
            $myOrders = Order::with(['items.catalog', 'trackings'])
                ->where('user_id', auth()->id())
                ->latest()
                ->get();
        }

        if (!empty($search)) {
            $order = Order::with(['items.catalog', 'trackings'])
                ->where(function ($q) use ($search) {
                    $q->where('order_number', $search)
                      ->orWhere('tracking_number', $search);
                })
                ->first();
        } elseif (auth()->check() && $myOrders->isNotEmpty()) {
            // Otomatis tampilkan pesanan aktif yang sedang dikirim atau dikemas,
            // atau pesanan paling baru milik akun user ini
            $order = $myOrders->first(function ($o) {
                return in_array($o->tracking_status, ['shipped', 'in_transit', 'processing']);
            }) ?? $myOrders->first();

            if ($order) {
                $search = $order->order_number;
            }
        }

        return view('orders.track', compact('order', 'search', 'myOrders'));
    }

    /**
     * Submit pencarian pelacakan pesanan
     */
    public function trackSearch(Request $request)
    {
        $request->validate([
            'search' => 'required|string|max:100',
        ], [
            'search.required' => 'Masukkan nomor pesanan atau nomor resi Anda.',
        ]);

        $search = trim($request->input('search'));

        $order = Order::where('order_number', $search)
            ->orWhere('tracking_number', $search)
            ->first();

        if (!$order) {
            return redirect()
                ->route('orders.track', ['q' => $search])
                ->with('error', "Pesanan atau nomor resi \"{$search}\" tidak ditemukan. Pastikan nomor yang dimasukkan sudah benar.");
        }

        return redirect()->route('orders.track.detail', $order->order_number);
    }

    /**
     * Detail pelacakan pesanan berdasarkan order_number
     */
    public function trackDetail($orderNumber): View
    {
        $order = Order::with(['items.catalog', 'trackings'])
            ->where('order_number', $orderNumber)
            ->orWhere('tracking_number', $orderNumber)
            ->firstOrFail();

        $search = $order->order_number;
        $myOrders = collect();

        if (auth()->check()) {
            $myOrders = Order::with(['items.catalog', 'trackings'])
                ->where('user_id', auth()->id())
                ->latest()
                ->get();
        }

        return view('orders.track', compact('order', 'search', 'myOrders'));
    }

    /**
     * Halaman Riwayat Pesanan Saya dengan tab ala Shopee
     */
    public function myOrders(Request $request): View
    {
        $user = auth()->user();
        $tab = $request->query('tab', 'all');

        $query = Order::with(['items.catalog', 'trackings'])
            ->where('user_id', $user->id)
            ->latest();

        // Filter berdasarkan tab ala Shopee
        switch ($tab) {
            case 'unpaid':
                // Belum Bayar
                $query->where('status', 'pending')
                    ->where('payment_method', '!=', 'cod');
                break;

            case 'processing':
                // Sedang Dikemas
                $query->where(function ($q) {
                    $q->where(function ($sub) {
                        $sub->whereIn('status', ['paid', 'success'])
                            ->whereIn('tracking_status', ['pending', 'processing']);
                    })->orWhere(function ($sub) {
                        $sub->where('payment_method', 'cod')
                            ->whereIn('tracking_status', ['pending', 'processing']);
                    });
                });
                break;

            case 'shipped':
                // Sedang Dikirim
                $query->whereIn('tracking_status', ['shipped', 'in_transit']);
                break;

            case 'delivered':
                // Selesai
                $query->where('tracking_status', 'delivered');
                break;

            case 'cancelled':
                // Dibatalkan
                $query->where(function ($q) {
                    $q->whereIn('status', ['cancelled', 'failed'])
                        ->orWhere('tracking_status', 'cancelled');
                });
                break;

            case 'all':
            default:
                // Semua
                break;
        }

        $orders = $query->paginate(10)->withQueryString();

        // Hitung badge counter untuk masing-masing tab
        $counts = [
            'all'        => Order::where('user_id', $user->id)->count(),
            'unpaid'     => Order::where('user_id', $user->id)->where('status', 'pending')->where('payment_method', '!=', 'cod')->count(),
            'processing' => Order::where('user_id', $user->id)->where(function ($q) {
                $q->where(function ($sub) {
                    $sub->whereIn('status', ['paid', 'success'])
                        ->whereIn('tracking_status', ['pending', 'processing']);
                })->orWhere(function ($sub) {
                    $sub->where('payment_method', 'cod')
                        ->whereIn('tracking_status', ['pending', 'processing']);
                });
            })->count(),
            'shipped'    => Order::where('user_id', $user->id)->whereIn('tracking_status', ['shipped', 'in_transit'])->count(),
            'delivered'  => Order::where('user_id', $user->id)->where('tracking_status', 'delivered')->count(),
            'cancelled'  => Order::where('user_id', $user->id)->where(function ($q) {
                $q->whereIn('status', ['cancelled', 'failed'])
                    ->orWhere('tracking_status', 'cancelled');
            })->count(),
        ];

        return view('orders.my-orders', compact('orders', 'tab', 'counts'));
    }

    /**
     * Konfirmasi pesanan telah diterima oleh pembeli
     */
    public function confirmReceived($orderId)
    {
        $order = Order::findOrFail($orderId);

        // Pastikan hanya pemilik order atau admin yang bisa konfirmasi
        if (auth()->id() !== $order->user_id && !auth()->user()->canAccessAdmin()) {
            abort(403, 'Anda tidak memiliki hak untuk mengonfirmasi pesanan ini.');
        }

        // Update tracking status ke delivered
        $order->tracking_status = 'delivered';
        if (!$order->delivered_at) {
            $order->delivered_at = now();
        }

        // Jika metode COD dan status masih pending, ubah jadi paid
        if ($order->isCod() && $order->status === 'pending') {
            $order->status = 'paid';
            $order->paid_at = now();
        }

        $order->save();

        // Tambah event log
        $order->addTrackingEvent(
            status: 'delivered',
            title: 'Pesanan Diterima oleh Pembeli',
            description: 'Pembeli telah mengonfirmasi bahwa seluruh produk dalam pesanan telah diterima dengan baik.',
            location: $order->customer_city
        );

        return redirect()->back()->with('success', 'Terima kasih! Pesanan telah Anda konfirmasi diterima.');
    }
}
