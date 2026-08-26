<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Catalog;
use App\Models\Gallery;
use App\Models\News;
use App\Models\Order;
use App\Models\Promotion;
use App\Models\Report;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();
        $isManager = $user->hasRole('manager') && !$user->hasAnyRole(['super_admin', 'admin', 'content_manager']);

        if ($isManager) {
            $umkm = $user->managedUmkm();
            $umkmId = $umkm?->id;

            $catalogsQuery = Catalog::where('umkm_id', $umkmId);
            $galleriesQuery = Gallery::where('user_id', $user->id);
            $promotionsQuery = Promotion::where('user_id', $user->id);
            
            $ordersQuery = Order::whereHas('items.catalog', function ($q) use ($umkmId) {
                $q->where('umkm_id', $umkmId);
            });

            $stats = [
                'umkm_name'      => $umkm?->name ?? 'UMKM Anda',
                'catalogs'       => $umkmId ? (clone $catalogsQuery)->count() : 0,
                'promotions'     => (clone $promotionsQuery)->count(),
                'galleries'      => (clone $galleriesQuery)->count(),
                'orders'         => $umkmId ? (clone $ordersQuery)->count() : 0,
                'pending_orders' => $umkmId ? (clone $ordersQuery)->where('status', 'pending')->count() : 0,
                'revenue'        => $umkmId ? (clone $ordersQuery)->whereIn('status', ['paid', 'success'])->sum('total_amount') : 0,
            ];

            $recentCatalogs = $umkmId ? (clone $catalogsQuery)->latest()->take(5)->get() : collect();
            $recentOrders = $umkmId ? (clone $ordersQuery)->with('items')->latest()->take(5)->get() : collect();

            return view('admin.dashboard', compact('stats', 'isManager', 'umkm', 'recentCatalogs', 'recentOrders'));
        }

        // Global Admin Dashboard
        $stats = [
            'users'      => User::count(),
            'news'       => News::count(),
            'catalogs'   => Catalog::count(),
            'galleries'  => Gallery::count(),
            'promotions' => Promotion::count(),
            'reports'    => Report::count(),
            'orders'     => Order::count(),
        ];

        $recentNews = News::latest()->take(5)->get();
        $recentReports = Report::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'isManager', 'recentNews', 'recentReports'));
    }
}
