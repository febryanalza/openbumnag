@extends('layouts.app')

@section('title', ($settings['catalog_title'] ?? 'Kadai BUMNag') . ' - ' . ($settings['site_name'] ?? 'Beranda'))
@section('description', $settings['site_description'] ?? 'Katalog resmi produk UMKM Nagari Batu Hampar')

@section('content')
@php
    $heroTitle = (!empty($settings['hero_title']) && $settings['hero_title'] !== 'Selamat Datang di')
        ? $settings['hero_title']
        : 'Selamat Berbelanja';
    $heroSubtitle = (!empty($settings['hero_subtitle']) && $settings['hero_subtitle'] !== 'Batu Hampar')
        ? $settings['hero_subtitle']
        : 'Nagari ' . ($settings['site_name'] ?? 'Batu Hampar');
    $heroDescription = (!empty($settings['hero_description']) && $settings['hero_description'] !== 'Marketplace Nagari yang berkomitmen untuk kesejahteraan masyarakat')
        ? $settings['hero_description']
        : 'Membangun Nagari Mandiri melalui Technopreneurship dan Ekonomi Digital';
@endphp

<!-- Hero Storefront Banner -->
<section class="relative min-h-[500px] h-[72svh] max-h-[680px] overflow-hidden bg-gray-900" x-data="heroSlider()">
    <!-- Slider Background -->
    <div class="absolute inset-0">
        @if($heroImages && count($heroImages) > 0)
        <div class="relative h-full w-full flex"
             :style="`transform: translateX(-${currentSlide * 100}%); transition: transform 0.8s cubic-bezier(0.4, 0, 0.2, 1);`">
            @foreach($heroImages as $index => $image)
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
                <img src="{{ Storage::url($imagePath) }}"
                     alt="{{ $imageTitle }}"
                     class="w-full h-full object-cover"
                     loading="{{ $index === 0 ? 'eager' : 'lazy' }}">
                <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/55 to-black/25"></div>
            </div>
            @endforeach
        </div>
        @else
        <div class="relative h-full w-full bg-gradient-to-br from-[#2B1105] via-[#5C2208] to-[#1F3324]">
            <div class="absolute inset-0 opacity-25"
                 style="background-image: radial-gradient(circle at 20% 35%, #F7AD45 0%, transparent 45%), radial-gradient(circle at 80% 65%, #BB3E00 0%, transparent 50%);"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-black/65 via-black/40 to-transparent"></div>
        </div>
        @endif
    </div>

    <!-- Hero Content -->
    <div class="relative h-full flex items-center pt-14 pb-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
            <div class="max-w-2xl">
                <!-- Official Store Badge -->
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white/95 text-xs sm:text-sm font-medium mb-5">
                    <span class="w-2 h-2 rounded-full bg-secondary animate-pulse"></span>
                    <span>Kadai Resmi BUMNag {{ $settings['site_name'] ?? 'Batu Hampar' }}</span>
                </div>

                <h1 class="text-3xl xs:text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white mb-4 leading-tight tracking-tight">
                    {{ $heroTitle }}<br>
                    <span class="text-secondary">{{ $heroSubtitle }}</span>
                </h1>

                <p class="text-sm xs:text-base sm:text-lg text-white/85 mb-7 leading-relaxed max-w-xl">
                    {{ $heroDescription }}
                </p>

                <div class="flex flex-wrap items-center gap-3 sm:gap-4">
                    <a href="#katalog"
                       class="inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-primary hover:bg-primary-600 text-white font-semibold rounded-xl transition-all duration-200 shadow-lg hover:shadow-xl hover:-translate-y-0.5 text-sm sm:text-base">
                        <span>Mulai Belanja</span>
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                    </a>
                    <a href="{{ route('lacak-pesanan') }}"
                       class="inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-white/15 hover:bg-white/25 backdrop-blur-md border border-white/25 text-white font-semibold rounded-xl transition-all duration-200 text-sm sm:text-base">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        <span>Lacak Pesanan</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Slider Controls -->
    @if($heroImages && count($heroImages) > 1)
    <div class="absolute bottom-16 sm:bottom-20 left-0 right-0 z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    @foreach($heroImages as $index => $image)
                    <button @click="goToSlide({{ $index }})"
                            :class="currentSlide === {{ $index }} ? 'w-8 bg-secondary' : 'w-2.5 bg-white/50'"
                            class="h-2.5 rounded-full transition-all duration-300 hover:bg-white"
                            aria-label="Slide {{ $index + 1 }}">
                    </button>
                    @endforeach
                </div>

                <div class="flex items-center space-x-2">
                    <button @click="previousSlide"
                            class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-white/15 backdrop-blur-sm border border-white/20 text-white flex items-center justify-center hover:bg-white/30 transition-all duration-200"
                            aria-label="Slide sebelumnya">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                    </button>
                    <button @click="nextSlide"
                            class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-white/15 backdrop-blur-sm border border-white/20 text-white flex items-center justify-center hover:bg-white/30 transition-all duration-200"
                            aria-label="Slide berikutnya">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif
