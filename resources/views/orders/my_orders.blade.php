@extends('layouts.app')

@section('title', 'Pesanan Saya')
@section('description', 'Daftar lengkap pesanan belanja beserta informasi detail dan tracking pengiriman Anda.')

@section('content')
<!-- Header Section -->
<div class="bg-gradient-to-b from-primary-50/60 via-white to-gray-50 pt-28 sm:pt-32 pb-8 border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center gap-2 text-xs sm:text-sm text-gray-500 mb-4">
            <a href="{{ route('home') }}" class="hover:text-primary transition-colors">Beranda</a>
            <span>/</span>
            <span class="text-gray-900 font-medium">Pesanan Saya</span>
        </nav>

        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight flex items-center gap-3">
                    <span class="w-11 h-11 rounded-2xl bg-primary/10 text-primary flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                    </span>
                    <span>Pesanan Saya</span>
                </h1>
                <p class="text-gray-600 mt-1.5 text-sm">
                    Pilih salah satu pesanan di bawah ini untuk melihat rincian lengkap pesanan sekaligus melacak perjalanannya.
                </p>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}#katalog"
                   class="inline-flex items-center gap-2 px-4 py-2.5 bg-primary hover:bg-primary-600 text-white rounded-xl text-sm font-semibold shadow-sm transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    <span>Belanja Lagi</span>
                </a>
            </div>
        </div>

        <!-- Stats Overview Cards -->
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 sm:gap-4 mt-6">
            <a href="{{ route('pesanan-saya') }}"
               class="p-4 rounded-2xl bg-white border {{ !request('status') ? 'border-primary ring-2 ring-primary/20 bg-primary-50/30' : 'border-gray-200 hover:border-gray-300' }} transition-all shadow-sm">
                <p class="text-xs text-gray-500 font-medium">Semua Pesanan</p>
                <p class="text-xl sm:text-2xl font-black text-gray-900 mt-1">{{ $stats['total'] }}</p>
            </a>
            <a href="{{ route('pesanan-saya', ['status' => 'menunggu konfirmasi']) }}"
               class="p-4 rounded-2xl bg-white border {{ request('status') === 'menunggu konfirmasi' ? 'border-amber-500 ring-2 ring-amber-500/20 bg-amber-50/30' : 'border-gray-200 hover:border-gray-300' }} transition-all shadow-sm">
                <p class="text-xs text-amber-700 font-medium">Menunggu Konfirmasi</p>
                <p class="text-xl sm:text-2xl font-black text-amber-600 mt-1">{{ $stats['menunggu_konfirmasi'] }}</p>
            </a>
            <a href="{{ route('pesanan-saya', ['status' => 'diproses']) }}"
               class="p-4 rounded-2xl bg-white border {{ in_array(request('status'), ['diproses', 'pesanan di siapkan', 'pesanan diterima']) ? 'border-indigo-500 ring-2 ring-indigo-500/20 bg-indigo-50/30' : 'border-gray-200 hover:border-gray-300' }} transition-all shadow-sm">
                <p class="text-xs text-indigo-700 font-medium">Sedang Diproses</p>
                <p class="text-xl sm:text-2xl font-black text-indigo-600 mt-1">{{ $stats['diproses'] }}</p>
            </a>
            <a href="{{ route('pesanan-saya', ['status' => 'pesanan di antar']) }}"
               class="p-4 rounded-2xl bg-white border {{ request('status') === 'pesanan di antar' ? 'border-purple-500 ring-2 ring-purple-500/20 bg-purple-50/30' : 'border-gray-200 hover:border-gray-300' }} transition-all shadow-sm">
                <p class="text-xs text-purple-700 font-medium">Sedang Diantar</p>
                <p class="text-xl sm:text-2xl font-black text-purple-600 mt-1">{{ $stats['diantar'] }}</p>
            </a>
            <a href="{{ route('pesanan-saya', ['status' => 'pesanan selesai']) }}"
               class="p-4 rounded-2xl bg-white border {{ request('status') === 'pesanan selesai' ? 'border-emerald-500 ring-2 ring-emerald-500/20 bg-emerald-50/30' : 'border-gray-200 hover:border-gray-300' }} transition-all shadow-sm col-span-2 sm:col-span-1">
                <p class="text-xs text-emerald-700 font-medium">Selesai</p>
                <p class="text-xl sm:text-2xl font-black text-emerald-600 mt-1">{{ $stats['selesai'] }}</p>
            </a>
        </div>
    </div>
