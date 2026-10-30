@extends('layouts.app')

@section('title', $order->isCod() ? 'Pesanan COD Berhasil' : 'Pembayaran Berhasil')
@section('description', $order->isCod() ? 'Pesanan COD Anda telah berhasil dibuat' : 'Pesanan Anda telah berhasil dibayar')

@section('content')
<!-- Status Section -->
<section class="py-16 sm:py-20 lg:py-24 mt-16 sm:mt-20">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Success Card -->
        <div class="bg-white rounded-xl shadow-lg p-8 sm:p-12 text-center">
            <!-- Icon -->
            <div class="flex justify-center mb-6">
                @if($order->isCod())
                <div class="relative w-20 h-20 sm:w-24 sm:h-24 bg-amber-100 rounded-full flex items-center justify-center text-4xl shadow-inner">
                    📦
                </div>
                @else
                <div class="relative w-20 h-20 sm:w-24 sm:h-24 bg-green-100 rounded-full flex items-center justify-center">
                    <svg class="w-10 h-10 sm:w-12 sm:h-12 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                @endif
            </div>

            <!-- Message -->
            @if($order->isCod())
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-2 sm:mb-3">
                Pesanan COD Berhasil Dibuat! 📦
            </h1>
            <p class="text-base sm:text-lg text-gray-600 mb-8">
                Terima kasih telah berbelanja. Pesanan Anda telah kami terima dan akan segera disiapkan untuk pengiriman.
            </p>
            @else
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-2 sm:mb-3">
                Pembayaran Berhasil! 🎉
            </h1>
            <p class="text-base sm:text-lg text-gray-600 mb-8">
                Terima kasih telah berbelanja. Pesanan Anda sedang diproses.
            </p>
            @endif

            <!-- Order Info -->
            <div class="bg-gray-50 rounded-lg p-6 mb-8 text-left space-y-4">
                <div class="flex justify-between items-center py-2 border-b border-gray-200">
                    <span class="text-gray-600 font-medium">Nomor Pesanan</span>
                    <span class="text-gray-900 font-bold font-mono">{{ $order->order_number }}</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-gray-200">
                    <span class="text-gray-600 font-medium">Metode Pembayaran</span>
                    <span class="text-gray-900 font-semibold flex items-center gap-1.5">
                        @if($order->isCod())
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                💵 Cash on Delivery (COD)
                            </span>
                        @else
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
                                💳 Midtrans (Online)
                            </span>
                        @endif
                    </span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-gray-200">
                    <span class="text-gray-600 font-medium">Status</span>
                    <span id="order-status-badge" class="px-3 py-1 bg-{{ $order->isCod() ? 'amber' : 'green' }}-100 text-{{ $order->isCod() ? 'amber' : 'green' }}-700 rounded-full text-sm font-semibold">
                        {{ $order->status_badge['label'] }}
                    </span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-gray-200">
                    <span class="text-gray-600 font-medium">{{ $order->isCod() ? 'Tagihan Tunai ke Kurir' : 'Total Pembayaran' }}</span>
                    <span class="text-primary font-bold text-lg">
                        Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                    </span>
                </div>
                <div class="flex justify-between items-center py-2">
                    <span class="text-gray-600 font-medium">{{ $order->isCod() ? 'Tanggal Pemesanan' : 'Tanggal Pembayaran' }}</span>
                    <span class="text-gray-900">
                        {{ $order->paid_at ? $order->paid_at->format('d M Y H:i') : $order->created_at->format('d M Y H:i') }}
                    </span>
                </div>
            </div>

            <!-- What Next -->
            @if($order->isCod())
            <div class="bg-amber-50 border border-amber-200 rounded-lg p-6 mb-8 text-left">
                <h3 class="font-bold text-amber-900 mb-3 flex items-center gap-2">
                    <svg class="w-5 h-5 text-amber-700" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"/>
                        <path d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3zM14 7h-3v4h4.5a.5.5 0 00.5-.5V8.5a1.5 1.5 0 00-1.5-1.5z"/>
                    </svg>
                    Petunjuk Pembayaran di Tempat (COD)
                </h3>
                <ul class="text-sm sm:text-base text-amber-900 space-y-2">
                    <li>✓ Siapkan uang pas sejumlah <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong> saat pesanan tiba.</li>
                    <li>✓ Kurir akan menghubungi via telepon/WhatsApp sebelum melakukan pengantaran ke alamat Anda.</li>
                    <li>✓ Silakan periksa paket dan bayarkan uang tunai langsung kepada kurir kami.</li>
                </ul>
            </div>
            @else
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-8 text-left">
                <h3 class="font-bold text-blue-900 mb-3 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 5v8a2 2 0 01-2 2h-5l-5 4v-4H4a2 2 0 01-2-2V5a2 2 0 012-2h12a2 2 0 012 2zm-11-1a1 1 0 11-2 0 1 1 0 012 0z" clip-rule="evenodd"></path>
                    </svg>
                    Informasi Selanjutnya
                </h3>
                <ul class="text-sm sm:text-base text-blue-800 space-y-2">
                    <li>✓ Pesanan Anda sedang dipersiapkan oleh penjual</li>
                    <li>✓ Anda akan menerima notifikasi via email dan WhatsApp</li>
                    <li>✓ Anda dapat melacak pesanan di menu "Pesanan Saya"</li>
                </ul>
            </div>
            @endif

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-3">
                <a href="{{ route('orders.show', $order->id) }}" class="flex-1 px-6 py-3 bg-primary text-white font-semibold rounded-lg hover:bg-primary-600 transition-colors">
                    Lihat Detail Pesanan →
                </a>
                <a href="{{ route('catalogs.index') }}" class="flex-1 px-6 py-3 bg-gray-200 text-gray-700 font-semibold rounded-lg hover:bg-gray-300 transition-colors">
                    Lanjut Belanja
                </a>
            </div>
        </div>

        <!-- Customer Service -->
        <div class="mt-12 text-center">
            <p class="text-gray-600 mb-4">Butuh bantuan?</p>
            <div class="flex flex-col sm:flex-row gap-3 justify-center">
                <a href="https://wa.me/62812345678?text=Halo%20saya%20mempunyai%20pertanyaan%20tentang%20pesanan%20{{ $order->order_number }}" target="_blank" class="inline-flex items-center justify-center gap-2 px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors text-sm">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.272-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.67-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.076 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421-7.403h-.004a9.87 9.87 0 00-5.031 1.378c-3.55 2.017-5.753 6.188-4.89 10.75.738 3.855 4.492 6.45 8.423 6.45.629 0 1.266-.05 1.89-.152l4.054 2.585c.294.188.668.276 1.042.276.783 0 1.487-.386 1.928-1.035.348-.517.348-1.159-.037-1.727l-2.305-3.635c1.748-1.877 2.757-4.25 2.757-6.809 0-1.034-.075-2.063-.224-3.077-.882-5.894-6.147-10.25-12.167-10.25z"/>
                    </svg>
                    WhatsApp
                </a>
            </div>
        </div>
    </div>
