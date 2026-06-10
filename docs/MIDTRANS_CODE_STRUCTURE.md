# 📁 STRUKTUR CODE MIDTRANS INTEGRATION

## 📂 File yang Telah Dibuat

### Configuration
```
config/midtrans.php
├─ Server Key config
├─ Client Key config
├─ Environment (sandbox/production)
├─ Merchant ID
├─ Payment methods configuration
└─ URL redirects
```

### Services
```
app/Services/MidtransService.php
├─ generateSnapToken()        → Generate token untuk payment popup
├─ getTransactionStatus()     → Cek status transaksi
├─ verifyNotification()       → Verify webhook dari Midtrans
├─ mapPaymentStatus()         → Map status ke aplikasi
├─ refundTransaction()        → Refund pembayaran
└─ cancelTransaction()        → Cancel transaksi
```

### Models
```
app/Models/Order.php
├─ order_number              → Unique order identifier
├─ customer_*                → Customer information
├─ subtotal, tax, etc        → Price calculations
├─ status                    → Payment status
├─ transaction_id            → Midtrans transaction ID
├─ snap_token                → Payment popup token
├─ payment_details           → JSON payment response
├─ Relationships: items(), user()
└─ Helper methods: canBePaid(), isPaid(), updateStatus()

app/Models/OrderItem.php
├─ order_id                  → FK ke Order
├─ catalog_id                → FK ke Catalog/Product
├─ product_name, price       → Product info
├─ quantity, subtotal        → Order item calculations
└─ Relationships: order(), catalog()
```

### Controllers
```
app/Http/Controllers/OrderController.php
├─ cart()                    → Show shopping cart
├─ addToCart()               → Add product to cart
├─ updateCart()              → Update quantity
├─ removeFromCart()          → Remove from cart
├─ checkout()                → Show checkout form
├─ createOrder()             → Create order & get snap token
├─ finish()                  → Success payment callback
├─ unfinish()                → Pending payment callback
├─ error()                   → Failed payment callback
└─ show()                    → Show order detail

app/Http/Controllers/Api/PaymentController.php
├─ midtransNotification()    → Webhook handler
├─ checkStatus()             → Check payment status
├─ refund()                  → Refund payment
└─ getClientKey()            → Get Midtrans client key
```

### Routes
```
routes/orders.php (BARU)
├─ /order/cart                              → GET Cart page
├─ /order/add-to-cart/{catalog}             → POST Add to cart
├─ /order/update-cart                       → POST Update cart
├─ /order/remove-from-cart/{cartKey}        → DELETE Remove from cart
├─ /order/checkout                          → GET Checkout page
├─ /order/create                            → POST Create order
├─ /order/finish/{orderId}                  → GET Success page
├─ /order/unfinish/{orderId}                → GET Pending page
├─ /order/error/{orderId}                   → GET Error page
├─ /order/{orderId}                         → GET Order detail
├─ /api/payment/midtrans-notification       → POST Webhook
├─ /api/payment/check-status/{orderId}      → POST Check status
├─ /api/payment/client-key                  → GET Client key
└─ /api/payment/refund/{orderId}            → POST Refund (auth required)
```

### Views
```
resources/views/orders/
├─ cart.blade.php           → Shopping cart display
├─ checkout.blade.php       → Checkout form + Midtrans Snap JS
├─ show.blade.php           → Order detail page
├─ finish.blade.php         → Success payment page
├─ unfinish.blade.php       → Pending payment page
└─ error.blade.php          → Failed payment page
```

### Migrations
```
database/migrations/
├─ *_create_orders_table.php
│  └─ Create orders table with all required fields
└─ *_create_order_items_table.php
   └─ Create order_items table with FK relationships
```

### Documentation
```
docs/
├─ MIDTRANS_SETUP.md         → Complete setup guide
└─ .env.midtrans.example     → Example environment variables
```

---

## 🔄 Data Flow

```
┌─────────────────────────────────────────────────────────────┐
│ 1. CUSTOMER ADDS PRODUCT TO CART                             │
│    - addToCart() → Save to session['cart']                   │
└─────────────────────────────────────────────────────────────┘
                              ↓
┌─────────────────────────────────────────────────────────────┐
│ 2. CUSTOMER VIEWS CART                                       │
│    - cart() → Display session['cart']                        │
│    - Calculate: subtotal, tax, shipping                      │
└─────────────────────────────────────────────────────────────┘
                              ↓
┌─────────────────────────────────────────────────────────────┐
│ 3. CUSTOMER PROCEEDS TO CHECKOUT                             │
│    - checkout() → Show checkout form with totals             │
└─────────────────────────────────────────────────────────────┘
                              ↓
┌─────────────────────────────────────────────────────────────┐
│ 4. CUSTOMER SUBMITS CHECKOUT FORM (AJAX)                     │
│    - createOrder()                                           │
│      - Validate form data                                    │
│      - Create Order model with 'pending' status              │
│      - Create OrderItems for each cart item                  │
│      - Call MidtransService::generateSnapToken()             │
│      - Return snap_token to frontend                         │
└─────────────────────────────────────────────────────────────┘
                              ↓
┌─────────────────────────────────────────────────────────────┐
│ 5. FRONTEND TRIGGERS SNAP PAYMENT POPUP                      │
│    - snap.pay(token) via Midtrans JS SDK                     │
│    - Customer chooses payment method                         │
└─────────────────────────────────────────────────────────────┘
                              ↓
┌─────────────────────────────────────────────────────────────┐
│ 6. MIDTRANS PROCESSES PAYMENT                                │
│    - Sends to payment gateway                                │
│    - Receives response                                       │
└─────────────────────────────────────────────────────────────┘
                              ↓
┌─────────────────────────────────────────────────────────────┐
│ 7. MIDTRANS SENDS WEBHOOK NOTIFICATION                       │
│    - POST /api/payment/midtrans-notification                 │
│    - PaymentController::midtransNotification()               │
│      - Verify signature                                      │
│      - Update Order status                                   │
│      - Reduce product stock                                  │
│      - Send email/SMS notification                           │
└─────────────────────────────────────────────────────────────┘
                              ↓
┌─────────────────────────────────────────────────────────────┐
│ 8. CUSTOMER REDIRECTED (JS callback)                         │
│    - onSuccess: /order/finish/{orderId}                      │
│    - onPending: /order/unfinish/{orderId}                    │
│    - onError: /order/error/{orderId}                         │
│    - Show status page                                        │
└─────────────────────────────────────────────────────────────┘
```

