{{-- Tracking Card Ala E-Commerce Shopee --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6">
    {{-- Banner Status Utama --}}
    @php
        $trackingStatus = $order->tracking_status ?? 'pending';
        $isCancelled = in_array($order->status, ['cancelled', 'failed']) || $trackingStatus === 'cancelled';
        $steps = $order->shopee_steps;
        
        $bannerStyles = [
            'pending'    => ['bg' => 'from-amber-500 to-yellow-600', 'icon' => 'hourglass', 'title' => 'Menunggu Pembayaran / Konfirmasi', 'desc' => 'Pesanan Anda telah diterima dan menunggu tahap berikutnya.'],
            'processing' => ['bg' => 'from-blue-600 to-indigo-600', 'icon' => 'cube', 'title' => 'Pesanan Sedang Dikemas', 'desc' => 'Penjual sedang menyiapkan dan mengemas barang belanjaan Anda.'],
            'shipped'    => ['bg' => 'from-indigo-600 to-purple-600', 'icon' => 'truck', 'title' => 'Pesanan Sedang Dikirim', 'desc' => 'Paket telah diserahkan ke jasa kurir dan sedang dalam perjalanan.'],
            'in_transit' => ['bg' => 'from-purple-600 to-primary-600', 'icon' => 'truck', 'title' => 'Dalam Perjalanan Menuju Alamat Anda', 'desc' => 'Paket sedang bergerak mendekati lokasi pengiriman.'],
            'delivered'  => ['bg' => 'from-emerald-600 to-teal-600', 'icon' => 'check-circle', 'title' => 'Pesanan Telah Sampai di Tujuan', 'desc' => 'Paket telah diterima. Terima kasih telah berbelanja di BUMNag!'],
            'cancelled'  => ['bg' => 'from-rose-600 to-red-600', 'icon' => 'x-circle', 'title' => 'Pesanan Dibatalkan', 'desc' => 'Pesanan ini telah dibatalkan.'],
        ];

        $currentBanner = $bannerStyles[$isCancelled ? 'cancelled' : $trackingStatus] ?? $bannerStyles['pending'];
    @endphp

    <div class="bg-gradient-to-r {{ $currentBanner['bg'] }} text-white px-6 py-5 sm:py-6">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-xl bg-white/20 backdrop-blur-sm flex items-center justify-center text-2xl flex-shrink-0">
                    @if($isCancelled)
                        🚫
                    @elseif($trackingStatus === 'delivered')
                        🎉
                    @elseif($trackingStatus === 'shipped' || $trackingStatus === 'in_transit')
                        🚚
                    @elseif($trackingStatus === 'processing')
                        📦
                    @else
                        ⏳
                    @endif
                </div>
                <div>
                    <h2 class="text-lg sm:text-xl font-bold tracking-tight">{{ $currentBanner['title'] }}</h2>
                    <p class="text-xs sm:text-sm text-white/90 mt-0.5">{{ $currentBanner['desc'] }}</p>
                </div>
            </div>

            @if($order->tracking_number)
            <div class="bg-white/15 backdrop-blur-md px-4 py-2 rounded-xl border border-white/20 text-xs sm:text-sm flex items-center gap-2">
                <span class="text-white/80">No. Resi:</span>
                <span class="font-mono font-bold tracking-wider" id="resi-{{ $order->id }}">{{ $order->tracking_number }}</span>
                <button type="button"
                        onclick="copyResi('{{ $order->tracking_number }}', this)"
                        class="ml-1 p-1 hover:bg-white/20 rounded transition-colors"
                        title="Salin No. Resi">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                    </svg>
                </button>
            </div>
            @endif
        </div>
    </div>

    {{-- Stepper Status Ala Shopee --}}
    <div class="px-6 py-8 border-b border-gray-100 bg-gray-50/50">
        <div class="relative">
            {{-- Stepper Grid --}}
            <div class="grid grid-cols-2 sm:grid-cols-5 gap-4 sm:gap-2 relative z-10">
                @foreach($steps as $idx => $step)
                    @php
                        $isDone = $step['status'] === 'completed';
                        $isCurrent = $step['status'] === 'current';
                        $isStepCancelled = $step['status'] === 'cancelled';
                    @endphp
                    <div class="flex flex-col items-center text-center">
                        {{-- Icon Circle --}}
                        <div class="w-12 h-12 rounded-full flex items-center justify-center transition-all duration-300 font-bold text-sm
                            @if($isStepCancelled)
                                bg-red-100 text-red-600 border-2 border-red-400
                            @elseif($isDone)
                                bg-emerald-600 text-white shadow-md shadow-emerald-200
                            @elseif($isCurrent)
                                bg-primary text-white ring-4 ring-primary/20 shadow-md animate-pulse
                            @else
                                bg-white text-gray-400 border-2 border-gray-200
                            @endif">
                            @if($isStepCancelled)
                                ✕
                            @elseif($isDone)
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                                </svg>
                            @elseif($step['icon'] === 'document-text')
                                📝
                            @elseif($step['icon'] === 'credit-card')
                                💳
                            @elseif($step['icon'] === 'cube')
                                📦
                            @elseif($step['icon'] === 'truck')
                                🚚
                            @else
                                🏠
                            @endif
                        </div>

                        {{-- Step Title --}}
                        <p class="mt-2.5 text-xs sm:text-sm font-semibold
                            @if($isDone || $isCurrent) text-gray-900 @else text-gray-400 @endif">
                            {{ $step['title'] }}
                        </p>

                        {{-- Step Date/Time --}}
                        <p class="text-[11px] text-gray-500 mt-0.5">
                            @if($step['time'])
                                {{ \Carbon\Carbon::parse($step['time'])->format('d M H:i') }}
                            @elseif($isCurrent)
                                <span class="text-primary font-medium">Sedang Berjalan</span>
                            @else
                                -
                            @endif
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Detail Kurir & Alamat Pengiriman --}}
    <div class="grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 md:divide-x divide-gray-100 border-b border-gray-100 bg-white">
        {{-- Info Jasa Kirim --}}
        <div class="p-6">
            <h3 class="text-xs font-bold uppercase tracking-wider text-gray-500 mb-3 flex items-center gap-1.5">
                <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path>
                </svg>
                Informasi Pengiriman
            </h3>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between items-center">
                    <span class="text-gray-500">Jasa Kirim / Kurir:</span>
                    <span class="font-bold text-gray-900 bg-gray-100 px-2.5 py-1 rounded-md">
                        {{ $order->courier_name ?: 'Kurir Nagari BUMNag' }}
                    </span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-500">Nomor Resi:</span>
                    @if($order->tracking_number)
                        <div class="flex items-center gap-1 font-mono font-semibold text-primary">
                            <span>{{ $order->tracking_number }}</span>
                            <button type="button" onclick="copyResi('{{ $order->tracking_number }}', this)" class="p-1 hover:bg-gray-100 rounded text-gray-400 hover:text-gray-700">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                </svg>
                            </button>
                        </div>
                    @else
                        <span class="text-gray-400 italic">Belum tersedia (menunggu kurir)</span>
                    @endif
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-500">Waktu Pengiriman:</span>
                    <span class="text-gray-700">
                        {{ $order->shipped_at ? $order->shipped_at->format('d M Y, H:i') . ' WIB' : 'Menunggu penyerahan' }}
                    </span>
                </div>
                @if($order->delivered_at)
                <div class="flex justify-between items-center">
                    <span class="text-gray-500">Waktu Diterima:</span>
                    <span class="text-emerald-700 font-semibold">
                        {{ $order->delivered_at->format('d M Y, H:i') }} WIB
                    </span>
                </div>
                @endif
            </div>
        </div>

        {{-- Alamat Penerima --}}
        <div class="p-6">
            <h3 class="text-xs font-bold uppercase tracking-wider text-gray-500 mb-3 flex items-center gap-1.5">
                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                Alamat Tujuan Pengiriman
            </h3>
            <div class="text-sm">
                <p class="font-bold text-gray-900 mb-1 flex items-center gap-2">
                    {{ $order->customer_name }}
                    <span class="font-normal text-xs text-gray-500 font-mono">({{ $order->customer_phone }})</span>
                </p>
                <p class="text-gray-700 leading-relaxed">
                    {{ $order->customer_address }}
                </p>
                <p class="text-gray-600 font-medium mt-1">
                    {{ $order->customer_city }}, {{ $order->customer_postal_code }}
                </p>
            </div>
        </div>
    </div>

    {{-- Riwayat Perjalanan Paket (Timeline Ala Shopee) --}}
    <div class="p-6">
        <h3 class="text-sm font-bold text-gray-900 mb-4 flex items-center gap-2">
            <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            Riwayat Status Pelacakan
        </h3>

        @if($order->trackings && $order->trackings->count() > 0)
            <div class="relative pl-6 sm:pl-8 border-l-2 border-emerald-500 ml-3 sm:ml-4 space-y-6">
                @foreach($order->trackings as $index => $track)
                    @php $isLatest = ($index === 0); @endphp
                    <div class="relative group">
                        {{-- Dot Indicator --}}
                        <div class="absolute -left-[31px] sm:-left-[39px] top-1 w-4 h-4 rounded-full border-2 
                            {{ $isLatest ? 'bg-emerald-600 border-white ring-4 ring-emerald-100' : 'bg-gray-300 border-white' }}">
                        </div>

                        {{-- Event Body --}}
                        <div class="bg-gray-50/70 rounded-xl p-3.5 border {{ $isLatest ? 'border-emerald-200 bg-emerald-50/30' : 'border-gray-100' }}">
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-1">
                                <div class="flex items-center gap-2">
                                    <h4 class="font-bold text-sm {{ $isLatest ? 'text-emerald-900' : 'text-gray-900' }}">
                                        {{ $track->title }}
                                    </h4>
                                    @if($isLatest)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                        Terbaru
                                    </span>
                                    @endif
                                </div>
                                <span class="text-xs text-gray-500 font-mono">
                                    {{ $track->created_at->format('d M Y, H:i') }} WIB
                                </span>
                            </div>

                            @if($track->description)
                            <p class="text-xs sm:text-sm text-gray-700 mt-1 leading-relaxed">
                                {{ $track->description }}
                            </p>
                            @endif

                            @if($track->location)
                            <p class="text-xs text-gray-500 mt-1.5 flex items-center gap-1 font-medium">
                                <svg class="w-3.5 h-3.5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                                </svg>
                                Lokasi: {{ $track->location }}
                            </p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            {{-- Fallback jika belum ada entry log terperinci di tabel order_trackings --}}
            <div class="bg-gray-50 rounded-xl p-4 text-center text-sm text-gray-500">
                <p>Status saat ini: <strong class="text-gray-800">{{ $order->tracking_badge['label'] }}</strong></p>
                <p class="text-xs text-gray-400 mt-1">Belum ada rincian checkpoint pengiriman tambahan untuk pesanan ini.</p>
            </div>
        @endif
    </div>

    {{-- Tombol Konfirmasi Selesai (Ala Shopee) --}}
    @if(in_array($trackingStatus, ['shipped', 'in_transit']) || ($trackingStatus === 'processing' && $order->isCod()))
        @auth
            @if(auth()->id() === $order->user_id || auth()->user()->canAccessAdmin())
            <div class="p-4 sm:p-6 bg-emerald-50/50 border-t border-emerald-100 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="text-center sm:text-left">
                    <p class="text-sm font-bold text-emerald-950">Sudah menerima paket pesanan Anda?</p>
                    <p class="text-xs text-emerald-800">Klik tombol di samping untuk mengonfirmasi bahwa produk telah diterima dengan baik.</p>
                </div>
                <form action="{{ route('orders.confirm-received', $order->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin telah menerima paket pesanan ini dalam kondisi baik?')">
                    @csrf
                    <button type="submit" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-sm shadow-sm hover:shadow transition-all flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Konfirmasi Pesanan Diterima
                    </button>
                </form>
            </div>
            @endif
        @endauth
    @endif
</div>

<script>
function copyResi(text, btn) {
    navigator.clipboard.writeText(text).then(function() {
        const originalHtml = btn.innerHTML;
        btn.innerHTML = '<span class="text-xs font-bold text-emerald-600 bg-white px-1.5 py-0.5 rounded shadow">Tersalin!</span>';
        setTimeout(() => {
            btn.innerHTML = originalHtml;
        }, 2000);
    });
}
</script>

