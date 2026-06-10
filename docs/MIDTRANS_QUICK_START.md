# ⚡ QUICK START - MIDTRANS INTEGRATION

## 🚀 5 Langkah Setup Cepat

### Step 1: Install Dependencies
```bash
composer require midtrans/midtrans-php
```

### Step 2: Copy Credentials
1. Login ke https://dashboard.midtrans.com
2. Copy dari Settings → Configuration:
   - Server Key
   - Client Key
   - Merchant ID

### Step 3: Update `.env`
```env
MIDTRANS_SERVER_KEY=your_server_key
MIDTRANS_CLIENT_KEY=your_client_key
MIDTRANS_MERCHANT_ID=your_merchant_id
MIDTRANS_ENVIRONMENT=sandbox
```

### Step 4: Run Migrations
```bash
php artisan migrate
```

Ini membuat tabel `orders` dan `order_items`.

### Step 5: Include Routes
Edit `routes/web.php`, tambahkan:
```php
// Di bagian paling bawah
require base_path('routes/orders.php');
```

---

## 🎯 Testing Pembayaran

### Test Card (Sandbox)
```
Card Number: 4811 1111 1111 1114
Expiry: 12/25
CVV: 123
OTP: 123456
```

### Test Flow
1. Buka http://localhost:8000/catalogs
2. Pilih produk, klik "Beli Sekarang"
3. Lihat cart: http://localhost:8000/order/cart
4. Checkout → Isi form → Bayar
5. Gunakan test card di atas
6. Lihat hasil pembayaran

---

## 📝 UPDATE - Catalog Model

Pastikan model `Catalog` memiliki fields untuk payment (jika belum):

**File**: `app/Models/Catalog.php`

```php
protected $fillable = [
    // ... fields existing
    'price',           // ← Penting untuk pembayaran
    'stock',           // ← Untuk tracking ketersediaan
    'is_available',    // ← Status ketersediaan
    // ... fields lainnya
];

// Add helper method
public function getFormattedPriceAttribute()
{
    return 'Rp ' . number_format($this->price, 0, ',', '.');
}
```

---

## 🎨 UPDATE - Catalog View

**File**: `resources/views/catalogs/show.blade.php`

Tambahkan tombol "Beli Sekarang" di bagian action buttons:

```blade
<!-- Contact Buttons section, tambahkan sebelumnya: -->
@if($catalog->is_available && $catalog->stock > 0)
<form action="{{ route('orders.add-to-cart', $catalog) }}" method="POST" class="mb-3">
    @csrf
    <input type="hidden" name="quantity" value="1">
    <button type="submit" class="w-full flex items-center justify-center gap-2 px-6 py-4 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 transition-colors duration-200 text-base touch-target">
        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
            <path d="M7 4V2m10 2v-2M4 6h16M6 10v10a2 2 0 002 2h8a2 2 0 002-2V10M9 13h6m-3 4v-2"/>
        </svg>
        🛒 Beli Sekarang
    </button>
</form>
@else
<div class="w-full px-6 py-4 bg-gray-400 text-white font-semibold rounded-xl text-center text-base">
    Stok Tidak Tersedia
</div>
@endif

<!-- Existing WhatsApp buttons tetap -->
```

---

## 🔗 UPDATE - Navigation

**File**: `resources/views/layouts/app.blade.php` (navbar)

Tambahkan cart icon di navigation:

```blade
<!-- Di navbar, tambahkan: -->
<a href="{{ route('orders.cart') }}" class="flex items-center gap-2 px-4 py-2 text-gray-600 hover:text-primary">
    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
    </svg>
    <span class="font-medium">🛒 Keranjang</span>
    @php
        $cartCount = count(session('cart', []));
    @endphp
    @if($cartCount > 0)
    <span class="ml-2 px-2 py-1 bg-red-600 text-white text-xs rounded-full">{{ $cartCount }}</span>
    @endif
</a>
```

---

## ✅ Checklist Lengkap

- [ ] Composer require midtrans-php
- [ ] Copy Server Key, Client Key, Merchant ID ke .env
- [ ] Set MIDTRANS_ENVIRONMENT=sandbox
- [ ] Run `php artisan migrate`
- [ ] Include routes di `routes/web.php`
- [ ] Update Catalog model (price, stock, is_available)
- [ ] Update catalog show view (add "Beli Sekarang" button)
- [ ] Update navigation (add cart icon)
- [ ] Test dengan card sandbox
- [ ] Verify order dibuat di database
- [ ] Verify status berubah setelah payment

---

## 🐛 Quick Troubleshooting

| Error | Solusi |
|-------|--------|
| `Class MidtransService not found` | Run: `composer dump-autoload` |
| `Table orders doesn't exist` | Run: `php artisan migrate` |
| `Routes not found` | Pastikan `require base_path('routes/orders.php')` di web.php |
| `Snap popup blank` | Pastikan Client Key benar di .env |
| `Payment failed` | Check server logs: `tail -f storage/logs/laravel.log` |

---

## 📚 Dokumentasi Lengkap

Untuk setup lebih detail, lihat:
- **MIDTRANS_SETUP.md** - Setup guide lengkap
- **MIDTRANS_CODE_STRUCTURE.md** - Penjelasan struktur code
- **Midtrans Docs**: https://docs.midtrans.com

---

## 🎬 Next Steps

Setelah berhasil:
1. Test payment dengan berbagai metode
2. Setup webhook di Midtrans Dashboard
3. Customize email notification
4. Add SMS notification (opsional)
5. Setup production credentials
6. Deploy ke production

---

**Happy Coding! 🚀**
