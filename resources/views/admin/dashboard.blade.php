@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('header', 'Dashboard')

@section('content')

@if(!empty($isManager))
    {{-- ==================== MANAGER DASHBOARD ==================== --}}
    <!-- UMKM Welcome Banner -->
    <div class="bg-gradient-to-r from-amber-600 to-orange-600 rounded-2xl shadow-lg p-6 mb-6 text-white">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <div>
                <span class="inline-block px-3 py-1 bg-white/20 text-white text-xs font-semibold rounded-full mb-2 backdrop-blur-sm">
                    Panel Pengelola UMKM
                </span>
                <h2 class="text-2xl font-bold">{{ $stats['umkm_name'] }}</h2>
                <p class="text-white/80 text-sm mt-1">Selamat datang kembali! Kelola produk, promosi, galeri, dan pantau pesanan usaha Anda.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.catalogs.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-white text-amber-800 font-semibold text-sm rounded-xl hover:bg-amber-50 transition-colors shadow">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tambah Produk
                </a>
                <a href="{{ route('admin.promotions.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-white/20 text-white hover:bg-white/30 font-semibold text-sm rounded-xl transition-colors backdrop-blur-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                    Buat Promo
                </a>
            </div>
        </div>
    </div>

    <!-- Manager Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
        <!-- Katalog -->
        <a href="{{ route('admin.catalogs.index') }}" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-shadow group">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center text-amber-600 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <div>
                    <h4 class="text-gray-500 text-xs font-semibold uppercase tracking-wider">Produk Saya</h4>
                    <p class="text-2xl font-bold text-gray-900 mt-0.5">{{ $stats['catalogs'] }}</p>
                </div>
            </div>
        </a>

        <!-- Pesanan -->
        <a href="{{ route('admin.orders.index') }}" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-shadow group">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center text-blue-600 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                </div>
                <div>
                    <h4 class="text-gray-500 text-xs font-semibold uppercase tracking-wider">Pesanan Masuk</h4>
                    <div class="flex items-center gap-2 mt-0.5">
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['orders'] }}</p>
                        @if($stats['pending_orders'] > 0)
                            <span class="px-2 py-0.5 bg-amber-500 text-white text-xs font-bold rounded-full animate-pulse">{{ $stats['pending_orders'] }} Pending</span>
                        @endif
                    </div>
                </div>
            </div>
        </a>

        <!-- Promosi -->
        <a href="{{ route('admin.promotions.index') }}" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-shadow group">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center text-purple-600 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                    </svg>
                </div>
                <div>
                    <h4 class="text-gray-500 text-xs font-semibold uppercase tracking-wider">Promosi Aktif</h4>
                    <p class="text-2xl font-bold text-gray-900 mt-0.5">{{ $stats['promotions'] }}</p>
                </div>
            </div>
        </a>

        <!-- Galeri -->
        <a href="{{ route('admin.galleries.index') }}" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-shadow group">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center text-green-600 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <h4 class="text-gray-500 text-xs font-semibold uppercase tracking-wider">Galeri Foto</h4>
                    <p class="text-2xl font-bold text-gray-900 mt-0.5">{{ $stats['galleries'] }}</p>
                </div>
            </div>
        </a>
    </div>

    <!-- Manager Detail Grid: Recent Orders & Recent Catalogs -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Pesanan Terbaru -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    Pesanan Masuk Terbaru
                </h3>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-primary hover:underline">Lihat Semua →</a>
            </div>
            <div class="p-6">
                @if(isset($recentOrders) && $recentOrders->count() > 0)
                    <div class="divide-y divide-gray-100">
                        @foreach($recentOrders as $order)
                            <div class="py-3 flex items-center justify-between first:pt-0 last:pb-0">
                                <div>
                                    <p class="text-sm font-semibold text-gray-900">{{ $order->order_number ?? '#' . $order->id }}</p>
                                    <p class="text-xs text-gray-500">{{ $order->customer_name }} • {{ $order->created_at->diffForHumans() }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-bold text-gray-900">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                                    <span class="inline-block px-2 py-0.5 text-xs font-semibold rounded-full
                                        @if($order->status === 'paid' || $order->status === 'success') bg-green-100 text-green-700
                                        @elseif($order->status === 'pending') bg-amber-100 text-amber-700
                                        @else bg-gray-100 text-gray-700 @endif">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8 text-gray-400 text-sm">
                        <svg class="w-10 h-10 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        Belum ada pesanan masuk untuk produk UMKM Anda.
                    </div>
                @endif
            </div>
        </div>

        <!-- Produk Terbaru -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    Katalog Produk Saya
                </h3>
                <a href="{{ route('admin.catalogs.create') }}" class="text-xs font-semibold text-amber-600 hover:underline">+ Tambah Produk</a>
            </div>
            <div class="p-6">
                @if(isset($recentCatalogs) && $recentCatalogs->count() > 0)
                    <div class="divide-y divide-gray-100">
                        @foreach($recentCatalogs as $catalog)
                            <div class="py-3 flex items-center justify-between first:pt-0 last:pb-0">
                                <div class="flex items-center gap-3">
                                    @if($catalog->featured_image)
                                        <img src="{{ Storage::url($catalog->featured_image) }}" alt="{{ $catalog->name }}" class="w-10 h-10 object-cover rounded-lg">
                                    @else
                                        <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400">📦</div>
                                    @endif
                                    <div>
                                        <p class="text-sm font-semibold text-gray-900">{{ $catalog->name }}</p>
                                        <p class="text-xs text-gray-500">Stok: {{ $catalog->stock }} {{ $catalog->unit }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-bold text-primary">{{ $catalog->formatted_price }}</p>
                                    <a href="{{ route('admin.catalogs.edit', $catalog->id) }}" class="text-xs text-blue-600 hover:underline">Edit</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8 text-gray-400 text-sm">
                        <svg class="w-10 h-10 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        Belum ada produk di katalog UMKM Anda.
                        <div class="mt-2">
                            <a href="{{ route('admin.catalogs.create') }}" class="text-primary font-semibold text-xs hover:underline">+ Tambah Produk Sekarang</a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

@else
    {{-- ==================== GLOBAL ADMIN DASHBOARD ==================== --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <!-- Stats Cards -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-blue-500 rounded-md p-3">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <h4 class="text-gray-500 text-sm font-medium">Total Users</h4>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['users'] ?? 0 }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <h4 class="text-gray-500 text-sm font-medium">Berita</h4>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['news'] ?? 0 }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-yellow-500 rounded-md p-3">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <h4 class="text-gray-500 text-sm font-medium">Katalog</h4>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['catalogs'] ?? 0 }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-purple-500 rounded-md p-3">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <h4 class="text-gray-500 text-sm font-medium">Galeri</h4>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['galleries'] ?? 0 }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent News -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Berita Terbaru</h3>
            </div>
            <div class="p-6">
                @if(isset($recentNews) && $recentNews->count() > 0)
                    <div class="space-y-4">
                        @foreach($recentNews as $news)
                            <div class="flex items-start">
                                <div class="flex-1">
                                    <h4 class="text-sm font-medium text-gray-900">{{ $news->title }}</h4>
                                    <p class="text-xs text-gray-500 mt-1">{{ $news->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-sm">Belum ada berita</p>
                @endif
            </div>
        </div>
        
        <!-- Recent Reports -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Laporan Terbaru</h3>
            </div>
            <div class="p-6">
                @if(isset($recentReports) && $recentReports->count() > 0)
                    <div class="space-y-4">
                        @foreach($recentReports as $report)
                            <div class="flex items-start">
                                <div class="flex-1">
                                    <h4 class="text-sm font-medium text-gray-900">{{ $report->title }}</h4>
                                    <p class="text-xs text-gray-500 mt-1">{{ $report->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-sm">Belum ada laporan</p>
                @endif
            </div>
        </div>
    </div>
@endif

@endsection
