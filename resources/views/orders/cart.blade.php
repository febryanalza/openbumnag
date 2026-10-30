@extends('layouts.app')

@section('title', 'Keranjang Belanja')
@section('description', 'Lihat dan kelola produk-produk di keranjang belanja Anda')

@section('content')
    <!-- Page Header -->
    <section class="relative bg-gradient-to-br from-primary via-sage to-mint overflow-hidden"
        style="padding-top: 10rem; padding-bottom: 10rem;">
        <div class="absolute inset-0 bg-black/10"></div>
        <div class="absolute inset-0"
            style="background-image: url('data:image/svg+xml,%3Csvg width=&quot;60&quot; height=&quot;60&quot; viewBox=&quot;0 0 60 60&quot; xmlns=&quot;http://www.w3.org/2000/svg&quot;%3E%3Cg fill=&quot;none&quot; fill-rule=&quot;evenodd&quot;%3E%3Cg fill=&quot;%23ffffff&quot; fill-opacity=&quot;0.05&quot;%3E%3Cpath d=&quot;M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z&quot;/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');">
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-3xl xs:text-4xl sm:text-5xl text-white/90 lg:text-6xl font-bold mb-3 sm:mb-4">
                    Keranjang Belanja
                </h1>
                <p class="text-base sm:text-lg md:text-xl text-white/90 max-w-2xl mx-auto px-4">
                    Detail produk yang Anda pilih untuk dibeli, serta ringkasan belanja dan opsi checkout.
                </p>
            </div>
        </div>
    </section>



    <!-- Cart Section -->
    <section class="py-8 sm:py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-8">Keranjang Belanja</h1>

            @if (session('success'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg text-green-700 text-sm sm:text-base">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg text-red-700 text-sm sm:text-base">
                    {{ session('error') }}
                </div>
            @endif

            @if (count($cartItems) > 0)
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-8">
                    <!-- Cart Items -->
                    <div class="lg:col-span-2">
                        <div class="bg-white rounded-lg shadow-md overflow-hidden">
                            <div class="overflow-x-auto">
                                <table class="w-full">
                                    <thead class="bg-gray-50 border-b">
                                        <tr>
                                            <th
                                                class="px-4 sm:px-6 py-3 text-left text-xs sm:text-sm font-semibold text-gray-700">
                                                Produk</th>
                                            <th
                                                class="px-4 sm:px-6 py-3 text-center text-xs sm:text-sm font-semibold text-gray-700">
                                                Harga</th>
                                            <th
                                                class="px-4 sm:px-6 py-3 text-center text-xs sm:text-sm font-semibold text-gray-700">
                                                Qty</th>
                                            <th
                                                class="px-4 sm:px-6 py-3 text-right text-xs sm:text-sm font-semibold text-gray-700">
                                                Subtotal</th>
                                            <th
                                                class="px-4 sm:px-6 py-3 text-center text-xs sm:text-sm font-semibold text-gray-700">
                                                Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y">
                                        @foreach ($cartItems as $cartKey => $item)
                                            <tr class="hover:bg-gray-50">
                                                <td class="px-4 sm:px-6 py-4">
                                                    <div class="flex gap-3">
                                                        @if ($item['featured_image'])
                                                            <img src="{{ Storage::url($item['featured_image']) }}"
                                                                alt="{{ $item['product_name'] }}"
                                                                class="w-16 h-16 object-cover rounded">
                                                        @else
                                                            <div
                                                                class="w-16 h-16 bg-gray-100 rounded flex items-center justify-center">
                                                                <svg class="w-8 h-8 text-gray-300" fill="none"
                                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        stroke-width="2"
                                                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                                                    </path>
                                                                </svg>
                                                            </div>
                                                        @endif
                                                        <div>
                                                            <p class="font-semibold text-gray-900 text-sm sm:text-base">
                                                                {{ $item['product_name'] }}</p>
                                                            <p class="text-xs sm:text-sm text-gray-500">
                                                                {{ $item['unit'] ?? 'Unit' }}</p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="px-4 sm:px-6 py-4 text-center text-sm sm:text-base">
                                                    Rp {{ number_format($item['product_price'], 0, ',', '.') }}
                                                </td>
                                                <td class="px-4 sm:px-6 py-4">
                                                    <form action="{{ route('orders.update-cart') }}" method="POST"
                                                        class="flex items-center justify-center">
                                                        @csrf
                                                        <input type="hidden" name="cart_key" value="{{ $cartKey }}">
                                                        <div class="flex items-center border border-gray-300 rounded">
                                                            <button type="button"
                                                                onclick="this.parentElement.querySelector('input[name=quantity]').value = Math.max(1, parseInt(this.parentElement.querySelector('input[name=quantity]').value) - 1); this.closest('form').submit();"
                                                                class="px-2 py-1 text-gray-500 hover:bg-gray-100">−</button>
                                                            <input type="number" name="quantity"
                                                                value="{{ $item['quantity'] }}" min="1"
                                                                class="w-12 text-center border-0 text-sm" readonly>
                                                            <button type="button"
                                                                onclick="this.parentElement.querySelector('input[name=quantity]').value = parseInt(this.parentElement.querySelector('input[name=quantity]').value) + 1; this.closest('form').submit();"
                                                                class="px-2 py-1 text-gray-500 hover:bg-gray-100">+</button>
                                                        </div>
                                                    </form>
                                                </td>
                                                <td
                                                    class="px-4 sm:px-6 py-4 text-right font-semibold text-gray-900 text-sm sm:text-base">
                                                    Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                                                </td>
                                                <td class="px-4 sm:px-6 py-4 text-center">
                                                    <form action="{{ route('orders.remove-from-cart', $cartKey) }}"
                                                        method="POST" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="text-red-600 hover:text-red-800 text-sm font-medium"
                                                            onclick="return confirm('Yakin ingin menghapus?')">
                                                            Hapus
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="mt-6 flex gap-3">
                            <a href="{{ route('catalogs.index') }}"
                                class="px-6 py-2.5 bg-gray-200 text-gray-700 font-medium rounded-lg hover:bg-gray-300 transition-colors">
                                ← Lanjut Belanja
                            </a>
                        </div>
                    </div>

                    <!-- Summary -->
                    <div class="lg:col-span-1">
                        <div class="bg-white rounded-lg shadow-md p-6 sticky top-24">
                            <h3 class="text-lg font-bold text-gray-900 mb-4">Ringkasan Belanja</h3>

                            <div class="space-y-3 mb-6 pb-6 border-b border-gray-200">
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Subtotal</span>
                                    <span class="font-semibold text-gray-900">Rp
                                        {{ number_format($total, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Pajak (10%)</span>
                                    <span class="font-semibold text-gray-900">Rp
                                        {{ number_format($total * 0.1, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Ongkir</span>
                                    <span class="font-semibold text-gray-900">Rp 25.000</span>
                                </div>
                            </div>

                            <div class="flex justify-between mb-6">
                                <span class="text-base font-bold text-gray-900">Total</span>
                                <span class="text-2xl font-bold text-primary">
                                    Rp {{ number_format($total + $total * 0.1 + 25000, 0, ',', '.') }}
                                </span>
                            </div>

                            @auth
                                <a href="{{ route('orders.checkout') }}"
                                    class="w-full block text-center px-6 py-3 bg-primary text-white font-bold rounded-lg hover:bg-primary-600 transition-colors touch-target">
                                    Lanjut ke Checkout →
                                </a>
                            @else
                                {{-- Guest: show login prompt --}}
                                <div class="mb-3 p-3 bg-amber-50 border border-amber-200 rounded-lg text-center">
                                    <p class="text-xs text-amber-800 font-medium mb-1">⚠️ Anda belum masuk</p>
                                    <p class="text-xs text-amber-700">Login diperlukan untuk melanjutkan checkout</p>
                                </div>
                                <a href="{{ route('login') }}?redirect={{ urlencode(route('orders.checkout')) }}"
                                    class="w-full block text-center px-6 py-3 bg-primary text-white font-bold rounded-lg hover:bg-primary-600 transition-colors touch-target">
                                    Masuk untuk Checkout →
                                </a>
                                <a href="{{ route('register') }}"
                                    class="w-full block text-center mt-2 px-6 py-2.5 border border-gray-300 text-gray-600 font-medium text-sm rounded-lg hover:bg-gray-50 transition-colors">
                                    Belum punya akun? Daftar gratis
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            @else
                <!-- Empty State -->
                <div class="text-center py-16">
                    <svg class="w-24 h-24 text-gray-300 mx-auto mb-6" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                    <h3 class="text-2xl font-bold text-gray-700 mb-2">Keranjang Kosong</h3>
                    <p class="text-gray-500 mb-8">Belum ada produk di keranjang Anda</p>
                    <a href="{{ route('catalogs.index') }}"
                        class="inline-block px-8 py-3 bg-primary text-white font-semibold rounded-lg hover:bg-primary-600 transition-colors">
                        Mulai Belanja
                    </a>
                </div>
            @endif
        </div>
    </section>
@endsection
