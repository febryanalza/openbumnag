@extends('layouts.app')

@section('title', 'Halaman Penjual - Kelola Pesanan Toko ' . $umkm->name)
@section('description', 'Dashboard manajemen pesanan khusus penjual toko UMKM ' . $umkm->name)

@section('content')
<!-- Header Banner Penjual -->
<div class="bg-gradient-to-r from-amber-600 via-amber-700 to-amber-800 pt-28 sm:pt-32 pb-12 text-white border-b border-amber-900/20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center gap-2 text-xs sm:text-sm text-amber-200/80 mb-4">
            <a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a>
            <span>/</span>
            <span class="text-white font-medium">Halaman Penjual</span>
        </nav>

        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="flex items-center gap-4">
                @if($umkm->logo)
                    <img src="{{ asset('storage/' . $umkm->logo) }}" alt="{{ $umkm->name }}" class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl object-cover bg-white p-1 shadow-lg border border-amber-400/30 flex-shrink-0" />
                @else
                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-white/10 backdrop-blur border border-white/20 flex items-center justify-center text-white text-2xl font-black shadow-lg flex-shrink-0">
                        {{ strtoupper(substr($umkm->name, 0, 1)) }}
                    </div>
                @endif
                <div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-white">{{ $umkm->name }}</h1>
                        <span class="px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 text-xs font-bold uppercase tracking-wider">
                            Toko Terverifikasi
                        </span>
                    </div>
                    <p class="text-amber-100 text-xs sm:text-sm mt-1 flex items-center gap-2">
                        <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        Nagari: <span class="font-semibold text-white">{{ $umkm->nagari_name ?: 'Nagari BUMNag' }}</span>
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('umkm.show', $umkm->slug) }}" target="_blank" class="px-4 py-2.5 bg-white/10 hover:bg-white/20 text-white rounded-xl text-xs sm:text-sm font-semibold backdrop-blur border border-white/20 transition-all flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    Lihat Etalase Toko
                </a>
                @if(Auth::user()->canAccessAdmin())
                <a href="{{ route('admin.dashboard') }}" class="px-4 py-2.5 bg-white text-gray-900 hover:bg-gray-100 rounded-xl text-xs sm:text-sm font-bold transition-all shadow">
                    Dashboard Admin
                </a>
                @endif
            </div>
        </div>

        <!-- Seller Overview Stats Cards -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-4 mt-8">
            <div class="p-4 rounded-2xl bg-white/10 backdrop-blur border border-white/15">
                <p class="text-xs text-amber-200">Total Pesanan</p>
                <p class="text-2xl font-black text-white mt-1">{{ $stats['total'] }}</p>
            </div>
            <div class="p-4 rounded-2xl bg-white/10 backdrop-blur border border-white/15">
                <p class="text-xs text-amber-200 flex items-center gap-1">
                    <span class="w-2 h-2 rounded-full bg-amber-400"></span> Perlu Konfirmasi
                </p>
                <p class="text-2xl font-black text-amber-300 mt-1">{{ $stats['menunggu_konfirmasi'] }}</p>
            </div>
            <div class="p-4 rounded-2xl bg-white/10 backdrop-blur border border-white/15">
                <p class="text-xs text-amber-200 flex items-center gap-1">
                    <span class="w-2 h-2 rounded-full bg-blue-400"></span> Diterima
                </p>
                <p class="text-2xl font-black text-blue-200 mt-1">{{ $stats['pesanan_diterima'] }}</p>
            </div>
            <div class="p-4 rounded-2xl bg-white/10 backdrop-blur border border-white/15">
                <p class="text-xs text-amber-200 flex items-center gap-1">
                    <span class="w-2 h-2 rounded-full bg-indigo-400"></span> Disiapkan
                </p>
                <p class="text-2xl font-black text-indigo-200 mt-1">{{ $stats['pesanan_disiapkan'] }}</p>
            </div>
            <div class="p-4 rounded-2xl bg-white/10 backdrop-blur border border-white/15">
                <p class="text-xs text-amber-200 flex items-center gap-1">
                    <span class="w-2 h-2 rounded-full bg-purple-400"></span> Sedang Diantar
                </p>
                <p class="text-2xl font-black text-purple-200 mt-1">{{ $stats['pesanan_diantar'] }}</p>
            </div>
            <div class="p-4 rounded-2xl bg-white/10 backdrop-blur border border-white/15 col-span-2 sm:col-span-1">
                <p class="text-xs text-emerald-200">Total Omzet</p>
                <p class="text-lg font-black text-emerald-300 mt-1 truncate">Rp {{ number_format($stats['revenue'], 0, ',', '.') }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Main Orders Management Section -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    @if(session('success'))
        <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold flex items-center gap-3">
            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            {{ session('success') }}
        </div>
    @endif

    <!-- Search & Filter Controls -->
    <div class="bg-white rounded-3xl border border-gray-200 p-6 shadow-sm mb-6">
        <form action="{{ route('seller.orders.index') }}" method="GET" class="space-y-4">
            <!-- Status Tabs -->
            @php
                $activeStatus = request('status');
                $tabs = [
                    '' => 'Semua Pesanan (' . $stats['total'] . ')',
                    'menunggu konfirmasi' => 'Menunggu Konfirmasi (' . $stats['menunggu_konfirmasi'] . ')',
                    'pesanan diterima' => 'Diterima (' . $stats['pesanan_diterima'] . ')',
                    'pesanan di siapkan' => 'Disiapkan (' . $stats['pesanan_disiapkan'] . ')',
                    'pesanan di antar' => 'Diantar (' . $stats['pesanan_diantar'] . ')',
                    'pesanan selesai' => 'Selesai (' . $stats['pesanan_selesai'] . ')',
                ];
            @endphp
            <div class="flex items-center gap-2 overflow-x-auto pb-2 scrollbar-none border-b border-gray-100">
                @foreach($tabs as $key => $tabLabel)
                    <a href="{{ route('seller.orders.index', array_merge(request()->except('page'), ['status' => $key ?: null])) }}"
                       class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold whitespace-nowrap transition-all
                       {{ ($activeStatus === $key || (!$activeStatus && $key === '')) ? 'bg-amber-600 text-white shadow-sm' : 'bg-gray-50 text-gray-600 hover:bg-gray-100' }}">
                        {{ $tabLabel }}
                    </a>
                @endforeach
            </div>

            <!-- Search inputs row -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 pt-2">
                @if(request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Cari Pesanan / Pelanggan</label>
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="No. Pesanan, Nama, Email..."
                           class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-xs sm:text-sm focus:ring-2 focus:ring-amber-500 focus:border-amber-500" />
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Dari Tanggal</label>
                    <input type="date"
                           name="date_from"
                           value="{{ request('date_from') }}"
                           class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-xs sm:text-sm focus:ring-2 focus:ring-amber-500 focus:border-amber-500" />
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Sampai Tanggal</label>
                    <input type="date"
                           name="date_to"
                           value="{{ request('date_to') }}"
                           class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-xs sm:text-sm focus:ring-2 focus:ring-amber-500 focus:border-amber-500" />
                </div>

                <div class="flex items-end gap-2">
                    <button type="submit" class="flex-1 px-4 py-2.5 bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs sm:text-sm rounded-xl transition-all shadow">
                        Terapkan Filter
                    </button>
                    @if(request()->anyFilled(['search', 'date_from', 'date_to', 'status']))
                    <a href="{{ route('seller.orders.index') }}" class="px-3.5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs sm:text-sm font-semibold rounded-xl transition-colors">
                        Reset
                    </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Orders Table -->
    <div class="bg-white rounded-3xl border border-gray-200 shadow-sm overflow-hidden">
        @if($orders->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead class="bg-gray-50 border-b border-gray-200 text-gray-600 font-bold uppercase text-[11px] tracking-wider">
                        <tr>
                            <th class="px-6 py-4">No. Pesanan & Tanggal</th>
                            <th class="px-6 py-4">Pelanggan</th>
                            <th class="px-6 py-4">Item Toko Anda</th>
                            <th class="px-6 py-4">Nilai Item Toko</th>
                            <th class="px-6 py-4">Status Tracking</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($orders as $order)
                            @php
                                $badge = $order->tracking_badge;
                                $storeItems = $order->items->filter(fn($i) => $i->catalog && $i->catalog->umkm_id == $umkm->id);
                                $storeTotal = $storeItems->sum('subtotal');
                            @endphp
                            <tr class="hover:bg-amber-50/30 transition-colors">
                                <!-- Order info -->
                                <td class="px-6 py-4 font-mono">
                                    <a href="{{ route('seller.orders.show', $order->id) }}" class="font-extrabold text-amber-700 hover:underline text-sm block">
                                        {{ $order->order_number }}
                                    </a>
                                    <span class="text-xs text-gray-500 font-sans block mt-0.5">
                                        {{ $order->created_at->translatedFormat('d M Y, H:i') }}
                                    </span>
                                    @if($order->isCod())
                                        <span class="inline-block mt-1 px-2 py-0.5 rounded text-[10px] font-bold {{ $order->isPaid() ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-900 border border-amber-300' }}">
                                            💵 {{ $order->status_badge['label'] }}
                                        </span>
                                    @elseif($order->status === 'pending')
                                        <span class="inline-block mt-1 px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800">
                                            Menunggu Pembayaran
                                        </span>
                                    @else
                                        <span class="inline-block mt-1 px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                            Pembayaran Lunas
                                        </span>
                                    @endif
                                </td>

                                <!-- Customer Info -->
                                <td class="px-6 py-4">
                                    <p class="font-bold text-gray-900">{{ $order->customer_name }}</p>
                                    <p class="text-xs text-gray-500">{{ $order->customer_phone }}</p>
                                    <p class="text-xs text-gray-600 truncate max-w-xs">{{ $order->customer_city }}</p>
                                </td>

                                <!-- Items -->
                                <td class="px-6 py-4">
                                    <div class="space-y-1">
                                        @foreach($storeItems->take(2) as $sItem)
                                            <p class="text-xs text-gray-800 font-medium">
                                                <span class="font-bold">{{ $sItem->quantity }}x</span> {{ $sItem->product_name }}
                                            </p>
                                        @endforeach
                                        @if($storeItems->count() > 2)
                                            <p class="text-[11px] text-gray-400 font-italic">+{{ $storeItems->count() - 2 }} produk lainnya</p>
                                        @endif
                                    </div>
                                </td>

                                <!-- Total Toko -->
                                <td class="px-6 py-4 font-extrabold text-gray-900 whitespace-nowrap">
                                    Rp {{ number_format($storeTotal, 0, ',', '.') }}
                                </td>

                                <!-- Status Tracking Badge -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold border {{ $badge['badge_class'] ?? 'bg-gray-100' }}">
                                        <span class="w-2 h-2 rounded-full {{ $badge['dot_class'] ?? 'bg-gray-400' }}"></span>
                                        {{ $badge['label'] }}
                                    </span>
                                    @if($order->shipping_courier)
                                        <p class="text-[11px] text-gray-500 mt-1 font-sans">
                                            Kurir: <span class="font-semibold text-gray-700">{{ $order->shipping_courier }}</span>
                                        </p>
                                    @endif
                                </td>

                                <!-- Actions -->
                                <td class="px-6 py-4 text-center whitespace-nowrap">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('seller.orders.show', $order->id) }}" 
                                           class="px-3.5 py-1.5 bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs rounded-xl transition-all shadow-sm flex items-center gap-1.5">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            Kelola & Update
                                        </a>

                                        <a href="{{ route('seller.orders.print', $order->id) }}" target="_blank"
                                           class="p-1.5 text-gray-500 hover:text-gray-800 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors"
                                           title="Cetak Surat Jalan / Invoice">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="p-6 border-t border-gray-100">
                {{ $orders->links() }}
            </div>
        @else
            <div class="p-12 text-center">
                <div class="w-16 h-16 rounded-3xl bg-amber-50 text-amber-600 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
                <h3 class="text-base font-bold text-gray-900 mb-1">Tidak Ada Pesanan Toko</h3>
                <p class="text-xs text-gray-500">
                    @if(request()->anyFilled(['status', 'search', 'date_from', 'date_to']))
                        Tidak ditemukan pesanan dengan kriteria pencarian aktif. Silakan reset filter.
                    @else
                        Belum ada pesanan yang masuk untuk produk di toko Anda.
                    @endif
                </p>
            </div>
        @endif
    </div>
</div>
@endsection
