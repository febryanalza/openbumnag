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
                            {{ $globalSettings['site_name'] ?? 'Lubas Mandiri' }}
                        </h1>
                        <p class="text-xs" 
                           :class="scrolled ? 'text-sage-600' : 'text-white/80'">
                            {{ $globalSettings['site_tagline'] ?? 'BUMNag Nagari Lubuk Basung' }}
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
                <a href="https://wa.me/{{ $globalSettings['contact_whatsapp'] ?? '6281234567890' }}" 
                   target="_blank"
                   rel="noopener noreferrer"
                   class="inline-flex items-center px-6 py-2.5 bg-primary text-white font-medium rounded-full hover:bg-primary-600 transition-all duration-200 shadow-lg hover:shadow-xl">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                    </svg>
                    Hubungi Kami
                </a>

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
            </div>
            
            <!-- Mobile: Cart + Menu Button -->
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
            <a href="https://wa.me/{{ $globalSettings['contact_whatsapp'] ?? '6281234567890' }}" 
               target="_blank"
               rel="noopener noreferrer"
               class="flex items-center justify-center gap-2 px-4 py-3 mt-2 bg-primary text-white text-center font-medium rounded-lg hover:bg-primary-600 transition-colors duration-200">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                </svg>
                Hubungi Kami
            </a>
        </div>
    </div>
</nav>
