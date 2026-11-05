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
                <!-- Order Header -->
                <div class="bg-white rounded-lg shadow-md p-6 sm:p-8 mb-6">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 pb-6 border-b border-gray-200">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Nomor Pesanan</p>
                            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">{{ $order->order_number }}</h1>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="px-4 py-2 bg-{{ $order->status_badge['color'] }}-100 text-{{ $order->status_badge['color'] }}-700 rounded-full font-semibold">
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

                <!-- Tracking Status Card -->
                <div class="bg-white rounded-lg shadow-md p-6 sm:p-8 mb-6 border-l-4 border-primary">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-4">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-primary">Status Tracking Pengiriman</span>
                            <div class="flex items-center gap-3 mt-1">
                                <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $order->tracking_badge['badge_class'] ?? 'bg-amber-100 text-amber-800' }}">
                                    {{ $order->tracking_badge['label'] }}
                                </span>
                                <span class="text-xs text-gray-500">• Tahap {{ $order->tracking_step }} dari 5</span>
                            </div>
                        </div>

                        <a href="{{ route('orders.track', ['order_number' => $order->order_number]) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-50 hover:bg-blue-100 text-blue-700 font-bold text-xs rounded-lg border border-blue-200 transition-colors shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                            Lacak Pesanan Lengkap
                        </a>
                    </div>

                    <!-- Stepper Mini -->
                    @php
                        $currStep = $order->tracking_step;
                        $stepsList = [
                            1 => 'Menunggu Konfirmasi',
                            2 => 'Pesanan Diterima',
                            3 => 'Pesanan Disiapkan',
                            4 => 'Pesanan Diantar',
                            5 => 'Pesanan Selesai'
                        ];
                    @endphp
                    <div class="grid grid-cols-2 sm:grid-cols-5 gap-2 mt-4 pt-4 border-t border-gray-100">
                        @foreach($stepsList as $num => $title)
                            @php $isDone = ($currStep >= $num); $isAct = ($currStep === $num); @endphp
                            <div class="p-2.5 rounded-lg {{ $isAct ? 'bg-primary/10 border border-primary/30' : ($isDone ? 'bg-emerald-50 text-emerald-800' : 'bg-gray-50 text-gray-400') }}">
                                <span class="text-[10px] font-bold block {{ $isAct ? 'text-primary' : ($isDone ? 'text-emerald-700' : 'text-gray-400') }}">Tahap {{ $num }}</span>
                                <span class="text-xs font-semibold block leading-tight mt-0.5 {{ $isAct ? 'text-gray-900 font-bold' : '' }}">{{ $title }}</span>
                            </div>
                        @endforeach
                    </div>

                    @if($order->shipping_courier || $order->tracking_number)
                    <div class="mt-4 pt-4 border-t border-gray-100 flex flex-wrap items-center justify-between gap-3 text-xs">
                        <div>
                            <span class="text-gray-500">Ekspedisi:</span>
                            <span class="font-bold text-gray-800 ml-1">{{ $order->shipping_courier ?: 'Kurir Nagari / Toko' }}</span>
                        </div>
                        @if($order->tracking_number)
                        <div>
                            <span class="text-gray-500">Resi:</span>
                            <span class="font-mono font-bold text-blue-900 bg-blue-50 px-2 py-0.5 rounded border border-blue-200 ml-1">{{ $order->tracking_number }}</span>
                        </div>
                        @endif
                    </div>
                    @endif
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
                    @if($order->isCod())
                    <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 mb-4">
                        <div class="flex items-center justify-between mb-1">
                            <p class="text-xs text-amber-700 font-bold uppercase tracking-wider">Metode Pembayaran</p>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $order->isPaid() ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-200 text-amber-900' }}">
                                {{ $order->status_badge['label'] }}
                            </span>
                        </div>
                        <p class="text-sm font-bold text-gray-900 flex items-center gap-1.5 mt-1">
                            💵 Bayar di Tempat (COD)
                        </p>
                        <p class="text-xs text-amber-900 mt-2 leading-relaxed">
                            @if($order->isPaid())
                                <span class="text-emerald-700 font-semibold">✓ Pembayaran COD telah lunas.</span> Uang tunai telah diterima saat serah terima barang.
                            @else
                                Mohon siapkan uang tunai pas sebesar <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong> untuk diserahkan kepada kurir/penjual saat pesanan tiba.
                            @endif
                        </p>
                    </div>
                    @else
                    <div class="bg-blue-50 rounded-lg p-4 mb-4">
                        <p class="text-xs text-blue-600 mb-1 font-semibold">STATUS PEMBAYARAN</p>
                        <p class="text-sm font-bold text-blue-900">{{ $order->status_badge['label'] }}</p>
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
