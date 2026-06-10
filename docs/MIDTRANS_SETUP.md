# 💳 MIDTRANS PAYMENT GATEWAY INTEGRATION GUIDE

## 📋 Daftar Isi
1. [Persiapan](#persiapan)
2. [Instalasi](#instalasi)
3. [Konfigurasi Environment](#konfigurasi-environment)
4. [Setup Database](#setup-database)
5. [Integrasi pada Halaman Produk](#integrasi-pada-halaman-produk)
6. [Testing](#testing)
7. [Production Checklist](#production-checklist)
8. [Troubleshooting](#troubleshooting)

---

## 🔧 Persiapan

### Prerequisites
- PHP 8.1+
- Laravel 10+
- Composer
- Database MySQL/MariaDB
- Akun Midtrans (https://midtrans.com)

### Daftar di Midtrans
1. Kunjungi https://midtrans.com
2. Buat akun baru atau login
3. Masuk ke Dashboard
4. Ambil credentials:
   - **Client Key**: Untuk integrasi di frontend (public)
   - **Server Key**: Untuk integrasi di backend (secret - JAGA KERAHASIAAN!)
   - **Merchant ID**: Identitas toko Anda

---

## 📦 Instalasi

### Step 1: Install Midtrans PHP Library
```bash
composer require midtrans/midtrans-php
```

### Step 2: Publish Config (jika diperlukan)
```bash
php artisan vendor:publish --provider="Midtrans\ServiceProvider"
```

---

## ⚙️ Konfigurasi Environment

### Tambahkan ke file `.env`:
```env
# Midtrans Configuration
MIDTRANS_SERVER_KEY=your_server_key_here
MIDTRANS_CLIENT_KEY=your_client_key_here
MIDTRANS_MERCHANT_ID=your_merchant_id
MIDTRANS_ENVIRONMENT=sandbox  # 'sandbox' untuk testing, 'production' untuk live

# Midtrans Redirect URLs (sesuaikan dengan domain Anda)
MIDTRANS_FINISH_URL=http://localhost:8000/order/finish
MIDTRANS_UNFINISH_URL=http://localhost:8000/order/unfinish
MIDTRANS_ERROR_URL=http://localhost:8000/order/error

# Optional: Gopay redirect
MIDTRANS_GOPAY_REDIRECT_URL=http://localhost:8000/
```

### Dapatkan Credentials dari Midtrans Dashboard:
1. Login ke https://dashboard.midtrans.com
2. Pilih Environment (Sandbox untuk testing)
3. Klik "Settings" → "Configuration"
4. Copy:
   - **Client Key** (Public)
   - **Server Key** (Secret - jangan share!)
5. Paste ke `.env` file

---

## 🗄️ Setup Database

### Jalankan Migrations
```bash
php artisan migrate
```

Ini akan membuat 2 tabel:
- `orders` - Menyimpan data pesanan
- `order_items` - Menyimpan item dalam pesanan

### Struktur Tabel

**orders**:
- order_number (unique)
- customer_name, email, phone
- customer_address, city, postal_code
- subtotal, tax, shipping_cost, discount_amount, total_amount
- status (pending, paid, success, failed, cancelled, refunded)
- payment_method
- transaction_id (dari Midtrans)
- snap_token
- payment_details (JSON)
- paid_at

**order_items**:
- order_id (FK)
- catalog_id (FK)
- product_name, product_price
- quantity, subtotal

---

## 🛒 Integrasi pada Halaman Produk

### 1. Update Routes
Routes sudah tersedia di `routes/orders.php`. Pastikan file ini di-include di `routes/web.php`:

```php
// Tambahkan di routes/web.php (jika belum)
require base_path('routes/orders.php');
```

### 2. Update Catalog Model (jika belum ada fields)
Pastikan model `Catalog` memiliki fields:
```php
protected $fillable = [
    // ... existing fields
    'price',
    'stock',
    'is_available',
    // ... fields lainnya
];
```

### 3. Tambahkan Button "Beli Sekarang" pada Halaman Produk

Di view `resources/views/catalogs/show.blade.php`, tambahkan tombol:

```blade
<!-- Di bagian action buttons, tambahkan: -->
@if($catalog->is_available && $catalog->stock > 0)
<form action="{{ route('orders.add-to-cart', $catalog) }}" method="POST" class="flex gap-2">
    @csrf
    <input type="hidden" name="quantity" value="1">
    <button type="submit" class="flex-1 px-6 py-3 bg-primary text-white font-semibold rounded-xl hover:bg-primary-600 transition-colors flex items-center justify-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
        </svg>
        🛒 Beli Sekarang
    </button>
</form>
@else
<div class="px-6 py-3 bg-gray-400 text-white font-semibold rounded-xl text-center">
    Stok Tidak Tersedia
</div>
@endif
```

### 4. Update Catalog Controller (show method)

Di `app/Http/Controllers/CatalogController.php`, pastikan view menerima data yang diperlukan:

```php
public function show(string $slug): View
{
    $catalog = Catalog::with('bumnagProfile')
        ->where('slug', $slug)
        ->firstOrFail();

    // ... existing code

    return view('catalogs.show', compact('catalog', 'relatedProducts', 'reviews', 'reviewStats'));
}
```

---

## 🧪 Testing

### 1. Test Flow Pembayaran
```bash
# Start development server
php artisan serve

# Akses halaman
http://localhost:8000
```

### 2. Test Credentials untuk Sandbox:
Gunakan Nomor Kartu Kredit **Sandbox**:
- **Card Number**: 4811 1111 1111 1114
- **Expiry**: 12/25
- **CVV**: 123
- **OTP**: 123456

### 3. Test Success Payment:
1. Pilih produk
2. Klik "Beli Sekarang"
3. Lihat keranjang: `http://localhost:8000/order/cart`
4. Klik "Lanjut ke Checkout"
5. Isi form checkout
6. Klik "Bayar Sekarang"
7. Pada popup Midtrans, gunakan kartu test di atas
8. Pilih metode pembayaran
9. Input OTP: 123456
10. Lihat hasil di halaman finish

### 4. Cek Database
```bash
# Check orders
php artisan tinker
> App\Models\Order::all()

# Check order items
> App\Models\OrderItem::all()
```

---

## 📊 Testing Payment Methods di Sandbox

### Credit Card (Berhasil)
- Card: 4811 1111 1111 1114
- Expiry: 12/25
- CVV: 123

### Bank Transfer (Simulasi Pending)
- Pilih metode Bank Transfer
- Anda akan mendapat nomor rekening virtual
- Status akan pending sampai "expired" atau dikonfirmasi

### E-Wallet (GoPay)
- Pilih GoPay
- Akan redirect ke simulasi GoPay
- Scan QR atau pilih "Pay"

---

## 🚀 Production Checklist

### Sebelum Go Live:

- [ ] Update `.env`:
  ```env
  MIDTRANS_ENVIRONMENT=production
  MIDTRANS_SERVER_KEY=prod_server_key
  MIDTRANS_CLIENT_KEY=prod_client_key
  MIDTRANS_MERCHANT_ID=prod_merchant_id
  MIDTRANS_FINISH_URL=https://yourdomain.com/order/finish
  MIDTRANS_UNFINISH_URL=https://yourdomain.com/order/unfinish
  MIDTRANS_ERROR_URL=https://yourdomain.com/order/error
  ```

- [ ] Setup Webhook di Midtrans Dashboard:
  - Dashboard → Settings → Webhook
  - URL: `https://yourdomain.com/api/payment/midtrans-notification`
  - Events: Semua dipilih

- [ ] Test dengan real payment methods

- [ ] Setup SSL certificate

- [ ] Enable CSRF protection

- [ ] Configure rate limiting untuk API endpoints

- [ ] Setup logging untuk payment transactions

- [ ] Create backup strategy

- [ ] Test payment refund process

---

## 🔐 Security Notes

### ✅ DO:
- Simpan `MIDTRANS_SERVER_KEY` di `.env` (jangan commit ke repo)
- Gunakan HTTPS di production
- Validate semua input di backend
- Log semua transaksi
- Use CSRF tokens
- Verify webhook signature

### ❌ DON'T:
- Expose `MIDTRANS_SERVER_KEY` di frontend
- Commit `.env` ke repository
- Skip webhook verification
- Trust client-side validation saja
- Store sensitive data di cookies

---

## 🐛 Troubleshooting

### Error: "Client Key tidak valid"
```
Solusi:
1. Cek kembali MIDTRANS_CLIENT_KEY di .env
2. Pastikan copy-paste benar tanpa spasi
3. Restart server: php artisan serve
```

### Error: "Server Key tidak valid"
```
Solusi:
1. Verify di Midtrans Dashboard
2. Pastikan menggunakan Server Key (bukan Client Key)
3. Cek environment (sandbox vs production)
```

### Error: "Invalid merchant ID"
```
Solusi:
1. Pastikan MIDTRANS_MERCHANT_ID sesuai di dashboard
2. Cek spell dan case sensitivity
```

### Payment tidak masuk ke webhook
```
Solusi:
1. Cek webhook URL di Midtrans Dashboard
2. Pastikan endpoint `/api/payment/midtrans-notification` accessible
3. Check server logs untuk error
4. Whitelist Midtrans IP addresses (jika ada firewall)
```

### Order tidak tersimpan
```
Solusi:
1. Jalankan migration: php artisan migrate
2. Cek storage permissions
3. Check database connection di .env
4. Lihat Laravel logs: storage/logs/
```

### Snap.pay() tidak trigger
```
Solusi:
1. Pastikan Midtrans Snap JS library ter-load
2. Check browser console untuk error
3. Verify snap_token tidak kosong di response
4. Clear browser cache
```

---

## 📚 Referensi

- [Midtrans Documentation](https://docs.midtrans.com)
- [Midtrans PHP Library](https://github.com/midtrans/midtrans-php)
- [Snap Integration Guide](https://docs.midtrans.com/en/snap/overview)
- [Webhook Documentation](https://docs.midtrans.com/en/technical-reference/webhook-notification)

---

## 💬 Support

Jika ada pertanyaan:
1. Cek dokumentasi Midtrans: https://docs.midtrans.com
2. Contact Midtrans Support: support@midtrans.com
3. Check server logs: `tail -f storage/logs/laravel.log`

---

**Last Updated**: 2024
**Version**: 1.0
