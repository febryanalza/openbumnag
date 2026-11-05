@extends('layouts.app')

@section('title', 'Lacak Pesanan' . ($order ? ' - #' . $order->order_number : ''))
@section('description', 'Pantau status dan proses pengiriman pesanan Anda secara realtime di BUMNag.')

@section('content')
<!-- Header & Breadcrumb -->
<div class="bg-gradient-to-b from-primary-50/50 via-white to-gray-50 pt-28 sm:pt-32 pb-8 border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center gap-2 text-xs sm:text-sm text-gray-500 mb-4">
            <a href="{{ route('home') }}" class="hover:text-primary transition-colors">Beranda</a>
            <span>/</span>
            @auth
            <a href="{{ route('orders.my-orders') }}" class="hover:text-primary transition-colors">Pesanan Saya</a>
            <span>/</span>
            @endauth
            <span class="text-gray-900 font-medium">Lacak Pesanan</span>
        </nav>

        <div class="max-w-3xl">
            <h1 class="text-2xl sm:text-4xl font-extrabold text-gray-900 tracking-tight flex items-center gap-3">
                <span class="w-10 h-10 sm:w-12 sm:h-12 rounded-2xl bg-primary/10 text-primary flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                    </svg>
                </span>
                Tracking Pesanan
            </h1>
            <p class="text-gray-600 mt-2 text-sm sm:text-base">
                Ketahui posisi dan tahapan pesanan Anda secara transparan dari konfirmasi toko hingga tiba di tangan Anda.
            </p>
        </div>

        <!-- Search Order Bar -->
        <div class="mt-6 max-w-2xl">
            <form action="{{ route('orders.track') }}" method="GET" class="relative flex items-center">
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text"
                           name="order_number"
                           value="{{ request('order_number', $orderNumber) }}"
                           placeholder="Masukkan Nomor Pesanan (Contoh: ORD-2026...)"
                           required
                           class="w-full pl-11 pr-28 py-3.5 bg-white border border-gray-300 rounded-2xl text-sm sm:text-base focus:ring-2 focus:ring-primary focus:border-primary shadow-sm transition-all" />
                    <button type="submit"
                            class="absolute right-2 top-2 bottom-2 px-4 sm:px-6 bg-primary hover:bg-primary-600 text-white font-semibold text-xs sm:text-sm rounded-xl transition-all shadow hover:shadow-md flex items-center gap-1.5">
                        <span>Lacak</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
    @if($order)
        <!-- Order Header Card -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-200 overflow-hidden mb-8">
            <div class="p-6 sm:p-8 bg-gradient-to-r from-gray-900 via-gray-800 to-gray-900 text-white flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        <span class="text-xs uppercase tracking-wider text-amber-400 font-bold bg-amber-400/10 px-2.5 py-1 rounded-full border border-amber-400/20">
                            No. Pesanan
                        </span>
                        <span class="text-xs text-gray-400">• {{ $order->created_at->translatedFormat('d F Y, H:i') }} WIB</span>
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white font-mono flex items-center gap-3">
                        {{ $order->order_number }}
                        <button onclick="navigator.clipboard.writeText('{{ $order->order_number }}'); alert('Nomor pesanan berhasil disalin!');" 
                                class="text-gray-400 hover:text-white p-1 rounded-lg hover:bg-white/10 transition-colors"
                                title="Salin nomor pesanan">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                        </button>
                    </h2>
                    <p class="text-sm text-gray-300 mt-1">Penerima: <span class="font-semibold text-white">{{ $order->customer_name }}</span> ({{ $order->customer_city }})</p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <!-- Status Badge -->
                    @php $badge = $order->tracking_badge; @endphp
                    <div class="px-4 py-2 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 text-white flex items-center gap-2.5">
                        <span class="w-3 h-3 rounded-full {{ $badge['dot_class'] ?? 'bg-amber-400' }} animate-pulse"></span>
                        <span class="text-sm font-bold">{{ $badge['label'] }}</span>
                    </div>

                    <a href="{{ route('orders.show', $order->id) }}" class="px-4 py-2 rounded-2xl bg-white text-gray-900 hover:bg-gray-100 font-semibold text-sm transition-all shadow">
                        Detail Pesanan
                    </a>
                </div>
            </div>

            <!-- Visual 5-Step Stepper -->
            @php
                $currentStep = $order->tracking_step;
                $isCancelled = ($order->tracking_status === 'dibatalkan' || in_array($order->status, ['failed', 'cancelled']));

                $steps = [
                    1 => ['key' => 'menunggu konfirmasi', 'name' => 'Menunggu Konfirmasi', 'desc' => 'Menunggu konfirmasi penjual', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                    2 => ['key' => 'pesanan diterima', 'name' => 'Pesanan Diterima', 'desc' => 'Toko menerima pesanan', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                    3 => ['key' => 'pesanan di siapkan', 'name' => 'Pesanan Disiapkan', 'desc' => 'Barang sedang dikemas', 'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
                    4 => ['key' => 'pesanan di antar', 'name' => 'Pesanan Diantar', 'desc' => 'Sedang dalam pengiriman', 'icon' => 'M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0'],
                    5 => ['key' => 'pesanan selesai', 'name' => 'Pesanan Selesai', 'desc' => 'Telah sampai di tujuan', 'icon' => 'M5 13l4 4L19 7'],
                ];

                // Progress percent
                $progressPercent = match($currentStep) {
                    1 => 10,
                    2 => 32,
                    3 => 55,
                    4 => 78,
                    5 => 100,
                    default => 0,
                };
            @endphp

            <div class="p-6 sm:p-10 border-b border-gray-100 bg-gray-50/50">
                @if($isCancelled)
                    <div class="p-6 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 flex items-start gap-4">
                        <div class="w-10 h-10 rounded-xl bg-rose-100 flex items-center justify-center flex-shrink-0 text-rose-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-lg text-rose-900">Pesanan Telah Dibatalkan</h3>
                            <p class="text-sm text-rose-700 mt-1">Pesanan ini telah dibatalkan. Jika ada pengembalian dana atau pertanyaan, silakan hubungi tim dukungan kami.</p>
                        </div>
                    </div>
                @else
                    <!-- Stepper Bar Desktop -->
                    <div class="relative py-4">
                        <!-- Progress Line -->
                        <div class="hidden md:block absolute top-1/2 left-10 right-10 -translate-y-1/2 h-2 bg-gray-200 rounded-full z-0">
                            <div class="h-full bg-gradient-to-r from-amber-500 via-primary to-emerald-500 rounded-full transition-all duration-700" style="width: {{ $progressPercent }}%;"></div>
                        </div>

                        <!-- Step Items -->
                        <div class="grid grid-cols-1 md:grid-cols-5 gap-6 md:gap-2 relative z-10">
                            @foreach($steps as $stepNum => $step)
                                @php
                                    $isPassed = ($currentStep >= $stepNum);
                                    $isCurrent = ($currentStep === $stepNum);
                                @endphp
                                <div class="flex md:flex-col items-center md:text-center gap-4 md:gap-3 group">
                                    <!-- Circle Node -->
                                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center transition-all duration-300 flex-shrink-0 shadow-md
                                        {{ $isCurrent ? 'bg-primary text-white ring-4 ring-primary/20 scale-110' : ($isPassed ? 'bg-emerald-500 text-white' : 'bg-white text-gray-400 border-2 border-gray-200') }}">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $step['icon'] }}"/>
                                        </svg>
                                    </div>

                                    <!-- Step Label -->
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold uppercase tracking-wider {{ $isCurrent ? 'text-primary' : ($isPassed ? 'text-emerald-700' : 'text-gray-400') }}">
                                            Tahap {{ $stepNum }}
                                        </p>
                                        <h4 class="text-sm font-bold {{ $isCurrent ? 'text-gray-900 font-extrabold' : ($isPassed ? 'text-gray-800' : 'text-gray-400') }}">
                                            {{ $step['name'] }}
                                        </h4>
                                        <p class="text-xs text-gray-500 hidden md:block mt-0.5">{{ $step['desc'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Content Grid: Logistics Info & Detailed Status -->
            <div class="p-6 sm:p-8 grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Left 2 Cols: Timeline History & Shipping Info -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Courier & Tracking Number Card -->
                    <div class="p-5 sm:p-6 rounded-2xl bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-blue-600 text-white flex items-center justify-center flex-shrink-0 shadow-sm">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs uppercase font-bold text-blue-700 tracking-wider">Ekspedisi / Kurir Pengiriman</p>
                                <p class="text-base font-extrabold text-gray-900 mt-0.5">
                                    {{ $order->shipping_courier ?: 'Kurir Nagari / Toko Terkait' }}
                                </p>
                                @if($order->tracking_number)
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="text-xs text-gray-600">Nomor Resi:</span>
                                    <span class="font-mono text-sm font-bold text-blue-900 bg-white px-2 py-0.5 rounded border border-blue-200">{{ $order->tracking_number }}</span>
                                    <button onclick="navigator.clipboard.writeText('{{ $order->tracking_number }}'); alert('Nomor resi disalin!');" class="text-blue-600 hover:text-blue-800 text-xs font-semibold">Salin</button>
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Buyer Confirmation Action (If in delivery stage) -->
                        @if($order->tracking_status === 'pesanan di antar')
                            @auth
                                @if(Auth::id() === $order->user_id || Auth::user()->canAccessAdmin())
                                <form action="{{ route('orders.confirm-received', $order->id) }}" method="POST" onsubmit="return confirm('Apakah pesanan ini telah Anda terima dengan baik?');">
                                    @csrf
                                    <button type="submit" class="w-full sm:w-auto px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm rounded-xl shadow transition-all flex items-center justify-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        Konfirmasi Pesanan Selesai
                                    </button>
                                </form>
                                @endif
                            @endauth
                        @endif
                    </div>

                    <!-- Notes from seller -->
                    @if($order->tracking_notes)
                    <div class="p-4 sm:p-5 rounded-2xl bg-amber-50 border border-amber-200">
                        <div class="flex items-center gap-2 text-amber-800 font-bold text-sm mb-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Catatan Pengiriman dari Penjual:
                        </div>
                        <p class="text-sm text-amber-900">{{ $order->tracking_notes }}</p>
                    </div>
                    @endif

                    <!-- Tracking Timeline History -->
                    <div class="bg-white rounded-2xl border border-gray-200 p-6">
                        <h3 class="text-base font-bold text-gray-900 mb-6 flex items-center gap-2">
                            <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Riwayat Perjalanan Pesanan
                        </h3>

                        @php
                            $histories = $order->status_history ?: [
                                [
                                    'status' => 'menunggu konfirmasi',
                                    'title'  => 'Pesanan Dibuat',
                                    'time'   => $order->created_at->format('Y-m-d H:i:s'),
                                    'note'   => 'Pesanan berhasil dibuat dan menunggu konfirmasi pembayaran/penjual.',
                                ]
                            ];
                        @endphp

                        <div class="relative border-l-2 border-gray-200 ml-3.5 space-y-6">
                            @foreach(array_reverse($histories) as $idx => $event)
                                @php $isLatest = ($idx === 0); @endphp
                                <div class="relative pl-6 group">
                                    <!-- Indicator Dot -->
                                    <div class="absolute -left-[9px] top-1 w-4 h-4 rounded-full border-2 border-white {{ $isLatest ? 'bg-primary ring-4 ring-primary/20' : 'bg-gray-400' }}"></div>

                                    <div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="text-sm font-extrabold {{ $isLatest ? 'text-primary' : 'text-gray-900' }}">
                                                {{ $event['title'] ?? ucwords($event['status'] ?? 'Update') }}
                                            </span>
                                            <span class="text-xs text-gray-500 font-mono">
                                                {{ \Carbon\Carbon::parse($event['time'])->translatedFormat('d M Y, H:i') }} WIB
                                            </span>
                                        </div>
                                        @if(!empty($event['note']))
                                        <p class="text-xs sm:text-sm text-gray-600 mt-1 bg-gray-50 p-2.5 rounded-xl border border-gray-100">
                                            {{ $event['note'] }}
                                        </p>
                                        @endif
                                        @if(!empty($event['actor']))
                                        <p class="text-[11px] text-gray-400 mt-0.5">Oleh: {{ $event['actor'] }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Right Col: Delivery Address & Summary -->
                <div class="space-y-6">
                    <!-- Delivery Address -->
                    <div class="bg-gray-50 rounded-2xl border border-gray-200 p-6">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-gray-500 mb-3 flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Alamat Pengiriman
                        </h4>
                        <p class="font-bold text-gray-900 text-sm">{{ $order->customer_name }}</p>
                        <p class="text-xs text-gray-600 mt-0.5">{{ $order->customer_phone }}</p>
                        <p class="text-xs text-gray-700 mt-2 leading-relaxed">
                            {{ $order->customer_address }}<br>
                            {{ $order->customer_city }}, {{ $order->customer_postal_code }}
                        </p>
                    </div>

                    @if($order->isCod())
                    <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5 text-amber-900">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-xs font-bold uppercase tracking-wider text-amber-700">Metode Bayar</span>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $order->isPaid() ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-200 text-amber-900' }}">
                                {{ $order->status_badge['label'] }}
                            </span>
                        </div>
                        <p class="font-bold text-sm text-gray-900 mt-1 flex items-center gap-1.5">
                            💵 Bayar di Tempat (COD)
                        </p>
                        <p class="text-xs text-amber-800 mt-1.5 leading-relaxed">
                            @if($order->isPaid())
                                <span class="text-emerald-700 font-bold">✓ Lunas.</span> Uang tunai telah diterima saat serah terima paket.
                            @else
                                Mohon siapkan uang tunai sebesar <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong> saat kurir mengantarkan pesanan.
                            @endif
                        </p>
                    </div>
                    @endif

                    <!-- Ordered Items Preview -->
                    <div class="bg-white rounded-2xl border border-gray-200 p-6">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-gray-500 mb-3 flex items-center justify-between">
                            <span>Produk Dipesan</span>
                            <span class="text-gray-400 font-normal">({{ $order->items->count() }} item)</span>
                        </h4>

                        <div class="divide-y divide-gray-100 max-h-72 overflow-y-auto pr-1">
                            @foreach($order->items as $item)
                            <div class="py-3 flex items-center gap-3">
                                @if($item->catalog && $item->catalog->featured_image)
                                    <img src="{{ asset('storage/' . $item->catalog->featured_image) }}" alt="{{ $item->product_name }}" class="w-12 h-12 rounded-xl object-cover border border-gray-100 flex-shrink-0" />
                                @else
                                    <div class="w-12 h-12 rounded-xl bg-gray-100 flex items-center justify-center text-gray-400 flex-shrink-0">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </div>
                                @endif
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-bold text-gray-900 truncate">{{ $item->product_name }}</p>
                                    <p class="text-[11px] text-gray-500">{{ $item->quantity }}x • Rp {{ number_format($item->product_price, 0, ',', '.') }}</p>
                                </div>
                                <span class="text-xs font-bold text-gray-900 flex-shrink-0">
                                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </span>
                            </div>
                            @endforeach
                        </div>

                        <div class="border-t border-gray-100 pt-3 mt-2 flex justify-between text-sm">
                            <span class="font-bold text-gray-800">Total Pembayaran</span>
                            <span class="font-extrabold text-primary text-base">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- Help / WhatsApp -->
                    <div class="bg-emerald-50/70 border border-emerald-200 rounded-2xl p-5 text-center">
                        <h4 class="text-sm font-bold text-emerald-900 mb-1">Butuh Bantuan Pesanan Ini?</h4>
                        <p class="text-xs text-emerald-700 mb-3">Hubungi layanan bantuan toko dan admin BUMNag untuk informasi lebih lanjut.</p>
                        <a href="https://wa.me/62812345678?text=Halo%2C%20saya%20ingin%20menanyakan%20status%20pesanan%20nomor%20{{ $order->order_number }}" 
                           target="_blank"
                           class="inline-flex items-center justify-center gap-2 w-full px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs rounded-xl transition-all shadow">
                            💬 Chat WhatsApp Support
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @elseif($orderNumber)
        <!-- Order Not Found -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-200 p-8 sm:p-12 text-center max-w-xl mx-auto">
            <div class="w-16 h-16 rounded-3xl bg-amber-100 text-amber-600 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Pesanan Tidak Ditemukan</h3>
            <p class="text-sm text-gray-600 mb-6">
                Nomor pesanan <span class="font-mono font-bold text-gray-900 bg-gray-100 px-2 py-0.5 rounded">{{ $orderNumber }}</span> tidak ditemukan dalam database kami. Pastikan nomor pesanan yang Anda masukkan sudah benar.
            </p>
            <a href="{{ route('orders.track') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary text-white font-semibold text-sm rounded-xl hover:bg-primary-600 transition-colors shadow">
                Coba Cari Lagi
            </a>
        </div>
    @else
        <!-- Empty State: Info & Instructions -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-200 p-8 sm:p-12 text-center max-w-2xl mx-auto">
            <div class="w-20 h-20 rounded-3xl bg-primary-50 text-primary flex items-center justify-center mx-auto mb-6">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                </svg>
            </div>
            <h2 class="text-xl sm:text-2xl font-extrabold text-gray-900 mb-2">Pantau Status Pesanan Anda</h2>
            <p class="text-sm text-gray-600 leading-relaxed mb-6">
                Masukkan nomor pesanan yang tercantum pada email konfirmasi atau halaman riwayat pembelian Anda untuk melihat status tahapan secara langsung.
            </p>

            <div class="grid grid-cols-1 sm:grid-cols-5 gap-3 pt-6 border-t border-gray-100 text-left">
                <div class="p-3 bg-gray-50 rounded-xl">
                    <span class="w-6 h-6 rounded-full bg-amber-100 text-amber-800 text-xs font-bold flex items-center justify-center mb-1">1</span>
                    <p class="text-xs font-bold text-gray-800">Menunggu Konfirmasi</p>
                </div>
                <div class="p-3 bg-gray-50 rounded-xl">
                    <span class="w-6 h-6 rounded-full bg-blue-100 text-blue-800 text-xs font-bold flex items-center justify-center mb-1">2</span>
                    <p class="text-xs font-bold text-gray-800">Pesanan Diterima</p>
                </div>
                <div class="p-3 bg-gray-50 rounded-xl">
                    <span class="w-6 h-6 rounded-full bg-indigo-100 text-indigo-800 text-xs font-bold flex items-center justify-center mb-1">3</span>
                    <p class="text-xs font-bold text-gray-800">Pesanan Disiapkan</p>
                </div>
                <div class="p-3 bg-gray-50 rounded-xl">
                    <span class="w-6 h-6 rounded-full bg-purple-100 text-purple-800 text-xs font-bold flex items-center justify-center mb-1">4</span>
                    <p class="text-xs font-bold text-gray-800">Pesanan Diantar</p>
                </div>
                <div class="p-3 bg-gray-50 rounded-xl">
                    <span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold flex items-center justify-center mb-1">5</span>
                    <p class="text-xs font-bold text-gray-800">Pesanan Selesai</p>
                </div>
            </div>

            @auth
            <div class="mt-8 pt-6 border-t border-gray-100 flex flex-wrap justify-center gap-3">
                <a href="{{ route('orders.my-orders') }}" class="px-5 py-2.5 bg-primary text-white font-semibold text-sm rounded-xl hover:bg-primary-600 transition-colors shadow">
                    Lihat Pesanan Saya
                </a>
            </div>
            @endauth
        </div>
    @endif
</div>
@endsection