</section>

<!-- Floating Marketplace Trust Bar -->
<section class="relative z-20 -mt-10 sm:-mt-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto bg-white rounded-2xl shadow-xl shadow-gray-200/70 border border-gray-100 p-4 sm:p-6">
        <div class="grid grid-cols-1 xs:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-orange-50 text-primary flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-gray-900">Pengiriman Terlacak</h3>
                    <p class="text-xs text-gray-500">Pantau paket pesanan real-time</p>
                </div>
            </div>

            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-gray-900">Bisa Bayar di Tempat</h3>
                    <p class="text-xs text-gray-500">Dukungan COD & pembayaran online</p>
                </div>
            </div>

            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-gray-900">100% Produk Asli</h3>
                    <p class="text-xs text-gray-500">Karya langsung UMKM Nagari</p>
                </div>
            </div>

            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-gray-900">Jaminan Resmi BUMNag</h3>
                    <p class="text-xs text-gray-500">Transaksi aman & terpercaya</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Main Catalog Section (Kodai Kami) -->
<section id="katalog" class="pt-12 sm:pt-16 pb-16 sm:pb-20 bg-gray-50" x-data="homepageCatalog()">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Header -->
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-6 sm:mb-8">
            <div>
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-orange-50 border border-orange-100 text-primary text-xs font-bold uppercase tracking-wider mb-3">
                    <span>🛍️</span>
                    <span>Galeri Produk Nagari</span>
                </div>
                <h2 class="text-2xl xs:text-3xl sm:text-4xl font-extrabold text-gray-900 tracking-tight">
                    {{ $settings['catalog_title'] ?? 'Kodai Kami' }}
                </h2>
                <p class="text-sm sm:text-base text-gray-500 mt-1">
                    {{ $settings['catalog_description'] ?? 'Produk-produk berkualitas dari unit usaha kami' }}
                </p>
            </div>

            <a href="{{ route('catalogs.index') }}"
               class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary hover:text-primary-600 transition-colors whitespace-nowrap">
                <span>Buka Katalog Lengkap</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                </svg>
            </a>
        </div>

        <!-- Interactive Search, Sort & Category Filter Box -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 sm:p-6 mb-8">
            <!-- Top Row: Search + Count + Sort -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 sm:gap-4">
                <!-- Search Input -->
                <div class="relative flex-1 max-w-xl">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <input type="text"
                           x-model="search"
                           @input="resetLimit()"
                           placeholder="Cari nama produk, toko, atau kategori..."
                           class="w-full pl-10 pr-9 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:bg-white focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                    <button x-show="search.length > 0"
                            x-cloak
                            @click="search = ''; resetLimit()"
                            type="button"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600"
                            aria-label="Bersihkan pencarian">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <!-- Product Counter + UMKM Filter + Sort Select -->
                <div class="flex flex-wrap items-center justify-between md:justify-end gap-3">
                    <span class="text-xs sm:text-sm text-gray-500">
                        Menampilkan <strong class="text-gray-900" x-text="filteredProducts.length"></strong> dari <strong class="text-gray-900" x-text="products.length"></strong> produk
                    </span>

                    @if($umkms && $umkms->count() > 1)
                    <select x-model="selectedUmkm"
                            @change="resetLimit()"
                            class="px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs sm:text-sm font-medium text-gray-700 focus:bg-white focus:ring-2 focus:ring-primary/20 focus:border-primary">
                        <option value="">🏪 Semua Unit Usaha</option>
                        @foreach($umkms as $umkm)
                        <option value="{{ $umkm->id }}">{{ $umkm->name }}</option>
                        @endforeach
                    </select>
                    @endif

                    <select x-model="sortBy"
                            class="px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs sm:text-sm font-semibold text-gray-800 focus:bg-white focus:ring-2 focus:ring-primary/20 focus:border-primary">
                        <option value="recommended">⭐ Paling Rekomendasi</option>
                        <option value="newest">🆕 Produk Terbaru</option>
                        <option value="price_asc">💰 Harga Terendah</option>
                        <option value="price_desc">💎 Harga Tertinggi</option>
                        <option value="popular">🔥 Paling Populer</option>
                    </select>
                </div>
            </div>

            <!-- Bottom Row: Category Pills -->
            <div class="flex flex-wrap items-center gap-2 pt-4 mt-4 border-t border-gray-100">
                <span class="text-[11px] font-bold uppercase tracking-wider text-gray-400 mr-1">Kategori:</span>

                <button type="button"
                        @click="selectedCategory = 'all'; resetLimit()"
                        :class="selectedCategory === 'all'
                            ? 'bg-primary text-white shadow-sm shadow-primary/30'
                            : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs sm:text-sm font-semibold transition-all duration-150">
                    <span>🏷️</span>
                    <span>Semua Produk</span>
                    <span class="px-1.5 py-0.5 rounded-full text-[11px]"
                          :class="selectedCategory === 'all' ? 'bg-white/20 text-white' : 'bg-white text-gray-600'"
                          x-text="products.length">{{ $catalogs->count() }}</span>
                </button>

                @foreach($categories as $cat)
                <button type="button"
                        @click="selectedCategory = '{{ $cat['key'] }}'; resetLimit()"
                        :class="selectedCategory === '{{ $cat['key'] }}'
                            ? 'bg-primary text-white shadow-sm shadow-primary/30'
                            : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs sm:text-sm font-semibold transition-all duration-150">
                    <span>{{ $cat['icon'] }}</span>
                    <span>{{ $cat['label'] }}</span>
                    <span class="px-1.5 py-0.5 rounded-full text-[11px]"
                          :class="selectedCategory === '{{ $cat['key'] }}' ? 'bg-white/20 text-white' : 'bg-white text-gray-600'">{{ $cat['count'] }}</span>
                </button>
                @endforeach
            </div>
        </div>

        <!-- Product Grid -->
        <template x-if="filteredProducts.length > 0">
            <div>
                <div class="grid grid-cols-1 xs:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5 sm:gap-6">
                    <template x-for="product in visibleProducts" :key="product.id">
                        <article class="bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden group flex flex-col hover:-translate-y-1">
                            <!-- Image Container -->
                            <a :href="product.detail_url" class="block relative aspect-square overflow-hidden bg-gray-100">
                                <template x-if="product.image_url">
                                    <img :src="product.image_url"
                                         :alt="product.name"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                         loading="lazy">
                                </template>
                                <template x-if="!product.image_url">
                                    <div class="w-full h-full bg-gradient-to-br from-orange-50 via-amber-50 to-sage-50 flex items-center justify-center">
                                        <svg class="w-16 h-16 text-primary/25" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                        </svg>
                                    </div>
                                </template>

                                <!-- Top-Left Category Pill -->
                                <template x-if="product.category_label">
                                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-black/60 backdrop-blur-sm text-white text-[11px] font-semibold"
                                          x-text="product.category_label"></span>
                                </template>

                                <!-- Top-Right Stock / Featured Badge -->
                                <template x-if="!product.in_stock">
                                    <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-red-500 text-white text-[11px] font-bold shadow-sm">
                                        Habis
                                    </span>
                                </template>
                                <template x-if="product.in_stock && product.is_featured">
                                    <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-secondary text-white text-[11px] font-bold shadow-sm flex items-center gap-1">
                                        <span>★</span>
                                        <span>Unggulan</span>
                                    </span>
                                </template>
                                <template x-if="product.in_stock && !product.is_featured && product.stock < 10">
                                    <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-orange-500 text-white text-[11px] font-bold shadow-sm"
                                          x-text="'Sisa ' + product.stock"></span>
                                </template>
                            </a>

                            <!-- Card Body -->
                            <div class="p-4 sm:p-5 flex-1 flex flex-col">
                                <!-- Store / UMKM Name -->
                                <a :href="product.umkm_url"
                                   class="inline-flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-wide text-gray-400 hover:text-primary transition-colors mb-1.5 truncate">
                                    <svg class="w-3.5 h-3.5 text-primary/70 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                    </svg>
                                    <span class="truncate" x-text="product.umkm_name"></span>
                                </a>

                                <!-- Product Title -->
                                <h3 class="text-base font-bold text-gray-900 group-hover:text-primary transition-colors line-clamp-2 mb-1.5">
                                    <a :href="product.detail_url" x-text="product.name"></a>
                                </h3>

                                <!-- Rating / New Badge -->
                                <div class="flex items-center gap-1.5 text-xs mb-3">
                                    <span class="inline-flex items-center gap-0.5 font-semibold text-gray-700">
                                        <svg class="w-3.5 h-3.5 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                        </svg>
                                        <span x-text="product.reviews_count > 0 ? product.average_rating.toFixed(1) : '0'"></span>
                                    </span>
                                    <span class="text-gray-300">•</span>
                                    <span class="text-gray-400" x-text="product.reviews_count > 0 ? (product.reviews_count + ' ulasan') : 'Produk Baru'"></span>
                                </div>

                                <!-- Price -->
                                <div class="mt-auto pt-2 border-t border-gray-100">
                                    <span class="block text-[11px] text-gray-400">Harga</span>
                                    <div class="flex items-baseline gap-1">
                                        <span class="text-lg sm:text-xl font-extrabold text-primary" x-text="product.formatted_price"></span>
                                        <template x-if="product.unit && product.price > 0">
                                            <span class="text-xs text-gray-400" x-text="'/' + product.unit"></span>
                                        </template>
                                    </div>
                                </div>

                                <!-- Actions Row -->
                                <div class="mt-3.5 flex items-center gap-2">
                                    <!-- Quick View Detail Button -->
                                    <a :href="product.detail_url"
                                       class="w-10 h-10 rounded-xl bg-gray-50 hover:bg-gray-100 border border-gray-200 text-gray-600 hover:text-gray-900 flex items-center justify-center transition-colors flex-shrink-0"
                                       title="Lihat Detail Produk">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </a>

                                    <template x-if="product.in_stock">
                                        <div class="flex-1 flex items-center gap-2">
                                            <!-- Add to Cart Button -->
                                            <form :action="product.add_to_cart_url" method="POST">
                                                <input type="hidden" name="_token" :value="csrfToken">
                                                <input type="hidden" name="quantity" value="1">
                                                <button type="submit"
                                                        class="w-10 h-10 rounded-xl bg-primary-50 hover:bg-primary-100 border border-primary-200 text-primary flex items-center justify-center transition-colors flex-shrink-0"
                                                        title="Tambah ke Keranjang">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                                    </svg>
                                                </button>
                                            </form>

                                            <!-- Direct Buy Button -->
                                            <form :action="product.add_to_cart_url" method="POST" class="flex-1">
                                                <input type="hidden" name="_token" :value="csrfToken">
                                                <input type="hidden" name="quantity" value="1">
                                                <input type="hidden" name="redirect_checkout" value="1">
                                                <button type="submit"
                                                        class="w-full h-10 px-3 rounded-xl bg-primary hover:bg-primary-600 text-white text-xs sm:text-sm font-semibold flex items-center justify-center gap-1.5 shadow-sm transition-all">
                                                    <span>Beli</span>
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </template>

                                    <template x-if="!product.in_stock">
                                        <button type="button"
                                                disabled
                                                class="flex-1 h-10 rounded-xl bg-gray-100 text-gray-400 text-xs sm:text-sm font-semibold cursor-not-allowed">
                                            Habis
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </article>
                    </template>
                </div>

                <!-- Load More Button (if more products match than current displayLimit) -->
                <div x-show="filteredProducts.length > displayLimit" x-cloak class="text-center mt-8">
                    <button type="button"
                            @click="displayLimit += 12"
                            class="inline-flex items-center gap-2 px-6 py-3 bg-white hover:bg-gray-50 text-gray-800 font-semibold rounded-xl border border-gray-200 shadow-sm transition-all text-sm">
                        <span>Tampilkan Lebih Banyak Produk</span>
                        <span class="text-xs text-gray-400" x-text="'(' + (filteredProducts.length - displayLimit) + ' lagi)'"></span>
                    </button>
                </div>
            </div>
        </template>

        <!-- Empty Filter Result State -->
        <template x-if="products.length > 0 && filteredProducts.length === 0">
            <div class="bg-white rounded-2xl border border-gray-100 p-10 sm:p-14 text-center">
                <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-orange-50 text-primary flex items-center justify-center">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <h3 class="text-lg sm:text-xl font-bold text-gray-900 mb-1.5">Produk Tidak Ditemukan</h3>
                <p class="text-sm text-gray-500 max-w-md mx-auto mb-5">
                    Tidak ada produk yang cocok dengan pencarian atau filter kategori yang dipilih.
                </p>
                <button type="button"
                        @click="resetFilters()"
                        class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary hover:bg-primary-600 text-white text-sm font-semibold rounded-xl transition-colors">
                    Reset Filter Pencarian
                </button>
            </div>
        </template>

        <!-- Empty Database Catalog State -->
        @if($catalogs->isEmpty())
        <div class="bg-white rounded-2xl border border-gray-100 p-10 sm:p-16 text-center">
            <div class="w-20 h-20 mx-auto mb-5 rounded-3xl bg-orange-50 text-primary flex items-center justify-center">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                </svg>
            </div>
            <h3 class="text-xl sm:text-2xl font-bold text-gray-900 mb-2">Katalog Produk Belum Tersedia</h3>
            <p class="text-sm sm:text-base text-gray-500 max-w-md mx-auto mb-6">
                Saat ini belum ada produk yang ditambahkan ke dalam katalog Kadai BUMNag.
            </p>
            @auth
                @if(Auth::user()->canAccessAdmin())
                <a href="{{ route('admin.catalogs.create') }}"
                   class="inline-flex items-center gap-2 px-6 py-3 bg-primary hover:bg-primary-600 text-white font-semibold rounded-xl shadow-md transition-all text-sm">
                    <span>+ Tambah Produk Pertama</span>
                </a>
                @endif
            @endauth
        </div>
        @endif

        <!-- Bottom Link to Full Catalog Page -->
        @if($catalogs->isNotEmpty())
        <div class="text-center mt-10 sm:mt-12">
            <a href="{{ route('catalogs.index') }}"
               class="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-xl border-2 border-primary/30 text-primary hover:bg-primary hover:text-white hover:border-primary font-semibold text-sm transition-all duration-200">
                <span>Lihat Semua Produk di Kadai BUMNag</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                </svg>
            </a>
        </div>
        @endif
    </div>
