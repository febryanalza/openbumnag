@extends('layouts.app')

@section('title', $settings['site_name'] ?? 'Beranda')
@section('description',
    $settings['site_description'] ??
    'BUMNag Batu Hampar - Pusat Belanja Produk Asli & Unggulan
    Nagari')

@section('content')
    @php
        $allCatalogs = $catalogs ?? $featuredCatalogs;
        $productsJson = $allCatalogs
            ->map(function ($c) {
                return [
                    'id' => $c->id,
                    'name' => $c->name,
                    'slug' => $c->slug,
                    'category' => $c->category ?: 'Lainnya',
                    'price' => (float) $c->price,
                    'formatted_price' => $c->formatted_price ?: 'Rp ' . number_format($c->price, 0, ',', '.'),
                    'unit' => $c->unit ?: 'pcs',
                    'stock' => (int) $c->stock,
                    'is_available' => (bool) $c->is_available,
                    'is_featured' => (bool) $c->is_featured,
                    'image' => $c->featured_image ? Storage::url($c->featured_image) : null,
                    'umkm_name' => $c->umkm ? $c->umkm->name : 'BUMNag Batu Hampar',
                    'detail_url' => route('catalogs.show', $c->slug),
                    'add_to_cart_url' => route('orders.add-to-cart', $c->id),
                    'rating' => round($c->average_rating ?? 5.0, 1),
                    'reviews_count' => (int) ($c->reviews_count ?? 0),
                ];
            })
            ->values();

        // Hitung produk per kategori
        $categoryList = [];
        foreach ($allCatalogs as $c) {
            $catName = trim($c->category ?: 'Lainnya');
            $categoryList[$catName] = ($categoryList[$catName] ?? 0) + 1;
        }
    @endphp

    {{-- Notifikasi Sukses Add to Cart / Order --}}
    @if (session('success'))
        <div
            class="fixed bottom-6 right-6 z-50 max-w-md bg-emerald-600 text-white px-5 py-4 rounded-2xl shadow-2xl flex items-center gap-3 transition-all transform animate-bounce">
            <div class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <div class="flex-1 text-sm font-semibold">
                {{ session('success') }}
            </div>
            <a href="{{ route('orders.cart') }}"
                class="px-3 py-1 bg-white text-emerald-700 text-xs font-bold rounded-lg hover:bg-gray-100 transition-colors">
                Lihat Keranjang
            </a>
        </div>
    @endif

    <!-- Hero Slider & E-Commerce Banner -->
    <section class="relative h-[80vh] min-h-[520px] max-h-[800px] overflow-hidden" x-data="heroSlider()">
        <!-- Slider Container -->
        <div class="absolute inset-0">
            @if ($heroImages && count($heroImages) > 0)
                <div class="relative h-full w-full flex"
                    :style="`transform: translateX(-${currentSlide * 100}%); transition: transform 0.8s cubic-bezier(0.4, 0, 0.2, 1);`">
                    @foreach ($heroImages as $index => $image)
                        @php
                            if (is_object($image)) {
                                $imagePath = $image->file_path ?? '';
                                $imageTitle = $image->title ?? 'Hero Slide ' . ($index + 1);
                            } else {
                                $imagePath = $image['path'] ?? (is_string($image) ? $image : '');
                                $imageTitle = $image['title'] ?? 'Hero Slide ' . ($index + 1);
                            }
                        @endphp
                        <div class="relative min-w-full h-full">
                            <img src="{{ Storage::url($imagePath) }}" alt="{{ $imageTitle }}"
                                class="w-full h-full object-cover" loading="{{ $index === 0 ? 'eager' : 'lazy' }}">
                            <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/55 to-black/30"></div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="relative h-full w-full">
                    <div class="w-full h-full bg-gradient-to-br from-primary via-sage to-mint"></div>
                    <div class="absolute inset-0 bg-gradient-to-r from-black/75 via-black/50 to-transparent"></div>
                </div>
            @endif
        </div>

        <!-- Hero Content -->
        <div class="relative h-full flex items-center">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full pt-12 sm:pt-0">
                <div class="max-w-3xl">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/20 backdrop-blur-md text-white text-xs sm:text-sm font-semibold mb-4 border border-white/25"
                        data-aos="fade-down">
                        <span class="w-2 h-2 rounded-full bg-secondary animate-ping"></span>
                        <span>Kadai Resmi BUMNag Batu Hampar</span>
                    </div>

                    <h1 class="text-3xl xs:text-4xl sm:text-5xl md:text-6xl font-extrabold text-white mb-4 sm:mb-6 leading-tight"
                        data-aos="fade-up">
                        {{ $settings['hero_title'] ?? 'Belanja Produk Unggulan' }}<br>
                        <span class="text-secondary">{{ $settings['hero_subtitle'] ?? 'Batu Hampar' }}</span>
                    </h1>

                    <p class="text-base sm:text-lg md:text-xl text-white/90 mb-6 sm:mb-8 leading-relaxed max-w-2xl"
                        data-aos="fade-up" data-aos-delay="100">
                        {{ $settings['hero_description'] ?? 'Nikmati aneka produk autentik, kuliner khas, dan kerajinan nagari berkualitas tinggi langsung dari produsen lokal.' }}
                    </p>

                    <div class="flex flex-col xs:flex-row flex-wrap gap-3 sm:gap-4" data-aos="fade-up" data-aos-delay="200">
                        <a href="#kadai-section"
                            class="inline-flex items-center justify-center px-7 py-3.5 sm:py-4 bg-primary text-white font-bold rounded-xl hover:bg-primary-600 transition-all duration-200 shadow-xl hover:shadow-2xl hover:-translate-y-0.5 text-sm sm:text-base gap-2 group">
                            <span>Mulai Belanja</span>
                            <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                            </svg>
                        </a>
                        <a href="{{ route('orders.track') }}"
                            class="inline-flex items-center justify-center px-6 py-3.5 sm:py-4 bg-white/15 backdrop-blur-md text-white border border-white/30 font-semibold rounded-xl hover:bg-white hover:text-gray-900 transition-all duration-200 shadow-lg text-sm sm:text-base gap-2">
                            <span>🔍 Lacak Pesanan</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slider Controls -->
        @if ($heroImages && count($heroImages) > 1)
            <div class="absolute bottom-6 sm:bottom-10 left-0 right-0 z-10">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex items-center justify-between">
                        <!-- Indicators -->
                        <div class="flex space-x-2">
                            @foreach ($heroImages as $index => $image)
                                <button @click="goToSlide({{ $index }})"
                                    :class="currentSlide === {{ $index }} ? 'w-8 bg-secondary' : 'w-2 bg-white/50'"
                                    class="h-2 rounded-full transition-all duration-300 hover:bg-white touch-target">
                                </button>
                            @endforeach
                        </div>

                        <!-- Navigation Arrows -->
                        <div class="flex space-x-2">
                            <button @click="previousSlide"
                                class="w-10 h-10 rounded-full bg-white/20 backdrop-blur-sm text-white flex items-center justify-center hover:bg-white/30 transition-all duration-200">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 19l-7-7 7-7"></path>
                                </svg>
                            </button>
                            <button @click="nextSlide"
                                class="w-10 h-10 rounded-full bg-white/20 backdrop-blur-sm text-white flex items-center justify-center hover:bg-white/30 transition-all duration-200">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                                    </path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </section>

    <!-- Trust Badges / Keunggulan E-Commerce Nagari -->
    <section class="relative -mt-6 z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div
            class="bg-white rounded-2xl shadow-xl border border-gray-100 p-4 sm:p-6 grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 divide-y sm:divide-y-0 lg:divide-x divide-gray-100">
            <div class="flex items-center gap-3.5 p-2">
                <div
                    class="w-12 h-12 rounded-xl bg-primary/10 text-primary flex items-center justify-center text-2xl flex-shrink-0">
                    🚚
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 text-sm sm:text-base leading-tight">Pengiriman Terlacak</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Pantau status & resi kurir real-time</p>
                </div>
            </div>

            <div class="flex items-center gap-3.5 p-2 pt-4 sm:pt-2">
                <div
                    class="w-12 h-12 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-2xl flex-shrink-0">
                    💵
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 text-sm sm:text-base leading-tight">Bisa Bayar di Tempat</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Dukungan COD & Online Payment</p>
                </div>
            </div>

            <div class="flex items-center gap-3.5 p-2 pt-4 lg:pt-2">
                <div
                    class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-2xl flex-shrink-0">
                    🌿
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 text-sm sm:text-base leading-tight">100% Produk Asli</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Karya langsung UMKM Nagari</p>
                </div>
            </div>

            <div class="flex items-center gap-3.5 p-2 pt-4 lg:pt-2">
                <div
                    class="w-12 h-12 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center text-2xl flex-shrink-0">
                    🛡️
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 text-sm sm:text-base leading-tight">Jaminan Resmi BUMNag</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Transaksi amanah & terpercaya</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Banner Live Tracking Pesanan Aktif Pengguna (Tampil Otomatis Tanpa Input No. Pesanan) --}}
    @auth
        @if (isset($myActiveOrder) && $myActiveOrder)
            @php
                $activeTrack = $myActiveOrder->trackings ? $myActiveOrder->trackings->first() : null;
                $activeStatus = $myActiveOrder->tracking_status ?? 'pending';
                $isDelivered = $activeStatus === 'delivered';
            @endphp
            <section class="pt-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div
                    class="bg-gradient-to-r from-emerald-600 via-teal-600 to-primary rounded-3xl p-5 sm:p-6 text-white shadow-xl relative overflow-hidden border border-white/20">
                    <div class="flex flex-col md:flex-row items-center justify-between gap-5 relative z-10">
                        <div class="flex items-center gap-4">
                            <div
                                class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center text-3xl flex-shrink-0 shadow-inner">
                                @if ($isDelivered)
                                    🎉
                                @elseif(in_array($activeStatus, ['shipped', 'in_transit']))
                                    🚚
                                @else
                                    📦
                                @endif
                            </div>
                            <div>
                                <div class="flex items-center gap-2 flex-wrap mb-1">
                                    <span
                                        class="text-[11px] font-extrabold uppercase px-2.5 py-0.5 rounded-full bg-white/20 backdrop-blur-sm tracking-wider">
                                        Status Pesanan Anda
                                    </span>
                                    <span class="font-mono text-xs font-bold">{{ $myActiveOrder->order_number }}</span>
                                    <span
                                        class="text-xs px-2.5 py-0.5 rounded-full bg-white text-emerald-900 font-extrabold shadow-sm">
                                        {{ $myActiveOrder->tracking_badge['label'] }}
                                    </span>
                                </div>
                                <h3 class="text-base sm:text-lg font-extrabold tracking-tight">
                                    {{ $activeTrack ? $activeTrack->title : 'Pesanan Sedang Diproses' }}
                                </h3>
                                <p class="text-xs sm:text-sm text-white/90 mt-0.5">
                                    {{ $activeTrack ? ($activeTrack->description ?: 'Pesanan Anda sedang dalam proses penanganan.') : 'Paket Anda sedang disiapkan oleh penjual.' }}
                                    @if ($myActiveOrder->tracking_number)
                                        <span class="font-mono font-bold ml-1">• Resi: {{ $myActiveOrder->tracking_number }}
                                            ({{ $myActiveOrder->courier_name ?: 'Kurir BUMNag' }})</span>
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 w-full md:w-auto flex-shrink-0">
                            <a href="{{ route('orders.track.detail', $myActiveOrder->order_number) }}"
                                class="w-full md:w-auto px-6 py-3 bg-white text-emerald-900 hover:bg-emerald-50 font-extrabold rounded-xl text-xs sm:text-sm transition-all shadow-lg hover:shadow-xl flex items-center justify-center gap-2 whitespace-nowrap">
                                <span>Lacak Status Paket</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </section>
        @endif
    @endauth

    <!-- Promosi / Flash Deal Strip (jika ada promo aktif) -->
    @if ($promotions && $promotions->count() > 0)
        <section class="pt-10 pb-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div
                class="bg-gradient-to-r from-red-600 via-orange-600 to-amber-500 rounded-3xl p-6 sm:p-8 text-white shadow-xl relative overflow-hidden">
                <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-white/10 rounded-full blur-2xl"></div>
                <div class="flex flex-col md:flex-row items-center justify-between gap-6 relative z-10">
                    <div>
                        <div
                            class="inline-flex items-center gap-1.5 px-3 py-1 bg-white/20 backdrop-blur-md rounded-full text-xs font-bold uppercase tracking-wider mb-2">
                            <span>🔥</span> Penawaran Spesial Terbatas
                        </div>
                        <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Diskon & Promo Menarik Hari Ini!
                        </h2>
                        <p class="text-sm sm:text-base text-white/90 mt-1 max-w-xl">
                            Dapatkan harga hemat spesial untuk aneka produk pilihan nagari sebelum periode promo berakhir.
                        </p>
                    </div>
                    <div class="flex items-center gap-3">
                        <a href="{{ route('promotions.index') }}"
                            class="px-6 py-3 bg-white text-orange-600 font-extrabold rounded-xl hover:bg-orange-50 transition-all text-sm shadow-lg whitespace-nowrap">
                            Lihat Semua Promo ({{ $promotions->count() }}) →
                        </a>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- SECTION UTAMA: KADAI BUMNAG (STOREFRONT PRODUK E-COMMERCE) -->
    <section id="kadai-section" class="py-12 sm:py-16 bg-gray-50/70" x-data="ecomStore()">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Section Title --}}
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
                <div>
                    <div
                        class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-primary/10 text-primary font-bold text-xs uppercase tracking-wider mb-2">
                        <span>🛍️</span> Kadai Belanja Nagari
                    </div>
                    <h2 class="text-2xl xs:text-3xl sm:text-4xl font-extrabold text-gray-900 tracking-tight">
                        {{ $settings['catalog_title'] ?? 'Koleksi Produk Pilihan' }}
                    </h2>
                    <p class="text-sm sm:text-base text-gray-500 mt-1 max-w-xl">
                        {{ $settings['catalog_description'] ?? 'Pilih produk barang yang Anda sukai, filter berdasarkan kategori, dan langsung lakukan pemesanan.' }}
                    </p>
                </div>
                <div>
                    <a href="{{ route('catalogs.index') }}"
                        class="text-primary hover:text-primary-700 font-bold text-sm inline-flex items-center gap-1.5 hover:underline">
                        Buka Katalog Lengkap
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                        </svg>
                    </a>
                </div>
            </div>

            {{-- Filter & Search Toolbar Ala E-Commerce --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200/80 p-4 sm:p-5 mb-8">
                <div class="flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-4">

                    {{-- Search Input --}}
                    <div class="relative flex-1 max-w-lg">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        <input type="text" x-model="searchQuery" placeholder="Cari nama produk atau kategori..."
                            class="w-full pl-10 pr-10 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:ring-2 focus:ring-primary focus:border-primary transition-all">
                        <button type="button" x-show="searchQuery.length > 0" @click="searchQuery = ''"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    {{-- Sort Selector & Results Count --}}
                    <div class="flex items-center gap-3 justify-between lg:justify-end">
                        <span class="text-xs text-gray-500 whitespace-nowrap">
                            Menampilkan <strong class="text-gray-900" x-text="filteredProducts.length"></strong> produk
                        </span>

                        <div class="flex items-center gap-2">
                            <label class="text-xs text-gray-500 whitespace-nowrap hidden sm:inline">Urutkan:</label>
                            <select x-model="sortBy"
                                class="px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs sm:text-sm font-semibold text-gray-700 focus:bg-white focus:ring-2 focus:ring-primary focus:border-primary">
                                <option value="recommended">⭐ Paling Rekomendasi</option>
                                <option value="price_asc">💵 Harga: Rendah ke Tinggi</option>
                                <option value="price_desc">💎 Harga: Tinggi ke Rendah</option>
                                <option value="name_asc">🔤 Nama (A - Z)</option>
                                <option value="stock">📦 Stok Tersedia</option>
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Category Pill Filter Tabs --}}
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <div class="flex items-center gap-2 overflow-x-auto pb-2 scrollbar-thin">
                        <span
                            class="text-xs font-bold text-gray-400 uppercase tracking-wider mr-1 hidden sm:inline">Kategori:</span>

                        {{-- Tab Semua --}}
                        <button type="button" @click="selectedCategory = 'all'"
                            :class="selectedCategory === 'all'
                                ?
                                'bg-primary text-white shadow-md shadow-primary/20 ring-2 ring-primary' :
                                'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                            class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition-all whitespace-nowrap flex items-center gap-1.5 flex-shrink-0">
                            <span>🛍️</span>
                            <span>Semua Produk</span>
                            <span class="ml-1 px-1.5 py-0.2 rounded-full text-[10px] font-mono"
                                :class="selectedCategory === 'all' ? 'bg-white/20 text-white' :
                                    'bg-gray-200 text-gray-600'">
                                {{ $allCatalogs->count() }}
                            </span>
                        </button>

                        {{-- Tab Kategori Dinamis --}}
                        @foreach ($categoryList as $catName => $count)
                            <button type="button" @click="selectedCategory = '{{ strtolower($catName) }}'"
                                :class="selectedCategory === '{{ strtolower($catName) }}'
                                    ?
                                    'bg-primary text-white shadow-md shadow-primary/20 ring-2 ring-primary' :
                                    'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                                class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition-all whitespace-nowrap flex items-center gap-1.5 flex-shrink-0 capitalize">
                                <span>🏷️</span>
                                <span>{{ $catName }}</span>
                                <span class="ml-1 px-1.5 py-0.2 rounded-full text-[10px] font-mono"
                                    :class="selectedCategory === '{{ strtolower($catName) }}' ? 'bg-white/20 text-white' :
                                        'bg-gray-200 text-gray-600'">
                                    {{ $count }}
                                </span>
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Grid Kartu Produk E-Commerce --}}
            <div class="grid grid-cols-1 xs:grid-cols-2 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-6">
                <template x-for="product in filteredProducts" :key="product.id">
                    <div
                        class="bg-white rounded-2xl shadow-sm hover:shadow-xl border border-gray-100 overflow-hidden transition-all duration-300 flex flex-col group hover:-translate-y-1 relative">

                        {{-- Product Image & Badges --}}
                        <div class="relative aspect-square w-full bg-gray-100 overflow-hidden">
                            <a :href="product.detail_url" class="block w-full h-full">
                                <template x-if="product.image">
                                    <img :src="product.image" :alt="product.name"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                </template>
                                <template x-if="!product.image">
                                    <div
                                        class="w-full h-full bg-gradient-to-br from-mint-50 to-sage-100 flex items-center justify-center text-4xl text-gray-300">
                                        🛍️
                                    </div>
                                </template>
                            </a>

                            {{-- Floating Badges --}}
                            <div class="absolute top-2.5 left-2.5 flex flex-col gap-1 items-start">
                                <template x-if="product.is_featured">
                                    <span
                                        class="px-2.5 py-1 bg-amber-500 text-white text-[10px] font-extrabold uppercase tracking-wider rounded-lg shadow-md flex items-center gap-1">
                                        ★ Unggulan
                                    </span>
                                </template>
                                <span
                                    class="px-2 py-0.5 bg-black/60 backdrop-blur-sm text-white text-[10px] font-semibold rounded-md capitalize"
                                    x-text="product.category"></span>
                            </div>

                            {{-- Stock Indicator Badge --}}
                            <div class="absolute top-2.5 right-2.5">
                                <template x-if="product.stock <= 0">
                                    <span
                                        class="px-2.5 py-1 bg-red-600 text-white text-[10px] font-bold rounded-lg shadow-md">
                                        Habis
                                    </span>
                                </template>
                                <template x-if="product.stock > 0 && product.stock <= 5">
                                    <span
                                        class="px-2 py-0.5 bg-orange-500 text-white text-[10px] font-bold rounded-lg shadow-md">
                                        Sisa <span x-text="product.stock"></span>
                                    </span>
                                </template>
                            </div>
                        </div>

                        {{-- Product Info & Action --}}
                        <div class="p-4 sm:p-5 flex-1 flex flex-col justify-between">
                            <div>
                                {{-- UMKM Seller Name --}}
                                <div class="flex items-center gap-1 text-xs text-gray-400 mb-1.5 truncate">
                                    <svg class="w-3.5 h-3.5 text-primary flex-shrink-0" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                        </path>
                                    </svg>
                                    <span class="truncate font-medium text-gray-500" x-text="product.umkm_name"></span>
                                </div>

                                {{-- Product Title (Clickable to Detail) --}}
                                <h3
                                    class="font-bold text-gray-900 text-sm sm:text-base line-clamp-2 leading-snug group-hover:text-primary transition-colors">
                                    <a :href="product.detail_url" x-text="product.name"></a>
                                </h3>

                                {{-- Rating & Review Stats --}}
                                <div class="flex items-center gap-1.5 mt-2 text-xs text-gray-500">
                                    <div class="flex items-center text-amber-400">
                                        <span>⭐</span>
                                        <span class="font-bold text-gray-800 ml-0.5" x-text="product.rating"></span>
                                    </div>
                                    <span class="text-gray-300">•</span>
                                    <span class="text-gray-400"
                                        x-text="product.reviews_count > 0 ? product.reviews_count + ' ulasan' : 'Produk Baru'"></span>
                                </div>
                            </div>

                            {{-- Price & Buy Actions --}}
                            <div class="mt-4 pt-3 border-t border-gray-100">
                                <div class="mb-3">
                                    <span class="text-xs text-gray-400 block">Harga</span>
                                    <div class="flex items-baseline gap-1">
                                        <span class="text-lg sm:text-xl font-extrabold text-primary"
                                            x-text="product.formatted_price"></span>
                                        <span class="text-xs text-gray-500" x-text="'/' + product.unit"></span>
                                    </div>
                                </div>

                                {{-- Buttons: Detail, Add to Cart, Buy Now / Checkout --}}
                                <div class="flex items-center gap-2">
                                    {{-- Tombol Detail --}}
                                    <a :href="product.detail_url"
                                        class="p-2.5 rounded-xl border border-gray-200 text-gray-600 hover:text-primary hover:border-primary hover:bg-primary/5 transition-colors flex items-center justify-center flex-shrink-0"
                                        title="Lihat Detail Produk">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                            </path>
                                        </svg>
                                    </a>

                                    {{-- Tombol Tambah ke Keranjang --}}
                                    <template x-if="product.stock > 0">
                                        <form :action="product.add_to_cart_url" method="POST" class="flex-shrink-0">
                                            @csrf
                                            <input type="hidden" name="quantity" value="1">
                                            <button type="submit"
                                                class="p-2.5 rounded-xl bg-primary/10 text-primary border border-primary/20 hover:bg-primary hover:text-white transition-all flex items-center justify-center"
                                                title="Tambah ke Keranjang">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z">
                                                    </path>
                                                </svg>
                                            </button>
                                        </form>
                                    </template>

                                    {{-- Tombol Beli Langsung (Direct Checkout) --}}
                                    <template x-if="product.stock > 0">
                                        <form :action="product.add_to_cart_url" method="POST" class="flex-1">
                                            @csrf
                                            <input type="hidden" name="quantity" value="1">
                                            <input type="hidden" name="redirect_checkout" value="1">
                                            <button type="submit"
                                                class="w-full py-2.5 px-3 bg-primary hover:bg-primary-600 text-white font-bold rounded-xl text-xs sm:text-sm transition-all shadow-sm hover:shadow flex items-center justify-center gap-1 whitespace-nowrap">
                                                <span>Beli</span>
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                                </svg>
                                            </button>
                                        </form>
                                    </template>

                                    {{-- Jika Stok Habis --}}
                                    <template x-if="product.stock <= 0">
                                        <button type="button" disabled
                                            class="flex-1 py-2.5 px-3 bg-gray-100 text-gray-400 font-bold rounded-xl text-xs sm:text-sm cursor-not-allowed text-center">
                                            Habis
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            {{-- Empty State jika pencarian / filter tidak ada hasil --}}
            <div x-show="filteredProducts.length === 0" x-cloak
                class="bg-white rounded-2xl border border-gray-100 p-12 text-center my-6">
                <div
                    class="w-16 h-16 rounded-full bg-gray-100 text-gray-400 flex items-center justify-center text-3xl mx-auto mb-4">
                    🔍
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-1">Produk Tidak Ditemukan</h3>
                <p class="text-sm text-gray-500 max-w-sm mx-auto mb-5">
                    Tidak ada produk yang cocok dengan pencarian atau kategori yang Anda pilih.
                </p>
                <button type="button" @click="resetFilters()"
                    class="px-5 py-2.5 bg-primary text-white font-bold rounded-xl text-sm hover:bg-primary-600 transition-colors">
                    Reset Filter
                </button>
            </div>

            {{-- Banner CTA Buka Semua Produk --}}
            <div class="mt-12 text-center">
                <a href="{{ route('catalogs.index') }}"
                    class="inline-flex items-center gap-2 px-8 py-4 bg-white border-2 border-primary text-primary hover:bg-primary hover:text-white font-bold rounded-2xl shadow-sm hover:shadow-lg transition-all duration-200 text-sm sm:text-base">
                    <span>Lihat Semua Produk di Kadai BUMNag</span>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                    </svg>
                </a>
            </div>

        </div>
    </section>

    <!-- Quick Tracking CTA Banner -->
    <section class="py-10 bg-gradient-to-br from-primary-900 to-primary text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div
                class="flex flex-col lg:flex-row items-center justify-between gap-6 bg-white/10 backdrop-blur-md p-6 sm:p-8 rounded-3xl border border-white/20">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-white/20 flex items-center justify-center text-3xl flex-shrink-0">
                        📦
                    </div>
                    <div>
                        <h3 class="text-xl sm:text-2xl font-extrabold">Pelacakan Pesanan Real-Time</h3>
                        <p class="text-xs sm:text-sm text-white/80 mt-1">
                            @auth
                                Anda sedang login. Cek status paket pesanan akun Anda langsung dalam satu klik tanpa perlu
                                mencari nomor pesanan.
                            @else
                                Lacak status paket pengiriman belanjaan Anda secara langsung dengan nomor pesanan atau nomor
                                resi kurir.
                            @endauth
                        </p>
                    </div>
                </div>

                @auth
                    <div class="flex items-center gap-3 w-full lg:w-auto">
                        <a href="{{ route('orders.track') }}"
                            class="w-full lg:w-auto px-7 py-3.5 bg-secondary hover:bg-secondary-600 text-white font-extrabold rounded-xl text-sm transition-all shadow-md flex items-center justify-center gap-2 whitespace-nowrap">
                            <span>Buka Status Pesanan Saya Langsung</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </a>
                    </div>
                @else
                    <form action="{{ route('orders.track.search') }}" method="POST"
                        class="w-full lg:w-auto flex flex-col sm:flex-row gap-2">
                        @csrf
                        <input type="text" name="search" placeholder="Masukkan No. Pesanan / Resi..." required
                            class="px-4 py-3 bg-white text-gray-900 placeholder-gray-400 rounded-xl text-sm font-mono focus:ring-2 focus:ring-secondary uppercase outline-none w-full sm:w-72">
                        <button type="submit"
                            class="px-6 py-3 bg-secondary hover:bg-secondary-600 text-white font-bold rounded-xl text-sm transition-all shadow-md whitespace-nowrap flex items-center justify-center gap-1.5">
                            <span>Lacak Sekarang</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </section>

    <!-- Unit Usaha / Mitra UMKM Section -->
    <section id="unit-usaha" class="py-12 sm:py-16 bg-white border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10 sm:mb-14">
                <div
                    class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-secondary/10 text-secondary font-bold text-xs uppercase tracking-wider mb-2">
                    <span>🏬</span> Mitra Produsen Lokal
                </div>
                <h2 class="text-2xl xs:text-3xl sm:text-4xl font-extrabold text-gray-900 tracking-tight">
                    {{ $settings['about_title'] ?? 'Unit Usaha & UMKM Binaan' }}
                </h2>
                <p class="text-sm sm:text-base text-gray-500 max-w-xl mx-auto mt-2">
                    {{ $settings['about_description'] ?? 'Berbagai unit usaha dan kelompok pengrajin yang memproduksi barang-barang berkualitas di Nagari Batu Hampar.' }}
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($umkms as $profile)
                    <div
                        class="group bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-100 hover:-translate-y-1 flex flex-col justify-between">
                        <div>
                            @if ($profile->banner)
                                <div class="h-40 overflow-hidden">
                                    <img src="{{ Storage::url($profile->banner) }}" alt="{{ $profile->name }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                        loading="lazy">
                                </div>
                            @elseif($profile->logo)
                                <div
                                    class="h-40 bg-gradient-to-br from-primary/10 to-sage/20 flex items-center justify-center p-6">
                                    <img src="{{ Storage::url($profile->logo) }}" alt="{{ $profile->name }}"
                                        class="max-h-full max-w-full object-contain" loading="lazy">
                                </div>
                            @else
                                <div
                                    class="h-40 bg-gradient-to-br from-primary/10 to-sage/20 flex items-center justify-center text-4xl text-primary/40">
                                    🏪
                                </div>
                            @endif

                            <div class="p-5">
                                @if ($profile->tagline)
                                    <span
                                        class="inline-block px-2.5 py-0.5 bg-secondary/10 text-secondary rounded-full text-xs font-semibold mb-2">
                                        {{ $profile->tagline }}
                                    </span>
                                @endif
                                <h3
                                    class="text-lg font-bold text-gray-900 mb-2 group-hover:text-primary transition-colors">
                                    {{ $profile->name }}
                                </h3>
                                @if ($profile->about)
                                    <p class="text-xs sm:text-sm text-gray-500 line-clamp-2">
                                        {{ Str::limit(strip_tags($profile->about), 120) }}
                                    </p>
                                @endif
                            </div>
                        </div>

                        <div class="p-5 pt-0">
                            <a href="{{ route('umkm.show', $profile->slug) }}"
                                class="w-full inline-flex items-center justify-center gap-1.5 py-2.5 px-4 bg-gray-50 hover:bg-primary hover:text-white text-gray-700 font-bold rounded-xl text-xs sm:text-sm transition-all">
                                <span>Kunjungi Toko / Profil</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>


    <!-- Transparansi Laporan Section -->
    @if ($latestReports && $latestReports->count() > 0)
        <section class="py-12 sm:py-16 bg-white border-t border-gray-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-end mb-8 gap-4">
                    <div>
                        <div
                            class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sage-100 text-sage-800 font-bold text-xs uppercase tracking-wider mb-2">
                            <span>📊</span> Transparansi Publik
                        </div>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">
                            {{ $settings['reports_title'] ?? 'Laporan & Akuntabilitas' }}
                        </h2>
                    </div>
                    <a href="{{ route('reports.index') }}" class="text-primary hover:text-primary-600 font-bold text-sm">
                        Lihat Semua Laporan →
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($latestReports->take(3) as $report)
                        <div
                            class="bg-gray-50/80 rounded-2xl p-5 border border-gray-200/70 hover:border-primary transition-colors">
                            <div class="flex items-center justify-between text-xs text-gray-500 mb-2">
                                <span
                                    class="px-2 py-0.5 bg-secondary/10 text-secondary rounded font-bold uppercase">{{ $report->type }}</span>
                                <span class="font-mono">{{ $report->year }}</span>
                            </div>
                            <h3 class="font-bold text-gray-900 text-base mb-2 line-clamp-2">
                                {{ $report->title }}
                            </h3>
                            <a href="{{ route('reports.show', $report->slug) }}"
                                class="text-xs text-primary font-bold hover:underline mt-2 inline-block">
                                Unduh / Lihat Dokumen →
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif



    <!-- WhatsApp Support Floating / CTA Section -->
    <section class="py-12 sm:py-16 bg-gradient-to-r from-primary to-sage-600 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-2xl sm:text-4xl font-extrabold mb-3">
                {{ $settings['cta_title'] ?? 'Butuh Bantuan atau Ingin Memesan dalam Jumlah Besar?' }}
            </h2>
            <p class="text-sm sm:text-base text-white/90 max-w-xl mx-auto mb-6">
                Tim layanan pelanggan Kadai BUMNag siap membantu menjawab pertanyaan seputar produk, kurir, dan kemitraan.
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="https://wa.me/{{ $globalSettings['contact_whatsapp'] ?? '6281234567890' }}?text=Halo%20BUMNag%20Batu%20Hampar,%20saya%20tertarik%20dengan%20produk%20di%20Kadai"
                    target="_blank"
                    class="inline-flex items-center gap-2 px-7 py-3.5 bg-emerald-500 hover:bg-emerald-600 text-white font-extrabold rounded-2xl shadow-xl transition-all">
                    <span>💬</span>
                    <span>Chat WhatsApp Customer Service</span>
                </a>
                <a href="{{ route('catalogs.index') }}"
                    class="inline-flex items-center gap-2 px-7 py-3.5 bg-white text-gray-900 hover:bg-gray-100 font-extrabold rounded-2xl shadow-xl transition-all">
                    <span>Katalog Lengkap</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Berita Terkini Section -->
    <section class="py-12 sm:py-16 bg-gray-50 border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-end mb-8 sm:mb-12 gap-4">
                <div>
                    <div
                        class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-primary/10 text-primary font-bold text-xs uppercase tracking-wider mb-2">
                        <span>📰</span> Kabar Nagari
                    </div>
                    <h2 class="text-2xl xs:text-3xl sm:text-4xl font-extrabold text-gray-900 tracking-tight">
                        {{ $settings['news_title'] ?? 'Berita & Informasi Terbaru' }}
                    </h2>
                    <p class="text-sm sm:text-base text-gray-500 mt-1">
                        {{ $settings['news_description'] ?? 'Informasi kegiatan, perkembangan usaha, dan pengumuman BUMNag.' }}
                    </p>
                </div>
                <a href="{{ route('news.index') }}"
                    class="text-primary hover:text-primary-600 font-bold text-sm inline-flex items-center gap-1">
                    Lihat Semua Berita →
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($latestNews as $news)
                    <article
                        class="bg-white rounded-2xl shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden border border-gray-100 flex flex-col justify-between group">
                        <div>
                            @if ($news->featured_image)
                                <div class="h-44 overflow-hidden">
                                    <img src="{{ Storage::url($news->featured_image) }}" alt="{{ $news->title }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                        loading="lazy">
                                </div>
                            @else
                                <div
                                    class="h-44 bg-gradient-to-br from-sage/10 to-mint/20 flex items-center justify-center text-3xl text-gray-300">
                                    📰
                                </div>
                            @endif

                            <div class="p-5">
                                <div class="flex items-center justify-between text-xs text-gray-400 mb-2">
                                    @if ($news->category)
                                        <span class="px-2 py-0.5 bg-primary/10 text-primary rounded-md font-semibold">
                                            {{ $news->category->name }}
                                        </span>
                                    @endif
                                    <span>{{ $news->published_at ? $news->published_at->format('d M Y') : '-' }}</span>
                                </div>

                                <h3
                                    class="font-bold text-gray-900 text-base mb-2 group-hover:text-primary transition-colors line-clamp-2">
                                    {{ $news->title }}
                                </h3>

                                @if ($news->excerpt)
                                    <p class="text-xs sm:text-sm text-gray-500 line-clamp-2">
                                        {{ $news->excerpt }}
                                    </p>
                                @endif
                            </div>
                        </div>

                        <div class="p-5 pt-0">
                            <a href="{{ route('news.show', $news->slug) }}"
                                class="text-xs sm:text-sm text-primary font-bold hover:underline inline-flex items-center gap-1">
                                Baca Selengkapnya →
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>


