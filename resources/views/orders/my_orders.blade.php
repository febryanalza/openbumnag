@extends('layouts.app')

@section('title', 'Pesanan Saya - Riwayat Pembelian & Tracking')
@section('description', 'Kelola dan lacak seluruh pesanan belanja Anda di BUMNag.')

@section('content')
<!-- Header Section -->
<div class="bg-gradient-to-b from-primary-50/50 via-white to-gray-50 pt-28 sm:pt-32 pb-8 border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center gap-2 text-xs sm:text-sm text-gray-500 mb-4">
            <a href="{{ route('home') }}" class="hover:text-primary transition-colors">Beranda</a>
            <span>/</span>
            <span class="text-gray-900 font-medium">Pesanan Saya</span>
        </nav>

        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight flex items-center gap-3">
                    <span class="w-10 h-10 rounded-2xl bg-primary/10 text-primary flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                    </span>
                    Pesanan & Pembelian Saya
                </h1>
                <p class="text-gray-600 mt-1 text-sm">
                    Pantau status pesanan, pembayaran, dan lacak pengiriman barang Anda di sini.
                </p>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('orders.track') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-gray-300 rounded-xl text-sm font-semibold text-gray-700 hover:bg-gray-50 hover:text-primary shadow-sm transition-all">
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                    </svg>
                    <span>Lacak Pengiriman</span>
                </a>
                <a href="{{ route('catalogs.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-primary hover:bg-primary-600 text-white rounded-xl text-sm font-semibold shadow transition-all">
                    <span>Mulai Belanja</span>
                </a>
            </div>
        </div>

        <!-- Stats Overview Cards -->
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 sm:gap-4 mt-6">
            <a href="{{ route('orders.my-orders') }}" class="p-4 rounded-2xl bg-white border {{ !request('status') ? 'border-primary ring-2 ring-primary/20 bg-primary-50/30' : 'border-gray-200 hover:border-gray-300' }} transition-all shadow-sm">
                <p class="text-xs text-gray-500 font-medium">Semua Pesanan</p>
                <p class="text-xl sm:text-2xl font-black text-gray-900 mt-1">{{ $stats['total'] }}</p>
            </a>
            <a href="{{ route('orders.my-orders', ['status' => 'menunggu konfirmasi']) }}" class="p-4 rounded-2xl bg-white border {{ request('status') === 'menunggu konfirmasi' ? 'border-amber-500 ring-2 ring-amber-500/20 bg-amber-50/30' : 'border-gray-200 hover:border-gray-300' }} transition-all shadow-sm">
                <p class="text-xs text-amber-700 font-medium">Menunggu Konfirmasi</p>
                <p class="text-xl sm:text-2xl font-black text-amber-600 mt-1">{{ $stats['menunggu_konfirmasi'] }}</p>
            </a>
            <a href="{{ route('orders.my-orders', ['status' => 'pesanan di siapkan']) }}" class="p-4 rounded-2xl bg-white border {{ in_array(request('status'), ['pesanan di siapkan', 'pesanan diterima']) ? 'border-indigo-500 ring-2 ring-indigo-500/20 bg-indigo-50/30' : 'border-gray-200 hover:border-gray-300' }} transition-all shadow-sm">
                <p class="text-xs text-indigo-700 font-medium">Sedang Diproses</p>
                <p class="text-xl sm:text-2xl font-black text-indigo-600 mt-1">{{ $stats['diproses'] }}</p>
            </a>
            <a href="{{ route('orders.my-orders', ['status' => 'pesanan di antar']) }}" class="p-4 rounded-2xl bg-white border {{ request('status') === 'pesanan di antar' ? 'border-purple-500 ring-2 ring-purple-500/20 bg-purple-50/30' : 'border-gray-200 hover:border-gray-300' }} transition-all shadow-sm">
                <p class="text-xs text-purple-700 font-medium">Sedang Diantar</p>
                <p class="text-xl sm:text-2xl font-black text-purple-600 mt-1">{{ $stats['diantar'] }}</p>
            </a>
            <a href="{{ route('orders.my-orders', ['status' => 'pesanan selesai']) }}" class="p-4 rounded-2xl bg-white border {{ request('status') === 'pesanan selesai' ? 'border-emerald-500 ring-2 ring-emerald-500/20 bg-emerald-50/30' : 'border-gray-200 hover:border-gray-300' }} transition-all shadow-sm col-span-2 sm:col-span-1">
                <p class="text-xs text-emerald-700 font-medium">Selesai</p>
                <p class="text-xl sm:text-2xl font-black text-emerald-600 mt-1">{{ $stats['selesai'] }}</p>
            </a>
        </div>
    </div>
