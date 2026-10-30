@extends('admin.layouts.app')

@section('title', 'Manajemen Pesanan')
@section('header', 'Pesanan')

@section('content')
{{-- Statistics Cards --}}
<div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
    <div class="bg-white rounded-xl shadow p-4 border-l-4 border-blue-500">
        <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Total Pesanan</p>
        <p class="text-2xl font-bold text-gray-800 mt-1">{{ number_format($stats['total']) }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-4 border-l-4 border-yellow-500">
        <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Menunggu</p>
        <p class="text-2xl font-bold text-yellow-600 mt-1">{{ number_format($stats['pending']) }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-4 border-l-4 border-green-500">
        <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Berhasil</p>
        <p class="text-2xl font-bold text-green-600 mt-1">{{ number_format($stats['success']) }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-4 border-l-4 border-red-500">
        <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Gagal/Batal</p>
        <p class="text-2xl font-bold text-red-600 mt-1">{{ number_format($stats['failed']) }}</p>
    </div>
    <div class="col-span-2 lg:col-span-1 bg-white rounded-xl shadow p-4 border-l-4 border-primary">
        <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Total Pendapatan</p>
        <p class="text-xl font-bold text-primary mt-1">Rp {{ number_format($stats['revenue'], 0, ',', '.') }}</p>
    </div>
</div>

{{-- Filter & Search --}}
<div class="bg-white rounded-xl shadow mb-6 p-4">
    <form method="GET" action="{{ route('admin.orders.index') }}" class="flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-48">
            <label class="block text-xs font-medium text-gray-700 mb-1">Cari</label>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="No. Pesanan / Nama / Email"
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary focus:border-primary">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-700 mb-1">Status</label>
            <select name="status" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary focus:border-primary">
                <option value="">Semua Status</option>
                @foreach(['pending' => 'Menunggu', 'paid' => 'Dibayar', 'success' => 'Berhasil', 'failed' => 'Gagal', 'cancelled' => 'Dibatalkan', 'refunded' => 'Dikembalikan'] as $val => $label)
                <option value="{{ $val }}" {{ request('status') === $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-700 mb-1">Metode</label>
            <select name="payment_method" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary focus:border-primary">
                <option value="">Semua Metode</option>
                <option value="cod" {{ request('payment_method') === 'cod' ? 'selected' : '' }}>COD (Bayar di Tempat)</option>
                <option value="midtrans" {{ request('payment_method') === 'midtrans' ? 'selected' : '' }}>Midtrans (Online)</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-700 mb-1">Dari Tanggal</label>
            <input type="date" name="date_from" value="{{ request('date_from') }}"
                   class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary focus:border-primary">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-700 mb-1">Sampai Tanggal</label>
            <input type="date" name="date_to" value="{{ request('date_to') }}"
                   class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary focus:border-primary">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="px-4 py-2 bg-primary text-white text-sm font-semibold rounded-lg hover:bg-primary-600 transition-colors">
                Filter
            </button>
            @if(request()->hasAny(['search', 'status', 'payment_method', 'date_from', 'date_to']))
            <a href="{{ route('admin.orders.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-300 transition-colors">
                Reset
            </a>
            @endif
        </div>
        @can('order.export')
        <a href="{{ route('admin.orders.export', request()->query()) }}"
           title="Export data pesanan sesuai filter yang aktif"
           class="px-4 py-2 bg-green-600 text-white text-sm font-semibold rounded-lg hover:bg-green-700 transition-colors flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
            </svg>
            Export CSV
            @if(request()->hasAny(['search', 'status', 'payment_method', 'date_from', 'date_to']))
            <span class="ml-1 bg-green-400 text-green-900 text-xs font-bold px-1.5 py-0.5 rounded-full">Filter</span>
            @endif
        </a>
        @endcan
    </form>

    {{-- Indikator Filter Aktif --}}
    @if(request()->hasAny(['search', 'status', 'payment_method', 'date_from', 'date_to']))
    <div class="mt-3 flex flex-wrap items-center gap-2 text-xs">
        <span class="text-gray-500 font-medium">Filter aktif:</span>
        @if(request('search'))
        <span class="inline-flex items-center gap-1 bg-blue-50 text-blue-700 border border-blue-200 px-2 py-1 rounded-full">
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"></path></svg>
            Cari: <strong>{{ request('search') }}</strong>
        </span>
        @endif
        @if(request('status'))
        @php $statusLabelsFilter = ['pending'=>'Menunggu','paid'=>'Dibayar','success'=>'Berhasil','failed'=>'Gagal','cancelled'=>'Dibatalkan','refunded'=>'Dikembalikan']; @endphp
        <span class="inline-flex items-center gap-1 bg-purple-50 text-purple-700 border border-purple-200 px-2 py-1 rounded-full">
            Status: <strong>{{ $statusLabelsFilter[request('status')] ?? request('status') }}</strong>
        </span>
        @endif
        @if(request('payment_method'))
        <span class="inline-flex items-center gap-1 bg-amber-50 text-amber-700 border border-amber-200 px-2 py-1 rounded-full">
            Metode: <strong>{{ request('payment_method') === 'cod' ? 'COD (Bayar di Tempat)' : strtoupper(request('payment_method')) }}</strong>
        </span>
        @endif
        @if(request('date_from'))
        <span class="inline-flex items-center gap-1 bg-orange-50 text-orange-700 border border-orange-200 px-2 py-1 rounded-full">
            Dari: <strong>{{ \Carbon\Carbon::parse(request('date_from'))->format('d M Y') }}</strong>
        </span>
        @endif
        @if(request('date_to'))
        <span class="inline-flex items-center gap-1 bg-orange-50 text-orange-700 border border-orange-200 px-2 py-1 rounded-full">
            Sampai: <strong>{{ \Carbon\Carbon::parse(request('date_to'))->format('d M Y') }}</strong>
        </span>
        @endif
        <span class="text-gray-400">— Export CSV akan mengikuti filter ini</span>
    </div>
    @endif
</div>

{{-- Orders Table --}}
<div class="bg-white rounded-xl shadow overflow-hidden">
    @if($orders->count() > 0)
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">No. Pesanan</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Pelanggan</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Item</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">Total</th>
                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tanggal</th>
                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($orders as $order)
                @php
                    $statusColors = [
                        'pending'   => 'bg-yellow-100 text-yellow-800',
                        'paid'      => 'bg-green-100 text-green-800',
                        'success'   => 'bg-green-100 text-green-800',
                        'failed'    => 'bg-red-100 text-red-800',
                        'cancelled' => 'bg-gray-100 text-gray-600',
                        'refunded'  => 'bg-blue-100 text-blue-800',
                    ];
                    $statusLabels = [
                        'pending'   => 'Menunggu',
                        'paid'      => 'Dibayar',
                        'success'   => 'Berhasil',
                        'failed'    => 'Gagal',
                        'cancelled' => 'Dibatalkan',
                        'refunded'  => 'Dikembalikan',
                    ];
                @endphp
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-4 py-3">
                        <span class="font-mono text-xs font-semibold text-gray-700">{{ $order->order_number }}</span>
                    </td>
                    <td class="px-4 py-3">
                        <p class="font-semibold text-gray-900">{{ $order->customer_name }}</p>
                        <p class="text-xs text-gray-500">{{ $order->customer_email }}</p>
                    </td>
                    <td class="px-4 py-3">
                        <span class="text-gray-700">{{ $order->items->count() }} produk</span>
                    </td>
                    <td class="px-4 py-3 text-right">
                        <span class="font-bold text-primary">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <span class="inline-block px-2 py-1 text-xs font-semibold rounded-full {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-600' }}">
                            {{ $statusLabels[$order->status] ?? $order->status }}
                        </span>
                        <div class="mt-1">
                            @if($order->isCod())
                            <span class="inline-block px-2 py-0.5 text-[10px] font-bold rounded-md bg-amber-100 text-amber-800">
                                💵 COD
                            </span>
                            @else
                            <span class="inline-block px-2 py-0.5 text-[10px] font-bold rounded-md bg-blue-100 text-blue-800">
                                💳 {{ strtoupper($order->payment_method ?? 'Midtrans') }}
                            </span>
                            @endif
                        </div>
                    </td>
                    <td class="px-4 py-3">
                        <span class="text-gray-600 text-xs">{{ $order->created_at->format('d M Y, H:i') }}</span>
                        @if($order->paid_at)
                        <p class="text-xs text-green-600">Dibayar: {{ $order->paid_at->format('d M Y') }}</p>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-center">
                        <a href="{{ route('admin.orders.show', $order) }}"
                           class="inline-flex items-center px-3 py-1.5 bg-primary/10 text-primary text-xs font-semibold rounded-lg hover:bg-primary/20 transition-colors">
                            Detail
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="px-4 py-4 border-t border-gray-200">
        {{ $orders->links() }}
    </div>
    @else
    <div class="py-16 text-center">
        <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
        </svg>
        <p class="text-gray-500 font-medium">Belum ada pesanan</p>
        @if(request()->hasAny(['search', 'status', 'date_from', 'date_to']))
        <a href="{{ route('admin.orders.index') }}" class="mt-2 inline-block text-primary hover:underline text-sm">Reset filter</a>
        @endif
    </div>
    @endif
</div>
@endsection