</section>

{{--
    BUG #3 FIX – Status Polling Fallback (Hanya untuk Midtrans Online Payment)
    Untuk pesanan COD tidak perlu polling ke Midtrans
--}}
@if($order->status === 'pending' && !$order->isCod())
<script>
(function() {
    const orderId     = {{ $order->id }};
    const statusBadge = document.getElementById('order-status-badge');
    const maxRetries  = 6;    // Maksimal 6 kali polling
    const interval    = 5000; // Polling setiap 5 detik
    let   retryCount  = 0;

    const statusLabels = {
        'pending'   : { label: 'Menunggu',    cls: 'bg-yellow-100 text-yellow-700' },
        'paid'      : { label: 'Dibayar',      cls: 'bg-green-100 text-green-700' },
        'success'   : { label: 'Berhasil',     cls: 'bg-green-100 text-green-700' },
        'failed'    : { label: 'Gagal',        cls: 'bg-red-100 text-red-700' },
        'cancelled' : { label: 'Dibatalkan',   cls: 'bg-gray-100 text-gray-600' },
        'refunded'  : { label: 'Dikembalikan', cls: 'bg-blue-100 text-blue-700' },
    };

    function pollStatus() {
        if (retryCount >= maxRetries) return;
        retryCount++;

        fetch(`/api/payment/check-status/${orderId}`, {
            method : 'POST',
            headers: {
                'X-CSRF-TOKEN' : document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                'Accept'       : 'application/json',
                'Content-Type' : 'application/json',
            },
        })
        .then(res => res.json())
        .then(data => {
            if (data.success && data.order_status && data.order_status !== 'pending') {
                // Status sudah berubah – perbarui badge di halaman tanpa reload
                const info = statusLabels[data.order_status];
                if (info && statusBadge) {
                    statusBadge.textContent = info.label;
                    statusBadge.className   = `px-3 py-1 rounded-full text-sm font-semibold ${info.cls}`;
                }
                // Hentikan polling – status sudah final
                return;
            }
            // Masih pending, jadwalkan retry berikutnya
            if (retryCount < maxRetries) {
                setTimeout(pollStatus, interval);
            }
        })
        .catch(() => {
            // Error jaringan, tetap coba lagi
            if (retryCount < maxRetries) {
                setTimeout(pollStatus, interval);
            }
        });
    }

    // Mulai polling setelah 3 detik
    setTimeout(pollStatus, 3000);
})();
</script>
@endif
@endsection
