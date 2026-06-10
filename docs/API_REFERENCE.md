# 🔌 API ENDPOINTS REFERENCE

## 📚 Order & Payment Endpoints

### Shopping Cart Endpoints

#### 1. View Cart
```
GET /order/cart
```
**Deskripsi**: Tampilkan halaman keranjang belanja  
**Response**: HTML page dengan cart items  
**Contoh URL**: `http://localhost:8000/order/cart`

---

#### 2. Add to Cart
```
POST /order/add-to-cart/{catalog_id}
```
**Parameter**:
- `quantity` (integer, required) - Jumlah produk

**Response**:
```
Redirect ke /order/cart dengan message
```

**Contoh**:
```bash
curl -X POST http://localhost:8000/order/add-to-cart/1 \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -d "quantity=2&_token=csrf_token"
```

**Form HTML**:
```blade
<form action="{{ route('orders.add-to-cart', $catalog) }}" method="POST">
    @csrf
    <input type="hidden" name="quantity" value="1">
    <button type="submit">Beli Sekarang</button>
</form>
```

---

#### 3. Update Cart
```
POST /order/update-cart
```
**Parameter**:
- `cart_key` (string, required) - Key item di cart (format: `catalog_{id}`)
- `quantity` (integer, required) - Quantity baru

**Response**:
```
Redirect ke /order/cart dengan message
```

**Contoh**:
```bash
curl -X POST http://localhost:8000/order/update-cart \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -d "cart_key=catalog_1&quantity=3&_token=csrf_token"
```

---

#### 4. Remove from Cart
```
DELETE /order/remove-from-cart/{cart_key}
```
**Parameter**:
- `cart_key` (string, path) - Format: `catalog_{id}`

**Response**:
```
Redirect ke /order/cart dengan message
```

**Contoh**:
```bash
curl -X DELETE http://localhost:8000/order/remove-from-cart/catalog_1 \
  -H "X-CSRF-TOKEN: csrf_token"
```

---

### Checkout Endpoints

#### 5. View Checkout Page
```
GET /order/checkout
```
**Deskripsi**: Tampilkan form checkout dengan cart items  
**Response**: HTML page dengan form  
**Requirement**: Cart tidak boleh kosong

---

#### 6. Create Order (AJAX)
```
POST /order/create
Content-Type: application/json
```

**Request Body**:
```json
{
  "customer_name": "Nama Pelanggan",
  "customer_email": "email@example.com",
  "customer_phone": "08123456789",
  "customer_address": "Jl. Raya No. 123",
  "customer_city": "Jakarta",
  "customer_postal_code": "12345",
  "notes": "Catatan optional"
}
```

**Response (Success)**:
```json
{
  "success": true,
  "snap_token": "4e1deb73-e889-4e8b-8c34-e12345678900",
  "order_id": 42
}
```

**Response (Error)**:
```json
{
  "success": false,
  "message": "Keranjang kosong"
}
```

**Contoh cURL**:
```bash
curl -X POST http://localhost:8000/order/create \
  -H "Content-Type: application/json" \
  -H "X-CSRF-TOKEN: csrf_token" \
  -d '{
    "customer_name": "John Doe",
    "customer_email": "john@example.com",
    "customer_phone": "08123456789",
    "customer_address": "Jl. Raya No. 123",
    "customer_city": "Jakarta",
    "customer_postal_code": "12345"
  }'
```

**JavaScript (Frontend)**:
```javascript
const response = await fetch('/order/create', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
  },
  body: JSON.stringify({
    customer_name: 'John Doe',
    customer_email: 'john@example.com',
    customer_phone: '08123456789',
    customer_address: 'Jl. Raya No. 123',
    customer_city: 'Jakarta',
    customer_postal_code: '12345'
  })
});

const data = await response.json();
if (data.success) {
  snap.pay(data.snap_token, {
    onSuccess: () => window.location.href = `/order/finish/${data.order_id}`,
    onError: () => window.location.href = `/order/error/${data.order_id}`
  });
}
```

---

### Payment Status Endpoints

#### 7. Payment Success Callback
```
GET /order/finish/{order_id}
```
**Deskripsi**: Halaman sukses pembayaran  
**Parameter**: order_id (integer, path)  
**Response**: HTML success page dengan order details

---

#### 8. Payment Pending Callback
```
GET /order/unfinish/{order_id}
```
**Deskripsi**: Halaman pending/menunggu konfirmasi  
**Parameter**: order_id (integer, path)  
**Response**: HTML pending page

---

#### 9. Payment Error Callback
```
GET /order/error/{order_id}
```
**Deskripsi**: Halaman error pembayaran  
**Parameter**: order_id (integer, path)  
**Response**: HTML error page dengan troubleshooting tips

---

#### 10. View Order Detail
```
GET /order/{order_id}
```
**Deskripsi**: Lihat detail pesanan lengkap  
**Parameter**: order_id (integer, path)  
**Response**: HTML page dengan order info + items

---

## 🔒 API Endpoints (Backend)

### Webhook Endpoints

#### 11. Midtrans Webhook (Notification)
```
POST /api/payment/midtrans-notification
Content-Type: application/json
```

**Description**: Menerima notifikasi dari Midtrans ketika pembayaran berubah status

**Request Body** (dari Midtrans):
```json
{
  "transaction_time": "2024-01-01 12:00:00",
  "transaction_status": "settlement",
  "transaction_id": "123456789",
  "status_message": "Success",
  "status_code": "200",
  "signature_key": "sig_key_hash",
  "order_id": "ORD-20240101-XXXXX",
  "fraud_status": "accept",
  "payment_type": "credit_card",
  "gross_amount": "200000.00"
}
```

