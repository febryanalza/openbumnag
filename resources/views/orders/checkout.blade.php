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
                                <input type="text" name="customer_name" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary text-sm" placeholder="Nama Anda">
                                <span class="error-message text-red-500 text-xs mt-1"></span>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                                <input type="email" name="customer_email" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary text-sm" placeholder="email@example.com">
                                <span class="error-message text-red-500 text-xs mt-1"></span>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon *</label>
                                <input type="tel" name="customer_phone" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary text-sm" placeholder="08xxxxxxxxxx">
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

                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 text-sm">
                            <p class="text-blue-700 font-medium">💳 Pembayaran melalui Midtrans</p>
                            <p class="text-blue-600 text-xs mt-1">Anda akan dialihkan ke halaman pembayaran Midtrans setelah mengklik tombol "Bayar Sekarang"</p>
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
    const form = document.getElementById('checkout-form');
    const payButton = document.getElementById('pay-button');

    payButton.addEventListener('click', async function(e) {
        e.preventDefault();

        // Validate form
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        // Disable button
        payButton.disabled = true;
        payButton.textContent = 'Memproses...';

        try {
            // Get form data
            const formData = new FormData(form);
            const data = Object.fromEntries(formData);

            // Create order
            const response = await axios.post('{{ route("orders.create") }}', data);

            if (response.data.success) {
                // Trigger Midtrans Snap
                snap.pay(response.data.snap_token, {
                    onSuccess: function(result) {
                        // Payment success - redirect to finish page
                        window.location.href = `{{ route('orders.finish', '') }}/${response.data.order_id}`;
                    },
                    onPending: function(result) {
                        // Payment pending - redirect to unfinish page
                        window.location.href = `{{ route('orders.unfinish', '') }}/${response.data.order_id}`;
                    },
                    onError: function(result) {
                        // Payment error - redirect to error page
                        window.location.href = `{{ route('orders.error', '') }}/${response.data.order_id}`;
                    },
                    onClose: function() {
                        // Customer close payment popup
                        payButton.disabled = false;
                        payButton.textContent = 'Bayar Sekarang';
                    }
                });
            } else {
                alert('Error: ' + response.data.message);
                payButton.disabled = false;
                payButton.textContent = 'Bayar Sekarang';
            }
        } catch (error) {
            console.error(error);
            alert('Error: ' + (error.response?.data?.message || error.message));
            payButton.disabled = false;
            payButton.textContent = 'Bayar Sekarang';
        }
    });
});
</script>
@endsection