</section>

<!-- Real-Time Order Tracking Strip -->
<section class="bg-gradient-to-r from-[#4F1A00] via-[#7A2900] to-[#4F1A00] py-10 sm:py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl p-6 sm:p-8 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="flex items-start sm:items-center gap-4">
                <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-white/15 border border-white/20 text-secondary flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg sm:text-xl font-extrabold text-white">Pelacakan Pesanan Real-Time</h3>
                    <p class="text-xs sm:text-sm text-white/80 mt-1 max-w-xl">
                        Lacak status paket pengiriman belanjaan Anda secara langsung dengan nomor pesanan atau resi kurir.
                    </p>
                </div>
            </div>

            <form action="{{ route('lacak-pesanan') }}" method="GET" class="flex flex-col xs:flex-row items-stretch xs:items-center gap-2.5 w-full lg:w-auto lg:min-w-[420px]">
                <input type="text"
                       name="order_number"
                       required
                       placeholder="MASUKKAN NO. PESANAN / RESI..."
                       class="flex-1 px-4 py-3 rounded-xl bg-white text-gray-900 placeholder-gray-400 text-xs sm:text-sm font-medium focus:outline-none focus:ring-2 focus:ring-secondary">
                <button type="submit"
                        class="inline-flex items-center justify-center gap-1.5 px-5 py-3 rounded-xl bg-secondary hover:bg-secondary-600 text-white font-bold text-xs sm:text-sm shadow-md transition-all whitespace-nowrap">
                    <span>Lacak Sekarang</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                    </svg>
                </button>
            </form>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    function heroSlider() {
        return {
            currentSlide: 0,
            totalSlides: {{ count($heroImages ?? []) }},
            autoplayInterval: null,

            init() {
                if (this.totalSlides > 1) {
                    this.startAutoplay();
                }
            },

            nextSlide() {
                if (this.totalSlides <= 1) return;
                this.currentSlide = (this.currentSlide + 1) % this.totalSlides;
                this.resetAutoplay();
            },

            previousSlide() {
                if (this.totalSlides <= 1) return;
                this.currentSlide = (this.currentSlide - 1 + this.totalSlides) % this.totalSlides;
                this.resetAutoplay();
            },

            goToSlide(index) {
                if (this.totalSlides <= 1) return;
                this.currentSlide = index;
                this.resetAutoplay();
            },

            startAutoplay() {
                this.autoplayInterval = setInterval(() => {
                    this.currentSlide = (this.currentSlide + 1) % this.totalSlides;
                }, {{ $settings['hero_autoplay_duration'] ?? 5000 }});
            },

            resetAutoplay() {
                clearInterval(this.autoplayInterval);
                this.startAutoplay();
            }
        }
    }

    function homepageCatalog() {
        return {
            products: @js($catalogItems),
            csrfToken: '{{ csrf_token() }}',
            search: '',
            selectedCategory: 'all',
            selectedUmkm: '',
            sortBy: 'recommended',
            displayLimit: 12,

            get filteredProducts() {
                const keyword = this.search.trim().toLowerCase();

                let list = this.products.filter((item) => {
                    if (this.selectedCategory !== 'all' && item.category_key !== this.selectedCategory) {
                        return false;
                    }
                    if (this.selectedUmkm !== '' && String(item.umkm_id) !== String(this.selectedUmkm)) {
                        return false;
                    }
                    if (keyword !== '') {
                        const matchName = (item.name || '').toLowerCase().includes(keyword);
                        const matchCat = (item.category_label || '').toLowerCase().includes(keyword);
                        const matchUmkm = (item.umkm_name || '').toLowerCase().includes(keyword);
                        return matchName || matchCat || matchUmkm;
                    }
                    return true;
                });

                return list.slice().sort((a, b) => {
                    // Always prioritize in-stock items first unless sorting explicitly by price/newest
                    if (this.sortBy === 'price_asc') {
                        return a.price - b.price;
                    }
                    if (this.sortBy === 'price_desc') {
                        return b.price - a.price;
                    }
                    if (this.sortBy === 'newest') {
                        return b.created_ts - a.created_ts;
                    }
                    if (this.sortBy === 'popular') {
                        const scoreA = (a.reviews_count * 10) + a.view_count;
                        const scoreB = (b.reviews_count * 10) + b.view_count;
                        return scoreB - scoreA;
                    }
                    // Default: 'recommended' (in-stock -> featured -> rating -> newest)
                    if (a.in_stock !== b.in_stock) return a.in_stock ? -1 : 1;
                    if (a.is_featured !== b.is_featured) return a.is_featured ? -1 : 1;
                    if (b.average_rating !== a.average_rating) return b.average_rating - a.average_rating;
                    return b.created_ts - a.created_ts;
                });
            },

            get visibleProducts() {
                return this.filteredProducts.slice(0, this.displayLimit);
            },

            resetLimit() {
                this.displayLimit = 12;
            },

            resetFilters() {
                this.search = '';
                this.selectedCategory = 'all';
                this.selectedUmkm = '';
                this.sortBy = 'recommended';
                this.displayLimit = 12;
            }
        }
    }
</script>
@endpush