**Response (Success)**:
```json
{
  "success": true,
  "message": "Notification processed"
}
```

**Response (Error)**:
```json
{
  "success": false,
  "message": "Invalid signature"
}
```

**Note**: Endpoint ini **public** (tidak perlu auth), tapi **signature diverifikasi**

---

#### 12. Check Payment Status
```
POST /api/payment/check-status/{order_id}
```

**Description**: Check status pembayaran di Midtrans

**Parameter**:
- order_id (integer, path)

**Response**:
```json
{
  "success": true,
  "order_status": "success",
  "midtrans_status": {
    "transaction_status": "settlement",
    "status_code": "200",
    "transaction_id": "123456789",
    ...
  }
}
```

**Contoh**:
```bash
curl -X POST http://localhost:8000/api/payment/check-status/42 \
  -H "Content-Type: application/json" \
  -H "X-CSRF-TOKEN: csrf_token"
```

---

#### 13. Get Midtrans Client Key
```
GET /api/payment/client-key
```

**Description**: Ambil Client Key untuk frontend  

**Response**:
```json
{
  "client_key": "VT-client-....",
  "environment": "sandbox"
}
```

**Use Case**: Frontend bisa ambil ini untuk load Snap JS

---

### Protected Endpoints (Requires Authentication)

#### 14. Refund Payment
```
POST /api/payment/refund/{order_id}
Content-Type: application/json
Authorization: Bearer {token}
```

**Description**: Refund pembayaran (admin/authorized user only)

**Parameter**:
- order_id (integer, path)

**Request Body**:
```json
{
  "refund_amount": 100000,
  "reason": "Customer request"
}
```

**Response**:
```json
{
  "success": true,
  "message": "Refund berhasil diproses",
  "data": {
    "refund_key": "...",
    "status_code": "200"
  }
}
```

**Contoh cURL**:
```bash
curl -X POST http://localhost:8000/api/payment/refund/42 \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer your_token_here" \
  -d '{
    "refund_amount": 100000,
    "reason": "Customer request"
  }'
```

---

## 📊 Database Queries

### Get Orders with Items
```php
$orders = Order::with('items', 'items.catalog')->get();

foreach ($orders as $order) {
    echo $order->order_number;
    foreach ($order->items as $item) {
        echo $item->product_name;
        echo $item->quantity;
    }
}
```

### Get Pending Payments
```php
$pendingOrders = Order::where('status', 'pending')
    ->where('created_at', '>=', now()->subDays(1))
    ->get();
```

### Get Successful Payments
```php
$successfulOrders = Order::where('status', 'success')
    ->whereNotNull('paid_at')
    ->get();
```

---

## 🧪 Postman Collection

### Setup Postman

1. Create new Collection: "BUMNag Payment API"

2. Add Variable:
   - `base_url` = `http://localhost:8000`
   - `csrf_token` = (dari request pertama)
   - `order_id` = 1

3. Create Requests:

**Request 1: Get CSRF Token**
```
GET {{base_url}}/order/cart
```

**Request 2: Add to Cart**
```
POST {{base_url}}/order/add-to-cart/1
Body (form-data):
  quantity: 1
  _token: {{csrf_token}}
```

**Request 3: Checkout**
```
GET {{base_url}}/order/checkout
```

**Request 4: Create Order**
```
POST {{base_url}}/order/create
Headers:
  Content-Type: application/json
  X-CSRF-TOKEN: {{csrf_token}}

Body (JSON):
{
  "customer_name": "Test User",
  "customer_email": "test@example.com",
  "customer_phone": "08123456789",
  "customer_address": "Jl. Test No. 123",
  "customer_city": "Jakarta",
  "customer_postal_code": "12345"
}
```

**Request 5: Check Status**
```
POST {{base_url}}/api/payment/check-status/{{order_id}}
Headers:
  X-CSRF-TOKEN: {{csrf_token}}
```

---

## 🔐 CSRF Protection

Semua POST request memerlukan CSRF token:

**Dari Meta Tag**:
```html
<meta name="csrf-token" content="{{ csrf_token() }}">
```

**Contoh di JavaScript**:
```javascript
const token = document.querySelector('meta[name="csrf-token"]').content;

fetch('/order/create', {
  method: 'POST',
  headers: {
    'X-CSRF-TOKEN': token,
    'Content-Type': 'application/json'
  },
  body: JSON.stringify(data)
});
```

**Contoh di Form HTML**:
```blade
<form method="POST" action="/order/add-to-cart/1">
    @csrf
    <input type="hidden" name="quantity" value="1">
    <button type="submit">Add to Cart</button>
</form>
```

---

## 🚨 Error Responses

### 400 Bad Request
```json
{
  "success": false,
  "message": "Keranjang kosong"
}
```

### 404 Not Found
```json
{
  "success": false,
  "message": "Order not found"
}
```

### 422 Validation Error
```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "customer_email": ["Invalid email format"]
  }
}
```

### 500 Server Error
```json
{
  "success": false,
  "message": "Internal server error"
}
```

---

## 📝 Notes

- Semua routes `/order/*` adalah **public** (tidak perlu login)
- Routes `/api/payment/*` ada yang public (webhook) dan ada yang protected (refund)
- Cart disimpan di **session** (tidak di database)
- Order baru punya status **pending** sampai webhook diterima
- **Webhook verification** adalah MANDATORY untuk security

---

**Last Updated**: 2024  
**API Version**: 1.0
