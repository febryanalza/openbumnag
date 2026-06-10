@extends('layouts.app')

@section('title', 'Pembayaran Menunggu Konfirmasi')
@section('description', 'Pesanan Anda sedang menunggu konfirmasi pembayaran')

@section('content')
<!-- Status Section -->
<section class="py-16 sm:py-20 lg:py-24 mt-16 sm:mt-20">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Pending Card -->
        <div class="bg-white rounded-xl shadow-lg p-8 sm:p-12 text-center">
            <!-- Warning Icon -->
            <div class="flex justify-center mb-6">
                <div class="relative w-20 h-20 sm:w-24 sm:h-24 bg-yellow-100 rounded-full flex items-center justify-center">
                    <svg class="w-10 h-10 sm:w-12 sm:h-12 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>

            <!-- Message -->
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-2 sm:mb-3">
                Pembayaran Menunggu Konfirmasi ⏳
            </h1>
            <p class="text-base sm:text-lg text-gray-600 mb-8">
                Pembayaran Anda sedang diproses. Kami akan segera mengkonfirmasi status pembayaran Anda.
            </p>

            <!-- Order Info -->
            <div class="bg-gray-50 rounded-lg p-6 mb-8 text-left space-y-4">
                <div class="flex justify-between items-center py-2 border-b border-gray-200">
                    <span class="text-gray-600 font-medium">Nomor Pesanan</span>
                    <span class="text-gray-900 font-bold">{{ $order->order_number }}</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-gray-200">
                    <span class="text-gray-600 font-medium">Status</span>
                    <span class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-sm font-semibold">
                        {{ $order->status_badge['label'] }}
                    </span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-gray-200">
                    <span class="text-gray-600 font-medium">Total Pembayaran</span>
                    <span class="text-primary font-bold text-lg">
                        Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                    </span>
                </div>
                <div class="flex justify-between items-center py-2">
                    <span class="text-gray-600 font-medium">Waktu Pesanan</span>
                    <span class="text-gray-900">
                        {{ $order->created_at->format('d M Y H:i') }}
                    </span>
                </div>
            </div>

            <!-- Info Box -->
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 mb-8 text-left">
                <h3 class="font-bold text-yellow-900 mb-3 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                    </svg>
                    Informasi Penting
                </h3>
                <ul class="text-sm sm:text-base text-yellow-800 space-y-2">
                    <li>⏱ Konfirmasi pembayaran dapat memakan waktu hingga 24 jam</li>
                    <li>📧 Anda akan menerima notifikasi email setelah pembayaran dikonfirmasi</li>
                    <li>🔍 Anda dapat melacak status pembayaran di halaman detail pesanan</li>
                </ul>
            </div>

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
            <p class="text-gray-600 mb-4">Ada pertanyaan tentang pembayaran?</p>
            <div class="flex flex-col sm:flex-row gap-3 justify-center">
                <a href="https://wa.me/62812345678?text=Halo%20saya%20ingin%20menanyakan%20tentang%20status%20pembayaran%20pesanan%20{{ $order->order_number }}" target="_blank" class="inline-flex items-center justify-center gap-2 px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors text-sm">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.272-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.67-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.076 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421-7.403h-.004a9.87 9.87 0 00-5.031 1.378c-3.55 2.017-5.753 6.188-4.89 10.75.738 3.855 4.492 6.45 8.423 6.45.629 0 1.266-.05 1.89-.152l4.054 2.585c.294.188.668.276 1.042.276.783 0 1.487-.386 1.928-1.035.348-.517.348-1.159-.037-1.727l-2.305-3.635c1.748-1.877 2.757-4.25 2.757-6.809 0-1.034-.075-2.063-.224-3.077-.882-5.894-6.147-10.25-12.167-10.25z"/>
                    </svg>
                    Hubungi Kami
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
