<nav x-data="{ mobileMenuOpen: false, scrolled: false }" 
     @scroll.window="scrolled = window.pageYOffset > 50"
     :class="scrolled ? 'bg-white shadow-md' : 'bg-transparent'"
     class="fixed top-0 left-0 right-0 z-50 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            
            <!-- Logo -->
            <div class="flex-shrink-0 flex items-center">
                <a href="{{ route('home') }}" class="flex items-center space-x-3">
                    @if(!empty($globalSettings['site_logo']))
                        <!-- Logo from settings -->
                        <div class="w-12 h-12 rounded-lg overflow-hidden flex items-center justify-center bg-white/10">
                            <img src="{{ Storage::url($globalSettings['site_logo']) }}" 
                                 alt="{{ $globalSettings['site_name'] ?? 'Logo' }}" 
                                 class="w-full h-full object-contain">
                        </div>
                    @else
                        <!-- Default text logo -->
                        <div class="w-12 h-12 bg-primary rounded-lg flex items-center justify-center">
                            <span class="text-white font-bold text-xl">{{ strtoupper(substr($globalSettings['site_name'] ?? 'LM', 0, 2)) }}</span>
                        </div>
                    @endif
                    <div class="hidden md:block">
                        <h1 class="text-xl font-bold" 
                            :class="scrolled ? 'text-primary' : 'text-white'">
                            {{ $globalSettings['site_name'] ?? 'UMKM Batu Hampar' }}
                        </h1>
                        <p class="text-xs" 
                           :class="scrolled ? 'text-sage-600' : 'text-white/80'">
                            {{ $globalSettings['site_tagline'] ?? 'UMKM Batu Hampar' }}
                        </p>
                    </div>
                </a>
            </div>
            
            <!-- Desktop Menu -->
            <div class="hidden lg:flex lg:items-center lg:space-x-8">
                <a href="{{ route('home') }}" 
                   class="font-medium transition-colors duration-200 hover:text-primary"
                   :class="scrolled ? 'text-gray-700' : 'text-white'">
                    Beranda
                </a>
                <a href="{{ route('about') }}" 
                   class="font-medium transition-colors duration-200 hover:text-primary"
                   :class="scrolled ? 'text-gray-700' : 'text-white'">
                    Tentang Kami
                </a>
                <a href="{{ route('catalogs.index') }}" 
                   class="font-medium transition-colors duration-200 hover:text-primary"
                   :class="scrolled ? 'text-gray-700' : 'text-white'">
                    Kadai
                </a>
                <a href="{{ route('promotions.index') }}" 
                   class="font-medium transition-colors duration-200 hover:text-primary"
                   :class="scrolled ? 'text-gray-700' : 'text-white'">
                    Promo
                </a>
                <a href="{{ route('news.index') }}" 
                   class="font-medium transition-colors duration-200 hover:text-primary"
                   :class="scrolled ? 'text-gray-700' : 'text-white'">
                    Berita
                </a>
                <a href="{{ route('reports.index') }}" 
                   class="font-medium transition-colors duration-200 hover:text-primary"
                   :class="scrolled ? 'text-gray-700' : 'text-white'">
                    Laporan
                </a>
                <a href="{{ route('gallery') }}" 
                   class="font-medium transition-colors duration-200 hover:text-primary"
                   :class="scrolled ? 'text-gray-700' : 'text-white'">
                    Galeri
                </a>
                @auth
                <a href="{{ route('pesanan-saya') }}" 
                   class="font-medium transition-colors duration-200 hover:text-primary"
                   :class="scrolled ? 'text-gray-700' : 'text-white'">
                    Pesanan Saya
                </a>
                @endauth

                {{-- Cart Icon --}}
                @php $cartCount = count(session('cart', [])); @endphp
                <a href="{{ route('orders.cart') }}" class="relative inline-flex items-center p-2 rounded-full transition-colors duration-200"
                   :class="scrolled ? 'text-gray-700 hover:bg-gray-100' : 'text-white hover:bg-white/10'">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    @if($cartCount > 0)
                    <span class="absolute -top-1 -right-1 w-5 h-5 bg-secondary text-white text-xs font-bold rounded-full flex items-center justify-center">{{ $cartCount }}</span>
                    @endif
                </a>

                {{-- Auth Buttons / User Dropdown --}}
                @auth
                    <div class="relative" x-data="{ userOpen: false }">
                        <button @click="userOpen = !userOpen"
                                class="flex items-center gap-2 px-3 py-2 rounded-full transition-colors duration-200"
                                :class="scrolled ? 'text-gray-700 hover:bg-gray-100' : 'text-white hover:bg-white/10'">
                            <div class="w-8 h-8 bg-primary text-white rounded-full flex items-center justify-center text-sm font-bold flex-shrink-0"
                                 :class="scrolled ? '' : 'bg-white/20'">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <span class="text-sm font-medium max-w-[100px] truncate hidden xl:block">{{ Auth::user()->name }}</span>
                            <svg class="w-4 h-4 transition-transform" :class="userOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <div x-show="userOpen" @click.away="userOpen = false" x-cloak
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             class="absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-gray-100 py-2 z-50">

                            <div class="px-4 py-3 border-b border-gray-100">
                                <p class="text-sm font-semibold text-gray-900 truncate">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
                            </div>

                            {{-- Admin Panel Link --}}
                            @if(Auth::user()->canAccessAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-indigo-700 hover:bg-indigo-50 transition-colors">
                                <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                                <span>Dashboard Admin</span>
                            </a>
                            @endif

                            {{-- Halaman Penjual / Kelola Pesanan Toko (Khusus akun bertoko / terafiliasi toko) --}}
                            @if(Auth::user()->isSeller())
                            <a href="{{ route('seller.orders.index') }}" class="flex items-center justify-between px-4 py-2.5 text-sm text-amber-700 hover:bg-amber-50 transition-colors font-medium border-l-2 border-amber-500">
                                <span class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                    <span>Halaman Penjual</span>
                                </span>
                                <span class="text-[10px] font-bold px-1.5 py-0.5 bg-amber-100 text-amber-800 rounded">Toko</span>
                            </a>
                            @endif

                            <div class="border-t border-gray-100 my-1"></div>

                            {{-- Dashboard Pembelian & Orderan Saya --}}
                            <a href="{{ route('pesanan-saya') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                                <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                </svg>
                                <span>Pesanan Saya</span>
                            </a>


                            {{-- Daftar UMKM (untuk yang belum jadi seller aktif) --}}
                            @if(!Auth::user()->isSeller())
                                @php
                                    $hasUmkm = \App\Models\Umkm::where('submitted_by', Auth::id())->orWhere('manager_id', Auth::id())->exists();
                                @endphp
                                @if($hasUmkm)
                                <a href="{{ route('merchant.status') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                    Status Pendaftaran UMKM
                                </a>
                                @else
                                <a href="{{ route('merchant.register') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                                    <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                    Daftarkan UMKM
                                </a>
                                @endif
                            @endif

                            <div class="border-t border-gray-100 mt-1 pt-1">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors text-left">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    {{-- Guest: Login & Register buttons --}}
                    <a href="{{ route('login') }}"
                       class="text-sm font-medium transition-colors duration-200 hover:text-primary px-3 py-2 rounded-lg"
                       :class="scrolled ? 'text-gray-700 hover:bg-gray-100' : 'text-white hover:bg-white/10'">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                       class="inline-flex items-center px-4 py-2 bg-secondary text-white text-sm font-semibold rounded-full hover:bg-secondary-600 transition-all duration-200 shadow-md hover:shadow-lg">
                        Daftar
                    </a>
                @endauth
            
            {{-- Mobile: Cart + Menu Button --}}
            <div class="flex lg:hidden items-center gap-2">
                @php $cartCount = count(session('cart', [])); @endphp
                <a href="{{ route('orders.cart') }}" class="relative p-2 rounded-full transition-colors"
                   :class="scrolled ? 'text-gray-700 hover:bg-gray-100' : 'text-white hover:bg-white/10'">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    @if($cartCount > 0)
                    <span class="absolute -top-1 -right-1 w-4 h-4 bg-secondary text-white text-xs font-bold rounded-full flex items-center justify-center">{{ $cartCount }}</span>
                    @endif
                </a>
                <button @click="mobileMenuOpen = !mobileMenuOpen" 
                        type="button" 
                        class="inline-flex items-center justify-center p-2 rounded-md transition-colors duration-200"
                        :class="scrolled ? 'text-gray-700 hover:bg-gray-100' : 'text-white hover:bg-white/10'">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path x-show="mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
    
    <!-- Mobile Menu -->
    <div x-show="mobileMenuOpen" 
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-1"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-1"
         class="lg:hidden bg-white shadow-lg">
        <div class="px-4 pt-2 pb-3 space-y-1">
            <a href="{{ route('home') }}" 
               class="block px-4 py-3 rounded-lg text-gray-700 font-medium hover:bg-primary-50 hover:text-primary transition-colors duration-200">
                Beranda
            </a>
            <a href="{{ route('about') }}" 
               class="block px-4 py-3 rounded-lg text-gray-700 font-medium hover:bg-primary-50 hover:text-primary transition-colors duration-200">
                Tentang Kami
            </a>
            <a href="{{ route('catalogs.index') }}" 
               class="block px-4 py-3 rounded-lg text-gray-700 font-medium hover:bg-primary-50 hover:text-primary transition-colors duration-200">
                Kadai
            </a>
            <a href="{{ route('promotions.index') }}" 
               class="block px-4 py-3 rounded-lg text-gray-700 font-medium hover:bg-primary-50 hover:text-primary transition-colors duration-200">
                Promo
            </a>
            <a href="{{ route('news.index') }}" 
               class="block px-4 py-3 rounded-lg text-gray-700 font-medium hover:bg-primary-50 hover:text-primary transition-colors duration-200">
                Berita
            </a>
            <a href="{{ route('reports.index') }}" 
               class="block px-4 py-3 rounded-lg text-gray-700 font-medium hover:bg-primary-50 hover:text-primary transition-colors duration-200">
                Laporan
            </a>
            <a href="{{ route('gallery') }}" 
               class="block px-4 py-3 rounded-lg text-gray-700 font-medium hover:bg-primary-50 hover:text-primary transition-colors duration-200">
                Galeri
            </a>
            @auth
            <a href="{{ route('pesanan-saya') }}" 
               class="block px-4 py-3 rounded-lg text-gray-700 font-medium hover:bg-primary-50 hover:text-primary transition-colors duration-200">
                Pesanan Saya
            </a>
            @endauth

            {{-- Auth section for mobile --}}
            <div class="pt-2 pb-1 border-t border-gray-100 mt-2">
                @auth
                    {{-- User info --}}
                    <div class="px-4 py-3 flex items-center gap-3 bg-gray-50 rounded-lg mb-2">
                        <div class="w-9 h-9 bg-primary text-white rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-gray-900 truncate">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
                        </div>
                    </div>

                    @if(Auth::user()->canAccessAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2.5 rounded-lg text-indigo-700 font-medium text-sm hover:bg-indigo-50 transition-colors">
                        🖥️ Dashboard Admin
                    </a>
                    @endif

                    @if(Auth::user()->isSeller())
                    <a href="{{ route('seller.orders.index') }}" class="flex items-center justify-between px-4 py-2.5 rounded-lg text-amber-700 font-medium text-sm hover:bg-amber-50 transition-colors">
                        <span>🏪 Halaman Penjual (Toko)</span>
                        <span class="text-[10px] font-bold px-1.5 py-0.5 bg-amber-100 text-amber-800 rounded">Toko</span>
                    </a>
                    @endif

                    <a href="{{ route('pesanan-saya') }}" class="block px-4 py-2.5 rounded-lg text-gray-700 font-medium text-sm hover:bg-gray-50 transition-colors">
                        📦 Pesanan Saya
                    </a>

                    @if(!Auth::user()->isSeller())
                        @php $hasUmkm = \App\Models\Umkm::where('submitted_by', Auth::id())->orWhere('manager_id', Auth::id())->exists(); @endphp
                        @if($hasUmkm)
                        <a href="{{ route('merchant.status') }}" class="block px-4 py-2.5 rounded-lg text-gray-700 font-medium text-sm hover:bg-gray-50 transition-colors">🏪 Status Pendaftaran UMKM</a>
                        @else
                        <a href="{{ route('merchant.register') }}" class="block px-4 py-2.5 rounded-lg text-gray-700 font-medium text-sm hover:bg-primary-50 hover:text-primary transition-colors">➕ Daftarkan UMKM</a>
                        @endif
                    @endif

                    <form action="{{ route('logout') }}" method="POST" class="mt-1">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-2.5 rounded-lg text-red-600 font-medium text-sm hover:bg-red-50 transition-colors">← Keluar</button>
                    </form>
                @else
                    <div class="flex gap-2 px-1">
                        <a href="{{ route('login') }}" class="flex-1 py-2.5 text-center text-sm font-semibold text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">Masuk</a>
                        <a href="{{ route('register') }}" class="flex-1 py-2.5 text-center text-sm font-semibold text-white bg-primary rounded-lg hover:bg-primary-600 transition-colors">Daftar</a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</nav>
