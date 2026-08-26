@extends('admin.layouts.app')

@section('title', $umkm->name)
@section('header', 'Detail UMKM')

@section('content')
<div class="space-y-6">
    {{-- Header Actions --}}
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.umkms.index') }}" class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-900 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali
        </a>
        <a href="{{ route('admin.umkms.edit', $umkm) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white font-medium text-sm rounded-lg transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
            </svg>
            Edit UMKM
        </a>
    </div>

    {{-- Hero/Banner --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        @if($umkm->banner)
            <img src="{{ Storage::url($umkm->banner) }}" alt="Banner" class="w-full h-48 object-cover">
        @endif
        <div class="p-6">
            <div class="flex items-start gap-4">
                @if($umkm->logo)
                    <img src="{{ Storage::url($umkm->logo) }}" alt="{{ $umkm->name }}" class="w-20 h-20 rounded-xl object-cover border-4 border-white shadow-lg -mt-12">
                @else
                    <div class="w-20 h-20 rounded-xl bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center border-4 border-white shadow-lg {{ $umkm->banner ? '-mt-12' : '' }}">
                        <span class="text-2xl font-bold text-white">{{ strtoupper(substr($umkm->name, 0, 2)) }}</span>
                    </div>
                @endif
                <div class="flex-1 {{ $umkm->banner ? '-mt-4' : '' }}">
                    <div class="flex items-center gap-3 flex-wrap">
                        <h1 class="text-2xl font-bold text-gray-900">{{ $umkm->name }}</h1>
                        @if($umkm->is_active)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Aktif</span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Nonaktif</span>
                        @endif
                    </div>
                    <p class="text-gray-500 text-sm">{{ $umkm->nagari_name }}</p>
                    @if($umkm->tagline)
                        <p class="text-gray-600 italic mt-1 text-sm">"{{ $umkm->tagline }}"</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Main Content --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Manager Info --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-indigo-50 to-purple-50">
                    <h3 class="text-lg font-semibold text-gray-900">Manager UMKM</h3>
                </div>
                <div class="p-6">
                    @if($umkm->manager)
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 rounded-full bg-indigo-500 flex items-center justify-center">
                                <span class="text-white font-bold text-xl">{{ strtoupper(substr($umkm->manager->name, 0, 1)) }}</span>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">{{ $umkm->manager->name }}</p>
                                <p class="text-sm text-gray-500">{{ $umkm->manager->email }}</p>
                                <div class="mt-1 flex gap-1 flex-wrap">
                                    @foreach($umkm->manager->roles as $role)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-indigo-100 text-indigo-800">{{ $role->name }}</span>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="flex items-center gap-3 text-gray-500">
                            <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            <div>
                                <p class="text-sm font-medium text-gray-600">Belum ada manager</p>
                                <a href="{{ route('admin.umkms.edit', $umkm) }}" class="text-xs text-amber-600 hover:text-amber-700">Tetapkan manager →</a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Tentang --}}
            @if($umkm->about)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Tentang UMKM</h3>
                </div>
                <div class="p-6 prose prose-sm max-w-none">
                    {!! $umkm->about !!}
                </div>
            </div>
            @endif

            {{-- Visi Misi --}}
            @if($umkm->vision || $umkm->mission)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Visi & Misi</h3>
                </div>
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                    @if($umkm->vision)
                        <div>
                            <h4 class="font-medium text-gray-700 mb-2">Visi</h4>
                            <div class="prose prose-sm">{!! $umkm->vision !!}</div>
                        </div>
                    @endif
                    @if($umkm->mission)
                        <div>
                            <h4 class="font-medium text-gray-700 mb-2">Misi</h4>
                            <div class="prose prose-sm">{!! $umkm->mission !!}</div>
                        </div>
                    @endif
                </div>
            </div>
            @endif

            {{-- Katalog --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900">Produk Katalog ({{ $umkm->catalogs->count() }})</h3>
                    <a href="{{ route('admin.catalogs.create') }}" class="text-sm text-amber-600 hover:text-amber-700 font-medium">+ Tambah Produk</a>
                </div>
                <div class="p-6">
                    @forelse($umkm->catalogs->take(6) as $catalog)
                        <div class="flex items-center gap-3 py-2 border-b border-gray-100 last:border-0">
                            @if($catalog->featured_image)
                                <img src="{{ Storage::url($catalog->featured_image) }}" alt="{{ $catalog->name }}" class="w-10 h-10 rounded-lg object-cover">
                            @else
                                <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                    </svg>
                                </div>
                            @endif
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">{{ $catalog->name }}</p>
                                <p class="text-xs text-gray-500">{{ $catalog->formatted_price }}</p>
                            </div>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $catalog->is_available ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $catalog->is_available ? 'Tersedia' : 'Tidak Tersedia' }}
                            </span>
                        </div>
                    @empty
                        <p class="text-gray-400 text-sm text-center py-4">Belum ada produk</p>
                    @endforelse
                    @if($umkm->catalogs->count() > 6)
                        <div class="mt-3 text-center">
                            <a href="{{ route('admin.catalogs.index', ['umkm_id' => $umkm->id]) }}" class="text-sm text-amber-600 hover:text-amber-700">
                                Lihat semua {{ $umkm->catalogs->count() }} produk →
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="space-y-6">
            {{-- Kontak --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="font-semibold text-gray-900">Kontak</h3>
                </div>
                <div class="p-6 space-y-3 text-sm">
                    @if($umkm->address)
                        <div class="flex gap-2">
                            <svg class="w-4 h-4 text-gray-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            </svg>
                            <span class="text-gray-600">{{ $umkm->address }}</span>
                        </div>
                    @endif
                    @if($umkm->phone)
                        <div class="flex gap-2">
                            <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                            <span class="text-gray-600">{{ $umkm->phone }}</span>
                        </div>
                    @endif
                    @if($umkm->email)
                        <div class="flex gap-2">
                            <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            <span class="text-gray-600">{{ $umkm->email }}</span>
                        </div>
                    @endif
                    @if($umkm->website)
                        <div class="flex gap-2">
                            <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path>
                            </svg>
                            <a href="{{ $umkm->website }}" target="_blank" class="text-amber-600 hover:text-amber-700 truncate">{{ $umkm->website }}</a>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Legalitas --}}
            @if($umkm->established_date || $umkm->legal_entity_number)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="font-semibold text-gray-900">Legalitas</h3>
                </div>
                <div class="p-6 space-y-2 text-sm">
                    @if($umkm->established_date)
                        <div class="flex justify-between">
                            <span class="text-gray-500">Tanggal Berdiri</span>
                            <span class="font-medium">{{ $umkm->established_date->format('d/m/Y') }}</span>
                        </div>
                    @endif
                    @if($umkm->legal_entity_number)
                        <div class="flex justify-between">
                            <span class="text-gray-500">No. Badan Hukum</span>
                            <span class="font-medium">{{ $umkm->legal_entity_number }}</span>
                        </div>
                    @endif
                    @if($umkm->deed_number)
                        <div class="flex justify-between">
                            <span class="text-gray-500">No. Akta</span>
                            <span class="font-medium">{{ $umkm->deed_number }}</span>
                        </div>
                    @endif
                </div>
            </div>
            @endif

            {{-- Quick Actions --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="font-semibold text-gray-900">Aksi Cepat</h3>
                </div>
                <div class="p-4 space-y-2">
                    <a href="{{ route('umkm.show', $umkm->slug) }}" target="_blank" class="flex items-center gap-2 px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded-lg transition-colors">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                        </svg>
                        Lihat di Website
                    </a>
                    <a href="{{ route('admin.catalogs.index', ['umkm_id' => $umkm->id]) }}" class="flex items-center gap-2 px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded-lg transition-colors">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                        Kelola Katalog
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
