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
    <div class="flex items-center gap-2">
        <span class="px-3.5 py-1.5 rounded-full border font-bold text-xs {{ $order->tracking_badge['badge_class'] ?? 'bg-amber-100 text-amber-800' }}">
            🚚 {{ $order->tracking_badge['label'] }} (Tahap {{ $order->tracking_step }}/5)
        </span>
        <span class="px-4 py-2 rounded-full border font-semibold text-sm {{ $order->isCod() ? ($order->isPaid() ? 'bg-emerald-100 text-emerald-800 border-emerald-300' : 'bg-amber-100 text-amber-900 border-amber-300') : ($statusColors[$order->status] ?? 'bg-gray-100 text-gray-600 border-gray-300') }}">
            {{ $order->isCod() ? $order->status_badge['label'] : ($statusLabels[$order->status] ?? $order->status) }}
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
    </div>

    {{-- Right Column: Customer Info + Actions --}}
    <div class="space-y-6">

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
                        <p class="font-medium text-gray-900">Metode: {{ strtoupper($order->payment_method) }}</p>
                        @if($order->transaction_id)
                        <p class="text-gray-500 text-xs font-mono">{{ $order->transaction_id }}</p>
                        @endif
                    </div>
                </div>
                @endif
            </div>
        </div>

        {{-- Update Status --}}
        @can('order.update-status')
        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="font-bold text-gray-900 mb-4 flex items-center justify-between">
                <span>⚙️ Update Status & Tracking</span>
            </h3>
            <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="space-y-3">
                @csrf
                @method('PATCH')
                
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Status Pembayaran</label>
                    <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary focus:border-primary">
                        @foreach(['pending' => 'Menunggu', 'paid' => 'Dibayar', 'success' => 'Berhasil', 'failed' => 'Gagal', 'cancelled' => 'Dibatalkan', 'refunded' => 'Dikembalikan'] as $val => $label)
                        <option value="{{ $val }}" {{ $order->status === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Status Tracking Pesanan</label>
                    <select name="tracking_status" class="w-full px-3 py-2 border border-amber-300 rounded-lg text-sm focus:ring-2 focus:ring-amber-500 focus:border-amber-500 font-semibold text-amber-900 bg-amber-50/50">
                        @foreach([
                            'menunggu konfirmasi' => '1. Menunggu Konfirmasi',
                            'pesanan diterima'    => '2. Pesanan Diterima',
                            'pesanan di siapkan'   => '3. Pesanan Disiapkan',
                            'pesanan di antar'     => '4. Pesanan Diantar',
                            'pesanan selesai'     => '5. Pesanan Selesai',
                            'dibatalkan'          => '✕ Dibatalkan',
                        ] as $trackVal => $trackLabel)
                        <option value="{{ $trackVal }}" {{ $order->tracking_status === $trackVal ? 'selected' : '' }}>{{ $trackLabel }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Kurir / Ekspedisi</label>
                    <input type="text" name="shipping_courier" value="{{ old('shipping_courier', $order->shipping_courier) }}" placeholder="Contoh: Kurir Toko / J&T" class="w-full px-3 py-1.5 border border-gray-300 rounded-lg text-sm" />
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Nomor Resi</label>
                    <input type="text" name="tracking_number" value="{{ old('tracking_number', $order->tracking_number) }}" placeholder="Contoh: RESI-123456" class="w-full px-3 py-1.5 border border-gray-300 rounded-lg text-sm font-mono" />
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Catatan (opsional)</label>
                    <textarea name="notes" rows="2" placeholder="Catatan perubahan..."
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary focus:border-primary"></textarea>
                </div>

                <button type="submit"
                        onclick="return confirm('Yakin menyimpan perubahan status pesanan ini?')"
                        class="w-full px-4 py-2 bg-primary text-white text-sm font-semibold rounded-lg hover:bg-primary-600 transition-colors shadow">
                    Simpan Perubahan
                </button>
            </form>
        </div>
        @endcan
    </div>
</div>
@endsection
