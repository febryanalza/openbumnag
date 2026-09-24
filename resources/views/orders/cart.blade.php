@extends('layouts.app')

@section('title', 'Keranjang Belanja')
@section('description', 'Lihat dan kelola produk-produk di keranjang belanja Anda')

@section('content')
<!-- Breadcrumb -->
<nav class="bg-gray-50 py-3 sm:py-4 mt-16 sm:mt-20 border-b">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <ol class="flex items-center gap-2 text-xs sm:text-sm">
            <li><a href="{{ route('home') }}" class="text-gray-600 hover:text-primary">Beranda</a></li>
            <li class="text-gray-400">/</li>
            <li class="text-gray-900 font-medium">Keranjang</li>
        </ol>
    </div>
</nav>

<!-- Cart Section -->
<section class="py-8 sm:py-12 lg:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-8">Keranjang Belanja</h1>

        @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg text-green-700 text-sm sm:text-base">
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg text-red-700 text-sm sm:text-base">
            {{ session('error') }}
        </div>
        @endif

        @if(count($cartItems) > 0)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-8">
            <!-- Cart Items -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50 border-b">
                                <tr>
                                    <th class="px-4 sm:px-6 py-3 text-left text-xs sm:text-sm font-semibold text-gray-700">Produk</th>
                                    <th class="px-4 sm:px-6 py-3 text-center text-xs sm:text-sm font-semibold text-gray-700">Harga</th>
                                    <th class="px-4 sm:px-6 py-3 text-center text-xs sm:text-sm font-semibold text-gray-700">Qty</th>
                                    <th class="px-4 sm:px-6 py-3 text-right text-xs sm:text-sm font-semibold text-gray-700">Subtotal</th>
                                    <th class="px-4 sm:px-6 py-3 text-center text-xs sm:text-sm font-semibold text-gray-700">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y" id="cart-tbody">
                                @foreach($cartItems as $cartKey => $item)
                                <tr class="hover:bg-gray-50 cart-row"
                                    data-cart-key="{{ $cartKey }}"
                                    data-price="{{ $item['product_price'] }}">
                                    <td class="px-4 sm:px-6 py-4">
                                        <div class="flex gap-3">
                                            @if($item['featured_image'])
                                            <img src="{{ Storage::url($item['featured_image']) }}"
                                                 alt="{{ $item['product_name'] }}"
                                                 class="w-16 h-16 object-cover rounded">
                                            @else
                                            <div class="w-16 h-16 bg-gray-100 rounded flex items-center justify-center">
                                                <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                            </div>
                                            @endif
                                            <div>
                                                <p class="font-semibold text-gray-900 text-sm sm:text-base">{{ $item['product_name'] }}</p>
                                                <p class="text-xs sm:text-sm text-gray-500">{{ $item['unit'] ?? 'Unit' }}</p>
                                                {{-- Status indikator per baris --}}
                                                <p class="qty-status text-xs mt-1 hidden"></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 sm:px-6 py-4 text-center text-sm sm:text-base">
                                        Rp {{ number_format($item['product_price'], 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 sm:px-6 py-4">
                                        {{-- Quantity control tanpa form submit otomatis --}}
                                        <div class="flex items-center justify-center gap-1">
                                            <button type="button"
                                                class="qty-btn-dec w-8 h-8 flex items-center justify-center border border-gray-300 rounded text-gray-500 hover:bg-gray-100 hover:border-gray-400 transition-colors select-none"
                                                aria-label="Kurangi"
                                                style="font-size:1.1rem;line-height:1;">&#8722;</button>
                                            <input type="number"
                                                name="quantity"
                                                value="{{ $item['quantity'] }}"
                                                min="1"
                                                max="999"
                                                class="qty-input w-14 text-center border border-gray-300 rounded py-1 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-colors"
                                                inputmode="numeric">
                                            <button type="button"
                                                class="qty-btn-inc w-8 h-8 flex items-center justify-center border border-gray-300 rounded text-gray-500 hover:bg-gray-100 hover:border-gray-400 transition-colors select-none"
                                                aria-label="Tambah"
                                                style="font-size:1.1rem;line-height:1;">&#43;</button>
                                        </div>
                                    </td>
                                    <td class="px-4 sm:px-6 py-4 text-right font-semibold text-gray-900 text-sm sm:text-base row-subtotal">
                                        Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 sm:px-6 py-4 text-center">
                                        <form action="{{ route('orders.remove-from-cart', $cartKey) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="text-red-600 hover:text-red-800 text-sm font-medium"
                                                onclick="return confirm('Yakin ingin menghapus?')">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-6 flex gap-3">
                    <a href="{{ route('catalogs.index') }}" class="px-6 py-2.5 bg-gray-200 text-gray-700 font-medium rounded-lg hover:bg-gray-300 transition-colors">
                        &larr; Lanjut Belanja
                    </a>
                </div>
            </div>

            <!-- Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-md p-6 sticky top-24">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Ringkasan Belanja</h3>

                    <div class="space-y-3 mb-6 pb-6 border-b border-gray-200">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="font-semibold text-gray-900" id="summary-subtotal">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Pajak (10%)</span>
                            <span class="font-semibold text-gray-900" id="summary-tax">Rp {{ number_format($total * 0.1, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Ongkir</span>
                            <span class="font-semibold text-gray-900">Rp 25.000</span>
                        </div>
                    </div>

                    <div class="flex justify-between mb-6">
                        <span class="text-base font-bold text-gray-900">Total</span>
                        <span class="text-2xl font-bold text-primary" id="summary-total">
                            Rp {{ number_format($total + ($total * 0.1) + 25000, 0, ',', '.') }}
                        </span>
                    </div>

                    @auth
                    <a href="{{ route('orders.checkout') }}"
                       class="w-full block text-center px-6 py-3 bg-primary text-white font-bold rounded-lg hover:bg-primary-600 transition-colors touch-target">
                        Lanjut ke Checkout &rarr;
                    </a>
                    @else
                    <div class="mb-3 p-3 bg-amber-50 border border-amber-200 rounded-lg text-center">
                        <p class="text-xs text-amber-800 font-medium mb-1">&#9888;&#65039; Anda belum masuk</p>
                        <p class="text-xs text-amber-700">Login diperlukan untuk melanjutkan checkout</p>
                    </div>
                    <a href="{{ route('login') }}?redirect={{ urlencode(route('orders.checkout')) }}"
                       class="w-full block text-center px-6 py-3 bg-primary text-white font-bold rounded-lg hover:bg-primary-600 transition-colors touch-target">
                        Masuk untuk Checkout &rarr;
                    </a>
                    <a href="{{ route('register') }}"
                       class="w-full block text-center mt-2 px-6 py-2.5 border border-gray-300 text-gray-600 font-medium text-sm rounded-lg hover:bg-gray-50 transition-colors">
                        Belum punya akun? Daftar gratis
                    </a>
                    @endauth
                </div>
            </div>
        </div>
        @else
        <!-- Empty State -->
        <div class="text-center py-16">
            <svg class="w-24 h-24 text-gray-300 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
            </svg>
            <h3 class="text-2xl font-bold text-gray-700 mb-2">Keranjang Kosong</h3>
            <p class="text-gray-500 mb-8">Belum ada produk di keranjang Anda</p>
            <a href="{{ route('catalogs.index') }}"
               class="inline-block px-8 py-3 bg-primary text-white font-semibold rounded-lg hover:bg-primary-600 transition-colors">
                Mulai Belanja
            </a>
        </div>
        @endif
    </div>
</section>

@push('scripts')
<script>
(function () {
    'use strict';

    /** Jeda (ms) sebelum request dikirim ke server setelah user berhenti mengedit */
    var DEBOUNCE_MS = 800;
    /** Ongkir tetap — harus sama dengan nilai di OrderController */
    var SHIPPING    = 25000;
    /** Tarif pajak */
    var TAX_RATE    = 0.1;

    /** Token CSRF untuk request AJAX */
    var csrfToken = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';

    /** Map cartKey -> setTimeout id (untuk cancel debounce sebelumnya) */
    var timers = {};

    /* ───────────────────────────────────────────────
     * Format angka ke "Rp 1.234.567"
     * ─────────────────────────────────────────────── */
    function formatRp(val) {
        return 'Rp\u00a0' + Math.round(val).toLocaleString('id-ID');
    }

    /* ───────────────────────────────────────────────
     * Recalculate summary dan subtotal setiap baris
     * Dijalankan secara client-side setiap kali qty berubah
     * ─────────────────────────────────────────────── */
    function recalcSummary() {
        var subtotal = 0;
        document.querySelectorAll('.cart-row').forEach(function (row) {
            var price = parseFloat(row.dataset.price) || 0;
            var qty   = parseInt(row.querySelector('.qty-input').value, 10) || 1;
            subtotal += price * qty;
            row.querySelector('.row-subtotal').textContent = formatRp(price * qty);
        });
        var tax   = subtotal * TAX_RATE;
        var total = subtotal + tax + SHIPPING;
        document.getElementById('summary-subtotal').textContent = formatRp(subtotal);
        document.getElementById('summary-tax').textContent      = formatRp(tax);
        document.getElementById('summary-total').textContent    = formatRp(total);
    }

    /* ───────────────────────────────────────────────
     * Tampilkan status indikator per baris
     * state: 'saving' | 'saved' | 'error'
     * ─────────────────────────────────────────────── */
    function setStatus(row, state) {
        var el = row.querySelector('.qty-status');
        el.classList.remove('hidden', 'text-gray-400', 'text-green-600', 'text-red-500');
        if (state === 'saving') {
            el.textContent = '\u23f3 Menyimpan\u2026';
            el.classList.add('text-gray-400');
        } else if (state === 'saved') {
            el.textContent = '\u2713 Tersimpan';
            el.classList.add('text-green-600');
            setTimeout(function () { el.classList.add('hidden'); }, 2000);
        } else if (state === 'error') {
            el.textContent = '\u26a0 Gagal menyimpan';
            el.classList.add('text-red-500');
        }
    }

    /* ───────────────────────────────────────────────
     * Kirim update ke server via fetch AJAX
     * Server akan mengembalikan JSON (bukan redirect)
     * karena header Accept: application/json dikirim
     * ─────────────────────────────────────────────── */
    function sendUpdate(row, cartKey, qty) {
        setStatus(row, 'saving');
        setControls(row, true); // disable

        var fd = new FormData();
        fd.append('_token',   csrfToken);
        fd.append('cart_key', cartKey);
        fd.append('quantity', qty);

        fetch('{{ route("orders.update-cart") }}', {
            method:      'POST',
            body:        fd,
            credentials: 'same-origin',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept':           'application/json'
            }
        })
        .then(function (res) {
            if (res.ok) {
                setStatus(row, 'saved');
            } else {
                setStatus(row, 'error');
            }
        })
        .catch(function () {
            setStatus(row, 'error');
        })
        .finally(function () {
            setControls(row, false); // re-enable
        });
    }

    /* ───────────────────────────────────────────────
     * Enable / disable kontrol qty pada baris
     * ─────────────────────────────────────────────── */
    function setControls(row, disabled) {
        row.querySelectorAll('.qty-input, .qty-btn-inc, .qty-btn-dec').forEach(function (el) {
            el.disabled = disabled;
        });
    }

    /* ───────────────────────────────────────────────
     * Jadwalkan update setelah DEBOUNCE_MS ms diam
     * ─────────────────────────────────────────────── */
    function scheduleUpdate(row) {
        var cartKey = row.dataset.cartKey;
        if (timers[cartKey]) clearTimeout(timers[cartKey]);

        // Update tampilan seketika di client
        recalcSummary();

        // Kirim ke server hanya setelah jeda
        timers[cartKey] = setTimeout(function () {
            var qty = parseInt(row.querySelector('.qty-input').value, 10);
            if (!isNaN(qty) && qty >= 1) sendUpdate(row, cartKey, qty);
        }, DEBOUNCE_MS);
    }

    /* ───────────────────────────────────────────────
     * Pasang event listener ke setiap baris cart
     * ─────────────────────────────────────────────── */
    document.querySelectorAll('.cart-row').forEach(function (row) {
        var input  = row.querySelector('.qty-input');
        var btnDec = row.querySelector('.qty-btn-dec');
        var btnInc = row.querySelector('.qty-btn-inc');

        // Tombol − : kurangi 1
        btnDec.addEventListener('click', function () {
            var v = parseInt(input.value, 10) || 1;
            if (v > 1) { input.value = v - 1; scheduleUpdate(row); }
        });

        // Tombol + : tambah 1
        btnInc.addEventListener('click', function () {
            var v   = parseInt(input.value, 10) || 1;
            var max = parseInt(input.max, 10) || 999;
            if (v < max) { input.value = v + 1; scheduleUpdate(row); }
        });

        // Ketik langsung → debounce
        input.addEventListener('input', function () {
            scheduleUpdate(row);
        });

        // Blur → normalisasi nilai min/max
        input.addEventListener('blur', function () {
            var v = parseInt(input.value, 10);
            if (isNaN(v) || v < 1) { input.value = 1; scheduleUpdate(row); }
            else if (v > 999)       { input.value = 999; scheduleUpdate(row); }
        });

        // Blokir karakter non-numerik (e, +, -, ., ,)
        input.addEventListener('keydown', function (e) {
            if (['e','E','+','-','.',','].indexOf(e.key) !== -1) e.preventDefault();
        });
    });

})();
</script>
@endpush
@endsection