</div>

<!-- Main Content Area -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Filter Tabs & Search -->
    <div class="flex flex-col md:flex-row items-stretch md:items-center justify-between gap-4 mb-6">
        <!-- Status Tabs Horizontal Scroll -->
        <div class="flex items-center gap-1.5 overflow-x-auto pb-2 md:pb-0 scrollbar-none">
            @php
                $activeStatus = request('status');
                $tabs = [
                    '' => 'Semua',
                    'menunggu konfirmasi' => 'Menunggu Konfirmasi',
                    'pesanan diterima' => 'Diterima Toko',
                    'pesanan di siapkan' => 'Disiapkan',
                    'pesanan di antar' => 'Diantar',
                    'pesanan selesai' => 'Selesai',
                    'dibatalkan' => 'Dibatalkan',
                ];
            @endphp
            @foreach($tabs as $key => $tabLabel)
                <a href="{{ route('orders.my-orders', array_merge(request()->except('page'), ['status' => $key ?: null])) }}"
                   class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold whitespace-nowrap transition-all
                   {{ ($activeStatus === $key || (!$activeStatus && $key === '')) ? 'bg-primary text-white shadow-sm' : 'bg-white text-gray-600 hover:bg-gray-100 border border-gray-200' }}">
                    {{ $tabLabel }}
                </a>
            @endforeach
        </div>

        <!-- Search Form -->
        <form action="{{ route('orders.my-orders') }}" method="GET" class="relative w-full md:w-72">
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Cari nomor pesanan/produk..."
                   class="w-full pl-9 pr-4 py-2 bg-white border border-gray-300 rounded-xl text-xs sm:text-sm focus:ring-2 focus:ring-primary focus:border-primary shadow-sm" />
            <svg class="w-4 h-4 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
        </form>
    </div>

    <!-- Orders List -->
    @if($orders->count() > 0)
        <div class="space-y-5">
            @foreach($orders as $order)
                @php
                    $tBadge = $order->tracking_badge;
                    $pBadge = $order->status_badge;
                @endphp
                <div class="bg-white rounded-3xl border border-gray-200 shadow-sm overflow-hidden hover:border-gray-300 transition-all">
                    <!-- Order Card Header -->
                    <div class="p-4 sm:p-5 bg-gray-50/70 border-b border-gray-100 flex flex-wrap items-center justify-between gap-3">
                        <div class="flex flex-wrap items-center gap-3 text-xs sm:text-sm">
                            <span class="font-bold text-gray-900 font-mono text-sm sm:text-base">
                                #{{ $order->order_number }}
                            </span>
                            <span class="text-gray-400">•</span>
                            <span class="text-gray-500">
                                {{ $order->created_at->translatedFormat('d M Y, H:i') }} WIB
                            </span>
                            @if($order->items->first() && $order->items->first()->catalog && $order->items->first()->catalog->umkm)
                            <span class="text-gray-400">•</span>
                            <span class="inline-flex items-center gap-1 font-semibold text-gray-700">
                                <svg class="w-3.5 h-3.5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                {{ $order->items->first()->catalog->umkm->name }}
                            </span>
                            @endif
                        </div>

                        <!-- Status Badges -->
                        <div class="flex items-center gap-2">
                            <!-- Tracking Badge -->
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold border {{ $tBadge['badge_class'] ?? 'bg-gray-100 text-gray-700' }}">
                                <span class="w-2 h-2 rounded-full {{ $tBadge['dot_class'] ?? 'bg-gray-400' }}"></span>
                                {{ $tBadge['label'] }}
                            </span>

                            <!-- Payment Badge -->
                            @if($order->isCod())
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $order->isPaid() ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-amber-50 text-amber-900 border border-amber-300' }}">
                                    💵 {{ $order->status_badge['label'] }}
                                </span>
                            @elseif($order->status === 'pending')
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                    Belum Bayar
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Lunas
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Items Preview -->
                    <div class="p-4 sm:p-6 divide-y divide-gray-100">
                        @foreach($order->items as $item)
                        <div class="py-3 first:pt-0 last:pb-0 flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3.5 min-w-0">
                                @if($item->catalog && $item->catalog->featured_image)
                                    <img src="{{ asset('storage/' . $item->catalog->featured_image) }}" alt="{{ $item->product_name }}" class="w-14 h-14 rounded-2xl object-cover border border-gray-100 flex-shrink-0" />
                                @else
                                    <div class="w-14 h-14 rounded-2xl bg-gray-100 flex items-center justify-center text-gray-400 flex-shrink-0">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <h4 class="text-sm font-bold text-gray-900 truncate">{{ $item->product_name }}</h4>
                                    <p class="text-xs text-gray-500 mt-0.5">{{ $item->quantity }} x Rp {{ number_format($item->product_price, 0, ',', '.') }}</p>
                                    @if($item->catalog && $item->catalog->umkm)
                                        <p class="text-[11px] text-amber-700 font-medium mt-0.5">Toko: {{ $item->catalog->umkm->name }}</p>
                                    @endif
                                </div>
                            </div>
                            <span class="text-sm font-extrabold text-gray-900 whitespace-nowrap">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </span>
                        </div>
                        @endforeach
                    </div>

                    <!-- Card Footer: Total & Actions -->
                    <div class="p-4 sm:p-5 bg-gray-50/50 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <span class="text-xs text-gray-500">Total Belanja:</span>
                            <span class="text-lg font-black text-primary ml-1.5">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </span>
                            @if($order->shipping_courier)
                                <span class="text-xs text-gray-400 ml-2">({{ $order->shipping_courier }})</span>
                            @endif
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <!-- Lacak Button -->
                            <a href="{{ route('orders.track', ['order_number' => $order->order_number]) }}" 
                               class="px-4 py-2 bg-blue-50 hover:bg-blue-100 text-blue-700 font-bold text-xs rounded-xl border border-blue-200 transition-colors flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                                </svg>
                                Lacak Pesanan
                            </a>

                            <!-- Detail Pesanan -->
                            <a href="{{ route('orders.show', $order->id) }}" 
                               class="px-4 py-2 bg-white hover:bg-gray-100 text-gray-700 font-semibold text-xs rounded-xl border border-gray-200 transition-colors">
                                Detail
                            </a>

                            <!-- Confirm Received button if in delivery -->
                            @if($order->tracking_status === 'pesanan di antar')
                                <form action="{{ route('orders.confirm-received', $order->id) }}" method="POST" onsubmit="return confirm('Apakah pesanan ini telah Anda terima dengan baik?');">
                                    @csrf
                                    <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow transition-colors flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        Konfirmasi Diterima
                                    </button>
                                </form>
                            @endif

                            <!-- Selesaikan Pembayaran button if still pending -->
                            @if($order->canBePaid())
                                <a href="{{ route('orders.checkout') }}" class="px-4 py-2 bg-primary hover:bg-primary-600 text-white font-bold text-xs rounded-xl shadow transition-colors">
                                    Bayar Sekarang
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach

            <!-- Pagination -->
            <div class="mt-6">
                {{ $orders->links() }}
            </div>
        </div>
    @else
        <!-- Empty State -->
        <div class="bg-white rounded-3xl border border-gray-200 p-12 text-center max-w-lg mx-auto">
            <div class="w-16 h-16 rounded-2xl bg-gray-100 text-gray-400 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-gray-900 mb-1">Belum Ada Pesanan</h3>
            <p class="text-xs sm:text-sm text-gray-500 mb-6">
                @if(request('status') || request('search'))
                    Tidak ditemukan pesanan yang sesuai dengan filter atau kata kunci pencarian Anda.
                @else
                    Anda belum memiliki riwayat pesanan. Jelajahi katalog produk UMKM Nagari kami sekarang!
                @endif
            </p>
            <a href="{{ route('catalogs.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary text-white font-semibold text-xs sm:text-sm rounded-xl shadow hover:bg-primary-600 transition-colors">
                Mulai Belanja
            </a>
        </div>
    @endif
</div>
@endsection
