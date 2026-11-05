<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Jalan & Invoice - #{{ $order->order_number }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body { font-size: 12px; }
            .no-print { display: none !important; }
            .page-break { page-break-after: always; }
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-900 p-4 sm:p-8">
    <div class="max-w-3xl mx-auto bg-white p-8 border border-gray-200 shadow-sm rounded-xl">
        <!-- Print Control -->
        <div class="no-print mb-6 pb-4 border-b border-gray-200 flex items-center justify-between">
            <a href="{{ route('seller.orders.show', $order->id) }}" class="text-sm font-semibold text-gray-600 hover:text-gray-900">
                ← Kembali ke Detail Pesanan
            </a>
            <button onclick="window.print()" class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white rounded-lg text-sm font-bold shadow flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Cetak Dokumen
            </button>
        </div>

        <!-- Header -->
        <div class="flex items-start justify-between border-b-2 border-gray-800 pb-6 mb-6">
            <div>
                <h1 class="text-2xl font-black text-gray-900 uppercase tracking-tight">{{ $umkm->name }}</h1>
                <p class="text-xs text-gray-600 mt-1">Nagari: {{ $umkm->nagari_name ?: 'BUMNag Unit Usaha' }}</p>
                <p class="text-xs text-gray-600">Alamat: {{ $umkm->address ?: '-' }}</p>
                <p class="text-xs text-gray-600">Telepon: {{ $umkm->phone ?: $umkm->whatsapp ?: '-' }}</p>
            </div>
            <div class="text-right">
                <span class="inline-block px-3 py-1 bg-gray-900 text-white text-xs font-bold uppercase rounded">Surat Jalan / Packing Slip</span>
                <p class="text-sm font-mono font-bold text-gray-900 mt-2">#{{ $order->order_number }}</p>
                <p class="text-xs text-gray-500 mt-0.5">Tanggal: {{ $order->created_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>

        <!-- Addresses -->
        <div class="grid grid-cols-2 gap-6 mb-6 text-xs sm:text-sm">
            <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                <p class="font-bold text-gray-500 uppercase text-[10px] tracking-wider mb-1">Pengirim:</p>
                <p class="font-bold text-gray-900">{{ $umkm->name }}</p>
                <p class="text-gray-600">{{ $umkm->phone ?: $umkm->whatsapp }}</p>
                <p class="text-gray-600">{{ $umkm->address }}</p>
            </div>

            <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                <p class="font-bold text-gray-500 uppercase text-[10px] tracking-wider mb-1">Tujuan Pengiriman (Penerima):</p>
                <p class="font-bold text-gray-900">{{ $order->customer_name }}</p>
                <p class="text-gray-600">{{ $order->customer_phone }}</p>
                <p class="text-gray-800 font-medium">{{ $order->customer_address }}</p>
                <p class="text-gray-800 font-bold">{{ $order->customer_city }}, {{ $order->customer_postal_code }}</p>
            </div>
        </div>

        <!-- Logistics info -->
        <div class="grid grid-cols-3 gap-4 mb-6 p-3 bg-amber-50/70 border border-amber-200 rounded-lg text-xs">
            <div>
                <span class="text-gray-500 block">Kurir / Ekspedisi:</span>
                <span class="font-bold text-gray-900">{{ $order->shipping_courier ?: 'Kurir Toko' }}</span>
            </div>
            <div>
                <span class="text-gray-500 block">Nomor Resi:</span>
                <span class="font-mono font-bold text-gray-900">{{ $order->tracking_number ?: '-' }}</span>
            </div>
            <div>
                <span class="text-gray-500 block">Status Pembayaran:</span>
                <span class="font-bold text-emerald-700 uppercase">{{ $order->status_badge['label'] }}</span>
            </div>
        </div>

        <!-- Items Table -->
        <table class="w-full text-left text-xs sm:text-sm mb-6">
            <thead class="bg-gray-100 border-b border-gray-300 font-bold uppercase text-[11px]">
                <tr>
                    <th class="py-2.5 px-3">No.</th>
                    <th class="py-2.5 px-3">Nama Produk</th>
                    <th class="py-2.5 px-3 text-center">Qty</th>
                    <th class="py-2.5 px-3 text-right">Harga</th>
                    <th class="py-2.5 px-3 text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($sellerItems as $idx => $item)
                <tr>
                    <td class="py-3 px-3 text-gray-500">{{ $idx + 1 }}</td>
                    <td class="py-3 px-3 font-semibold text-gray-900">
                        {{ $item->product_name }}
                        @if($item->catalog && $item->catalog->sku)
                            <span class="block text-[10px] text-gray-400 font-mono">SKU: {{ $item->catalog->sku }}</span>
                        @endif
                    </td>
                    <td class="py-3 px-3 text-center font-bold">{{ $item->quantity }}</td>
                    <td class="py-3 px-3 text-right font-mono">Rp {{ number_format($item->product_price, 0, ',', '.') }}</td>
                    <td class="py-3 px-3 text-right font-bold font-mono">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot class="border-t-2 border-gray-800 font-bold">
                <tr>
                    <td colspan="4" class="py-3 px-3 text-right">Total Nilai Produk Toko:</td>
                    <td class="py-3 px-3 text-right font-mono text-base">
                        Rp {{ number_format($sellerItems->sum('subtotal'), 0, ',', '.') }}
                    </td>
                </tr>
            </tfoot>
        </table>

        @if($order->notes || $order->tracking_notes)
        <div class="mb-6 p-3 bg-gray-50 rounded border border-gray-200 text-xs">
            @if($order->notes)
            <p><span class="font-bold">Catatan Pembeli:</span> {{ $order->notes }}</p>
            @endif
            @if($order->tracking_notes)
            <p class="mt-1"><span class="font-bold">Catatan Penjual:</span> {{ $order->tracking_notes }}</p>
            @endif
        </div>
        @endif

        <!-- Signatures -->
        <div class="grid grid-cols-3 gap-6 pt-8 border-t border-gray-200 text-center text-xs">
            <div>
                <p class="text-gray-500 mb-16">Pihak Toko / Pengirim</p>
                <p class="font-bold text-gray-900 border-t border-gray-300 pt-1">({{ $umkm->name }})</p>
            </div>
            <div>
                <p class="text-gray-500 mb-16">Petugas Kurir</p>
                <p class="font-bold text-gray-900 border-t border-gray-300 pt-1">( {{ $order->shipping_courier ?: '....................' }} )</p>
            </div>
            <div>
                <p class="text-gray-500 mb-16">Penerima Barang</p>
                <p class="font-bold text-gray-900 border-t border-gray-300 pt-1">({{ $order->customer_name }})</p>
            </div>
        </div>

        <p class="text-[10px] text-gray-400 text-center mt-8">
            Dicetak secara otomatis dari Portal Penjual BUMNag pada {{ now()->format('d/m/Y H:i:s') }} WIB
        </p>
    </div>
</body>
</html>
