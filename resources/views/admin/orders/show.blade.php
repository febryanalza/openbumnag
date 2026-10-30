@extends('admin.layouts.app')

@section('title', 'Detail Pesanan #' . $order->order_number)
@section('header', 'Detail Pesanan')

@section('content')
@php
    $statusColors = [
        'pending'   => 'bg-yellow-100 text-yellow-800 border-yellow-300',
        'paid'      => 'bg-green-100 text-green-800 border-green-300',
        'success'   => 'bg-green-100 text-green-800 border-green-300',
        'failed'    => 'bg-red-100 text-red-800 border-red-300',
        'cancelled' => 'bg-gray-100 text-gray-600 border-gray-300',
        'refunded'  => 'bg-blue-100 text-blue-800 border-blue-300',
    ];
    $statusLabels = [
        'pending'   => '⏳ Menunggu Pembayaran',
        'paid'      => '✅ Sudah Dibayar',
        'success'   => '✅ Berhasil',
        'failed'    => '❌ Gagal',
        'cancelled' => '🚫 Dibatalkan',
        'refunded'  => '↩️ Dikembalikan',
    ];
@endphp

{{-- Back & Header --}}
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <a href="{{ route('admin.orders.index') }}" class="text-gray-500 hover:text-primary text-sm flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Kembali ke Daftar Pesanan
        </a>
        <h2 class="text-xl font-bold text-gray-900 mt-1 font-mono">{{ $order->order_number }}</h2>
    </div>
    <div class="flex items-center gap-2 flex-wrap">
        @if($order->isCod())
        <span class="px-3 py-1.5 rounded-full border border-amber-300 bg-amber-100 text-amber-900 font-semibold text-xs sm:text-sm">
            💵 COD (Bayar di Tempat)
        </span>
        @else
        <span class="px-3 py-1.5 rounded-full border border-blue-300 bg-blue-100 text-blue-900 font-semibold text-xs sm:text-sm">
            💳 {{ strtoupper($order->payment_method ?? 'Midtrans') }}
        </span>
        @endif
        <span class="px-4 py-2 rounded-full border font-semibold text-sm {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-600 border-gray-300' }}">
            {{ $statusLabels[$order->status] ?? $order->status }}
        </span>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Left Column: Order Details --}}
    <div class="lg:col-span-2 space-y-6">

        {{-- Items --}}
        <div class="bg-white rounded-xl shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="font-bold text-gray-900">🛒 Item Pesanan ({{ $order->items->count() }} produk)</h3>
            </div>
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Produk</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Qty</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600 uppercase">Harga Satuan</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600 uppercase">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($order->items as $item)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <p class="font-semibold text-gray-900">{{ $item->product_name }}</p>
                            @if($item->catalog)
                            <a href="{{ route('admin.catalogs.show', $item->catalog) }}" class="text-xs text-primary hover:underline">
                                Lihat di Katalog →
                            </a>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center text-gray-700">{{ $item->quantity }}</td>
                        <td class="px-4 py-3 text-right text-gray-700">Rp {{ number_format($item->product_price, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-right font-semibold text-gray-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            {{-- Totals --}}
            <div class="px-6 py-4 border-t border-gray-200 space-y-2 text-sm">
                <div class="flex justify-between text-gray-600">
                    <span>Subtotal</span>
                    <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>Pajak (10%)</span>
                    <span>Rp {{ number_format($order->tax, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>Ongkir</span>
                    <span>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                </div>
                @if($order->discount_amount > 0)
                <div class="flex justify-between text-green-600">
                    <span>Diskon</span>
                    <span>-Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
                </div>
                @endif
                <div class="flex justify-between font-bold text-lg text-primary pt-2 border-t">
                    <span>Total</span>
                    <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        {{-- COD Status Card --}}
        @if($order->isCod())
        <div class="bg-amber-50 border border-amber-200 rounded-xl shadow-sm p-6">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center text-2xl flex-shrink-0">
                    💵
                </div>
                <div class="flex-1">
                    <div class="flex items-center justify-between flex-wrap gap-2 mb-2">
                        <h3 class="font-bold text-amber-900 text-base">Metode Pembayaran: Cash on Delivery (COD)</h3>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-200 text-amber-900">
                            Bayar di Tempat
                        </span>
                    </div>
                    <p class="text-sm text-amber-800 leading-relaxed mb-3">
                        Pelanggan memilih metode COD. Pembayaran ditagihkan secara tunai sebesar <strong class="text-amber-950 font-bold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong> saat pesanan diserahkan oleh kurir di alamat pengiriman.
                    </p>
                    @if($order->status === 'pending')
                    <div class="bg-white/80 border border-amber-300 rounded-lg p-3 text-xs text-amber-900">
                        <p class="font-semibold mb-1">📌 Petunjuk Admin / Merchant:</p>
                        <ol class="list-decimal list-inside space-y-0.5 text-amber-800">
                            <li>Hubungi pelanggan via WhatsApp/Telepon ({{ $order->customer_phone }}) untuk konfirmasi pesanan & alamat pengiriman.</li>
                            <li>Kirimkan paket barang dengan label tagihan COD sebesar <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>.</li>
                            <li>Setelah uang tunai diserahkan oleh kurir, ubah status pesanan menjadi <strong>Dibayar (paid)</strong> atau <strong>Berhasil (success)</strong> melalui formulir di samping.</li>
                        </ol>
                    </div>
                    @elseif(in_array($order->status, ['paid', 'success']))
                    <div class="bg-green-100 border border-green-300 rounded-lg p-3 text-xs text-green-900 flex items-center gap-2">
                        <span>✅</span>
                        <span>Pembayaran tunai COD telah diterima dan dicatat pada {{ $order->paid_at ? $order->paid_at->format('d M Y, H:i') : '-' }}.</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endif

        {{-- Midtrans Status (real-time) --}}
        @if($midtransStatus)
        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="font-bold text-gray-900 mb-4">🏦 Status Midtrans (Real-time)</h3>
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-gray-500">Transaction Status</p>
                    <p class="font-semibold text-gray-900">{{ $midtransStatus->transaction_status ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Payment Type</p>
                    <p class="font-semibold text-gray-900">{{ $midtransStatus->payment_type ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Gross Amount</p>
                    <p class="font-semibold text-gray-900">Rp {{ isset($midtransStatus->gross_amount) ? number_format((float)$midtransStatus->gross_amount, 0, ',', '.') : '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Transaction Time</p>
                    <p class="font-semibold text-gray-900">{{ $midtransStatus->transaction_time ?? '-' }}</p>
                </div>
            </div>
        </div>
        @endif

        {{-- Payment Details from DB --}}
        @if($order->payment_details)
        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="font-bold text-gray-900 mb-4">💳 Detail Pembayaran (Tersimpan)</h3>
            <pre class="bg-gray-50 rounded-lg p-4 text-xs overflow-auto max-h-48 text-gray-700">{{ json_encode($order->payment_details, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
        </div>
        @endif

        {{-- Notes --}}
        @if($order->notes)
        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="font-bold text-gray-900 mb-3">📝 Catatan</h3>
            <p class="text-gray-700 text-sm whitespace-pre-line">{{ $order->notes }}</p>
        </div>
        @endif

        {{-- Tracking History & Checkpoint (Ala Shopee) --}}
        <div class="bg-white rounded-xl shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between flex-wrap gap-2">
                <div>
                    <h3 class="font-bold text-gray-900 flex items-center gap-2">
                        <span>🚚</span>
                        Riwayat Pelacakan Pengiriman
                    </h3>
                    <p class="text-xs text-gray-500 mt-0.5">
                        Status saat ini: <strong class="text-primary">{{ $order->tracking_badge['label'] }}</strong>
                        @if($order->tracking_number)
                            | Resi: <span class="font-mono font-semibold">{{ $order->tracking_number }}</span> ({{ $order->courier_name ?: 'Kurir BUMNag' }})
                        @endif
                    </p>
                </div>
                <a href="{{ route('orders.track.detail', $order->order_number) }}" target="_blank" class="text-xs text-primary font-semibold hover:underline flex items-center gap-1">
                    Lihat Tampilan Pembeli ↗
                </a>
            </div>

            <div class="p-6">
                @if($order->trackings && $order->trackings->count() > 0)
                <div class="relative pl-6 border-l-2 border-emerald-500 ml-3 space-y-4 mb-6">
                    @foreach($order->trackings as $index => $track)
                        @php $isLatest = ($index === 0); @endphp
                        <div class="relative">
                            <div class="absolute -left-[31px] top-1 w-3.5 h-3.5 rounded-full border-2 
                                {{ $isLatest ? 'bg-emerald-600 border-white ring-4 ring-emerald-100' : 'bg-gray-300 border-white' }}">
                            </div>
                            <div class="bg-gray-50 rounded-lg p-3 text-sm {{ $isLatest ? 'border border-emerald-200 bg-emerald-50/20' : '' }}">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-bold {{ $isLatest ? 'text-emerald-900' : 'text-gray-900' }}">
                                        {{ $track->title }}
                                    </span>
                                    <span class="text-xs text-gray-500 font-mono">
                                        {{ $track->created_at->format('d/m/Y H:i') }}
                                    </span>
                                </div>
                                @if($track->description)
                                <p class="text-xs text-gray-600 mt-1">{{ $track->description }}</p>
                                @endif
                                @if($track->location)
                                <p class="text-[11px] text-gray-500 mt-1">📍 {{ $track->location }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
                @else
                <p class="text-sm text-gray-500 italic mb-6">Belum ada riwayat pelacakan tersimpan.</p>
                @endif

                {{-- Form Tambah Checkpoint Cepat --}}
                @can('order.update-status')
                <div class="bg-gray-50 rounded-xl p-4 border border-gray-200">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-gray-700 mb-3 flex items-center gap-1.5">
                        <span>➕</span> Tambah Checkpoint Perjalanan Baru
                    </h4>
                    <form action="{{ route('admin.orders.add-tracking-event', $order) }}" method="POST" class="space-y-3">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Judul Checkpoint</label>
                                <input type="text" name="title" required placeholder="Contoh: Paket tiba di Hub Padang"
                                       class="w-full px-3 py-1.5 border border-gray-300 rounded-lg text-xs focus:ring-2 focus:ring-primary focus:border-primary">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Lokasi (Opsional)</label>
                                <input type="text" name="location" placeholder="Contoh: Sorting Center Padang"
                                       class="w-full px-3 py-1.5 border border-gray-300 rounded-lg text-xs focus:ring-2 focus:ring-primary focus:border-primary">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Keterangan Tambahan (Opsional)</label>
                            <input type="text" name="description" placeholder="Contoh: Paket sedang disortir untuk diberangkatkan ke kota tujuan"
                                   class="w-full px-3 py-1.5 border border-gray-300 rounded-lg text-xs focus:ring-2 focus:ring-primary focus:border-primary">
                        </div>
                        <div class="text-right">
                            <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-lg text-xs transition-colors">
                                + Simpan Checkpoint
                            </button>
                        </div>
                    </form>
                </div>
                @endcan
            </div>
        </div>
    </div>

    {{-- Right Column: Customer Info + Actions --}}
    <div class="space-y-6">

        {{-- Shipping & Tracking Management --}}
        @can('order.update-status')
        <div class="bg-white rounded-xl shadow p-6 border-2 border-primary/20">
            <h3 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                <span>🚚</span>
                Kelola Pengiriman & Resi
            </h3>
            <form action="{{ route('admin.orders.update-tracking', $order) }}" method="POST" class="space-y-3">
                @csrf
                @method('PATCH')

                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Status Pengiriman</label>
                    <select name="tracking_status" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary focus:border-primary">
                        @foreach([
                            'pending'    => '⏳ Menunggu Diproses',
                            'processing' => '📦 Sedang Dikemas',
                            'shipped'    => '🚚 Diserahkan ke Kurir',
                            'in_transit' => '🛣️ Sedang Dalam Perjalanan',
                            'delivered'  => '✅ Pesanan Sampai / Diterima',
                            'cancelled'  => '🚫 Pengiriman Dibatalkan'
                        ] as $sKey => $sLabel)
                        <option value="{{ $sKey }}" {{ ($order->tracking_status ?? 'pending') === $sKey ? 'selected' : '' }}>
                            {{ $sLabel }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Jasa Kirim / Kurir</label>
                    <input type="text"
                           name="courier_name"
                           value="{{ old('courier_name', $order->courier_name ?: 'Kurir Nagari BUMNag') }}"
                           list="courier-suggestions"
                           placeholder="Contoh: J&T, JNE, Kurir BUMNag"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary focus:border-primary">
                    <datalist id="courier-suggestions">
                        <option value="Kurir Nagari BUMNag">
                        <option value="J&T Express">
                        <option value="JNE">
                        <option value="SiCepat Express">
                        <option value="POS Indonesia">
                        <option value="Anteraja">
                    </datalist>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Nomor Resi</label>
                    <input type="text"
                           name="tracking_number"
                           value="{{ old('tracking_number', $order->tracking_number) }}"
                           placeholder="Contoh: BMNG-998822 atau JNT88219"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm font-mono focus:ring-2 focus:ring-primary focus:border-primary uppercase">
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Catatan Pembaruan (Opsional)</label>
                    <input type="text"
                           name="description"
                           placeholder="Pesan khusus untuk pembeli..."
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary focus:border-primary">
                </div>

                <button type="submit"
                        class="w-full px-4 py-2.5 bg-primary text-white text-sm font-semibold rounded-lg hover:bg-primary-600 transition-colors shadow-sm">
                    Simpan & Update Status Kurir
                </button>
            </form>
        </div>
        @endcan

        {{-- Customer Info --}}
        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="font-bold text-gray-900 mb-4">👤 Informasi Pelanggan</h3>
            <div class="space-y-3 text-sm">
                <div>
                    <p class="text-gray-500">Nama</p>
                    <p class="font-semibold text-gray-900">{{ $order->customer_name }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Email</p>
                    <p class="font-semibold text-gray-900">{{ $order->customer_email }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Telepon</p>
                    <p class="font-semibold text-gray-900">{{ $order->customer_phone }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Alamat</p>
                    <p class="text-gray-900">{{ $order->customer_address }}</p>
                    <p class="text-gray-700">{{ $order->customer_city }}, {{ $order->customer_postal_code }}</p>
                </div>
                @if($order->user)
                <div>
                    <p class="text-gray-500">Akun Terdaftar</p>
                    <p class="font-semibold text-primary">{{ $order->user->email }}</p>
                </div>
                @endif
            </div>
        </div>

        {{-- Timeline --}}
        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="font-bold text-gray-900 mb-4">📅 Timeline</h3>
            <div class="space-y-3 text-sm">
                <div class="flex items-start gap-3">
                    <div class="w-2 h-2 bg-blue-500 rounded-full mt-1.5 flex-shrink-0"></div>
                    <div>
                        <p class="font-medium text-gray-900">Pesanan Dibuat</p>
                        <p class="text-gray-500 text-xs">{{ $order->created_at->format('d M Y, H:i') }} WIB</p>
                    </div>
                </div>
                @if($order->paid_at)
                <div class="flex items-start gap-3">
                    <div class="w-2 h-2 bg-green-500 rounded-full mt-1.5 flex-shrink-0"></div>
                    <div>
                        <p class="font-medium text-gray-900">Pembayaran Diterima</p>
                        <p class="text-gray-500 text-xs">{{ $order->paid_at->format('d M Y, H:i') }} WIB</p>
                    </div>
                </div>
                @endif
                @if($order->payment_method)
                <div class="flex items-start gap-3">
                    <div class="w-2 h-2 bg-purple-500 rounded-full mt-1.5 flex-shrink-0"></div>
                    <div>
                        <p class="font-medium text-gray-900">Metode: {{ $order->isCod() ? 'Cash on Delivery (COD)' : strtoupper($order->payment_method) }}</p>
                        @if($order->transaction_id)
                        <p class="text-gray-500 text-xs font-mono">{{ $order->transaction_id }}</p>
                        @elseif($order->isCod())
                        <p class="text-amber-700 text-xs font-semibold">Tagihan tunai: Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                        @endif
                    </div>
                </div>
                @endif
            </div>
        </div>

        {{-- Update Status --}}
        @can('order.update-status')
        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="font-bold text-gray-900 mb-4">⚙️ Update Status Manual</h3>
            <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="space-y-3">
                @csrf
                @method('PATCH')
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Status Baru</label>
                    <select name="status" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary focus:border-primary">
                        @foreach(['pending' => 'Menunggu', 'paid' => 'Dibayar', 'success' => 'Berhasil', 'failed' => 'Gagal', 'cancelled' => 'Dibatalkan', 'refunded' => 'Dikembalikan'] as $val => $label)
                        <option value="{{ $val }}" {{ $order->status === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Catatan Admin (opsional)</label>
                    <textarea name="notes" rows="2" placeholder="Alasan perubahan status..."
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary focus:border-primary"></textarea>
                </div>
                <button type="submit"
                        onclick="return confirm('Yakin mengubah status pesanan ini?')"
                        class="w-full px-4 py-2 bg-primary text-white text-sm font-semibold rounded-lg hover:bg-primary-600 transition-colors">
                    Simpan Perubahan
                </button>
            </form>
        </div>
        @endcan
    </div>
</div>
@endsection
