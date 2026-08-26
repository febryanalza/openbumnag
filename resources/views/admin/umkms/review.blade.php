@extends('admin.layouts.app')

@section('title', 'Tinjau Pendaftaran UMKM')
@section('header', 'Tinjau Pendaftaran UMKM')

@section('content')
<div class="space-y-6" x-data="{ rejectOpen: false }">

    {{-- Back --}}
    <a href="{{ route('admin.umkms.pending') }}" class="inline-flex items-center gap-2 text-sm text-gray-600 hover:text-gray-900 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Kembali ke Daftar Verifikasi
    </a>

    {{-- Status Badge --}}
    <div class="flex items-center gap-3">
        <span class="inline-flex items-center gap-2 px-4 py-2 bg-amber-100 text-amber-800 text-sm font-semibold rounded-full border border-amber-300">
            <span class="w-2 h-2 bg-amber-500 rounded-full animate-pulse"></span>
            Menunggu Verifikasi Admin
        </span>
        <span class="text-sm text-gray-500">Didaftarkan {{ $umkm->created_at->diffForHumans() }} — {{ $umkm->created_at->format('d F Y, H:i') }} WIB</span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- LEFT: UMKM Details --}}
        <div class="lg:col-span-2 space-y-5">

            {{-- Identitas UMKM --}}
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                    <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        Identitas UMKM
                    </h3>
                </div>
                <div class="p-6">
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-4">
                        <div>
                            <dt class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Nama UMKM</dt>
                            <dd class="text-base font-bold text-gray-900">{{ $umkm->name }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Nagari / Desa</dt>
                            <dd class="text-sm text-gray-900">{{ $umkm->nagari_name }}</dd>
                        </div>
                        @if($umkm->tagline)
                        <div class="sm:col-span-2">
                            <dt class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Tagline</dt>
                            <dd class="text-sm text-gray-700 italic">"{{ $umkm->tagline }}"</dd>
                        </div>
                        @endif
                        @if($umkm->about)
                        <div class="sm:col-span-2">
                            <dt class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Deskripsi UMKM</dt>
                            <dd class="text-sm text-gray-700 leading-relaxed">{{ $umkm->about }}</dd>
                        </div>
                        @endif
                    </dl>
                </div>
            </div>

            {{-- Kontak --}}
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                    <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        Informasi Kontak
                    </h3>
                </div>
                <div class="p-6">
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-4">
                        @if($umkm->address)
                        <div class="sm:col-span-2">
                            <dt class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Alamat</dt>
                            <dd class="text-sm text-gray-700">{{ $umkm->address }}</dd>
                        </div>
                        @endif
                        @if($umkm->phone)
                        <div>
                            <dt class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Telepon</dt>
                            <dd class="text-sm text-gray-900">{{ $umkm->phone }}</dd>
                        </div>
                        @endif
                        @if($umkm->email)
                        <div>
                            <dt class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Email Usaha</dt>
                            <dd class="text-sm text-gray-900">{{ $umkm->email }}</dd>
                        </div>
                        @endif
                        @if($umkm->whatsapp)
                        <div>
                            <dt class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">WhatsApp</dt>
                            <dd class="text-sm text-gray-900">
                                <a href="https://wa.me/{{ $umkm->whatsapp }}" target="_blank" class="text-green-600 hover:underline">{{ $umkm->whatsapp }}</a>
                            </dd>
                        </div>
                        @endif
                        @if($umkm->instagram)
                        <div>
                            <dt class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Instagram</dt>
                            <dd class="text-sm text-gray-900">@{{ $umkm->instagram }}</dd>
                        </div>
                        @endif
                        @if($umkm->facebook)
                        <div>
                            <dt class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Facebook</dt>
                            <dd class="text-sm text-gray-900">{{ $umkm->facebook }}</dd>
                        </div>
                        @endif
                        @if(!$umkm->phone && !$umkm->email && !$umkm->whatsapp)
                        <div class="sm:col-span-2">
                            <p class="text-sm text-gray-400 italic">Tidak ada informasi kontak yang diisi.</p>
                        </div>
                        @endif
                    </dl>
                </div>
            </div>

        </div>

        {{-- RIGHT: Sidebar --}}
        <div class="space-y-5">

            {{-- Pendaftar Info --}}
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100 bg-gray-50">
                    <h3 class="text-sm font-bold text-gray-900">Data Pendaftar</h3>
                </div>
                <div class="p-5">
                    @php $pendaftar = $umkm->submittedBy ?? $umkm->manager; @endphp
                    @if($pendaftar)
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center">
                                <span class="text-primary font-bold text-lg">{{ strtoupper(substr($pendaftar->name, 0, 1)) }}</span>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-gray-900">{{ $pendaftar->name }}</p>
                                <p class="text-xs text-gray-500">{{ $pendaftar->email }}</p>
                            </div>
                        </div>
                        <dl class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <dt class="text-gray-500">Bergabung</dt>
                                <dd class="text-gray-900 font-medium">{{ $pendaftar->created_at->format('d M Y') }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-gray-500">Role saat ini</dt>
                                <dd>
                                    @foreach($pendaftar->roles as $role)
                                        <span class="px-2 py-0.5 bg-blue-100 text-blue-700 text-xs rounded-full">{{ $role->name }}</span>
                                    @endforeach
                                </dd>
                            </div>
                        </dl>
                    @else
                        <p class="text-sm text-gray-400 italic">Data pendaftar tidak ditemukan.</p>
                    @endif
                </div>
            </div>

            {{-- Action Panel --}}
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100 bg-gray-50">
                    <h3 class="text-sm font-bold text-gray-900">Keputusan Verifikasi</h3>
                </div>
                <div class="p-5 space-y-3">
                    {{-- APPROVE --}}
                    <form action="{{ route('admin.umkms.approve', $umkm->id) }}" method="POST"
                          onsubmit="return confirm('Setujui pendaftaran UMKM \'{{ addslashes($umkm->name) }}\'?\n\nUser {{ addslashes($pendaftar->name ?? '') }} akan otomatis mendapat akses Manager UMKM.')">
                        @csrf
                        <button type="submit"
                                class="w-full flex items-center justify-center gap-2 py-3 px-5 bg-green-600 hover:bg-green-700 text-white font-semibold text-sm rounded-xl transition-colors shadow-md hover:shadow-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Setujui & Aktifkan UMKM
                        </button>
                    </form>

                    {{-- REJECT --}}
                    <button @click="rejectOpen = true"
                            class="w-full flex items-center justify-center gap-2 py-3 px-5 bg-red-50 hover:bg-red-100 text-red-700 font-semibold text-sm rounded-xl border border-red-200 hover:border-red-300 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Tolak Pendaftaran
                    </button>
                </div>

                <div class="px-5 pb-4">
                    <p class="text-xs text-gray-400 text-center">
                        Setelah disetujui, user pendaftar akan mendapat notifikasi dan dapat mengakses dashboard manager.
                    </p>
                </div>
            </div>

            {{-- Checklist --}}
            <div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
                <h4 class="text-xs font-bold text-blue-800 uppercase tracking-wider mb-3">Checklist Verifikasi</h4>
                <ul class="space-y-2 text-xs text-blue-700">
                    <li class="flex items-start gap-2">
                        <svg class="w-4 h-4 text-blue-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Nama UMKM sudah benar dan jelas
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="w-4 h-4 text-blue-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Nagari sesuai wilayah BUMNag
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="w-4 h-4 text-blue-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Kontak dapat dihubungi
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="w-4 h-4 text-blue-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Pendaftar adalah pemilik/pengelola sah UMKM
                    </li>
                </ul>
            </div>
        </div>
    </div>

    {{-- Reject Modal --}}
    <div x-show="rejectOpen" x-cloak
         class="fixed inset-0 z-50 bg-black/50 flex items-center justify-center p-4"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md" @click.stop>
            <div class="p-6 border-b border-gray-100">
                <h3 class="text-lg font-bold text-gray-900">Tolak Pendaftaran</h3>
                <p class="text-sm text-gray-500 mt-1">Berikan alasan yang jelas agar pendaftar bisa memperbaikinya.</p>
            </div>
            <form action="{{ route('admin.umkms.reject', $umkm->id) }}" method="POST" class="p-6 space-y-4">
                @csrf
                <div>
                    <label for="rejection_reason" class="block text-sm font-medium text-gray-700 mb-2">
                        Alasan Penolakan <span class="text-red-500">*</span>
                    </label>
                    <textarea name="rejection_reason" id="rejection_reason" rows="5" required
                        placeholder="Jelaskan alasan penolakan secara spesifik agar pendaftar dapat memperbaiki pendaftarannya..."
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-red-300 focus:border-red-400 outline-none resize-none transition-all"></textarea>
                </div>
                <div class="flex gap-3">
                    <button type="submit"
                            class="flex-1 py-2.5 bg-red-600 hover:bg-red-700 text-white font-semibold text-sm rounded-xl transition-colors">
                        Konfirmasi Penolakan
                    </button>
                    <button type="button" @click="rejectOpen = false"
                            class="py-2.5 px-5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium text-sm rounded-xl transition-colors">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
