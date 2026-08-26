@extends('layouts.app')

@section('title', 'Status Pendaftaran UMKM')
@section('description', 'Cek status pendaftaran UMKM Anda di marketplace BUMNag')

@push('styles')
<style>
    .status-pending { background: linear-gradient(135deg, #FEF3C7, #FDE68A); border-color: #F59E0B; }
    .status-active  { background: linear-gradient(135deg, #D1FAE5, #A7F3D0); border-color: #10B981; }
    .status-rejected { background: linear-gradient(135deg, #FEE2E2, #FECACA); border-color: #EF4444; }
    .pulse-ring {
        animation: pulse-ring 2s cubic-bezier(0.455, 0.03, 0.515, 0.955) infinite;
    }
    @keyframes pulse-ring {
        0% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.4); }
        70% { box-shadow: 0 0 0 15px rgba(245, 158, 11, 0); }
        100% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0); }
    }
    .timeline-line { position: absolute; left: 19px; top: 40px; bottom: 0; width: 2px; background: #E5E7EB; }
    .timeline-done .timeline-line { background: #10B981; }
</style>
@endpush

@section('content')
<div class="min-h-screen bg-gray-50 pt-20 pb-16 px-4">
    <div class="max-w-2xl mx-auto">

        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Status Pendaftaran UMKM</h1>
            <p class="text-gray-500 mt-2">Pantau perkembangan pendaftaran UMKM Anda</p>
        </div>

        {{-- Alert --}}
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-2xl flex items-start gap-3">
                <svg class="w-5 h-5 text-green-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                <p class="text-green-700 text-sm">{{ session('success') }}</p>
            </div>
        @endif
        @if(session('info'))
            <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-2xl flex items-start gap-3">
                <svg class="w-5 h-5 text-blue-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
                <p class="text-blue-700 text-sm">{{ session('info') }}</p>
            </div>
        @endif

        @if($umkm)
            <!-- Status Card -->
            <div class="bg-white rounded-3xl shadow-lg border border-gray-100 overflow-hidden mb-6">

                @if($umkm->status === 'pending')
                <!-- PENDING -->
                <div class="status-pending border-b-2 p-6 flex items-center gap-4">
                    <div class="w-14 h-14 bg-amber-400 rounded-2xl flex items-center justify-center pulse-ring flex-shrink-0">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-amber-900">Menunggu Verifikasi</h2>
                        <p class="text-amber-700 text-sm">Pendaftaran Anda sedang ditinjau oleh tim BUMNag</p>
                    </div>
                </div>

                @elseif($umkm->status === 'active')
                <!-- APPROVED -->
                <div class="status-active border-b-2 p-6 flex items-center gap-4">
                    <div class="w-14 h-14 bg-green-500 rounded-2xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-green-900">UMKM Disetujui! 🎉</h2>
                        <p class="text-green-700 text-sm">Selamat! UMKM Anda sudah aktif dan bisa dikelola</p>
                    </div>
                </div>

                @elseif($umkm->status === 'rejected')
                <!-- REJECTED -->
                <div class="status-rejected border-b-2 p-6 flex items-center gap-4">
                    <div class="w-14 h-14 bg-red-500 rounded-2xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-red-900">Pendaftaran Ditolak</h2>
                        <p class="text-red-700 text-sm">Maaf, pendaftaran UMKM Anda tidak dapat disetujui</p>
                    </div>
                </div>
                @endif

                <!-- UMKM Details -->
                <div class="p-6">
                    <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">Detail Pendaftaran</h3>
                    <dl class="space-y-3">
                        <div class="flex justify-between items-start">
                            <dt class="text-sm text-gray-600 font-medium">Nama UMKM</dt>
                            <dd class="text-sm font-semibold text-gray-900 text-right">{{ $umkm->name }}</dd>
                        </div>
                        <div class="flex justify-between items-start">
                            <dt class="text-sm text-gray-600 font-medium">Nagari</dt>
                            <dd class="text-sm text-gray-900 text-right">{{ $umkm->nagari_name }}</dd>
                        </div>
                        @if($umkm->address)
                        <div class="flex justify-between items-start">
                            <dt class="text-sm text-gray-600 font-medium">Alamat</dt>
                            <dd class="text-sm text-gray-900 text-right max-w-xs">{{ $umkm->address }}</dd>
                        </div>
                        @endif
                        <div class="flex justify-between items-start">
                            <dt class="text-sm text-gray-600 font-medium">Tanggal Daftar</dt>
                            <dd class="text-sm text-gray-900">{{ $umkm->created_at->format('d F Y, H:i') }} WIB</dd>
                        </div>
                        <div class="flex justify-between items-start">
                            <dt class="text-sm text-gray-600 font-medium">Status</dt>
                            <dd>
                                @if($umkm->status === 'pending')
                                    <span class="inline-flex items-center gap-1 px-3 py-1 bg-amber-100 text-amber-700 text-xs font-semibold rounded-full">
                                        <span class="w-1.5 h-1.5 bg-amber-500 rounded-full animate-pulse"></span>
                                        Menunggu Verifikasi
                                    </span>
                                @elseif($umkm->status === 'active')
                                    <span class="inline-flex items-center gap-1 px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">
                                        <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>
                                        Disetujui & Aktif
                                    </span>
                                @elseif($umkm->status === 'rejected')
                                    <span class="inline-flex items-center gap-1 px-3 py-1 bg-red-100 text-red-700 text-xs font-semibold rounded-full">
                                        <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span>
                                        Ditolak
                                    </span>
                                @endif
                            </dd>
                        </div>
                    </dl>

                    {{-- Alasan Penolakan --}}
                    @if($umkm->status === 'rejected' && $umkm->rejection_reason)
                        <div class="mt-5 p-4 bg-red-50 border border-red-200 rounded-xl">
                            <h4 class="text-sm font-semibold text-red-800 mb-1">Alasan Penolakan:</h4>
                            <p class="text-sm text-red-700">{{ $umkm->rejection_reason }}</p>
                        </div>
                    @endif

                    {{-- Actions --}}
                    @if($umkm->status === 'active')
                        <div class="mt-6 pt-6 border-t border-gray-100 flex flex-col sm:flex-row gap-3">
                            <a href="{{ route('admin.dashboard') }}"
                               class="flex-1 py-3 px-6 bg-primary text-white font-semibold text-sm rounded-xl text-center hover:bg-primary-600 transition-colors shadow-md">
                                Kelola UMKM di Dashboard
                            </a>
                            <a href="{{ route('umkm.show', $umkm->slug) }}"
                               class="flex-1 py-3 px-6 border border-gray-300 text-gray-700 font-medium text-sm rounded-xl text-center hover:bg-gray-50 transition-colors">
                                Lihat Halaman UMKM
                            </a>
                        </div>
                    @elseif($umkm->status === 'pending')
                        <div class="mt-6 pt-5 border-t border-gray-100">
                            <div class="flex items-center gap-2 text-amber-600 text-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Estimasi verifikasi: 1-3 hari kerja. Kami akan menghubungi Anda via email.
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Process Steps -->
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-base font-bold text-gray-900 mb-5">Alur Proses Pendaftaran</h3>
                <div class="space-y-0">
                    @php
                        $steps = [
                            ['label' => 'Pendaftaran Dikirim', 'desc' => 'Formulir berhasil diterima sistem', 'done' => true],
                            ['label' => 'Tinjauan Admin', 'desc' => 'Tim BUMNag sedang memverifikasi data Anda', 'done' => $umkm->status !== 'pending'],
                            ['label' => 'Verifikasi Selesai', 'desc' => $umkm->status === 'rejected' ? 'Pendaftaran tidak disetujui' : 'UMKM Anda resmi terdaftar', 'done' => $umkm->status === 'active'],
                        ];
                    @endphp
                    @foreach($steps as $i => $step)
                        <div class="flex gap-4 {{ !$loop->last ? 'pb-6' : '' }}">
                            <div class="relative flex-shrink-0">
                                <div class="w-9 h-9 rounded-full flex items-center justify-center text-sm font-bold
                                    {{ $step['done'] ? 'bg-green-500 text-white' : ($i === 1 && $umkm->status === 'pending' ? 'bg-amber-400 text-white' : 'bg-gray-200 text-gray-500') }}">
                                    @if($step['done'])
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    @else
                                        {{ $i + 1 }}
                                    @endif
                                </div>
                                @if(!$loop->last)
                                    <div class="absolute left-4 top-9 bottom-0 w-0.5 {{ $step['done'] ? 'bg-green-300' : 'bg-gray-200' }}" style="height: 24px;"></div>
                                @endif
                            </div>
                            <div class="flex-1 pb-1">
                                <p class="text-sm font-semibold text-gray-900">{{ $step['label'] }}</p>
                                <p class="text-xs text-gray-500 mt-0.5">{{ $step['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        @else
            <!-- No UMKM yet -->
            <div class="bg-white rounded-3xl shadow-lg border border-gray-100 p-10 text-center">
                <div class="w-20 h-20 bg-gray-100 rounded-3xl flex items-center justify-center mx-auto mb-5">
                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <h2 class="text-xl font-bold text-gray-900 mb-2">Belum Ada Pendaftaran UMKM</h2>
                <p class="text-gray-500 text-sm mb-7 max-w-sm mx-auto">
                    Anda belum mendaftarkan UMKM. Daftarkan sekarang dan jangkau lebih banyak pelanggan!
                </p>
                <a href="{{ route('merchant.register') }}"
                   class="inline-flex items-center gap-2 px-8 py-3.5 bg-primary text-white font-semibold text-sm rounded-xl hover:bg-primary-600 transition-all shadow-lg hover:shadow-xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Daftarkan UMKM Sekarang
                </a>
            </div>
        @endif

        <!-- Back to Home -->
        <div class="text-center mt-6">
            <a href="{{ route('home') }}" class="text-gray-500 hover:text-gray-700 text-sm transition-colors flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke Beranda
            </a>
        </div>
    </div>
</div>
@endsection
