@extends('layouts.app')

@section('title', 'Checkout')
@section('description', 'Selesaikan pembayaran pesanan Anda')

@section('content')
<!-- Breadcrumb -->
<nav class="bg-gray-50 py-3 sm:py-4 mt-16 sm:mt-20 border-b">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <ol class="flex items-center gap-2 text-xs sm:text-sm">
            <li><a href="{{ route('home') }}" class="text-gray-600 hover:text-primary">Beranda</a></li>
            <li class="text-gray-400">/</li>
            <li><a href="{{ route('orders.cart') }}" class="text-gray-600 hover:text-primary">Keranjang</a></li>
            <li class="text-gray-400">/</li>
            <li class="text-gray-900 font-medium">Checkout</li>
        </ol>
    </div>
</nav>

<!-- Checkout Section -->
<section class="py-8 sm:py-12 lg:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-8">Checkout</h1>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-8">
            <!-- Form -->
            <div class="lg:col-span-2">
                <form id="checkout-form" class="bg-white rounded-lg shadow-md p-6 sm:p-8 space-y-6">
                    @csrf

                    <!-- Informasi Pelanggan -->
                    <div>
                        <h2 class="text-lg sm:text-xl font-bold text-gray-900 mb-4 pb-4 border-b">
                            1. Informasi Pelanggan
                        </h2>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap *</label>
                                <input type="text" name="customer_name" required value="{{ old('customer_name', auth()->user()->name ?? '') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary text-sm" placeholder="Nama Anda">
                                <span class="error-message text-red-500 text-xs mt-1"></span>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                                <input type="email" name="customer_email" required value="{{ old('customer_email', auth()->user()->email ?? '') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary text-sm" placeholder="email@example.com">
                                <span class="error-message text-red-500 text-xs mt-1"></span>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon *</label>
                                <input type="tel" name="customer_phone" required value="{{ old('customer_phone') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary text-sm" placeholder="08xxxxxxxxxx">
                                <span class="error-message text-red-500 text-xs mt-1"></span>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Kota *</label>
                                <input type="text" name="customer_city" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary text-sm" placeholder="Kota Anda">
                                <span class="error-message text-red-500 text-xs mt-1"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Alamat Pengiriman -->
                    <div>
                        <h2 class="text-lg sm:text-xl font-bold text-gray-900 mb-4 pb-4 border-b">
                            2. Alamat Pengiriman
                        </h2>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap *</label>
                                <textarea name="customer_address" required rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary text-sm" placeholder="Jalan, No. Rumah, RT/RW"></textarea>
                                <span class="error-message text-red-500 text-xs mt-1"></span>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Kode Pos *</label>
                                <input type="text" name="customer_postal_code" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary text-sm" placeholder="12345">
                                <span class="error-message text-red-500 text-xs mt-1"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Catatan -->
                    <div>
                        <h2 class="text-lg sm:text-xl font-bold text-gray-900 mb-4 pb-4 border-b">
                            3. Catatan Tambahan
                        </h2>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Catatan (Opsional)</label>
                            <textarea name="notes" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary text-sm" placeholder="Catatan khusus untuk pesanan Anda"></textarea>
                        </div>
                    </div>

                    <!-- Metode Pembayaran -->
                    <div>
                        <h2 class="text-lg sm:text-xl font-bold text-gray-900 mb-4 pb-4 border-b">
                            4. Metode Pembayaran
                        </h2>

                        <div class="space-y-3">
                            <!-- Online Payment (Midtrans) -->
                            <label id="label-method-midtrans" class="payment-method-card relative flex items-start p-4 rounded-xl border-2 border-primary bg-primary-50/20 cursor-pointer transition-all hover:bg-primary-50/30">
                                <input type="radio" name="payment_method" value="midtrans" checked class="mt-1 text-primary focus:ring-primary h-4 w-4">
                                <div class="ml-3 flex-1">
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm font-bold text-gray-900 flex items-center gap-2">
                                            💳 Pembayaran Online (Midtrans)
                                        </span>
                                        <span class="text-[10px] font-bold px-2 py-0.5 bg-blue-100 text-blue-800 rounded-full">Otomatis</span>
                                    </div>
                                    <p class="text-xs text-gray-600 mt-1">
                                        QRIS, Transfer Bank / Virtual Account (BCA, Mandiri, BNI, BRI), E-Wallet (GoPay, ShopeePay), dan Kartu Kredit.
                                    </p>
                                    <div class="flex flex-wrap items-center gap-1.5 mt-2">
                                        <span class="px-2 py-0.5 bg-white border border-gray-200 text-[10px] font-semibold text-gray-700 rounded">QRIS</span>
                                        <span class="px-2 py-0.5 bg-white border border-gray-200 text-[10px] font-semibold text-gray-700 rounded">Virtual Account</span>
                                        <span class="px-2 py-0.5 bg-white border border-gray-200 text-[10px] font-semibold text-gray-700 rounded">GoPay</span>
                                        <span class="px-2 py-0.5 bg-white border border-gray-200 text-[10px] font-semibold text-gray-700 rounded">ShopeePay</span>
                                    </div>
                                </div>
                            </label>

                            <!-- Cash on Delivery (COD) -->
                            <label id="label-method-cod" class="payment-method-card relative flex items-start p-4 rounded-xl border-2 border-gray-200 bg-white cursor-pointer transition-all hover:border-amber-400 hover:bg-amber-50/20">
                                <input type="radio" name="payment_method" value="cod" class="mt-1 text-amber-600 focus:ring-amber-500 h-4 w-4">
                                <div class="ml-3 flex-1">
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm font-bold text-gray-900 flex items-center gap-2">
                                            💵 Bayar di Tempat (COD / Cash on Delivery)
                                        </span>
                                        <span class="text-[10px] font-bold px-2 py-0.5 bg-emerald-100 text-emerald-800 rounded-full">Bayar Tunai</span>
                                    </div>
                                    <p class="text-xs text-gray-600 mt-1">
                                        Bayar secara tunai kepada kurir saat pesanan telah sampai di alamat tujuan Anda.
                                    </p>
                                    <div class="mt-2 p-2.5 bg-amber-50/70 border border-amber-200 rounded-lg text-[11px] text-amber-900">
                                        💡 <strong>Tips:</strong> Mohon siapkan uang tunai pas sebesar <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong> saat kurir mengantar barang.
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-md p-6 sticky top-24">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Ringkasan Pesanan</h3>

                    <!-- Items -->
                    <div class="space-y-3 mb-6 max-h-96 overflow-y-auto pb-6 border-b border-gray-200">
                        @foreach($cart as $item)
                        <div class="flex justify-between text-sm">
                            <div>
                                <p class="font-medium text-gray-900">{{ $item['product_name'] }}</p>
                                <p class="text-gray-600 text-xs">{{ $item['quantity'] }}x @ Rp {{ number_format($item['product_price'], 0, ',', '.') }}</p>
                            </div>
                            <p class="font-semibold text-gray-900">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</p>
                        </div>
                        @endforeach
                    </div>

                    <!-- Totals -->
                    <div class="space-y-3 mb-6">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="font-semibold text-gray-900">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Pajak (10%)</span>
                            <span class="font-semibold text-gray-900">Rp {{ number_format($tax, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Ongkir</span>
                            <span class="font-semibold text-gray-900">Rp {{ number_format($shippingCost, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- Total -->
                    <div class="py-4 border-t border-gray-200 flex justify-between items-center mb-6">
                        <span class="font-bold text-gray-900">Total</span>
                        <span class="text-2xl font-bold text-primary">
                            Rp {{ number_format($total, 0, ',', '.') }}
                        </span>
                    </div>

                    <!-- Pay Button -->
                    <button type="button" id="pay-button" class="w-full px-6 py-3 bg-primary text-white font-bold rounded-lg hover:bg-primary-600 transition-colors touch-target disabled:opacity-50 disabled:cursor-not-allowed">
                        Bayar Sekarang
                    </button>

                    <!-- Back to Cart -->
                    <a href="{{ route('orders.cart') }}" class="block text-center mt-3 px-6 py-2 bg-gray-200 text-gray-700 font-medium rounded-lg hover:bg-gray-300 transition-colors text-sm">
                        ← Kembali ke Keranjang
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Load Midtrans SDK -->
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form          = document.getElementById('checkout-form');
    const payButton     = document.getElementById('pay-button');
    const methodRadios  = document.querySelectorAll('input[name="payment_method"]');
    const cardMidtrans  = document.getElementById('label-method-midtrans');
    const cardCod       = document.getElementById('label-method-cod');

    function updatePaymentMethodUI() {
        const selected = document.querySelector('input[name="payment_method"]:checked')?.value || 'midtrans';
        if (selected === 'cod') {
            if (cardCod) {
                cardCod.className = 'payment-method-card relative flex items-start p-4 rounded-xl border-2 border-amber-500 bg-amber-50/30 shadow-sm cursor-pointer transition-all';
            }
            if (cardMidtrans) {
                cardMidtrans.className = 'payment-method-card relative flex items-start p-4 rounded-xl border-2 border-gray-200 bg-white cursor-pointer transition-all hover:bg-gray-50';
            }
            payButton.textContent = 'Buat Pesanan (Bayar di Tempat)';
        } else {
            if (cardMidtrans) {
                cardMidtrans.className = 'payment-method-card relative flex items-start p-4 rounded-xl border-2 border-primary bg-primary-50/20 shadow-sm cursor-pointer transition-all';
            }
            if (cardCod) {
                cardCod.className = 'payment-method-card relative flex items-start p-4 rounded-xl border-2 border-gray-200 bg-white cursor-pointer transition-all hover:border-amber-400 hover:bg-amber-50/20';
            }
            payButton.textContent = 'Bayar Sekarang';
        }
    }

    methodRadios.forEach(radio => {
        radio.addEventListener('change', updatePaymentMethodUI);
    });
    updatePaymentMethodUI();

    // =========================================================================
    // IDEMPOTENCY GUARD & COD / MIDTRANS HANDLING
    // =========================================================================
    let currentSnapToken  = null;
    let currentOrderId    = null;
    let isRequestInFlight = false;

    payButton.addEventListener('click', async function(e) {
        e.preventDefault();

        if (isRequestInFlight) return;

        const selectedMethod = document.querySelector('input[name="payment_method"]:checked')?.value || 'midtrans';

        // Jika online payment dan sudah ada snap token yang aktif, buka kembali popup Midtrans
        if (selectedMethod === 'midtrans' && currentSnapToken && currentOrderId) {
            openSnapPayment(currentSnapToken, currentOrderId);
            return;
        }

        // Validate form
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        // Set flag dan disable button
        isRequestInFlight = true;
        payButton.disabled = true;
        payButton.textContent = selectedMethod === 'cod' ? 'Membuat Pesanan COD...' : 'Memproses Pembayaran...';

        try {
            // Get form data
            const formData = new FormData(form);
            const data = Object.fromEntries(formData);

            // Create order (backend OrderController@createOrder)
            const response = await axios.post('{{ route("orders.create") }}', data);

            if (response.data.success) {
                // Skenario 1: Pesanan COD (Bayar di Tempat)
                if (response.data.is_cod) {
                    payButton.disabled = true;
                    payButton.textContent = 'Pesanan Berhasil! Mengalihkan...';
                    window.location.href = response.data.redirect_url;
                    return;
                }

                // Skenario 2: Pesanan Online (Midtrans)
                currentSnapToken = response.data.snap_token;
                currentOrderId   = response.data.order_id;
                openSnapPayment(currentSnapToken, currentOrderId);
            } else {
                alert('Error: ' + response.data.message);
                resetButton();
            }
        } catch (error) {
            console.error(error);
            alert('Error: ' + (error.response?.data?.message || error.message));
            resetButton();
        } finally {
            isRequestInFlight = false;
        }
    });

    function openSnapPayment(snapToken, orderId) {
        snap.pay(snapToken, {
            onSuccess: function(result) {
                payButton.disabled    = true;
                payButton.textContent = 'Mengarahkan...';
                window.location.href = `{{ route('orders.finish', '') }}/${orderId}`;
            },
            onPending: function(result) {
                payButton.disabled    = true;
                payButton.textContent = 'Mengarahkan...';
                window.location.href = `{{ route('orders.unfinish', '') }}/${orderId}`;
            },
            onError: function(result) {
                payButton.disabled    = true;
                payButton.textContent = 'Mengarahkan...';
                window.location.href = `{{ route('orders.error', '') }}/${orderId}`;
            },
            onClose: function() {
                payButton.disabled    = false;
                payButton.textContent = 'Lanjutkan Pembayaran';
            }
        });
    }

    function resetButton() {
        payButton.disabled = false;
        const selected = document.querySelector('input[name="payment_method"]:checked')?.value || 'midtrans';
        payButton.textContent = selected === 'cod' ? 'Buat Pesanan (Bayar di Tempat)' : 'Bayar Sekarang';
        currentSnapToken = null;
        currentOrderId   = null;
    }
});
</script>
@endsection