</div>

<!-- Main Content Area -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    @if(session('success'))
    <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium flex items-center gap-3">
        <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    <!-- Filter Tabs & Search -->
    <div class="flex flex-col md:flex-row items-stretch md:items-center justify-between gap-4 mb-6">
        <div class="flex items-center gap-1.5 overflow-x-auto pb-2 md:pb-0 scrollbar-hide">
            @php
                $activeStatus = request('status');
                $tabs = [
                    ''                    => 'Semua',
                    'menunggu konfirmasi' => 'Menunggu Konfirmasi',
                    'pesanan diterima'    => 'Diterima Toko',
                    'pesanan di siapkan'  => 'Disiapkan',
                    'pesanan di antar'    => 'Diantar',
                    'pesanan selesai'     => 'Selesai',
                    'dibatalkan'          => 'Dibatalkan',
                ];
            @endphp
            @foreach($tabs as $key => $tabLabel)
                <a href="{{ route('pesanan-saya', array_merge(request()->except('page'), ['status' => $key ?: null])) }}"
                   class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold whitespace-nowrap transition-all
                   {{ ($activeStatus === $key || (!$activeStatus && $key === '')) ? 'bg-primary text-white shadow-sm' : 'bg-white text-gray-600 hover:bg-gray-100 border border-gray-200' }}">
                    {{ $tabLabel }}
                </a>
            @endforeach
        </div>

        <form action="{{ route('pesanan-saya') }}" method="GET" class="relative w-full md:w-80">
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Cari no. pesanan, resi, atau produk..."
                   class="w-full pl-9 pr-8 py-2.5 bg-white border border-gray-300 rounded-xl text-xs sm:text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary shadow-sm" />
            <svg class="w-4 h-4 text-gray-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            @if(request('search'))
            <a href="{{ route('pesanan-saya', request()->except(['search', 'page'])) }}"
               class="absolute right-2.5 top-2.5 text-gray-400 hover:text-gray-600"
               title="Hapus pencarian">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </a>
            @endif
        </form>
    </div>

    <!-- Orders List (Entire Card Clickable) -->
    @if($orders->count() > 0)
        <div class="space-y-4 sm:space-y-5">
            @foreach($orders as $order)
                @php
                    $tBadge = $order->tracking_badge;
                    $isAdminViewer = auth()->user()?->isStrictAdmin();
                @endphp
                <a href="{{ route('orders.show', $order->id) }}"
                   class="block group bg-white rounded-3xl border border-gray-200 shadow-sm overflow-hidden hover:border-primary/40 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200">
                    <!-- Order Card Header -->
                    <div class="p-4 sm:p-5 bg-gray-50/80 border-b border-gray-100 flex flex-wrap items-center justify-between gap-3">
                        <div class="flex flex-wrap items-center gap-2.5 sm:gap-3 text-xs sm:text-sm">
                            <span class="font-extrabold text-gray-900 group-hover:text-primary transition-colors font-mono text-sm sm:text-base">
                                #{{ $order->order_number }}
                            </span>
                            <span class="text-gray-300">•</span>
                            <span class="text-gray-500">
                                {{ $order->created_at->translatedFormat('d M Y, H:i') }} WIB
                            </span>

                            @if($order->items->first()?->catalog?->umkm)
                            <span class="text-gray-300">•</span>
                            <span class="inline-flex items-center gap-1 font-semibold text-gray-700">
                                <svg class="w-3.5 h-3.5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                                {{ $order->items->first()->catalog->umkm->name }}
                            </span>
                            @endif

                            @if($isAdminViewer)
                            <span class="text-gray-300">•</span>
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-gray-200/70 text-gray-700 text-xs font-medium">
                                👤 {{ $order->customer_name }}
                            </span>
                            @endif
                        </div>

                        <!-- Status Badges -->
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold border {{ $tBadge['badge_class'] ?? 'bg-gray-100 text-gray-700' }}">
                                <span class="w-2 h-2 rounded-full {{ $tBadge['dot_class'] ?? 'bg-gray-400' }}"></span>
                                {{ $tBadge['label'] }}
                            </span>

                            @if($order->isCod())
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $order->isPaid() ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-amber-50 text-amber-900 border border-amber-300' }}">
                                    💵 {{ $order->status_badge['label'] }}
                                </span>
                            @elseif($order->status === 'pending')
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                    Belum Bayar
                                </span>
                            @elseif(in_array($order->status, ['paid', 'success']))
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Lunas
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700 border border-gray-200">
                                    {{ $order->status_badge['label'] }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Items Preview -->
                    <div class="p-4 sm:p-6 divide-y divide-gray-100">
                        @foreach($order->items->take(3) as $item)
                        <div class="py-3 first:pt-0 last:pb-0 flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3.5 min-w-0">
                                @if($item->catalog && $item->catalog->featured_image)
                                    <img src="{{ Storage::url($item->catalog->featured_image) }}"
                                         alt="{{ $item->product_name }}"
                                         class="w-14 h-14 rounded-2xl object-cover border border-gray-100 flex-shrink-0" />
                                @else
                                    <div class="w-14 h-14 rounded-2xl bg-orange-50 text-primary/40 flex items-center justify-center flex-shrink-0">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                        </svg>
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <h3 class="text-sm font-bold text-gray-900 truncate">{{ $item->product_name }}</h3>
                                    <p class="text-xs text-gray-500 mt-0.5">
                                        {{ $item->quantity }} x Rp {{ number_format($item->product_price, 0, ',', '.') }}
                                    </p>
                                    @if($item->catalog?->umkm)
                                        <p class="text-[11px] text-amber-700 font-medium mt-0.5">Toko: {{ $item->catalog->umkm->name }}</p>
                                    @endif
                                </div>
                            </div>
                            <span class="text-sm font-extrabold text-gray-900 whitespace-nowrap">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </span>
                        </div>
                        @endforeach

                        @if($order->items->count() > 3)
                        <div class="pt-3 text-xs font-medium text-gray-500">
                            + {{ $order->items->count() - 3 }} produk lainnya dalam pesanan ini
                        </div>
                        @endif
                    </div>

                    <!-- Card Footer: Summary & Click Prompt -->
                    <div class="px-4 sm:px-6 py-4 bg-gray-50/60 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex flex-wrap items-center gap-x-4 gap-y-1">
                            <div>
                                <span class="text-xs text-gray-500">Total Pesanan:</span>
                                <span class="text-lg font-black text-primary ml-1">
                                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                </span>
                            </div>

                            @if($order->shipping_courier || $order->tracking_number)
                            <div class="text-xs text-gray-500 flex items-center gap-1.5">
                                <span>•</span>
                                <span>🚚 {{ $order->shipping_courier ?: 'Kurir Toko' }}</span>
                                @if($order->tracking_number)
                                <span class="font-mono font-semibold text-gray-700 bg-white px-2 py-0.5 rounded border border-gray-200">{{ $order->tracking_number }}</span>
                                @endif
                            </div>
                            @endif
                        </div>

                        <div class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-primary group-hover:translate-x-1 transition-transform">
                            <span>Lihat Detail & Tracking Pesanan</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                            </svg>
                        </div>
                    </div>
                </a>
            @endforeach

            <!-- Pagination -->
            <div class="mt-6">
                {{ $orders->links() }}
            </div>
        </div>
    @else
        <!-- Empty State -->
        <div class="bg-white rounded-3xl border border-gray-200 p-12 text-center max-w-lg mx-auto">
            <div class="w-16 h-16 rounded-2xl bg-orange-50 text-primary flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-gray-900 mb-1">Belum Ada Pesanan</h3>
            <p class="text-xs sm:text-sm text-gray-500 mb-6">
                @if(request('status') || request('search'))
                    Tidak ditemukan pesanan yang sesuai dengan filter atau pencarian Anda.
                @else
                    Anda belum memiliki riwayat pesanan. Yuk mulai belanja produk asli UMKM Nagari!
                @endif
            </p>
            @if(request('status') || request('search'))
                <a href="{{ route('pesanan-saya') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-800 font-semibold text-xs sm:text-sm rounded-xl transition-colors">
                    Reset Filter
                </a>
            @else
                <a href="{{ route('home') }}#katalog"
                   class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary hover:bg-primary-600 text-white font-semibold text-xs sm:text-sm rounded-xl shadow transition-colors">
                    Mulai Belanja
                </a>
            @endif
        </div>
    @endif
</div>
@endsection
