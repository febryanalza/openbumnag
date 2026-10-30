@extends('layouts.app')

@section('title', 'Detail Pesanan - ' . $order->order_number)
@section('description', 'Lihat detail pesanan Anda')

@section('content')
<!-- Breadcrumb -->
<nav class="bg-gray-50 py-3 sm:py-4 mt-16 sm:mt-20 border-b">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <ol class="flex items-center gap-2 text-xs sm:text-sm">
            <li><a href="{{ route('home') }}" class="text-gray-600 hover:text-primary">Beranda</a></li>
            <li class="text-gray-400">/</li>
            <li class="text-gray-900 font-medium">Detail Pesanan</li>
        </ol>
    </div>
</nav>

<!-- Order Detail Section -->
<section class="py-8 sm:py-12 lg:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2">
                {{-- Tracking Card Ala Shopee --}}
                @include('orders.partials.tracking_card', ['order' => $order])

                <!-- Order Header -->
                <div class="bg-white rounded-lg shadow-md p-6 sm:p-8 mb-6">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 pb-6 border-b border-gray-200">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Nomor Pesanan</p>
                            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">{{ $order->order_number }}</h1>
                        </div>
                        <div class="flex items-center gap-2 flex-wrap">
                            @if($order->isCod())
                            <span class="px-3 py-1 bg-amber-100 text-amber-800 rounded-full font-semibold text-xs">
                                💵 Cash on Delivery (COD)
                            </span>
                            @else
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full font-semibold text-xs">
                                💳 {{ strtoupper($order->payment_method ?? 'Midtrans') }}
                            </span>
                            @endif
                            <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full font-semibold text-xs">
                                {{ $order->status_badge['label'] }}
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 text-sm">
                        <div>
                            <p class="text-gray-600 mb-1">Tanggal Pesanan</p>
                            <p class="font-semibold text-gray-900">{{ $order->created_at->format('d M Y') }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600 mb-1">Waktu</p>
                            <p class="font-semibold text-gray-900">{{ $order->created_at->format('H:i') }}</p>
                        </div>
                        @if($order->paid_at)
                        <div>
                            <p class="text-gray-600 mb-1">Waktu Pembayaran</p>
                            <p class="font-semibold text-gray-900">{{ $order->paid_at->format('d M Y H:i') }}</p>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Customer Info -->
                <div class="bg-white rounded-lg shadow-md p-6 sm:p-8 mb-6">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">Informasi Pelanggan</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Nama</p>
                            <p class="font-semibold text-gray-900">{{ $order->customer_name }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Email</p>
                            <p class="font-semibold text-gray-900">{{ $order->customer_email }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Nomor Telepon</p>
                            <p class="font-semibold text-gray-900">{{ $order->customer_phone }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Kota</p>
                            <p class="font-semibold text-gray-900">{{ $order->customer_city }}</p>
                        </div>
                    </div>

                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <p class="text-sm text-gray-600 mb-2">Alamat Pengiriman</p>
                        <p class="font-semibold text-gray-900">
                            {{ $order->customer_address }}<br>
                            {{ $order->customer_city }}, {{ $order->customer_postal_code }}
                        </p>
                    </div>

                    @if($order->notes)
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <p class="text-sm text-gray-600 mb-2">Catatan Pesanan</p>
                        <p class="text-gray-900">{{ $order->notes }}</p>
                    </div>
                    @endif
                </div>

                <!-- Order Items -->
                <div class="bg-white rounded-lg shadow-md p-6 sm:p-8 mb-6">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">Detail Produk</h2>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 border-b">
                                <tr>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-700">Produk</th>
                                    <th class="px-4 py-3 text-center font-semibold text-gray-700">Harga</th>
                                    <th class="px-4 py-3 text-center font-semibold text-gray-700">Qty</th>
                                    <th class="px-4 py-3 text-right font-semibold text-gray-700">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @foreach($order->items as $item)
                                <tr>
                                    <td class="px-4 py-4">
                                        <p class="font-semibold text-gray-900">{{ $item->product_name }}</p>
                                        @if($item->catalog)
                                        <p class="text-xs text-gray-600 mt-1">SKU: {{ $item->catalog->sku ?? '-' }}</p>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 text-center">Rp {{ number_format($item->product_price, 0, ',', '.') }}</td>
                                    <td class="px-4 py-4 text-center">{{ $item->quantity }}</td>
                                    <td class="px-4 py-4 text-right font-semibold text-gray-900">
                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <!-- Payment Summary -->
                <div class="bg-white rounded-lg shadow-md p-6 mb-6 sticky top-24">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Ringkasan Pembayaran</h3>

                    <div class="space-y-3 mb-6 pb-6 border-b border-gray-200">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="font-semibold text-gray-900">
                                Rp {{ number_format($order->subtotal, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Pajak (10%)</span>
                            <span class="font-semibold text-gray-900">
                                Rp {{ number_format($order->tax, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Ongkir</span>
                            <span class="font-semibold text-gray-900">
                                Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}
                            </span>
                        </div>
                        @if($order->discount_amount > 0)
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Diskon</span>
                            <span class="font-semibold text-red-600">
                                -Rp {{ number_format($order->discount_amount, 0, ',', '.') }}
                            </span>
                        </div>
                        @endif
                    </div>

                    <div class="py-4 mb-6 flex justify-between items-center">
                        <span class="font-bold text-gray-900">Total</span>
                        <span class="text-2xl font-bold text-primary">
                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                        </span>
                    </div>

                    <!-- Payment Status -->
                    <div class="bg-gray-50 rounded-lg p-4 mb-4 border border-gray-100">
                        <p class="text-xs text-gray-500 mb-1 font-semibold uppercase">Status Pesanan</p>
                        <p class="text-sm font-bold text-gray-900">{{ $order->status_badge['label'] }}</p>
                    </div>

                    <!-- Payment Method Info -->
                    @if($order->isCod())
                    <div class="bg-amber-50 border border-amber-200 rounded-lg p-4 mb-4">
                        <p class="text-xs text-amber-700 mb-1 font-semibold uppercase">Metode Pembayaran</p>
                        <p class="text-sm font-bold text-amber-900 flex items-center gap-1.5">
                            💵 Bayar di Tempat (COD)
                        </p>
                        <p class="text-xs text-amber-800 mt-2 leading-relaxed">
                            Mohon siapkan uang tunai pas sebesar <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong> saat kurir mengantarkan pesanan ke alamat Anda.
                        </p>
                    </div>
                    @else
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                        <p class="text-xs text-blue-600 mb-1 font-semibold uppercase">Metode Pembayaran</p>
                        <p class="text-sm font-bold text-blue-900 flex items-center gap-1.5">
                            💳 Pembayaran Online ({{ strtoupper($order->payment_method ?? 'Midtrans') }})
                        </p>
                    </div>
                    @endif

                    @if($order->transaction_id)
                    <div class="bg-gray-50 rounded-lg p-4 mb-4">
                        <p class="text-xs text-gray-600 mb-1">ID Transaksi</p>
                        <p class="text-sm font-mono font-semibold text-gray-900 break-all">{{ $order->transaction_id }}</p>
                    </div>
                    @endif

                    <!-- Action Buttons -->
                    @if($order->canBePaid())
                    <a href="{{ route('orders.checkout') }}" class="w-full block text-center px-4 py-2.5 bg-primary text-white font-semibold rounded-lg hover:bg-primary-600 transition-colors text-sm mb-2">
                        Selesaikan Pembayaran
                    </a>
                    @endif

                    <a href="{{ route('orders.cart') }}" class="w-full block text-center px-4 py-2.5 bg-gray-200 text-gray-700 font-semibold rounded-lg hover:bg-gray-300 transition-colors text-sm">
                        Lanjut Belanja
                    </a>
                </div>

                <!-- Contact -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                            <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                        </svg>
                        Butuh Bantuan?
                    </h3>
                    <p class="text-sm text-gray-600 mb-4">
                        Jika Anda memiliki pertanyaan tentang pesanan ini, hubungi kami melalui WhatsApp atau email.
                    </p>
                    <a href="https://wa.me/62812345678?text=Halo%20saya%20mempunyai%20pertanyaan%20tentang%20pesanan%20{{ $order->order_number }}" target="_blank" class="w-full block text-center px-4 py-2.5 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700 transition-colors text-sm">
                        💬 WhatsApp Support
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
