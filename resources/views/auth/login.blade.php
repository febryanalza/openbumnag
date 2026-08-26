@extends('layouts.app')

@section('title', 'Masuk')
@section('description', 'Masuk ke akun Anda untuk mulai berbelanja di marketplace BUMNag Batu Hampar')

@push('styles')
<style>
    .auth-gradient {
        background: linear-gradient(135deg, #BB3E00 0%, #6A2300 50%, #3D5241 100%);
    }
    .auth-card {
        backdrop-filter: blur(20px);
        background: rgba(255, 255, 255, 0.97);
        border: 1px solid rgba(255,255,255,0.3);
    }
    .input-focus:focus {
        box-shadow: 0 0 0 3px rgba(187, 62, 0, 0.15);
        border-color: #BB3E00;
        outline: none;
    }
    .btn-primary {
        background: linear-gradient(135deg, #BB3E00, #A03500);
        transition: all 0.3s ease;
    }
    .btn-primary:hover {
        background: linear-gradient(135deg, #A03500, #852C00);
        transform: translateY(-1px);
        box-shadow: 0 8px 20px rgba(187, 62, 0, 0.35);
    }
    .floating-shape {
        position: absolute;
        border-radius: 50%;
        opacity: 0.08;
        animation: float 6s ease-in-out infinite;
    }
    @keyframes float {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(180deg); }
    }
    .divider-line::before, .divider-line::after {
        content: '';
        flex: 1;
        border-bottom: 1px solid #E5E7EB;
    }
</style>
@endpush

@section('content')
<div class="min-h-screen auth-gradient relative overflow-hidden flex items-center justify-center py-12 px-4">
    <!-- Floating decorative shapes -->
    <div class="floating-shape bg-white w-96 h-96 -top-24 -left-24"></div>
    <div class="floating-shape bg-secondary w-72 h-72 -bottom-16 -right-16" style="animation-delay: 2s;"></div>
    <div class="floating-shape bg-white w-48 h-48 top-1/2 right-1/4" style="animation-delay: 4s;"></div>

    <div class="relative w-full max-w-md z-10">
        <!-- Logo & Branding -->
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-flex flex-col items-center gap-3">
                @if(!empty($globalSettings['site_logo']))
                    <div class="w-16 h-16 rounded-2xl overflow-hidden shadow-2xl border-2 border-white/30">
                        <img src="{{ Storage::url($globalSettings['site_logo']) }}"
                             alt="{{ $globalSettings['site_name'] ?? 'Logo' }}"
                             class="w-full h-full object-contain bg-white">
                    </div>
                @else
                    <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center shadow-2xl">
                        <span class="text-primary font-bold text-2xl">{{ strtoupper(substr($globalSettings['site_name'] ?? 'BN', 0, 2)) }}</span>
                    </div>
                @endif
                <div>
                    <h1 class="text-2xl font-bold text-white">{{ $globalSettings['site_name'] ?? 'BUMNag Batu Hampar' }}</h1>
                    <p class="text-white/70 text-sm">Marketplace UMKM Lokal</p>
                </div>
            </a>
        </div>

        <!-- Card -->
        <div class="auth-card rounded-3xl shadow-2xl p-8">
            <div class="mb-7">
                <h2 class="text-2xl font-bold text-gray-900">Selamat Datang Kembali</h2>
                <p class="text-gray-500 mt-1 text-sm">Masuk untuk melanjutkan belanja</p>
            </div>

            {{-- Alert Messages --}}
            @if(session('success'))
                <div class="mb-5 p-4 bg-green-50 border border-green-200 rounded-xl flex items-start gap-3">
                    <svg class="w-5 h-5 text-green-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    <p class="text-green-700 text-sm">{{ session('success') }}</p>
                </div>
            @endif
            @if(session('error'))
                <div class="mb-5 p-4 bg-red-50 border border-red-200 rounded-xl flex items-start gap-3">
                    <svg class="w-5 h-5 text-red-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    <p class="text-red-700 text-sm">{{ session('error') }}</p>
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}" id="loginForm">
                @csrf

                <!-- Email -->
                <div class="mb-5">
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Alamat Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                            </svg>
                        </div>
                        <input
                            type="email"
                            name="email"
                            id="email"
                            value="{{ old('email') }}"
                            required
                            autocomplete="email"
                            placeholder="nama@email.com"
                            class="input-focus w-full pl-11 pr-4 py-3 border border-gray-300 rounded-xl text-sm transition-all duration-200 {{ $errors->has('email') ? 'border-red-400 bg-red-50' : '' }}"
                        >
                    </div>
                    @error('email')
                        <p class="mt-1.5 text-red-500 text-xs flex items-center gap-1">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-5" x-data="{ showPass: false }">
                    <div class="flex justify-between items-center mb-2">
                        <label for="password" class="block text-sm font-semibold text-gray-700">Password</label>
                    </div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <input
                            :type="showPass ? 'text' : 'password'"
                            name="password"
                            id="password"
                            required
                            autocomplete="current-password"
                            placeholder="••••••••"
                            class="input-focus w-full pl-11 pr-12 py-3 border border-gray-300 rounded-xl text-sm transition-all duration-200 {{ $errors->has('password') ? 'border-red-400 bg-red-50' : '' }}"
                        >
                        <button type="button" @click="showPass = !showPass" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-gray-600 transition-colors">
                            <svg x-show="!showPass" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <svg x-show="showPass" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1.5 text-red-500 text-xs flex items-center gap-1">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Remember me -->
                <div class="flex items-center mb-6">
                    <input type="checkbox" id="remember" name="remember" class="w-4 h-4 text-primary border-gray-300 rounded cursor-pointer">
                    <label for="remember" class="ml-2 text-sm text-gray-600 cursor-pointer">Ingat saya</label>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-primary w-full py-3.5 px-6 rounded-xl text-white font-semibold text-sm shadow-lg">
                    Masuk Sekarang
                </button>
            </form>

            <!-- Divider -->
            <div class="my-6 flex items-center gap-3 divider-line">
                <span class="text-gray-400 text-xs px-3">atau</span>
            </div>

            <!-- Register Link -->
            <div class="text-center">
                <p class="text-sm text-gray-600">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="text-primary font-semibold hover:text-primary-600 transition-colors ml-1">Daftar Gratis</a>
                </p>
            </div>

            <!-- Admin note -->
            <div class="mt-5 pt-5 border-t border-gray-100">
                <p class="text-center text-xs text-gray-400">
                    Pengelola BUMNag?
                    <a href="{{ route('admin.login') }}" class="text-sage-600 hover:text-sage-700 font-medium transition-colors ml-1">Login Admin Panel →</a>
                </p>
            </div>
        </div>

        <!-- Back to home -->
        <div class="text-center mt-6">
            <a href="{{ route('home') }}" class="text-white/70 hover:text-white text-sm transition-colors flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali ke Beranda
            </a>
        </div>
    </div>
</div>
@endsection
