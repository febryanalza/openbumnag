@extends('layouts.app')

@section('title', 'Pesanan Saya - ' . config('app.name'))
@section('description', 'Kelola dan lacak seluruh pesanan belanjaan Anda di Kadai BUMNag.')

@section('content')
<!-- Breadcrumb -->
<nav class="bg-gray-50 py-3 sm:py-4 mt-16 sm:mt-20 border-b">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <ol class="flex items-center gap-2 text-xs sm:text-sm">
            <li><a href="{{ route('home') }}" class="text-gray-600 hover:text-primary">Beranda</a></li>
            <li class="text-gray-400">/</li>
            <li><a href="{{ route('catalogs.index') }}" class="text-gray-600 hover:text-primary">Kadai</a></li>
            <li class="text-gray-400">/</li>
            <li class="text-gray-900 font-medium">Pesanan Saya</li>
        </ol>
    </div>
</nav>

<section class="py-8 sm:py-12 bg-gray-50/50 min-h-screen">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Page Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">Pesanan Saya</h1>
                <p class="text-sm text-gray-500 mt-1">Pantau status pengiriman dan riwayat transaksi belanja Anda</p>
            </div>
            <div>
                <a href="{{ route('orders.track') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-gray-200 hover:border-primary text-gray-700 hover:text-primary font-semibold text-sm rounded-xl shadow-sm transition-all">
                    <span>🔍</span>
                    <span>Lacak Resi / Pesanan Lain</span>
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center gap-2">
                <span>✅</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- Tab Navigasi Ala Shopee --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-1.5 mb-6 overflow-x-auto">
            <div class="flex items-center min-w-max space-x-1">
                @php
                    $tabs = [
                        'all'        => ['label' => 'Semua', 'icon' => '📑'],
                        'unpaid'     => ['label' => 'Belum Bayar', 'icon' => '⏳'],
                        'processing' => ['label' => 'Sedang Dikemas', 'icon' => '📦'],
                        'shipped'    => ['label' => 'Dikirim', 'icon' => '🚚'],
                        'delivered'  => ['label' => 'Selesai', 'icon' => '✅'],
                        'cancelled'  => ['label' => 'Dibatalkan', 'icon' => '🚫'],
                    ];
                @endphp

                @foreach($tabs as $key => $tabInfo)
                    @php $isActive = ($tab === $key); @endphp
                    <a href="{{ route('orders.my-orders', ['tab' => $key]) }}"
                       class="flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all whitespace-nowrap
                        {{ $isActive ? 'bg-primary text-white shadow-sm' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
                        <span>{{ $tabInfo['icon'] }}</span>
                        <span>{{ $tabInfo['label'] }}</span>
                        @if(($counts[$key] ?? 0) > 0)
                            <span class="px-2 py-0.5 rounded-full text-xs font-bold
                                {{ $isActive ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-700' }}">
                                {{ $counts[$key] }}
                            </span>
                        @endif
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Order List --}}
        @if($orders->count() > 0)
            <div class="space-y-4">
                @foreach($orders as $order)
                    @php
                        $trackingBadge = $order->tracking_badge;
                        $firstItem = $order->items->first();
                        $totalItemCount = $order->items->sum('quantity');
                    @endphp
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow">
                        {{-- Card Header: Order Number & Status --}}
                        <div class="px-6 py-4 bg-gray-50/50 border-b border-gray-100 flex flex-wrap items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <span class="font-mono font-bold text-gray-900 text-sm">
                                    {{ $order->order_number }}
                                </span>
                                <span class="text-xs text-gray-400">•</span>
                                <span class="text-xs text-gray-500">
                                    {{ $order->created_at->format('d M Y, H:i') }}
                                </span>
                            </div>

                            <div class="flex items-center gap-2">
                                @if($order->isCod())
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                    💵 COD
                                </span>
                                @endif

                                {{-- Tracking Status Badge Ala Shopee --}}
                                <span class="px-3 py-1 rounded-full text-xs font-bold
                                    @if($order->tracking_status === 'delivered')
                                        bg-emerald-100 text-emerald-800
                                    @elseif(in_array($order->tracking_status, ['shipped', 'in_transit']))
                                        bg-indigo-100 text-indigo-800
                                    @elseif($order->tracking_status === 'processing')
                                        bg-blue-100 text-blue-800
                                    @elseif($order->tracking_status === 'cancelled')
                                        bg-red-100 text-red-800
                                    @else
                                        bg-yellow-100 text-yellow-800
                                    @endif">
                                    {{ $order->tracking_badge['label'] }}
                                </span>
                            </div>
                        </div>

                        {{-- Card Body: Items Preview --}}
                        <div class="p-6">
                            <div class="divide-y divide-gray-50">
                                @foreach($order->items->take(2) as $item)
                                <div class="py-3 first:pt-0 last:pb-0 flex items-center justify-between gap-4">
                                    <div class="flex items-center gap-3.5">
                                        @if($item->catalog && $item->catalog->featured_image)
                                            <img src="{{ Storage::url($item->catalog->featured_image) }}" alt="{{ $item->product_name }}" class="w-14 h-14 rounded-xl object-cover border border-gray-100 flex-shrink-0">
                                        @else
                                            <div class="w-14 h-14 rounded-xl bg-gray-100 flex items-center justify-center text-gray-400 flex-shrink-0 text-xl">
                                                🛍️
                                            </div>
                                        @endif
                                        <div>
                                            <h4 class="font-bold text-gray-900 text-sm">{{ $item->product_name }}</h4>
                                            <p class="text-xs text-gray-500 mt-0.5">
                                                {{ $item->quantity }} x Rp {{ number_format($item->product_price, 0, ',', '.') }}
                                            </p>
                                        </div>
                                    </div>
                                    <span class="font-semibold text-gray-800 text-sm">
                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </span>
                                </div>
                                @endforeach

                                @if($order->items->count() > 2)
                                <div class="pt-2 text-xs text-gray-500 italic">
                                    + {{ $order->items->count() - 2 }} produk lainnya
                                </div>
                                @endif
                            </div>

                            @if($order->tracking_number)
                            <div class="mt-4 pt-4 border-t border-gray-100 flex items-center justify-between text-xs text-gray-600 bg-gray-50/50 p-3 rounded-xl">
                                <span class="flex items-center gap-1.5 font-medium">
                                    🚚 {{ $order->courier_name ?: 'Kurir Nagari BUMNag' }}
                                </span>
                                <span class="font-mono font-bold text-primary">
                                    Resi: {{ $order->tracking_number }}
                                </span>
                            </div>
                            @endif
                        </div>

                        {{-- Card Footer: Total & Actions --}}
                        <div class="px-6 py-4 bg-gray-50/70 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="flex items-center gap-2">
                                <span class="text-xs text-gray-500">Total ({{ $totalItemCount }} produk):</span>
                                <span class="text-lg font-bold text-primary">
                                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                </span>
                            </div>

                            <div class="flex items-center gap-2 flex-wrap">
                                {{-- Tombol Lacak Pesanan --}}
                                <a href="{{ route('orders.track.detail', $order->order_number) }}"
                                   class="px-4 py-2 bg-white border border-primary text-primary hover:bg-primary hover:text-white font-semibold text-xs sm:text-sm rounded-xl transition-all shadow-sm flex items-center gap-1.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path>
                                    </svg>
                                    Lacak Pesanan
                                </a>

                                {{-- Tombol Lihat Detail --}}
                                <a href="{{ route('orders.show', $order->id) }}"
                                   class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold text-xs sm:text-sm rounded-xl transition-all">
                                    Rincian
                                </a>

                                {{-- Jika belum bayar & bukan COD --}}
                                @if($order->canBePaid())
                                <a href="{{ route('orders.checkout') }}"
                                   class="px-4 py-2 bg-primary hover:bg-primary-600 text-white font-bold text-xs sm:text-sm rounded-xl transition-all shadow-sm">
                                    Bayar Sekarang
                                </a>
                                @endif

                                {{-- Jika sedang dikirim, pembeli bisa konfirmasi terima --}}
                                @if(in_array($order->tracking_status, ['shipped', 'in_transit']))
                                <form action="{{ route('orders.confirm-received', $order->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin telah menerima paket pesanan ini?')">
                                    @csrf
                                    <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm rounded-xl transition-all shadow-sm">
                                        Pesanan Diterima
                                    </button>
                                </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $orders->links() }}
            </div>

        @else
            {{-- Empty State --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
                <div class="w-20 h-20 rounded-full bg-gray-100 mx-auto flex items-center justify-center text-4xl mb-4">
                    🛒
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-1">Belum Ada Pesanan</h3>
                <p class="text-sm text-gray-500 max-w-sm mx-auto mb-6">
                    Anda belum memiliki pesanan dalam status ini. Yuk jelajahi berbagai produk unggulan nagari di Kadai BUMNag!
                </p>
                <a href="{{ route('catalogs.index') }}" class="inline-flex items-center px-6 py-2.5 bg-primary hover:bg-primary-600 text-white font-bold rounded-xl text-sm transition-all shadow-md">
                    Mulai Belanja
                </a>
            </div>
        @endif

    </div>
</section>
@endsection

