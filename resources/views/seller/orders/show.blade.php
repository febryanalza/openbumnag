@extends('layouts.app')

@section('title', 'Kelola Pesanan #' . $order->order_number . ' - Toko ' . $umkm->name)
@section('description', 'Detail dan kelola status tracking pesanan toko ' . $umkm->name)

@section('content')
<!-- Header Banner Penjual -->
<div class="bg-gradient-to-r from-amber-600 via-amber-700 to-amber-800 pt-28 sm:pt-32 pb-8 text-white border-b border-amber-900/20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center gap-2 text-xs sm:text-sm text-amber-200/80 mb-4">
            <a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a>
            <span>/</span>
            <a href="{{ route('seller.orders.index') }}" class="hover:text-white transition-colors">Halaman Penjual</a>
            <span>/</span>
            <span class="text-white font-medium">Pesanan #{{ $order->order_number }}</span>
        </nav>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="text-xs uppercase font-bold text-amber-300 tracking-wider bg-black/20 px-3 py-1 rounded-full border border-white/10">
                    Kelola Status Pesanan Toko
                </span>
                <h1 class="text-2xl sm:text-3xl font-black text-white mt-2 font-mono tracking-tight flex items-center gap-3">
                    {{ $order->order_number }}
                </h1>
                <p class="text-xs sm:text-sm text-amber-100 mt-1">
                    Toko: <span class="font-bold text-white">{{ $umkm->name }}</span> • Dipesan pada {{ $order->created_at->translatedFormat('d F Y, H:i') }} WIB
                </p>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('seller.orders.print', $order->id) }}" target="_blank" class="px-4 py-2.5 bg-white text-gray-900 hover:bg-gray-100 rounded-xl text-xs sm:text-sm font-bold transition-all shadow flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    Cetak Surat Jalan
                </a>
                <a href="{{ route('seller.orders.index') }}" class="px-4 py-2.5 bg-white/10 hover:bg-white/20 text-white rounded-xl text-xs sm:text-sm font-semibold backdrop-blur border border-white/20 transition-all">
                    ← Kembali
                </a>
            </div>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    @if(session('success'))
        <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold flex items-center gap-3 shadow-sm">
            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left 2 Cols: Form Update Status & Order Items -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Order Status Management Card (Main Seller Tool) -->
            <div class="bg-white rounded-3xl border-2 border-amber-200 shadow-sm overflow-hidden">
                <div class="p-6 bg-gradient-to-r from-amber-50 to-orange-50 border-b border-amber-100 flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold text-amber-800 uppercase tracking-wider">Kontrol Status Penjual</span>
                        <h2 class="text-lg font-black text-gray-900 mt-0.5">Tentukan Tahapan Pesanan</h2>
                    </div>
                    @php $badge = $order->tracking_badge; @endphp
                    <span class="px-3.5 py-1.5 rounded-full text-xs font-bold border {{ $badge['badge_class'] ?? 'bg-amber-100' }}">
                        {{ $badge['label'] }} (Tahap {{ $order->tracking_step }}/5)
                    </span>
                </div>

                <div class="p-6 sm:p-8">
                    <form action="{{ route('seller.orders.update-status', $order->id) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <!-- Radio / Selector for the 5 requested statuses -->
                        <label class="block text-sm font-bold text-gray-900 mb-3">Pilih Status Tracking Terkini:</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 mb-6">
                            @php
                                $statusOptions = [
                                    'menunggu konfirmasi' => ['label' => '1. Menunggu Konfirmasi', 'desc' => 'Menunggu review dari toko'],
                                    'pesanan diterima'    => ['label' => '2. Pesanan Diterima', 'desc' => 'Toko menerima order'],
                                    'pesanan di siapkan'   => ['label' => '3. Pesanan Disiapkan', 'desc' => 'Produk sedang dikemas'],
                                    'pesanan di antar'     => ['label' => '4. Pesanan Diantar', 'desc' => 'Dalam proses pengantaran'],
                                    'pesanan selesai'     => ['label' => '5. Pesanan Selesai', 'desc' => 'Transaksi sukses & selesai'],
                                    'dibatalkan'          => ['label' => '✕ Dibatalkan', 'desc' => 'Batalkan pesanan ini'],
                                ];
                            @endphp

                            @foreach($statusOptions as $val => $opt)
                                <label class="relative flex flex-col p-4 rounded-2xl border cursor-pointer transition-all hover:bg-amber-50/40
                                    {{ old('tracking_status', $order->tracking_status) === $val ? 'border-amber-500 bg-amber-50/60 ring-2 ring-amber-500/30' : 'border-gray-200 bg-white' }}">
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="text-xs sm:text-sm font-bold text-gray-900">{{ $opt['label'] }}</span>
                                        <input type="radio" 
                                               name="tracking_status" 
                                               value="{{ $val }}" 
                                               class="text-amber-600 focus:ring-amber-500"
                                               {{ old('tracking_status', $order->tracking_status) === $val ? 'checked' : '' }} />
                                    </div>
                                    <span class="text-[11px] text-gray-500">{{ $opt['desc'] }}</span>
                                </label>
                            @endforeach
                        </div>

                        <!-- Logistics Details -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-5 pt-4 border-t border-gray-100">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1.5">
                                    Nama Kurir / Pengirim
                                </label>
                                <input type="text"
                                       name="shipping_courier"
                                       value="{{ old('shipping_courier', $order->shipping_courier) }}"
                                       placeholder="Contoh: Kurir Toko / J&T / JNE / SiCepat"
                                       class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-xs sm:text-sm focus:ring-2 focus:ring-amber-500 focus:border-amber-500" />
                                <span class="text-[11px] text-gray-400 mt-0.5 block">Nama ekspedisi atau orang yang mengantar barang.</span>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1.5">
                                    Nomor Resi / Bukti Pengiriman
                                </label>
                                <input type="text"
                                       name="tracking_number"
                                       value="{{ old('tracking_number', $order->tracking_number) }}"
                                       placeholder="Contoh: BUMNAG-RESI-982173"
                                       class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-xs sm:text-sm focus:ring-2 focus:ring-amber-500 focus:border-amber-500 font-mono" />
                                <span class="text-[11px] text-gray-400 mt-0.5 block">Nomor resi paket yang dapat dilacak oleh pembeli.</span>
                            </div>
                        </div>

                        <!-- Notes for Buyer -->
                        <div class="mb-6">
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">
                                Catatan / Pesan untuk Pembeli (Opsional)
                            </label>
                            <textarea name="tracking_notes"
                                      rows="2"
                                      placeholder="Contoh: Paket sudah diserahkan ke kurir dan diperkirakan sampai sore ini."
                                      class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-xs sm:text-sm focus:ring-2 focus:ring-amber-500 focus:border-amber-500">{{ old('tracking_notes', $order->tracking_notes) }}</textarea>
                            <span class="text-[11px] text-gray-400 mt-0.5 block">Catatan ini akan langsung terlihat oleh pembeli pada halaman tracking mereka.</span>
                        </div>

                        <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                            <button type="submit" class="px-6 py-3 bg-amber-600 hover:bg-amber-700 text-white font-bold text-sm rounded-xl shadow transition-all flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Simpan Perubahan Status
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Items belonging to this store -->
            <div class="bg-white rounded-3xl border border-gray-200 shadow-sm p-6 sm:p-8">
                <h3 class="text-base font-bold text-gray-900 mb-4 flex items-center justify-between">
                    <span>Produk Toko Anda dalam Pesanan Ini</span>
                    <span class="text-xs font-semibold text-amber-700 bg-amber-50 px-2.5 py-1 rounded-full border border-amber-200">
                        {{ $sellerItems->count() }} Produk
                    </span>
                </h3>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs sm:text-sm">
                        <thead class="bg-gray-50 border-b border-gray-200 text-gray-600 font-bold uppercase text-[11px]">
                            <tr>
                                <th class="px-4 py-3">Produk</th>
                                <th class="px-4 py-3 text-center">Harga Satuan</th>
                                <th class="px-4 py-3 text-center">Jumlah</th>
                                <th class="px-4 py-3 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($sellerItems as $item)
                            <tr>
                                <td class="px-4 py-4">
                                    <div class="flex items-center gap-3">
                                        @if($item->catalog && $item->catalog->featured_image)
                                            <img src="{{ asset('storage/' . $item->catalog->featured_image) }}" alt="{{ $item->product_name }}" class="w-12 h-12 rounded-xl object-cover border border-gray-100 flex-shrink-0" />
                                        @else
                                            <div class="w-12 h-12 rounded-xl bg-gray-100 flex items-center justify-center text-gray-400 flex-shrink-0">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                            </div>
                                        @endif
                                        <div>
                                            <p class="font-bold text-gray-900">{{ $item->product_name }}</p>
                                            @if($item->catalog && $item->catalog->sku)
                                                <p class="text-xs text-gray-400 font-mono">SKU: {{ $item->catalog->sku }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-4 text-center font-mono">
                                    Rp {{ number_format($item->product_price, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-4 text-center font-bold">
                                    {{ $item->quantity }}
                                </td>
                                <td class="px-4 py-4 text-right font-bold text-gray-900 font-mono">
                                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="border-t-2 border-gray-200 bg-gray-50">
                            <tr>
                                <td colspan="3" class="px-4 py-3 text-right font-bold text-gray-700">Subtotal Toko:</td>
                                <td class="px-4 py-3 text-right font-black text-amber-700 font-mono text-base">
                                    Rp {{ number_format($sellerSubtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Tracking History Log -->
            <div class="bg-white rounded-3xl border border-gray-200 shadow-sm p-6 sm:p-8">
                <h3 class="text-base font-bold text-gray-900 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Riwayat Perubahan Status
                </h3>

                @php $histories = $order->status_history ?: []; @endphp
                @if(count($histories) > 0)
                    <div class="relative border-l-2 border-gray-200 ml-3.5 space-y-5">
                        @foreach(array_reverse($histories) as $h)
                            <div class="relative pl-6">
                                <div class="absolute -left-[9px] top-1 w-4 h-4 rounded-full border-2 border-white bg-amber-500"></div>
                                <div class="flex items-center gap-2">
                                    <span class="text-sm font-extrabold text-gray-900">{{ $h['title'] ?? ucwords($h['status'] ?? 'Update') }}</span>
                                    <span class="text-xs text-gray-400 font-mono">{{ \Carbon\Carbon::parse($h['time'])->translatedFormat('d M Y, H:i') }}</span>
                                </div>
                                @if(!empty($h['note']))
                                    <p class="text-xs text-gray-600 mt-1 bg-gray-50 p-2.5 rounded-xl border border-gray-100">{{ $h['note'] }}</p>
                                @endif
                                @if(!empty($h['actor']))
                                    <p class="text-[11px] text-gray-400 mt-0.5">Oleh: {{ $h['actor'] }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-xs text-gray-500">Belum ada riwayat update status.</p>
                @endif
            </div>
        </div>

        <!-- Right Col: Customer Details & Contact -->
        <div class="space-y-6">
            <!-- Customer Card -->
            <div class="bg-white rounded-3xl border border-gray-200 shadow-sm p-6">
                <h3 class="text-xs font-bold uppercase tracking-wider text-gray-500 mb-4 flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    Informasi Pembeli
                </h3>

                <div class="space-y-3 text-xs sm:text-sm">
                    <div>
                        <p class="text-gray-400 text-xs">Nama Pembeli</p>
                        <p class="font-extrabold text-gray-900 text-base mt-0.5">{{ $order->customer_name }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-xs">Nomor Telepon / WhatsApp</p>
                        <p class="font-bold text-gray-900 mt-0.5">{{ $order->customer_phone }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-xs">Email</p>
                        <p class="font-medium text-gray-700 mt-0.5">{{ $order->customer_email }}</p>
                    </div>

                    <!-- Hubungi via WA Button -->
                    @php
                        $cleanPhone = preg_replace('/[^0-9]/', '', $order->customer_phone);
                        if (str_starts_with($cleanPhone, '0')) {
                            $cleanPhone = '62' . substr($cleanPhone, 1);
                        }
                    @endphp
                    <div class="pt-3">
                        <a href="https://wa.me/{{ $cleanPhone }}?text=Halo%20{{ urlencode($order->customer_name) }}%2C%20kami%20dari%20toko%20{{ urlencode($umkm->name) }}%20mengenai%20pesanan%20nomor%20{{ $order->order_number }}" 
                           target="_blank"
                           class="w-full flex items-center justify-center gap-2 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition-all shadow">
                            <span>💬 Hubungi Pembeli (WhatsApp)</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Shipping Address Card -->
            <div class="bg-white rounded-3xl border border-gray-200 shadow-sm p-6">
                <h3 class="text-xs font-bold uppercase tracking-wider text-gray-500 mb-3 flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Tujuan Pengiriman
                </h3>
                <p class="text-xs sm:text-sm text-gray-800 leading-relaxed">
                    {{ $order->customer_address }}<br>
                    <span class="font-bold text-gray-900">{{ $order->customer_city }}</span>, {{ $order->customer_postal_code }}
                </p>

                @if($order->notes)
                <div class="mt-4 pt-3 border-t border-gray-100">
                    <p class="text-[11px] font-bold text-gray-400 uppercase">Catatan Pembeli saat Checkout:</p>
                    <p class="text-xs text-gray-700 bg-amber-50/70 p-2.5 rounded-xl border border-amber-200 mt-1">
                        {{ $order->notes }}
                    </p>
                </div>
                @endif
            </div>

            @if($order->isCod())
            <div class="bg-amber-50 border border-amber-300 rounded-3xl p-6 text-xs text-amber-900">
                <div class="flex items-center gap-2 font-bold text-sm text-amber-900 mb-1">
                    <span>💵 Pesanan COD (Bayar di Tempat)</span>
                </div>
                <p class="leading-relaxed">
                    @if($order->isPaid())
                        <span class="text-emerald-700 font-bold">✓ Pembayaran Tunai Lunas.</span> Uang telah diserahkan saat barang diterima.
                    @else
                        Tagihkan uang tunai sebesar <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong> kepada pembeli saat menyerahkan pesanan. Saat status diubah menjadi <strong>Pesanan Selesai</strong>, status pembayaran COD akan otomatis ditandai lunas.
                    @endif
                </p>
            </div>
            @endif

            <!-- Payment Summary Card -->
            <div class="bg-gray-50 rounded-3xl border border-gray-200 p-6">
                <h3 class="text-xs font-bold uppercase tracking-wider text-gray-500 mb-3">
                    Status Pembayaran Keseluruhan
                </h3>
                <div class="space-y-2 text-xs">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Status Bayar:</span>
                        <span class="font-bold {{ $order->status === 'success' || $order->status === 'paid' ? 'text-emerald-700' : 'text-amber-700' }}">
                            {{ $order->status_badge['label'] }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Metode Bayar:</span>
                        <span class="font-semibold text-gray-800">{{ $order->isCod() ? 'COD (Bayar di Tempat)' : strtoupper($order->payment_method ?: 'Midtrans / Online') }}</span>
                    </div>
                    @if($order->transaction_id)
                    <div class="flex justify-between">
                        <span class="text-gray-500">ID Transaksi:</span>
                        <span class="font-mono text-gray-700 text-[11px]">{{ substr($order->transaction_id, 0, 16) }}...</span>
                    </div>
                    @endif
                    <div class="border-t border-gray-200 pt-2 flex justify-between font-bold text-sm">
                        <span>Total Pesanan:</span>
                        <span class="text-primary font-mono">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