@endsection

@push('scripts')
    <script>
        // Hero Slider
        function heroSlider() {
            return {
                currentSlide: 0,
                totalSlides: {{ count($heroImages) }},
                autoplayInterval: null,

                init() {
                    if (this.totalSlides > 1) {
                        this.startAutoplay();
                    }
                },

                nextSlide() {
                    this.currentSlide = (this.currentSlide + 1) % this.totalSlides;
                    this.resetAutoplay();
                },

                previousSlide() {
                    this.currentSlide = (this.currentSlide - 1 + this.totalSlides) % this.totalSlides;
                    this.resetAutoplay();
                },

                goToSlide(index) {
                    this.currentSlide = index;
                    this.resetAutoplay();
                },

                startAutoplay() {
                    this.autoplayInterval = setInterval(() => {
                        this.nextSlide();
                    }, {{ $settings['hero_autoplay_duration'] ?? 5000 }});
                },

                resetAutoplay() {
                    if (this.autoplayInterval) {
                        clearInterval(this.autoplayInterval);
                        this.startAutoplay();
                    }
                }
            }
        }

        // E-Commerce Product Filter & Sort
        function ecomStore() {
            return {
                selectedCategory: 'all',
                searchQuery: '',
                sortBy: 'recommended',
                products: @json($productsJson, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),

                get filteredProducts() {
                    let list = this.products.filter(item => {
                        // Category filter
                        if (this.selectedCategory !== 'all') {
                            const normCat = (item.category || '').toLowerCase().trim();
                            const normSel = this.selectedCategory.toLowerCase().trim();
                            if (normCat !== normSel) {
                                return false;
                            }
                        }

                        // Search filter
                        if (this.searchQuery.trim() !== '') {
                            const q = this.searchQuery.toLowerCase().trim();
                            const name = (item.name || '').toLowerCase();
                            const cat = (item.category || '').toLowerCase();
                            const umkm = (item.umkm_name || '').toLowerCase();
                            if (!name.includes(q) && !cat.includes(q) && !umkm.includes(q)) {
                                return false;
                            }
                        }

                        return true;
                    });

                    // Sorting
                    if (this.sortBy === 'price_asc') {
                        list.sort((a, b) => a.price - b.price);
                    } else if (this.sortBy === 'price_desc') {
                        list.sort((a, b) => b.price - a.price);
                    } else if (this.sortBy === 'name_asc') {
                        list.sort((a, b) => a.name.localeCompare(b.name));
                    } else if (this.sortBy === 'stock') {
                        list.sort((a, b) => b.stock - a.stock);
                    } else {
                        // recommended: featured first
                        list.sort((a, b) => (b.is_featured ? 1 : 0) - (a.is_featured ? 1 : 0));
                    }

                    return list;
                },

                resetFilters() {
                    this.selectedCategory = 'all';
                    this.searchQuery = '';
                    this.sortBy = 'recommended';
                }
            }
        }
    </script>
@endpush
