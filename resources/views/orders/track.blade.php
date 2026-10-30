@extends('layouts.app')

@section('title', 'Lacak Pesanan - ' . ($order ? '#' . $order->order_number : config('app.name')))
@section('description', 'Lacak status dan perjalanan paket pesanan belanja Anda di BUMNag Batu Hampar secara
    real-time.')

@section('content')


    <!-- Breadcrumb -->
    <nav class="bg-gray-50 py-3 sm:py-4 mt-16 sm:mt-20 border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <ol class="flex items-center gap-2 text-xs sm:text-sm">
                <li><a href="{{ route('home') }}" class="text-gray-600 hover:text-primary">Beranda</a></li>
                <li class="text-gray-400">/</li>
                <li><a href="{{ route('catalogs.index') }}" class="text-gray-600 hover:text-primary">Kadai</a></li>
                <li class="text-gray-400">/</li>
                <li class="text-gray-900 font-medium">Lacak Pesanan</li>
            </ol>
        </div>
    </nav>

    <section class="py-8 sm:py-12 bg-gray-50/50 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Jika User Login & Memiliki Pesanan di Akunnya --}}
            @auth
                @if (isset($myOrders) && $myOrders->count() > 0)
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 sm:p-6 mb-8">
                        <div
                            class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4 pb-3 border-b border-gray-100">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 rounded-xl bg-primary/10 text-primary flex items-center justify-center font-bold text-lg">
                                    📦
                                </div>
                                <div>
                                    <h2 class="text-base sm:text-lg font-bold text-gray-900">Pesanan Akun Anda</h2>
                                    <p class="text-xs text-gray-500">Pilih pesanan Anda di bawah untuk langsung melihat status
                                        pengiriman</p>
                                </div>
                            </div>
                            <a href="{{ route('orders.my-orders') }}"
                                class="text-xs font-bold text-primary hover:underline flex items-center gap-1 self-start sm:self-auto">
                                Lihat Semua di Pesanan Saya →
                            </a>
                        </div>

                        {{-- Horizontal Order Selector (Tinggal Klik Langsung Tampil) --}}
                        <div class="flex gap-3 overflow-x-auto pb-2 scrollbar-thin">
                            @foreach ($myOrders as $userOrder)
                                @php
                                    $isSelected = $order && $order->id === $userOrder->id;
                                    $firstItem = $userOrder->items->first();
                                @endphp
                                <a href="{{ route('orders.track.detail', $userOrder->order_number) }}"
                                    class="flex-shrink-0 w-64 p-3.5 rounded-xl border-2 transition-all text-left flex flex-col justify-between
                               {{ $isSelected
                                   ? 'border-primary bg-primary/5 shadow-md shadow-primary/10 ring-2 ring-primary/20'
                                   : 'border-gray-100 bg-gray-50 hover:border-gray-300 hover:bg-white' }}">
                                    <div>
                                        <div class="flex items-center justify-between gap-1 mb-1.5">
                                            <span
                                                class="text-xs font-mono font-bold {{ $isSelected ? 'text-primary' : 'text-gray-800' }}">
                                                {{ $userOrder->order_number }}
                                            </span>
                                            <span
                                                class="text-[10px] px-2 py-0.5 rounded-full font-bold
                                            @if ($userOrder->tracking_status === 'delivered') bg-emerald-100 text-emerald-800
                                            @elseif(in_array($userOrder->tracking_status, ['shipped', 'in_transit'])) bg-indigo-100 text-indigo-800
                                            @elseif($userOrder->tracking_status === 'processing') bg-blue-100 text-blue-800
                                            @elseif($userOrder->tracking_status === 'cancelled') bg-red-100 text-red-800
                                            @else bg-yellow-100 text-yellow-800 @endif">
                                                {{ $userOrder->tracking_badge['label'] }}
                                            </span>
                                        </div>
                                        <p class="text-xs text-gray-700 font-medium line-clamp-1">
                                            {{ $firstItem ? $firstItem->product_name : 'Pesanan Belanja' }}
                                        </p>
                                        @if ($userOrder->items->count() > 1)
                                            <p class="text-[10px] text-gray-400 mt-0.5">+ {{ $userOrder->items->count() - 1 }}
                                                produk lainnya</p>
                                        @endif
                                    </div>
                                    <div
                                        class="mt-2 pt-2 border-t border-gray-200/60 flex items-center justify-between text-[11px]">
                                        <span class="text-gray-500">{{ $userOrder->created_at->format('d M H:i') }}</span>
                                        <span class="font-bold text-gray-900">Rp
                                            {{ number_format($userOrder->total_amount, 0, ',', '.') }}</span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endauth

            {{-- Hasil Pelacakan Langsung (Shopee Style Tracking) --}}
            @if ($order)
                {{-- Tracking Stepper & Timeline Card Ala Shopee --}}
                @include('orders.partials.tracking_card', ['order' => $order])

                {{-- Ringkasan Pesanan & Produk --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6">
                    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between flex-wrap gap-2">
                        <h3 class="font-bold text-gray-900 text-sm sm:text-base flex items-center gap-2">
                            <span>📦</span>
                            Rincian Produk Pesanan
                        </h3>
                        <a href="{{ route('orders.show', $order->id) }}"
                            class="text-xs text-primary font-semibold hover:underline flex items-center gap-1">
                            Lihat Invoice Lengkap →
                        </a>
                    </div>

                    <div class="divide-y divide-gray-100">
                        @foreach ($order->items as $item)
                            <div class="p-4 sm:p-6 flex items-center justify-between gap-4">
                                <div class="flex items-center gap-3.5">
                                    @if ($item->catalog && $item->catalog->featured_image)
                                        <img src="{{ Storage::url($item->catalog->featured_image) }}"
                                            alt="{{ $item->product_name }}"
                                            class="w-14 h-14 rounded-lg object-cover border flex-shrink-0">
                                    @else
                                        <div
                                            class="w-14 h-14 rounded-lg bg-gray-100 flex items-center justify-center text-gray-400 flex-shrink-0 text-xl">
                                            🛍️
                                        </div>
                                    @endif
                                    <div>
                                        <h4 class="font-bold text-gray-900 text-sm">{{ $item->product_name }}</h4>
                                        <p class="text-xs text-gray-500 mt-0.5">
                                            {{ $item->quantity }} x Rp
                                            {{ number_format($item->product_price, 0, ',', '.') }}
                                        </p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="font-bold text-gray-900 text-sm">
                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Total Pembayaran --}}
                    <div
                        class="bg-gray-50/70 p-4 sm:p-6 border-t border-gray-100 flex flex-col sm:flex-row justify-between items-center gap-3 text-sm">
                        <div class="flex items-center gap-2">
                            <span class="text-gray-500">Metode Pembayaran:</span>
                            <span class="font-bold text-gray-900">
                                {{ $order->isCod() ? 'Bayar di Tempat (COD)' : strtoupper($order->payment_method ?? 'Online Payment') }}
                            </span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-gray-600 font-medium">Total Pesanan:</span>
                            <span class="text-xl font-bold text-primary">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Tombol Bantuan / WhatsApp --}}
                <div class="text-center py-2 mb-8">
                    <a href="https://wa.me/{{ $globalSettings['contact_whatsapp'] ?? '6281234567890' }}?text=Halo%20BUMNag,%20saya%20ingin%20menanyakan%20status%20pesanan%20nomor%20{{ $order->order_number }}"
                        target="_blank"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl border border-gray-200 bg-white hover:bg-gray-50 text-gray-700 text-sm font-semibold shadow-sm transition-colors">
                        <span class="text-emerald-500 text-base">💬</span>
                        <span>Tanya Customer Service via WhatsApp</span>
                    </a>
                </div>
            @endif

            {{-- Form Pencarian Manual (Opsi Tambahan atau untuk Tamu / Pesanan Lain) --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8 text-center"
                x-data="{ showManual: {{ $order ? 'false' : 'true' }} }">

                <div class="flex items-center justify-between cursor-pointer" @click="showManual = !showManual">
                    <div class="text-left">
                        <h3 class="text-base sm:text-lg font-bold text-gray-900 flex items-center gap-2">
                            <span>🔍</span>
                            <span>{{ $order ? 'Lacak Nomor Pesanan Lain' : 'Cari Nomor Pesanan / Resi' }}</span>
                        </h3>
                        <p class="text-xs text-gray-500 mt-0.5">
                            {{ $order ? 'Klik di sini jika Anda ingin melacak pesanan lain secara manual.' : 'Masukkan nomor pesanan atau nomor resi kurir Anda di bawah ini.' }}
                        </p>
                    </div>
                    <button type="button" class="text-gray-400 hover:text-gray-600 p-1">
                        <svg class="w-5 h-5 transition-transform" :class="showManual ? 'rotate-180' : ''" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                </div>

                <div x-show="showManual" x-collapse class="mt-5 pt-5 border-t border-gray-100">
                    @guest
                        <div
                            class="mb-4 p-3 bg-amber-50 border border-amber-200 rounded-xl text-left text-xs text-amber-800 flex items-center justify-between">
                            <span>Sudah punya akun? Masuk agar pesanan Anda otomatis terlacak tanpa perlu mengetik nomor
                                pesanan.</span>
                            <a href="{{ route('login') }}" class="font-bold underline ml-2 whitespace-nowrap">Masuk Di Sini</a>
                        </div>
                    @endguest

                    <form action="{{ route('orders.track.search') }}" method="POST" class="max-w-xl mx-auto">
                        @csrf
                        <div class="flex flex-col sm:flex-row gap-2">
                            <div class="relative flex-1">
                                <div
                                    class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                </div>
                                <input type="text" name="search" value="{{ old('search', $search ?? '') }}"
                                    placeholder="Contoh: ORD-20261022-... atau JNT-99881" required
                                    class="w-full pl-11 pr-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary focus:border-primary shadow-sm uppercase font-mono">
                            </div>
                            <button type="submit"
                                class="px-6 py-3 bg-primary hover:bg-primary-600 text-white font-bold rounded-xl text-sm transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2 flex-shrink-0">
                                <span>Lacak</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                </svg>
                            </button>
                        </div>

                        @if (session('error'))
                            <div
                                class="mt-4 p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs sm:text-sm text-left flex items-start gap-2">
                                <span class="text-red-500 font-bold">⚠️</span>
                                <span>{{ session('error') }}</span>
                            </div>
                        @endif
                    </form>
                </div>
            </div>

        </div>
    </section>
@endsection
