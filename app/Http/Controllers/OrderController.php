<?php

namespace App\Http\Controllers;

use App\Models\Catalog;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
     */
    public function addToCart(Request $request, Catalog $catalog)
    {
        $quantity = $request->input('quantity', 1);
        $cart = session()->get('cart', []);

        $cartKey = "catalog_{$catalog->id}";

        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] += $quantity;
        } else {
            $cart[$cartKey] = [
                'catalog_id' => $catalog->id,
                'product_name' => $catalog->name,
                'product_price' => $catalog->price,
                'unit' => $catalog->unit,
                'featured_image' => $catalog->featured_image,
                'quantity' => $quantity,
                'subtotal' => $catalog->price * $quantity,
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
        $cartKey = $request->input('cart_key');
        $quantity = max(1, (int) $request->input('quantity'));

        $cart = session()->get('cart', []);

        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] = $quantity;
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

        $subtotal = collect($cart)->sum('subtotal');
        $tax = $subtotal * 0.1; // 10% tax
        $shippingCost = 25000; // Fixed shipping cost
        $total = $subtotal + $tax + $shippingCost;

        return view('orders.checkout', compact('cart', 'subtotal', 'tax', 'shippingCost', 'total'));
    }

    /**
     * Buat order dan dapatkan snap token
     */
    public function createOrder(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email',
            'customer_phone' => 'required|string|max:20',
            'customer_address' => 'required|string|max:500',
            'customer_city' => 'required|string|max:100',
            'customer_postal_code' => 'required|string|max:10',
            'notes' => 'nullable|string|max:500',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return response()->json([
                'success' => false,
                'message' => 'Keranjang kosong',
            ], 400);
        }

        try {
            DB::beginTransaction();

            // Calculate totals
            $subtotal = collect($cart)->sum('subtotal');
            $tax = $subtotal * 0.1;
            $shippingCost = 25000;
            $totalAmount = $subtotal + $tax + $shippingCost;

            // Buat order
            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'user_id' => auth()->id(),
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'customer_phone' => $validated['customer_phone'],
                'customer_address' => $validated['customer_address'],
                'customer_city' => $validated['customer_city'],
                'customer_postal_code' => $validated['customer_postal_code'],
                'subtotal' => $subtotal,
                'tax' => $tax,
                'shipping_cost' => $shippingCost,
                'total_amount' => $totalAmount,
                'status' => 'pending',
                'notes' => $validated['notes'],
            ]);

            // Buat order items
            $items = [];
            foreach ($cart as $cartItem) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'catalog_id' => $cartItem['catalog_id'],
                    'product_name' => $cartItem['product_name'],
                    'product_price' => $cartItem['product_price'],
                    'quantity' => $cartItem['quantity'],
                    'subtotal' => $cartItem['subtotal'],
                ]);

                $items[] = [
                    'id' => $cartItem['catalog_id'],
                    'price' => (int) $cartItem['product_price'],
                    'quantity' => $cartItem['quantity'],
                    'name' => $cartItem['product_name'],
                ];
            }

            // Persiapkan data untuk Midtrans
            $midtransData = [
                'order_id' => $order->order_number,
                'gross_amount' => (int) $totalAmount,
                'items' => $items,
                'customer' => [
                    'first_name' => $validated['customer_name'],
                    'last_name' => '',
                    'email' => $validated['customer_email'],
                    'phone' => $validated['customer_phone'],
                    'address' => $validated['customer_address'],
                    'city' => $validated['customer_city'],
                    'postal_code' => $validated['customer_postal_code'],
                ],
                'callbacks' => [
                    'finish' => route('orders.finish', $order->id),
                    'unfinish' => route('orders.unfinish', $order->id),
                    'error' => route('orders.error', $order->id),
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

            return response()->json([
                'success' => true,
                'snap_token' => $snapResponse['snap_token'],
                'order_id' => $order->id,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Callback saat pembayaran selesai
     */
    public function finish($orderId)
    {
        $order = Order::findOrFail($orderId);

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
     * Lihat detail order
     */
    public function show($orderId): View
    {
        $order = Order::with('items.catalog')->findOrFail($orderId);

        return view('orders.show', compact('order'));
    }
}
