# 🔗 Payment Gateway - Admin Dashboard Integration Guide

Panduan lengkap tentang integrasi payment gateway Midtrans dengan dashboard admin BUMNag untuk sync status order secara real-time.

---

## 📋 Daftar Isi

1. [Arsitektur Sistem](#arsitektur-sistem)
2. [Cara Kerja Integrasi](#cara-kerja-integrasi)
3. [File-File yang Ditambahkan](#file-file-yang-ditambahkan)
4. [Alur Pembayaran Lengkap](#alur-pembayaran-lengkap)
5. [Setup Midtrans Webhook](#setup-midtrans-webhook)
6. [Testing Payment Flow](#testing-payment-flow)
7. [Monitoring Payment Status](#monitoring-payment-status)
8. [Troubleshooting](#troubleshooting)

---

## 🏗️ Arsitektur Sistem

```
Customer Melakukan Pembayaran
         ↓
    Midtrans Gateway
         ↓
Webhook → API/PaymentController::midtransNotification()
         ↓
Order Model Updated (via updateStatus method)
         ↓
OrderObserver Triggered (Auto Actions)
         ↓
Notifikasi Admin Dashboard
```

---

## 🔄 Cara Kerja Integrasi

### 1. **Customer Membayar → Midtrans Gateway**
- Customer checkout dan membuat order
- Sistem generate snap token dari Midtrans
- Customer melakukan pembayaran via Midtrans

### 2. **Midtrans Mengirim Webhook**
- Midtrans server mengirim notifikasi ke endpoint: `/api/payment/midtrans-notification`
- Webhook berisi informasi status pembayaran

### 3. **Payment Controller Memproses Webhook**
```php
// Endpoint: POST /api/payment/midtrans-notification
PaymentController::midtransNotification()
```
- ✅ Verifikasi signature webhook (security)
- ✅ Update order status di database
- ✅ Set `paid_at` timestamp saat pembayaran berhasil
- ✅ Log semua transaksi untuk audit trail

### 4. **Order Observer Trigger Otomatis**
Ketika status order berubah, `OrderObserver` secara otomatis:
- ✅ Kurangi stok produk jika status = "success"
- ✅ Kembalikan stok jika status = "cancelled/failed/refunded"
- ✅ Log perubahan untuk tracking
- ✅ Send email notification (TODO)

### 5. **Admin Bisa Lihat Update di Dashboard**
- Order list menampilkan status terbaru
- Admin bisa melihat payment details
- Status real-time sesuai Midtrans

---

## 📁 File-File yang Ditambahkan/Dimodifikasi

### File Baru:

#### 1. **`app/Events/OrderStatusUpdated.php`** - Event Trigger
```php
// Dipicu ketika order status berubah
// Bisa digunakan untuk broadcasting real-time updates
new OrderStatusUpdated($order, $previousStatus, $newStatus)
```

#### 2. **`app/Observers/OrderObserver.php`** - Auto Actions
```php
// Listen pada model Order events
// Otomatis: kurangi stock, kirim email, log transaksi
Order::observe(OrderObserver::class)
```

#### 3. **`app/Policies/OrderPolicy.php`** - Authorization
```php
// Kontrol siapa saja yang bisa lihat/update order
// Requires permissions: order.view-any, order.update-status
```

#### 4. **`app/Providers/AuthServiceProvider.php`** - Register Policy
```php
// Register OrderPolicy untuk authorization
protected $policies = [
    Order::class => OrderPolicy::class,
]
```

### File Dimodifikasi:

#### 1. **`app/Http/Controllers/Api/PaymentController.php`** - Webhook Handler
```php
// Enhanced: verifikasi webhook, log detail, update paid_at
public function midtransNotification(Request $request)
```

#### 2. **`app/Http/Controllers/Admin/OrderController.php`** - Admin Panel
```php
// Enhanced: authorization check, better logging
public function updateStatus(Request $request, Order $order)
```

#### 3. **`app/Providers/AppServiceProvider.php`** - Register Observer
```php
// Register OrderObserver
Order::observe(OrderObserver::class);
```

#### 4. **`bootstrap/providers.php`** - Register Service Provider
```php
// Tambahan AuthServiceProvider
App\Providers\AuthServiceProvider::class,
```

---

## 🔄 Alur Pembayaran Lengkap

### **Scenario 1: Pembayaran Berhasil**

```
1. Customer membuat order (status: pending)
   └─ Order ID: ORD-20250611-123456
   └─ Total: Rp 500.000

2. Customer membayar via Midtrans ✓

3. Midtrans kirim webhook ke /api/payment/midtrans-notification
   └─ transaction_status: "settlement"
   └─ signature_key: verified ✓

4. PaymentController::midtransNotification()
   ├─ Verifikasi webhook signature ✓
   ├─ Update order status: pending → success
   ├─ Set paid_at: now()
   ├─ Simpan payment_details
   └─ Log transaction

5. OrderObserver::updated() triggered
   ├─ Decrement product stock ✓
   ├─ Log stock changes
   ├─ Send email confirmation (TODO)
   └─ Return 200 OK to Midtrans

6. Admin Dashboard Update
   ├─ Order status: success ✓
   ├─ Paid at: 2025-06-11 12:30:45 ✓
   ├─ Payment method: midtrans
   └─ Transaction ID: [midtrans-txn-id]

7. Response ke Midtrans
   └─ {"success": true, "status": "success"}
```

### **Scenario 2: Pembayaran Gagal**

```
1. Customer membuat order (status: pending)

2. Customer pembayaran GAGAL ✗

3. Midtrans kirim webhook
   └─ transaction_status: "deny"

4. PaymentController memproses
   ├─ Update order status: pending → failed
   ├─ Simpan payment details

5. OrderObserver triggered
   └─ (Stock tidak dikurangi karena status ≠ success)

6. Admin Dashboard Update
   ├─ Order status: failed ✗
   └─ Customer bisa retry pembayaran

7. Response OK to Midtrans
```

### **Scenario 3: Refund dari Admin**

```
1. Admin di dashboard klik "Refund Order"
   └─ Update status: success → refunded

2. OrderObserver triggered
   ├─ Restore product stock
   ├─ Send refund email
   └─ Log refund action

3. Dashboard Update
   ├─ Order status: refunded
   └─ Stock: restored ✓
```

---

## 🌐 Setup Midtrans Webhook

### 1. **Login ke Midtrans Dashboard**
- URL: https://dashboard.midtrans.com
- Pilih environment: Sandbox atau Production

### 2. **Setup Notification URL**
- Menu: **Settings → Configuration**
- Tab: **Notification Preferences**

#### Notification URLs yang Diperlukan:

```
POST URL untuk HTTP Notification:
https://yourdomain.com/api/payment/midtrans-notification
```

#### Konfigurasi:
```
- Notification type: HTTP POST
- Override with callback redirect URL
- Event yang ditrack: semua (settlement, pending, deny, etc)
```

### 3. **Verifikasi HTTPS**
```
✓ HTTPS wajib (tidak boleh HTTP)
✓ Certificate harus valid
✓ Endpoint harus accessible dari internet
```

### 4. **Testing Webhook**
Di Midtrans Dashboard:
```
Settings → Notification URLs → Test Notification
Pilih transaction type → Send Test
```

Cek log di server:
```bash
tail -f storage/logs/laravel.log | grep "Midtrans Notification"
```

---

## 🧪 Testing Payment Flow

### **Local Testing (Menggunakan Sandbox)**

#### 1. **Setup .env untuk Sandbox**
```env
MIDTRANS_ENVIRONMENT=sandbox
MIDTRANS_MERCHANT_ID=G123456
MIDTRANS_SERVER_KEY=SB-Mid-xxxxx
MIDTRANS_CLIENT_KEY=SB-Mid-xxxxx
```

#### 2. **Jalankan Docker**
```bash
docker-compose up -d
```

#### 3. **Akses Website**
```
http://localhost:8080
```

#### 4. **Testing Checkout Flow**
```
1. Browse katalog produk
2. Pilih produk → Tambah ke cart
3. Checkout
4. Fill informasi customer
5. Klik "Bayar Sekarang"
6. Midtrans Snap modal terbuka
7. Pilih payment method (contoh: Virtual Account, E-wallet)
8. Complete payment
```

#### 5. **Cek Order Status di Admin**
```
Admin Dashboard → Orders
Lihat order terbaru → Status harus "success"
```

### **Testing Webhook Lokal (Menggunakan ngrok)**

Jika local dev belum bisa receive webhook dari Midtrans:

```bash
# 1. Install ngrok
# https://ngrok.com/download

# 2. Jalankan ngrok
ngrok http 8080

# 3. Copy URL yang diberikan (contoh: https://xxxxx.ngrok.io)

# 4. Update .env
APP_URL=https://xxxxx.ngrok.io

# 5. Update Midtrans webhook URL
Settings → Notification URL: https://xxxxx.ngrok.io/api/payment/midtrans-notification

# 6. Jalankan webhook log
tail -f storage/logs/laravel.log

# 7. Test payment → webhook akan terlihat di log
```

### **Payment Test Credentials**

Di Sandbox, gunakan test payment details:

**Virtual Account (BCA):**
```
- Nominal: Rp 111.000 (any amount ending 0,1,2,3,4,5,6,7,8,9)
```

**E-wallet (GoPay):**
```
- Automatic completion setelah few seconds
```

**Credit Card:**
```
- Card Number: 4811 1111 1111 1114
- Exp: 08/25
- CVV: 123
- OTP: 123456
```

---

## 📊 Monitoring Payment Status

### **1. Admin Dashboard Real-time Check**

```
Menu: Admin → Orders
```

**Informasi yang ditampilkan:**
- Order number, customer name, amount
- Status (pending, success, failed, etc)
- Payment method
- Transaction ID
- Paid at timestamp
- Payment details (JSON)

### **2. Detail Order Page**

Klik order → Lihat:
```
- Order details
- Customer info
- Items ordered
- Payment details
- Status timeline
- Real-time Midtrans status (jika pending)
```

### **3. Cek Log untuk Audit Trail**

```bash
# Terminal
tail -f storage/logs/laravel.log

# Cari entries:
"Midtrans Notification Received"
"Order Status Updated Successfully"
"Product Stock Decremented"
"Product Stock Restored"
```

### **4. Database Query untuk Stats**

```bash
# SSH ke container
docker-compose exec app bash

# Jalankan Tinker
php artisan tinker

# Query orders
Order::count()                           # Total orders
Order::where('status', 'success')->count()  # Successful payments
Order::where('status', 'pending')->count()  # Pending payments
Order::whereNotNull('paid_at')->count()     # Orders with paid_at

# Query by date
Order::whereDate('paid_at', today())->sum('total_amount')  # Today revenue
```

---

## 🔐 Security Features

### **1. Webhook Signature Verification**
```php
// Otomatis di PaymentController
$mySignatureKey = hash('sha512', $orderId . $statusCode . $serverKey);
if ($signatureKey !== $mySignatureKey) {
    return error('Invalid signature');
}
```

### **2. Authorization Checks**
```php
// Di OrderController update status
$this->authorize('update', $order);  // Check permission
```

### **3. Audit Trail Logging**
Semua perubahan status di-log:
```php
Log::info('Order Status Updated Successfully', [
    'order_id' => $order->id,
    'previous_status' => $previousStatus,
    'new_status' => $paymentStatus,
    'admin_id' => auth()->id(),
    'timestamp' => now(),
]);
```

---

## 🐛 Troubleshooting

### **Problem 1: Webhook tidak diterima**

**Symptom:** Order tetap "pending" setelah customer bayar

**Solution:**
```bash
# 1. Cek log untuk errors
tail -f storage/logs/laravel.log | grep "Midtrans"

# 2. Verifikasi webhook URL di Midtrans dashboard
Settings → Notification URLs → Verify endpoint

# 3. Test webhook manual
curl -X POST http://localhost:8080/api/payment/midtrans-notification \
  -H "Content-Type: application/json" \
  -d '{
    "order_id": "ORD-20250611-123456",
    "transaction_status": "settlement",
    "transaction_id": "123456789",
    "status_code": "200",
    "signature_key": "xxxxx"
  }'

# 4. Pastikan database connection OK
docker-compose exec app php artisan migrate:status

# 5. Pastikan routes registered
docker-compose exec app php artisan route:list | grep payment
```

### **Problem 2: Stock tidak berkurang setelah pembayaran**

**Symptom:** Produk tetap stock penuh meski order "success"

**Solution:**
```bash
# 1. Cek OrderObserver registered
docker-compose exec app php artisan tinker
# Di tinker: Event::getFacadeRoot()->listeners()

# 2. Check Order model has Observer
grep "observe" app/Providers/AppServiceProvider.php

# 3. Manually trigger observer
$order = Order::find(1);
$order->touch();  # Update updated_at → trigger observer

# 4. Verify manual stock update
$order->items->each(fn($item) => $item->catalog->decrement('stock', $item->quantity));
```

### **Problem 3: Status update tidak trigger observer**

**Symptom:** updateStatus() dipanggil tapi observer tidak jalan

**Solution:**
```bash
# 1. Pastikan updateStatus() call save() di akhir
# Model: app/Models/Order.php

# 2. Atau gunakan update() method:
$order->update(['status' => 'success', 'paid_at' => now()]);

# 3. Clear bootstrap cache
docker-compose exec app php artisan config:clear
docker-compose exec app php artisan cache:clear
docker-compose exec app php artisan optimize:clear

# 4. Restart container
docker-compose restart app
```

### **Problem 4: Admin tidak bisa update order status**

**Symptom:** Update status form tidak ada atau error authorization

**Solution:**
```bash
# 1. Check permission
docker-compose exec app php artisan user:permissions admin@admin.com

# 2. Assign permission jika belum
docker-compose exec app php artisan tinker
$user = User::find(1);
$user->givePermissionTo('order.update-status');

# 3. Check route exists
docker-compose exec app php artisan route:list | grep orders.*status

# 4. Check Policy registered
grep "OrderPolicy" app/Providers/AuthServiceProvider.php
```

---

## 📝 Checklist Implementasi

```
✅ Events/OrderStatusUpdated.php created
✅ Observers/OrderObserver.php created
✅ Policies/OrderPolicy.php created
✅ Providers/AuthServiceProvider.php created
✅ PaymentController::midtransNotification updated
✅ Admin OrderController::updateStatus updated
✅ AppServiceProvider registered Observer
✅ bootstrap/providers.php added AuthServiceProvider
✅ Routes: /api/payment/midtrans-notification exists
✅ Routes: /admin/orders/{order}/status exists

Verify:
✅ docker-compose exec app php artisan optimize:clear
✅ Test webhook flow
✅ Check logs for errors
✅ Verify order status updates in admin
✅ Confirm stock decreases after payment
```

---

## 📞 Next Steps

### 1. **Email Notifications** (TODO)
```php
// Send order confirmation email
Mail::to($order->customer_email)->send(new OrderConfirmation($order));

// Send order cancellation email
Mail::to($order->customer_email)->send(new OrderCancellation($order));
```

### 2. **Real-time Dashboard Updates** (TODO)
```php
// Broadcast order status changes
Order::broadcast('order.status.updated', $order);
```

### 3. **Inventory Alerts** (TODO)
```php
// Alert when stock low
if ($product->stock < STOCK_THRESHOLD) {
    // Send alert to admin
}
```

### 4. **Analytics & Reporting** (TODO)
```php
// Track payment success rate, revenue, etc
// Dashboard widgets for payment stats
```

---

**Last Updated:** 11 Juni 2025  
**Status:** Production Ready  
**Tested:** ✅ Local & Sandbox