---

## 🔌 API Endpoints

### Public Endpoints
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/order/cart` | View shopping cart |
| POST | `/order/add-to-cart/{catalog}` | Add product to cart |
| POST | `/order/update-cart` | Update cart quantities |
| DELETE | `/order/remove-from-cart/{key}` | Remove from cart |
| GET | `/order/checkout` | View checkout page |
| POST | `/order/create` | Create order & get snap token |
| GET | `/order/finish/{id}` | Success page |
| GET | `/order/unfinish/{id}` | Pending page |
| GET | `/order/error/{id}` | Error page |
| GET | `/order/{id}` | View order detail |

### API Endpoints (Webhook & Status)
| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/payment/midtrans-notification` | Midtrans webhook |
| POST | `/api/payment/check-status/{id}` | Check payment status |
| GET | `/api/payment/client-key` | Get client key |
| POST | `/api/payment/refund/{id}` | Refund payment (auth) |

---

## 🎯 Session Cart Structure

```php
session('cart') = [
    'catalog_1' => [
        'catalog_id' => 1,
        'product_name' => 'Produk A',
        'product_price' => 50000,
        'unit' => 'pcs',
        'featured_image' => 'path/to/image.jpg',
        'quantity' => 2,
        'subtotal' => 100000
    ],
    'catalog_2' => [
        'catalog_id' => 2,
        'product_name' => 'Produk B',
        'product_price' => 75000,
        'unit' => 'kg',
        'featured_image' => 'path/to/image.jpg',
        'quantity' => 1,
        'subtotal' => 75000
    ]
    // ... more items
]
```

---

## 💾 Database Relationships

```
Orders (1) ─── (Many) OrderItems
   │
   ├─ has_many: order_items
   ├─ belongs_to: users (optional)
   └─ has_many: items (through order_items)

OrderItems (Many) ─── (1) Orders
   │
   ├─ belongs_to: order
   └─ belongs_to: catalog

OrderItems (Many) ─── (1) Catalogs
   │
   └─ belongs_to: catalog
```

---

## 🎨 Frontend Integration Points

### 1. Add "Beli Sekarang" Button
**File**: `resources/views/catalogs/show.blade.php`

```blade
<form action="{{ route('orders.add-to-cart', $catalog) }}" method="POST">
    @csrf
    <input type="hidden" name="quantity" value="1">
    <button type="submit">🛒 Beli Sekarang</button>
</form>
```

### 2. Cart Icon in Navigation
**File**: `resources/views/layouts/app.blade.php` (navbar)

```blade
<a href="{{ route('orders.cart') }}" class="...">
    🛒 Keranjang ({{ count(session('cart', [])) }})
</a>
```

### 3. Checkout Button
**File**: `resources/views/orders/cart.blade.php`

```blade
<a href="{{ route('orders.checkout') }}">
    Lanjut ke Checkout →
</a>
```

---

## 🔐 Security Considerations

### Backend
- ✅ Verify Midtrans webhook signature
- ✅ Use Server Key securely (.env)
- ✅ Validate all inputs on backend
- ✅ Log all transactions
- ✅ Use CSRF tokens
- ✅ Authenticate refund requests

### Frontend
- ✅ Use Client Key (safe to expose)
- ✅ Load Midtrans Snap JS from CDN
- ✅ Don't store sensitive data in session storage
- ✅ Validate form before submission

---

## 🔄 Order Status Flow

```
pending
  ├─→ success (pembayaran berhasil)
  ├─→ failed (pembayaran gagal)
  ├─→ cancelled (pembayaran dibatalkan customer)
  └─→ pending (menunggu konfirmasi bank)
       ├─→ success (setelah bank mengkonfirmasi)
       └─→ cancelled (expired)

success
  └─→ refunded (jika di-refund)
```

---

## 📊 Testing Checklist

- [ ] Add product to cart
- [ ] Update cart quantity
- [ ] Remove from cart
- [ ] Proceed to checkout
- [ ] Submit checkout form
- [ ] Snap popup appears
- [ ] Select payment method (card, e-wallet, bank transfer)
- [ ] Complete payment
- [ ] Redirected to success/pending/error page
- [ ] Order created in database
- [ ] Order status updated via webhook
- [ ] Email notification sent
- [ ] Stock reduced

---

**Last Updated**: 2024
**Version**: 1.0
