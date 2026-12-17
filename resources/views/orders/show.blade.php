@extends('layouts.app')

@section('title', 'Detail & Tracking Pesanan #' . $order->order_number)
@section('description', 'Informasi lengkap dan status perjalanan pesanan #' . $order->order_number)

@section('content')
@php
    $trackingBadge = $order->tracking_badge;
    $paymentBadge = $order->status_badge;
    $currentStep = $order->tracking_step;
    $isCancelled = ($order->tracking_status === 'dibatalkan' || in_array($order->status, ['failed', 'cancelled']));

    $steps = [
        1 => ['key' => 'menunggu konfirmasi', 'name' => 'Menunggu Konfirmasi', 'desc' => 'Menunggu konfirmasi penjual', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
        2 => ['key' => 'pesanan diterima', 'name' => 'Pesanan Diterima', 'desc' => 'Toko menerima pesanan', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
        3 => ['key' => 'pesanan di siapkan', 'name' => 'Pesanan Disiapkan', 'desc' => 'Produk sedang dikemas', 'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
        4 => ['key' => 'pesanan di antar', 'name' => 'Pesanan Diantar', 'desc' => 'Sedang dalam pengiriman', 'icon' => 'M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0'],
        5 => ['key' => 'pesanan selesai', 'name' => 'Pesanan Selesai', 'desc' => 'Pesanan diterima pembeli', 'icon' => 'M5 13l4 4L19 7'],
    ];

    $progressPercent = match($currentStep) {
        1 => 10,
        2 => 32,
        3 => 55,
        4 => 78,
        5 => 100,
        default => 0,
    };

    $histories = $order->status_history ?: [
        [
            'status' => 'menunggu konfirmasi',
            'title'  => 'Pesanan Dibuat',
            'time'   => $order->created_at->format('Y-m-d H:i:s'),
            'note'   => 'Pesanan berhasil dibuat dan menunggu konfirmasi pembayaran/penjual.',
            'actor'  => $order->customer_name,
        ]
    ];

    $waNumber = preg_replace('/[^0-9]/', '', $globalSettings['contact_whatsapp'] ?? '6281234567890');
@endphp

<!-- Top Navigation & Breadcrumb -->
<div class="bg-gradient-to-b from-primary-50/60 via-white to-gray-50 pt-28 sm:pt-32 pb-6 border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <nav class="flex items-center gap-2 text-xs sm:text-sm text-gray-500">
                <a href="{{ route('home') }}" class="hover:text-primary transition-colors">Beranda</a>
                <span>/</span>
                <a href="{{ route('pesanan-saya') }}" class="hover:text-primary transition-colors">Pesanan Saya</a>
                <span>/</span>
                <span class="text-gray-900 font-semibold font-mono">#{{ $order->order_number }}</span>
            </nav>

            <a href="{{ route('pesanan-saya') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white border border-gray-200 text-gray-700 hover:text-primary hover:border-primary/30 text-xs sm:text-sm font-semibold shadow-sm transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span>Kembali ke Pesanan Saya</span>
            </a>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 space-y-8">
    @if(session('success'))
    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium flex items-center gap-3">
        <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    <!-- ========================================================== -->
    <!-- BAGIAN 1: SEMUA INFORMASI TERKAIT PESANAN                   -->
    <!-- ========================================================== -->
    <section aria-labelledby="order-info-heading" class="space-y-6">
        <!-- Main Order Banner Card -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="p-6 sm:p-8 bg-gradient-to-r from-gray-900 via-[#2C1408] to-gray-900 text-white flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div>
                    <div class="flex flex-wrap items-center gap-2.5 mb-2">
                        <span class="text-[11px] uppercase tracking-wider text-secondary font-bold bg-secondary/15 px-3 py-1 rounded-full border border-secondary/30">
                            Informasi Pesanan
                        </span>
                        <span class="text-xs text-gray-300">
                            Dipesan pada {{ $order->created_at->translatedFormat('d F Y, H:i') }} WIB
                        </span>
                    </div>

                    <div class="flex items-center gap-3">
                        <h1 id="order-info-heading" class="text-2xl sm:text-3xl font-extrabold tracking-tight font-mono text-white">
                            #{{ $order->order_number }}
                        </h1>
                        <button type="button"
                                onclick="navigator.clipboard.writeText('{{ $order->order_number }}'); alert('Nomor pesanan disalin!');"
                                class="p-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-gray-200 hover:text-white transition-colors"
                                title="Salin Nomor Pesanan">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                        </button>
                    </div>

                    <div class="flex flex-wrap items-center gap-x-5 gap-y-1 text-xs sm:text-sm text-gray-300 mt-2">
                        <span>Penerima: <strong class="text-white">{{ $order->customer_name }}</strong></span>
                        <span>•</span>
                        <span>Metode Bayar: <strong class="text-white uppercase">{{ $order->isCod() ? 'COD (Bayar di Tempat)' : ($order->payment_method ?: 'Midtrans') }}</strong></span>
                        @if($order->paid_at)
                        <span>•</span>
                        <span>Dibayar: <strong class="text-emerald-300">{{ $order->paid_at->translatedFormat('d M Y, H:i') }} WIB</strong></span>
                        @endif
                    </div>
                </div>

                <!-- Status & Primary Quick Actions -->
                <div class="flex flex-wrap items-center gap-3">
                    <!-- Payment Status Pill -->
                    <div class="px-4 py-2 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 text-xs sm:text-sm font-bold">
                        @if($order->isPaid())
                            <span class="text-emerald-300">✓ Pembayaran: {{ $paymentBadge['label'] }}</span>
                        @elseif($order->isCod())
                            <span class="text-amber-300">💵 {{ $paymentBadge['label'] }}</span>
                        @else
                            <span class="text-amber-300">⏳ Pembayaran: {{ $paymentBadge['label'] }}</span>
                        @endif
                    </div>

                    <!-- Tracking Status Pill -->
                    <a href="#tracking-pesanan"
                       class="px-4 py-2 rounded-2xl bg-white/15 hover:bg-white/25 backdrop-blur-md border border-white/20 text-white flex items-center gap-2 text-xs sm:text-sm font-bold transition-colors">
                        <span class="w-2.5 h-2.5 rounded-full {{ $trackingBadge['dot_class'] ?? 'bg-secondary' }} animate-pulse"></span>
                        <span>{{ $trackingBadge['label'] }}</span>
                    </a>

                    @if($order->canBePaid())
                    <a href="{{ route('orders.checkout') }}"
                       class="px-5 py-2.5 rounded-2xl bg-primary hover:bg-primary-600 text-white font-bold text-xs sm:text-sm shadow-lg transition-all">
                        Bayar Sekarang →
                    </a>
                    @endif

                    @if($order->tracking_status === 'pesanan di antar')
                        @auth
                            @if(Auth::id() === $order->user_id || Auth::user()->email === $order->customer_email || Auth::user()->canAccessAdmin())
                            <form action="{{ route('orders.confirm-received', $order->id) }}" method="POST" onsubmit="return confirm('Apakah pesanan ini telah Anda terima dengan baik?');">
                                @csrf
                                <button type="submit"
                                        class="px-5 py-2.5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm shadow-lg transition-all flex items-center gap-1.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    <span>Konfirmasi Pesanan Diterima</span>
                                </button>
                            </form>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>

            <!-- Detailed Information Grid -->
            <div class="p-6 sm:p-8 grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-8">
                <!-- Left 2 Columns: Ordered Items List & Buyer Info -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Ordered Products Card -->
                    <div class="rounded-2xl border border-gray-200 overflow-hidden">
                        <div class="px-5 py-4 bg-gray-50 border-b border-gray-200 flex items-center justify-between">
                            <h2 class="text-sm sm:text-base font-bold text-gray-900 flex items-center gap-2">
                                <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                </svg>
                                <span>Daftar Produk yang Dipesan</span>
                            </h2>
                            <span class="text-xs font-semibold text-gray-500">{{ $order->items->count() }} Produk</span>
                        </div>

                        <div class="divide-y divide-gray-100 bg-white">
                            @foreach($order->items as $item)
                            <div class="p-4 sm:p-5 flex flex-col xs:flex-row xs:items-center justify-between gap-4">
                                <div class="flex items-start sm:items-center gap-4 min-w-0">
                                    @if($item->catalog && $item->catalog->featured_image)
                                        <a href="{{ route('catalogs.show', $item->catalog->slug) }}" class="flex-shrink-0">
                                            <img src="{{ Storage::url($item->catalog->featured_image) }}"
                                                 alt="{{ $item->product_name }}"
                                                 class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl object-cover border border-gray-100" />
                                        </a>
                                    @else
                                        <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-orange-50 text-primary/35 flex items-center justify-center flex-shrink-0">
                                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                            </svg>
                                        </div>
                                    @endif

                                    <div class="min-w-0">
                                        @if($item->catalog?->umkm)
                                        <p class="text-[11px] font-bold uppercase tracking-wider text-amber-700 mb-0.5">
                                            🏪 {{ $item->catalog->umkm->name }}
                                        </p>
                                        @endif

                                        <h3 class="text-sm sm:text-base font-bold text-gray-900">
                                            @if($item->catalog)
                                                <a href="{{ route('catalogs.show', $item->catalog->slug) }}" class="hover:text-primary transition-colors">
                                                    {{ $item->product_name }}
                                                </a>
                                            @else
                                                {{ $item->product_name }}
                                            @endif
                                        </h3>

                                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-gray-500 mt-1">
                                            <span>Harga Satuan: <strong class="text-gray-700">Rp {{ number_format($item->product_price, 0, ',', '.') }}</strong></span>
                                            <span>•</span>
                                            <span>Jumlah: <strong class="text-gray-700">{{ $item->quantity }} {{ $item->catalog?->unit ?? 'item' }}</strong></span>
                                            @if($item->catalog?->sku)
                                            <span>•</span>
                                            <span>SKU: <span class="font-mono">{{ $item->catalog->sku }}</span></span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="text-left xs:text-right flex-shrink-0 pl-20 xs:pl-0">
                                    <span class="block text-[11px] text-gray-400">Subtotal</span>
                                    <span class="text-sm sm:text-base font-extrabold text-gray-900">
                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Customer & Delivery Address Details -->
                    <div class="rounded-2xl border border-gray-200 bg-white overflow-hidden">
                        <div class="px-5 py-4 bg-gray-50 border-b border-gray-200">
                            <h2 class="text-sm sm:text-base font-bold text-gray-900 flex items-center gap-2">
                                <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span>Informasi Penerima & Alamat Pengiriman</span>
                            </h2>
                        </div>

                        <div class="p-5 sm:p-6 grid grid-cols-1 sm:grid-cols-2 gap-5 text-sm">
                            <div>
                                <p class="text-xs text-gray-500 mb-1">Nama Penerima</p>
                                <p class="font-bold text-gray-900">{{ $order->customer_name }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 mb-1">Nomor Telepon / WhatsApp</p>
                                <p class="font-bold text-gray-900">{{ $order->customer_phone }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 mb-1">Alamat Email</p>
                                <p class="font-semibold text-gray-800 break-all">{{ $order->customer_email }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 mb-1">Kota & Kode Pos</p>
                                <p class="font-semibold text-gray-800">
                                    {{ $order->customer_city }}{{ $order->customer_postal_code ? ', ' . $order->customer_postal_code : '' }}
                                </p>
                            </div>
                            <div class="sm:col-span-2 pt-4 border-t border-gray-100">
                                <p class="text-xs text-gray-500 mb-1">Alamat Lengkap Pengiriman</p>
                                <p class="font-semibold text-gray-900 leading-relaxed">
                                    {{ $order->customer_address }}
                                </p>
                            </div>

                            @if($order->notes)
                            <div class="sm:col-span-2 pt-4 border-t border-gray-100">
                                <p class="text-xs text-gray-500 mb-1">Catatan Pesanan</p>
                                <p class="text-sm text-gray-800 bg-gray-50 p-3 rounded-xl border border-gray-100 whitespace-pre-line">{{ $order->notes }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Right Column: Payment Breakdown & Transaction Info -->
                <div class="space-y-6">
                    <div class="rounded-2xl border border-gray-200 bg-gray-50/60 p-5 sm:p-6">
                        <h2 class="text-sm sm:text-base font-bold text-gray-900 mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/>
                            </svg>
                            <span>Rincian Pembayaran</span>
                        </h2>

                        <div class="space-y-3 pb-4 border-b border-gray-200 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Subtotal Produk</span>
                                <span class="font-semibold text-gray-900">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Pajak</span>
                                <span class="font-semibold text-gray-900">Rp {{ number_format($order->tax, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Ongkos Kirim</span>
                                <span class="font-semibold text-gray-900">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                            </div>
                            @if($order->discount_amount > 0)
                            <div class="flex justify-between">
                                <span class="text-gray-600">Diskon</span>
                                <span class="font-semibold text-emerald-600">-Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
                            </div>
                            @endif
                        </div>

                        <div class="py-4 flex justify-between items-center border-b border-gray-200">
                            <span class="font-bold text-gray-900">Total Pembayaran</span>
                            <span class="text-xl sm:text-2xl font-black text-primary">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </span>
                        </div>

                        <!-- Payment Method Details -->
                        <div class="mt-4 space-y-3 text-xs sm:text-sm">
                            <div class="flex items-center justify-between">
                                <span class="text-gray-500">Metode Pembayaran</span>
                                <span class="font-bold text-gray-900 uppercase">
                                    {{ $order->isCod() ? 'COD (Bayar di Tempat)' : ($order->payment_method ?: 'Midtrans') }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-gray-500">Status Pembayaran</span>
                                <span class="font-bold {{ $order->isPaid() ? 'text-emerald-700' : 'text-amber-700' }}">
                                    {{ $paymentBadge['label'] }}
                                </span>
                            </div>
                            @if($order->transaction_id)
                            <div class="pt-2 border-t border-gray-200">
                                <span class="block text-xs text-gray-500 mb-1">ID Transaksi</span>
                                <span class="block font-mono text-xs font-semibold text-gray-900 bg-white px-3 py-2 rounded-xl border border-gray-200 break-all">
                                    {{ $order->transaction_id }}
                                </span>
                            </div>
                            @endif
                        </div>

                        @if($order->isCod())
                        <div class="mt-4 p-4 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-900 leading-relaxed">
                            @if($order->isPaid())
                                <strong class="text-emerald-700">✓ Pembayaran COD Lunas.</strong> Uang tunai telah diterima saat serah terima paket.
                            @else
                                Mohon siapkan uang tunai sebesar <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong> saat kurir mengantarkan pesanan ke alamat Anda.
                            @endif
                        </div>
                        @endif

                        @if($order->canBePaid())
                        <a href="{{ route('orders.checkout') }}"
                           class="mt-5 w-full inline-flex items-center justify-center gap-2 px-4 py-3 bg-primary hover:bg-primary-600 text-white font-bold text-sm rounded-xl shadow transition-all">
                            <span>Selesaikan Pembayaran</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </a>
                        @endif
                    </div>

                    <!-- Need Help Card -->
                    <div class="rounded-2xl border border-emerald-200 bg-emerald-50/70 p-5 text-center">
                        <h3 class="text-sm font-bold text-emerald-950 mb-1">Butuh Bantuan Terkait Pesanan Ini?</h3>
                        <p class="text-xs text-emerald-800 mb-3.5">
                            Hubungi layanan pelanggan BUMNag jika ada pertanyaan mengenai produk atau pengiriman pesanan ini.
                        </p>
                        <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Halo Admin BUMNag, saya ingin menanyakan pesanan dengan nomor #' . $order->order_number) }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex items-center justify-center gap-2 w-full px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm rounded-xl shadow-sm transition-all">
                            <span>💬 Hubungi via WhatsApp</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================== -->
    <!-- BAGIAN 2 (DI BAWAHNYA): TRACKING PERJALANAN PESANAN        -->
    <!-- ========================================================== -->
    <section id="tracking-pesanan" aria-labelledby="order-tracking-heading" class="bg-white rounded-3xl shadow-sm border border-gray-200 overflow-hidden">
        <!-- Tracking Header -->
        <div class="p-6 sm:p-8 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-primary/10 text-primary flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                    </svg>
                </div>
                <div>
                    <h2 id="order-tracking-heading" class="text-xl sm:text-2xl font-extrabold text-gray-900">
                        Tracking Pesanan
                    </h2>
                    <p class="text-xs sm:text-sm text-gray-500 mt-0.5">
                        Status tahapan pengiriman dan riwayat perjalanan pesanan <span class="font-mono font-semibold text-gray-700">#{{ $order->order_number }}</span>
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2.5">
                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs sm:text-sm font-bold border {{ $trackingBadge['badge_class'] ?? 'bg-amber-100 text-amber-800' }}">
                    <span class="w-2.5 h-2.5 rounded-full {{ $trackingBadge['dot_class'] ?? 'bg-amber-500' }}"></span>
                    {{ $trackingBadge['label'] }}
                </span>
                @if(!$isCancelled)
                <span class="text-xs font-semibold text-gray-500 bg-gray-100 px-3 py-2 rounded-full">
                    Tahap {{ $currentStep }} / 5
                </span>
                @endif
            </div>
        </div>

        <!-- Visual 5-Step Progress Stepper -->
        <div class="p-6 sm:p-10 border-b border-gray-100 bg-gray-50/50">
            @if($isCancelled)
                <div class="p-6 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 flex items-start gap-4">
                    <div class="w-10 h-10 rounded-xl bg-rose-100 flex items-center justify-center flex-shrink-0 text-rose-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-base sm:text-lg text-rose-900">Pesanan Dibatalkan</h3>
                        <p class="text-xs sm:text-sm text-rose-700 mt-1">
                            Pesanan ini tidak dilanjutkan atau telah dibatalkan. Silakan lihat catatan riwayat di bawah atau hubungi admin jika membutuhkan bantuan.
                        </p>
                    </div>
                </div>
            @else
                <div class="relative py-2">
                    <!-- Desktop Horizontal Progress Bar -->
                    <div class="hidden md:block absolute top-6 left-12 right-12 h-2 bg-gray-200 rounded-full z-0">
                        <div class="h-full bg-gradient-to-r from-amber-500 via-primary to-emerald-500 rounded-full transition-all duration-700"
                             style="width: {{ $progressPercent }}%;"></div>
                    </div>

                    <!-- Step Nodes -->
                    <div class="grid grid-cols-1 md:grid-cols-5 gap-5 md:gap-3 relative z-10">
                        @foreach($steps as $stepNum => $step)
                            @php
                                $isPassed = ($currentStep >= $stepNum);
                                $isCurrent = ($currentStep === $stepNum);
                            @endphp
                            <div class="flex md:flex-col items-center md:text-center gap-4 md:gap-3">
                                <div class="w-12 h-12 rounded-2xl flex items-center justify-center transition-all duration-300 flex-shrink-0 shadow-sm
                                    {{ $isCurrent ? 'bg-primary text-white ring-4 ring-primary/20 scale-110' : ($isPassed ? 'bg-emerald-500 text-white' : 'bg-white text-gray-400 border-2 border-gray-200') }}">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $step['icon'] }}"/>
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-[11px] font-bold uppercase tracking-wider {{ $isCurrent ? 'text-primary' : ($isPassed ? 'text-emerald-700' : 'text-gray-400') }}">
                                        Tahap {{ $stepNum }}
                                    </p>
                                    <h3 class="text-sm font-bold {{ $isCurrent ? 'text-gray-900 font-extrabold' : ($isPassed ? 'text-gray-800' : 'text-gray-400') }}">
                                        {{ $step['name'] }}
                                    </h3>
                                    <p class="text-xs text-gray-500 hidden md:block mt-0.5">{{ $step['desc'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Logistics Info & Chronological Tracking Timeline -->
        <div class="p-6 sm:p-8 grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-8">
            <!-- Left Column: Courier, Tracking Number & Seller Note -->
            <div class="space-y-4">
                <div class="p-5 rounded-2xl bg-gradient-to-br from-blue-50 to-indigo-50 border border-blue-100">
                    <div class="flex items-center gap-3.5 mb-3">
                        <div class="w-11 h-11 rounded-xl bg-blue-600 text-white flex items-center justify-center flex-shrink-0 shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-[11px] uppercase font-bold text-blue-700 tracking-wider">Kurir / Ekspedisi</p>
                            <p class="text-base font-extrabold text-gray-900">
                                {{ $order->shipping_courier ?: 'Kurir Nagari / Toko Terkait' }}
                            </p>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-blue-200/60">
                        <p class="text-xs text-gray-600 mb-1">Nomor Resi Pengiriman:</p>
                        @if($order->tracking_number)
                        <div class="flex items-center justify-between gap-2 bg-white px-3 py-2 rounded-xl border border-blue-200">
                            <span class="font-mono text-sm font-bold text-blue-900 truncate">{{ $order->tracking_number }}</span>
                            <button type="button"
                                    onclick="navigator.clipboard.writeText('{{ $order->tracking_number }}'); alert('Nomor resi disalin!');"
                                    class="text-xs font-bold text-blue-600 hover:text-blue-800 flex-shrink-0">
                                Salin
                            </button>
                        </div>
                        @else
                        <p class="text-xs text-gray-500 italic">Nomor resi belum tersedia / pengiriman lokal toko.</p>
                        @endif
                    </div>
                </div>

                @if($order->tracking_notes)
                <div class="p-5 rounded-2xl bg-amber-50 border border-amber-200">
                    <p class="text-xs font-bold uppercase tracking-wider text-amber-800 mb-1.5 flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Catatan Pengiriman Penjual</span>
                    </p>
                    <p class="text-sm text-amber-950 leading-relaxed">{{ $order->tracking_notes }}</p>
                </div>
                @endif
            </div>

            <!-- Right 2 Columns: Chronological Timeline -->
            <div class="lg:col-span-2">
                <h3 class="text-base font-bold text-gray-900 mb-5 flex items-center gap-2">
                    <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Riwayat Perjalanan Pesanan</span>
                </h3>

                <div class="relative border-l-2 border-gray-200 ml-3 space-y-6">
                    @foreach(array_reverse($histories) as $idx => $event)
                        @php $isLatest = ($idx === 0); @endphp
                        <div class="relative pl-6">
                            <div class="absolute -left-[9px] top-1.5 w-4 h-4 rounded-full border-2 border-white {{ $isLatest ? 'bg-primary ring-4 ring-primary/20' : 'bg-gray-400' }}"></div>

                            <div class="bg-gray-50/80 border {{ $isLatest ? 'border-primary/25 bg-primary-50/30' : 'border-gray-100' }} rounded-2xl p-4">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="text-sm font-extrabold {{ $isLatest ? 'text-primary' : 'text-gray-900' }}">
                                        {{ $event['title'] ?? ucwords($event['status'] ?? 'Pembaruan Status') }}
                                    </span>
                                    @if(!empty($event['time']))
                                    <span class="text-xs text-gray-500 font-mono">
                                        {{ \Carbon\Carbon::parse($event['time'])->translatedFormat('d M Y, H:i') }} WIB
                                    </span>
                                    @endif
                                </div>

                                @if(!empty($event['note']))
                                <p class="text-xs sm:text-sm text-gray-700 mt-1.5 leading-relaxed">
                                    {{ $event['note'] }}
                                </p>
                                @endif

                                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 mt-2 text-[11px] text-gray-500">
                                    @if(!empty($event['actor']))
                                    <span>Oleh: <strong class="text-gray-700">{{ $event['actor'] }}</strong></span>
                                    @endif
                                    @if(!empty($event['courier']))
                                    <span>Kurir: <strong class="text-gray-700">{{ $event['courier'] }}</strong></span>
                                    @endif
                                    @if(!empty($event['tracking_no']))
                                    <span>Resi: <strong class="font-mono text-gray-800">{{ $event['tracking_no'] }}</strong></span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
