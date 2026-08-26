@extends('layouts.app')

@section('title', 'Daftarkan UMKM Anda')
@section('description', 'Daftarkan UMKM Anda di marketplace BUMNag Batu Hampar dan jangkau lebih banyak pelanggan')

@push('styles')
<style>
    .hero-gradient { background: linear-gradient(135deg, #BB3E00 0%, #8B2E00 100%); }
    .step-active { background: #BB3E00; color: white; }
    .step-done { background: #22C55E; color: white; }
    .step-todo { background: #E5E7EB; color: #9CA3AF; }
    .input-focus:focus { box-shadow: 0 0 0 3px rgba(187,62,0,0.15); border-color: #BB3E00; outline: none; }
    .btn-primary { background: linear-gradient(135deg, #BB3E00, #A03500); transition: all 0.3s ease; }
    .btn-primary:hover { background: linear-gradient(135deg, #A03500, #852C00); transform: translateY(-1px); box-shadow: 0 8px 20px rgba(187,62,0,0.3); }
    .benefit-card { transition: transform 0.2s ease, box-shadow 0.2s ease; }
    .benefit-card:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(0,0,0,0.08); }
</style>
@endpush

@section('content')
<!-- Hero Section -->
<section class="hero-gradient pt-24 pb-12 px-4">
    <div class="max-w-4xl mx-auto text-center">
        <div class="inline-flex items-center gap-2 bg-white/20 text-white text-sm font-medium px-4 py-2 rounded-full mb-4 backdrop-blur-sm">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
            Program UMKM Digital BUMNag
        </div>
        <h1 class="text-3xl md:text-4xl font-bold text-white mb-4">Daftarkan UMKM Anda</h1>
        <p class="text-white/80 text-lg max-w-2xl mx-auto">
            Bergabunglah dengan ekosistem digital BUMNag dan jangkau ribuan pelanggan baru. Proses pendaftaran mudah dan gratis!
        </p>
    </div>
</section>

<!-- Benefits -->
<section class="py-10 bg-gray-50">
    <div class="max-w-5xl mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="benefit-card bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-start gap-4">
                <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 mb-1">Jangkauan Lebih Luas</h3>
                    <p class="text-sm text-gray-600">Produk Anda bisa ditemukan oleh ribuan pengguna dari berbagai daerah</p>
                </div>
            </div>
            <div class="benefit-card bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-start gap-4">
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 mb-1">Terverifikasi Resmi</h3>
                    <p class="text-sm text-gray-600">UMKM Anda akan diverifikasi oleh pengelola BUMNag dan mendapat badge resmi</p>
                </div>
            </div>
            <div class="benefit-card bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-start gap-4">
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 mb-1">100% Gratis</h3>
                    <p class="text-sm text-gray-600">Tidak ada biaya pendaftaran. Fokus kembangkan usaha Anda bersama kami</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Registration Form -->
<section class="py-12 px-4">
    <div class="max-w-3xl mx-auto">
        {{-- Alert Messages --}}
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-2xl flex items-start gap-3">
                <svg class="w-5 h-5 text-green-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                <p class="text-green-700 text-sm">{{ session('success') }}</p>
            </div>
        @endif
        @if(session('error'))
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-2xl flex items-start gap-3">
                <svg class="w-5 h-5 text-red-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                <p class="text-red-700 text-sm">{{ session('error') }}</p>
            </div>
        @endif

        <div class="bg-white rounded-3xl shadow-lg border border-gray-100 overflow-hidden">
            <!-- Form Header -->
            <div class="bg-gradient-to-r from-primary to-primary-700 p-6">
                <h2 class="text-xl font-bold text-white">Formulir Pendaftaran UMKM</h2>
                <p class="text-white/80 text-sm mt-1">Isi data UMKM Anda dengan lengkap dan benar</p>
            </div>

            <form method="POST" action="{{ route('merchant.store') }}" class="p-6 md:p-8 space-y-8">
                @csrf

                <!-- Section: Identitas UMKM -->
                <div>
                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-8 h-8 bg-primary text-white rounded-lg flex items-center justify-center text-sm font-bold">1</div>
                        <h3 class="text-lg font-bold text-gray-900">Identitas UMKM</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <!-- Nama UMKM -->
                        <div class="md:col-span-2">
                            <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                                Nama UMKM <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                placeholder="Contoh: Warung Makan Pak Budi"
                                class="input-focus w-full px-4 py-3 border border-gray-300 rounded-xl text-sm transition-all {{ $errors->has('name') ? 'border-red-400 bg-red-50' : '' }}">
                            @error('name')<p class="mt-1 text-red-500 text-xs">{{ $message }}</p>@enderror
                        </div>

                        <!-- Nama Nagari -->
                        <div>
                            <label for="nagari_name" class="block text-sm font-semibold text-gray-700 mb-2">
                                Nama Nagari / Desa <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="nagari_name" id="nagari_name" value="{{ old('nagari_name') }}" required
                                placeholder="Contoh: Nagari Batu Hampar"
                                class="input-focus w-full px-4 py-3 border border-gray-300 rounded-xl text-sm transition-all {{ $errors->has('nagari_name') ? 'border-red-400 bg-red-50' : '' }}">
                            @error('nagari_name')<p class="mt-1 text-red-500 text-xs">{{ $message }}</p>@enderror
                        </div>

                        <!-- Tagline -->
                        <div>
                            <label for="tagline" class="block text-sm font-semibold text-gray-700 mb-2">
                                Tagline <span class="text-gray-400 font-normal text-xs">(opsional)</span>
                            </label>
                            <input type="text" name="tagline" id="tagline" value="{{ old('tagline') }}" maxlength="100"
                                placeholder="Slogan singkat UMKM Anda"
                                class="input-focus w-full px-4 py-3 border border-gray-300 rounded-xl text-sm transition-all">
                        </div>

                        <!-- Deskripsi -->
                        <div class="md:col-span-2">
                            <label for="about" class="block text-sm font-semibold text-gray-700 mb-2">
                                Deskripsi UMKM <span class="text-gray-400 font-normal text-xs">(opsional)</span>
                            </label>
                            <textarea name="about" id="about" rows="4" maxlength="3000"
                                placeholder="Ceritakan tentang UMKM Anda, produk yang dijual, keunggulan, dll."
                                class="input-focus w-full px-4 py-3 border border-gray-300 rounded-xl text-sm transition-all resize-none">{{ old('about') }}</textarea>
                        </div>
                    </div>
                </div>

                <hr class="border-gray-100">

                <!-- Section: Kontak -->
                <div>
                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-8 h-8 bg-primary text-white rounded-lg flex items-center justify-center text-sm font-bold">2</div>
                        <h3 class="text-lg font-bold text-gray-900">Informasi Kontak</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <!-- Alamat -->
                        <div class="md:col-span-2">
                            <label for="address" class="block text-sm font-semibold text-gray-700 mb-2">Alamat</label>
                            <textarea name="address" id="address" rows="2"
                                placeholder="Alamat lengkap lokasi UMKM"
                                class="input-focus w-full px-4 py-3 border border-gray-300 rounded-xl text-sm transition-all resize-none">{{ old('address') }}</textarea>
                        </div>

                        <!-- Telepon -->
                        <div>
                            <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">Nomor Telepon</label>
                            <input type="tel" name="phone" id="phone" value="{{ old('phone') }}"
                                placeholder="08xxxxxxxxxx"
                                class="input-focus w-full px-4 py-3 border border-gray-300 rounded-xl text-sm transition-all">
                        </div>

                        <!-- Email Usaha -->
                        <div>
                            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email Usaha</label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}"
                                placeholder="email@umkm.com"
                                class="input-focus w-full px-4 py-3 border border-gray-300 rounded-xl text-sm transition-all {{ $errors->has('email') ? 'border-red-400 bg-red-50' : '' }}">
                            @error('email')<p class="mt-1 text-red-500 text-xs">{{ $message }}</p>@enderror
                        </div>

                        <!-- WhatsApp -->
                        <div>
                            <label for="whatsapp" class="block text-sm font-semibold text-gray-700 mb-2">
                                WhatsApp
                                <span class="text-gray-400 font-normal text-xs ml-1">format: 628xxxxxxxxxx</span>
                            </label>
                            <input type="tel" name="whatsapp" id="whatsapp" value="{{ old('whatsapp') }}"
                                placeholder="628xxxxxxxxxx"
                                class="input-focus w-full px-4 py-3 border border-gray-300 rounded-xl text-sm transition-all">
                        </div>

                        <!-- Instagram -->
                        <div>
                            <label for="instagram" class="block text-sm font-semibold text-gray-700 mb-2">Instagram</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400 text-sm">@</span>
                                <input type="text" name="instagram" id="instagram" value="{{ old('instagram') }}"
                                    placeholder="username"
                                    class="input-focus w-full pl-8 pr-4 py-3 border border-gray-300 rounded-xl text-sm transition-all">
                            </div>
                        </div>

                        <!-- Facebook -->
                        <div>
                            <label for="facebook" class="block text-sm font-semibold text-gray-700 mb-2">Facebook</label>
                            <input type="text" name="facebook" id="facebook" value="{{ old('facebook') }}"
                                placeholder="Link atau nama halaman Facebook"
                                class="input-focus w-full px-4 py-3 border border-gray-300 rounded-xl text-sm transition-all">
                        </div>
                    </div>
                </div>

                <!-- Info pendaftaran -->
                <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-amber-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        <div>
                            <h4 class="text-sm font-semibold text-amber-800">Informasi Penting</h4>
                            <ul class="text-xs text-amber-700 mt-1 space-y-1 list-disc list-inside">
                                <li>Pendaftaran Anda akan ditinjau oleh tim BUMNag dalam <strong>1-3 hari kerja</strong></li>
                                <li>Setelah disetujui, Anda akan mendapat akses sebagai <strong>Manager UMKM</strong></li>
                                <li>Anda bisa mengelola produk, galeri, dan melihat pesanan UMKM Anda</li>
                                <li>Pastikan data yang Anda masukkan benar dan dapat diverifikasi</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Submit -->
                <div class="flex flex-col sm:flex-row gap-3 pt-2">
                    <button type="submit" class="btn-primary flex-1 py-4 px-8 rounded-xl text-white font-semibold text-sm shadow-lg flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Kirim Pendaftaran
                    </button>
                    <a href="{{ route('home') }}" class="py-4 px-6 rounded-xl border border-gray-300 text-gray-600 font-medium text-sm text-center hover:bg-gray-50 transition-colors">
                        Batalkan
                    </a>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
