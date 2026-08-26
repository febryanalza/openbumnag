@extends('layouts.app')

@section('title', 'Daftar Akun')
@section('description', 'Buat akun baru untuk mulai berbelanja produk UMKM lokal di BUMNag Batu Hampar')

@push('styles')
<style>
    .auth-gradient {
        background: linear-gradient(135deg, #3D5241 0%, #657C6A 40%, #BB3E00 100%);
    }
    .auth-card {
        backdrop-filter: blur(20px);
        background: rgba(255, 255, 255, 0.97);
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
        animation: float 7s ease-in-out infinite;
    }
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-25px); }
    }
    .password-strength-bar {
        transition: width 0.4s ease, background-color 0.4s ease;
    }
</style>
@endpush

@section('content')
<div class="min-h-screen auth-gradient relative overflow-hidden flex items-center justify-center py-12 px-4">
    <!-- Floating shapes -->
    <div class="floating-shape bg-white w-80 h-80 -top-20 -right-20"></div>
    <div class="floating-shape bg-secondary w-64 h-64 -bottom-12 -left-12" style="animation-delay:3s;"></div>
    <div class="floating-shape bg-white w-40 h-40 top-1/3 left-1/4" style="animation-delay:1.5s;"></div>

    <div class="relative w-full max-w-md z-10">
        <!-- Logo -->
        <div class="text-center mb-7">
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
                    <p class="text-white/70 text-sm">Bergabung dengan komunitas kami</p>
                </div>
            </a>
        </div>

        <!-- Card -->
        <div class="auth-card rounded-3xl shadow-2xl p-8">
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-900">Buat Akun Baru</h2>
                <p class="text-gray-500 mt-1 text-sm">Gratis dan mudah, hanya butuh beberapa menit</p>
            </div>

            {{-- Alert Messages --}}
            @if(session('error'))
                <div class="mb-5 p-4 bg-red-50 border border-red-200 rounded-xl flex items-start gap-3">
                    <svg class="w-5 h-5 text-red-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    <p class="text-red-700 text-sm">{{ session('error') }}</p>
                </div>
            @endif

            <form method="POST" action="{{ route('register.post') }}" id="registerForm" x-data="registerForm()">
                @csrf

                <!-- Nama Lengkap -->
                <div class="mb-4">
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required autocomplete="name"
                            placeholder="Nama lengkap Anda"
                            class="input-focus w-full pl-11 pr-4 py-3 border border-gray-300 rounded-xl text-sm transition-all duration-200 {{ $errors->has('name') ? 'border-red-400 bg-red-50' : '' }}">
                    </div>
                    @error('name')<p class="mt-1.5 text-red-500 text-xs">{{ $message }}</p>@enderror
                </div>

                <!-- Email -->
                <div class="mb-4">
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Alamat Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                            </svg>
                        </div>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required autocomplete="email"
                            placeholder="nama@email.com"
                            class="input-focus w-full pl-11 pr-4 py-3 border border-gray-300 rounded-xl text-sm transition-all duration-200 {{ $errors->has('email') ? 'border-red-400 bg-red-50' : '' }}">
                    </div>
                    @error('email')<p class="mt-1.5 text-red-500 text-xs">{{ $message }}</p>@enderror
                </div>

                <!-- No. HP (opsional) -->
                <div class="mb-4">
                    <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">
                        Nomor HP <span class="text-gray-400 font-normal">(opsional)</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </div>
                        <input type="tel" name="phone" id="phone" value="{{ old('phone') }}"
                            placeholder="08xxxxxxxxxx"
                            class="input-focus w-full pl-11 pr-4 py-3 border border-gray-300 rounded-xl text-sm transition-all duration-200">
                    </div>
                </div>

                <!-- Password -->
                <div class="mb-4" x-data="{ showPass: false }">
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <input :type="showPass ? 'text' : 'password'" name="password" id="password" required
                            placeholder="Minimal 8 karakter"
                            @input="checkStrength($event.target.value)"
                            class="input-focus w-full pl-11 pr-12 py-3 border border-gray-300 rounded-xl text-sm transition-all duration-200 {{ $errors->has('password') ? 'border-red-400 bg-red-50' : '' }}">
                        <button type="button" @click="showPass = !showPass" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-gray-600 transition-colors">
                            <svg x-show="!showPass" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <svg x-show="showPass" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                        </button>
                    </div>
                    <!-- Password strength indicator -->
                    <div class="mt-2">
                        <div class="h-1.5 bg-gray-200 rounded-full overflow-hidden">
                            <div class="h-full password-strength-bar rounded-full" :style="`width: ${strength}%; background-color: ${strengthColor}`"></div>
                        </div>
                        <p class="text-xs mt-1 transition-colors" :style="`color: ${strengthColor}`" x-text="strengthLabel"></p>
                    </div>
                    @error('password')<p class="mt-1 text-red-500 text-xs">{{ $message }}</p>@enderror
                </div>

                <!-- Confirm Password -->
                <div class="mb-6" x-data="{ showConfirm: false }">
                    <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">Konfirmasi Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <input :type="showConfirm ? 'text' : 'password'" name="password_confirmation" id="password_confirmation" required
                            placeholder="Ulangi password"
                            class="input-focus w-full pl-11 pr-12 py-3 border border-gray-300 rounded-xl text-sm transition-all duration-200">
                        <button type="button" @click="showConfirm = !showConfirm" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-gray-600 transition-colors">
                            <svg x-show="!showConfirm" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <svg x-show="showConfirm" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                        </button>
                    </div>
                </div>

                <!-- Submit -->
                <button type="submit" class="btn-primary w-full py-3.5 px-6 rounded-xl text-white font-semibold text-sm shadow-lg">
                    Buat Akun Sekarang
                </button>

                <!-- Terms -->
                <p class="text-center text-xs text-gray-400 mt-4">
                    Dengan mendaftar, Anda menyetujui syarat dan ketentuan penggunaan platform ini.
                </p>
            </form>

            <!-- Login Link -->
            <div class="mt-5 pt-5 border-t border-gray-100 text-center">
                <p class="text-sm text-gray-600">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="text-primary font-semibold hover:text-primary-600 transition-colors ml-1">Masuk di sini</a>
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

@push('scripts')
<script>
function registerForm() {
    return {
        strength: 0,
        strengthLabel: '',
        strengthColor: '#9CA3AF',
        checkStrength(password) {
            let score = 0;
            if (password.length >= 8) score++;
            if (password.length >= 12) score++;
            if (/[A-Z]/.test(password)) score++;
            if (/[0-9]/.test(password)) score++;
            if (/[^A-Za-z0-9]/.test(password)) score++;

            const levels = [
                { label: '', color: '#9CA3AF', width: 0 },
                { label: 'Sangat lemah', color: '#EF4444', width: 20 },
                { label: 'Lemah', color: '#F97316', width: 40 },
                { label: 'Sedang', color: '#EAB308', width: 60 },
                { label: 'Kuat', color: '#22C55E', width: 80 },
                { label: 'Sangat kuat', color: '#16A34A', width: 100 },
            ];

            const level = levels[score] || levels[0];
            this.strength = level.width;
            this.strengthLabel = level.label;
            this.strengthColor = level.color;
        }
    }
}
</script>
@endpush
