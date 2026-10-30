{{-- Footer BUMNag Batu Hampar dengan Sentuhan Budaya Minangkabau (Sumatera Barat) --}}
<footer class="relative overflow-hidden bg-sage-800 text-white">

    {{-- 1. Pita Marawa Adat Minangkabau (Hitam, Merah, Kuning Emas) --}}
    <div class="h-2 w-full grid grid-cols-3">
        <div class="bg-black border-b border-black/40"
            title="Hitam - Marawa Minangkabau: Melambangkan Penghulu & Kepemimpinan Adat"></div>
        <div class="bg-red-600" title="Merah - Marawa Minangkabau: Melambangkan Keberanian & Cerdik Pandai"></div>
        <div class="bg-amber-400" title="Kuning - Marawa Minangkabau: Melambangkan Keagungan & Alim Ulama"></div>
    </div>

    {{-- 2. Ukiran Pucuk Rebung & Siluet Gonjong Rumah Gadang (SVG Ornaments) --}}
    <div
        class="bg-gradient-to-r from-stone-900 via-stone-850 to-stone-900 border-b border-stone-800 py-3 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
            <div class="flex items-center gap-2.5 text-amber-300 font-semibold tracking-wide">
                {{-- Icon Gonjong Minang --}}
                <svg class="w-5 h-5 text-amber-400 flex-shrink-0" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2L9 9H3L7.5 13L5.5 20L12 16L18.5 20L16.5 13L21 9H15L12 2Z" opacity="0.2" />
                    <path d="M12 3L9.5 9.5H4L8 13.5L6.5 20L12 16.5L17.5 20L16 13.5L20 9.5H14.5L12 3Z" />
                </svg>
                <span class="italic font-serif">"Adat Basandi Syarak, Syarak Basandi Kitabullah"</span>
            </div>
            <div class="flex items-center gap-2 text-stone-300">
                <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                <span>Barek Samo Dipikua, Ringan Samo Dijinjiang</span>
                <span class="hidden md:inline text-stone-400">• Luhak 50 Kota, Ranah Minang</span>
            </div>
        </div>
    </div>

    {{-- 3. Konten Utama Footer --}}
    <div class="relative bg-cover bg-center bg-no-repeat bg-sage-800">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-10">

                <!-- 1. Identitas BUMNag & Minang Profile -->
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        @if (!empty($globalSettings['site_logo']))
                            <div
                                class="w-12 h-12 rounded-xl overflow-hidden flex items-center justify-center bg-white/10 p-1.5 border border-amber-400/30">
                                @if (!empty($globalSettings['site_logo_white']))
                                    <img src="{{ Storage::url($globalSettings['site_logo_white']) }}"
                                        alt="{{ $globalSettings['site_name'] ?? 'Logo' }}"
                                        class="w-full h-full object-contain">
                                @else
                                    <img src="{{ Storage::url($globalSettings['site_logo']) }}"
                                        alt="{{ $globalSettings['site_name'] ?? 'Logo' }}"
                                        class="w-full h-full object-contain">
                                @endif
                            </div>
                        @else
                            <div
                                class="w-12 h-12 bg-primary rounded-xl flex items-center justify-center border border-amber-400/30">
                                <span
                                    class="text-white font-bold text-xl">{{ strtoupper(substr($globalSettings['site_name'] ?? 'BM', 0, 2)) }}</span>
                            </div>
                        @endif
                        <div>
                            <h3 class="text-lg font-bold text-white flex items-center gap-1.5">
                                <span>{{ $globalSettings['site_name'] ?? 'BUMNag Batu Hampar' }}</span>
                            </h3>
                            <p class="text-xs text-amber-300 font-medium">
                                {{ $globalSettings['site_tagline'] ?? 'Badan Usaha Milik Nagari' }}
                            </p>
                        </div>
                    </div>

                    <p class="text-sm text-stone-300 leading-relaxed mb-4">
                        {{ $globalSettings['site_description'] ?? 'Badan Usaha Milik Nagari Batu Hampar yang berkomitmen menggerakkan roda perekonomian masyarakat nagari berbasis potensi lokal, kearifan adat, dan syarak.' }}
                    </p>

                    {{-- Badges Khas Minang --}}
                    <div
                        class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-stone-900/90 border border-amber-500/30 text-xs text-amber-200">
                        <span>🏛️</span>
                        <span>Nagari Batu Hampar, Ranah Minangkabau</span>
                    </div>
                </div>

                <!-- 2. Menu Kadai & Navigasi Cepat -->
                <div>
                    <h4
                        class="text-base font-bold text-amber-400 uppercase tracking-wider mb-4 flex items-center gap-2">
                        <span>🛍️</span>
                        <span>Kadai & Layanan</span>
                    </h4>
                    <ul class="space-y-2.5 text-sm">
                        <li>
                            <a href="{{ route('catalogs.index') }}"
                                class="text-stone-300 hover:text-amber-400 transition-colors flex items-center gap-2">
                                <span class="text-amber-400 text-xs">›</span>
                                <span>Kadai Nagari (Produk UMKM)</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('orders.track') }}"
                                class="text-stone-300 hover:text-amber-400 transition-colors flex items-center gap-2 font-medium">
                                <span class="text-amber-400 text-xs">›</span>
                                <span>Lacak Pengiriman Pesanan</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('orders.my-orders') }}"
                                class="text-stone-300 hover:text-amber-400 transition-colors flex items-center gap-2">
                                <span class="text-amber-400 text-xs">›</span>
                                <span>Riwayat Pesanan Saya</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('promotions.index') }}"
                                class="text-stone-300 hover:text-amber-400 transition-colors flex items-center gap-2">
                                <span class="text-amber-400 text-xs">›</span>
                                <span>Promo & Penawaran Spesial</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('about') }}"
                                class="text-stone-300 hover:text-amber-400 transition-colors flex items-center gap-2">
                                <span class="text-amber-400 text-xs">›</span>
                                <span>Profil Unit Usaha Nagari</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('news.index') }}"
                                class="text-stone-300 hover:text-amber-400 transition-colors flex items-center gap-2">
                                <span class="text-amber-400 text-xs">›</span>
                                <span>Kabar & Warta Nagari</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('reports.index') }}"
                                class="text-stone-300 hover:text-amber-400 transition-colors flex items-center gap-2">
                                <span class="text-amber-400 text-xs">›</span>
                                <span>Laporan Transparansi</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- 3. Kontak & Alamat Nagari -->
                <div>
                    <h4
                        class="text-base font-bold text-amber-400 uppercase tracking-wider mb-4 flex items-center gap-2">
                        <span>📍</span>
                        <span>Tampek & Kontak</span>
                    </h4>
                    <ul class="space-y-3 text-sm text-stone-300">
                        @if ($globalSettings['contact_address'])
                            <li class="flex items-start space-x-3">
                                <svg class="w-5 h-5 text-amber-400 mt-0.5 flex-shrink-0" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                    </path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                <span class="leading-relaxed">
                                    {{ $globalSettings['contact_address'] }}
                                </span>
                            </li>
                        @else
                            <li class="flex items-start space-x-3">
                                <span class="text-amber-400">📍</span>
                                <span>Nagari Batu Hampar, Kec. Akabiluru, Kab. Lima Puluh Kota, Sumatera Barat</span>
                            </li>
                        @endif

                        @if ($globalSettings['contact_email'])
                            <li class="flex items-center space-x-3">
                                <svg class="w-5 h-5 text-amber-400 flex-shrink-0" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                    </path>
                                </svg>
                                <a href="mailto:{{ $globalSettings['contact_email'] }}"
                                    class="hover:text-amber-400 transition-colors truncate">
                                    {{ $globalSettings['contact_email'] }}
                                </a>
                            </li>
                        @endif

                        @if ($globalSettings['contact_phone'])
                            <li class="flex items-center space-x-3">
                                <svg class="w-5 h-5 text-amber-400 flex-shrink-0" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                    </path>
                                </svg>
                                <a href="tel:{{ $globalSettings['contact_phone'] }}"
                                    class="hover:text-amber-400 transition-colors">
                                    {{ $globalSettings['contact_phone'] }}
                                </a>
                            </li>
                        @endif
                    </ul>
                </div>

                <!-- 4. Keramahan Nagari & Sosial Media -->
                <div>
                    <h4
                        class="text-base font-bold text-amber-400 uppercase tracking-wider mb-4 flex items-center gap-2">
                        <span>🤝</span>
                        <span>Mupakaik & Babagi</span>
                    </h4>

                    <p class="text-xs text-stone-300 leading-relaxed mb-4">
                        "Duduak samo randah, tagak samo tinggi. Bulek aia dek pambuluah, bulek kato dek mupakaik."
                    </p>

                    <div class="flex space-x-3 mb-6">
                        @if ($globalSettings['social_facebook'] && $globalSettings['social_facebook'] !== '#')
                            <a href="{{ $globalSettings['social_facebook'] }}" target="_blank"
                                rel="noopener noreferrer"
                                class="w-9 h-9 bg-stone-900 border border-stone-800 rounded-xl flex items-center justify-center hover:bg-primary hover:border-primary transition-all text-stone-300 hover:text-white">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                                </svg>
                            </a>
                        @endif
                        @if ($globalSettings['social_instagram'] && $globalSettings['social_instagram'] !== '#')
                            <a href="{{ $globalSettings['social_instagram'] }}" target="_blank"
                                rel="noopener noreferrer"
                                class="w-9 h-9 bg-stone-900 border border-stone-800 rounded-xl flex items-center justify-center hover:bg-primary hover:border-primary transition-all text-stone-300 hover:text-white">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                                </svg>
                            </a>
                        @endif
                        @if ($globalSettings['contact_whatsapp'] && $globalSettings['contact_whatsapp'] !== '#')
                            <a href="https://wa.me/{{ $globalSettings['contact_whatsapp'] }}" target="_blank"
                                rel="noopener noreferrer"
                                class="w-9 h-9 bg-stone-900 border border-stone-800 rounded-xl flex items-center justify-center hover:bg-emerald-600 hover:border-emerald-600 transition-all text-stone-300 hover:text-white">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z" />
                                </svg>
                            </a>
                        @endif
                    </div>

                    <div class="p-3 bg-stone-900/80 rounded-xl border border-stone-800 text-xs">
                        <span class="text-amber-400 font-bold block mb-0.5">Waktu Operasional Nagari:</span>
                        <span class="text-stone-300">Senin – Jumaik: 08:00 – 16:00 WIB</span>
                    </div>
                </div>

            </div>

            <!-- 4. Baris Hak Cipta & Ucapan Minang -->
            <div
                class="border-t border-stone-800 mt-12 pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-xs text-stone-400">
                <div>
                    <p class="text-stone-300">
                        &copy; {{ date('Y') }} <strong
                            class="text-white">{{ $globalSettings['site_name'] ?? 'BUMNag Batu Hampar' }}</strong>.
                        <span>Sadonyo hak cipta dilinduangi.</span>
                    </p>
                    <p class="text-[11px] text-amber-300/80 mt-0.5">
                        Tarimo Kasih lah bakunjuang ka Kadai & Portal BUMNag Batu Hampar.
                    </p>
                </div>
                <div class="flex items-center space-x-5">
                    <a href="{{ route('orders.track') }}" class="hover:text-amber-400 transition-colors">
                        Lacak Pesanan
                    </a>
                    <a href="{{ route('catalogs.index') }}" class="hover:text-amber-400 transition-colors">
                        Kadai Nagari
                    </a>
                    <a href="{{ route('about') }}" class="hover:text-amber-400 transition-colors">
                        Tentang Kami
                    </a>
                </div>
            </div>

        </div>
    </div>
</footer>
