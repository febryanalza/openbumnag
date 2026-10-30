<?php

namespace App\Services;

use App\Models\Umkm;
use App\Models\Catalog;
use App\Models\Gallery;
use App\Models\News;
use App\Models\Promotion;
use App\Models\Report;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

/**
 * Centralized caching service for frequently accessed data.
 * Helps reduce database queries and improve performance.
 */
class CacheService
{
    /**
     * Cache TTL in seconds (1 hour default)
     */
    public const CACHE_TTL = 3600;
    
    /**
     * Short cache TTL for frequently changing data (5 minutes)
     */
    public const SHORT_CACHE_TTL = 300;

    /**
     * Get all settings at once (cached)
     */
    public static function getAllSettings(): array
    {
        return Cache::remember('all_settings', self::CACHE_TTL, function () {
            $settings = Setting::all();
            $result = [];
            
            foreach ($settings as $setting) {
                $result[$setting->key] = self::castSettingValue($setting->value, $setting->type);
            }
            
            return $result;
        });
    }

    /**
     * Get a specific setting from cache
     */
    public static function getSetting(string $key, mixed $default = null): mixed
    {
        $settings = self::getAllSettings();
        return $settings[$key] ?? $default;
    }

    /**
     * Cast setting value based on type
     */
    protected static function castSettingValue(mixed $value, ?string $type): mixed
    {
        return match ($type) {
            'boolean' => filter_var($value, FILTER_VALIDATE_BOOLEAN),
            'number' => is_numeric($value) ? (float) $value : 0,
            'json' => is_string($value) ? json_decode($value, true) : $value,
            default => $value,
        };
    }

    /**
     * Get all permissions grouped (cached)
     */
    public static function getGroupedPermissions(): \Illuminate\Support\Collection
    {
        return Cache::remember('grouped_permissions', self::CACHE_TTL, function () {
            return Permission::all()->groupBy(function ($permission) {
                $parts = explode('.', $permission->name);
                return $parts[0] ?? 'other';
            });
        });
    }

    /**
     * Get all permissions (cached)
     */
    public static function getAllPermissions(): \Illuminate\Database\Eloquent\Collection
    {
        return Cache::remember('all_permissions', self::CACHE_TTL, function () {
            return Permission::all();
        });
    }

    /**
     * Get all roles with counts (cached)
     */
    public static function getAllRoles(): \Illuminate\Database\Eloquent\Collection
    {
        return Cache::remember('all_roles', self::SHORT_CACHE_TTL, function () {
            return Role::withCount(['permissions', 'users'])->get();
        });
    }

    /**
     * Get permission stats (cached)
     */
    public static function getPermissionStats(): array
    {
        return Cache::remember('permission_stats', self::SHORT_CACHE_TTL, function () {
            return [
                'total' => Permission::count(),
                'groups' => self::getGroupedPermissions()->count(),
                'roles_count' => Role::count(),
            ];
        });
    }

    /**
     * Get homepage data (cached)
     */
    public static function getHomepageData(): array
    {
        return Cache::remember('homepage_data', self::SHORT_CACHE_TTL, function () {
            $settings = self::getAllSettings();
            
            $heroMaxSlides = (int) ($settings['hero_max_slides'] ?? 5);
            $newsLimit = (int) ($settings['news_homepage_limit'] ?? 6);
            $reportsLimit = (int) ($settings['reports_homepage_limit'] ?? 6);
            
            // Process hero images
            $heroImagesData = $settings['hero_images'] ?? [];
            
            // Handle both string (JSON) and array formats
            if (is_string($heroImagesData)) {
                $heroImagesPaths = json_decode($heroImagesData, true) ?? [];
            } else {
                $heroImagesPaths = is_array($heroImagesData) ? $heroImagesData : [];
            }
            
            $heroImagesPaths = array_slice($heroImagesPaths, 0, $heroMaxSlides);
            
            // Get hero images
            if (empty($heroImagesPaths)) {
                $heroImages = Gallery::where('is_featured', true)
                    ->where('file_type', 'image')
                    ->orderBy('order', 'asc')
                    ->take($heroMaxSlides)
                    ->get(['id', 'title', 'file_path']);
            } else {
                // Convert to objects for consistent access in views
                $heroImages = collect($heroImagesPaths)->map(function($image, $index) {
                    // Handle both array format ['path' => '...', 'title' => '...'] and plain string
                    if (is_array($image)) {
                        return (object)[
                            'id' => $index,
                            'title' => $image['title'] ?? 'Hero Slide ' . ($index + 1),
                            'file_path' => $image['path'] ?? '',
                            'order' => $image['order'] ?? $index,
                        ];
                    }
                    // Fallback for plain string (just path)
                    return (object)[
                        'id' => $index,
                        'title' => 'Hero Slide ' . ($index + 1),
                        'file_path' => $image,
                        'order' => $index,
                    ];
                });
            }
            
            return [
                'heroImages' => $heroImages,
                'heroAutoplayDuration' => (int) ($settings['hero_autoplay_duration'] ?? 5000),
                
                'umkms' => Umkm::where('is_active', true)
                    ->orderBy('name', 'asc')
                    ->get(['id', 'name', 'slug', 'tagline', 'about', 'logo', 'banner']),
                
                'latestNews' => News::where('status', 'published')
                    ->with(['category:id,name'])
                    ->orderBy('published_at', 'desc')
                    ->take($newsLimit)
                    ->get(['id', 'title', 'slug', 'excerpt', 'featured_image', 'published_at', 'category_id', 'views']),
                
                'latestReports' => Report::where('status', 'published')
                    ->orderBy('published_at', 'desc')
                    ->take($reportsLimit)
                    ->get(['id', 'title', 'slug', 'description', 'file_path', 'published_at', 'type', 'year']),
                
                'promotions' => Promotion::active()
                    ->with(['category:id,name'])
                    ->orderBy('created_at', 'desc')
                    ->take(6)
                    ->get(['id', 'title', 'slug', 'excerpt', 'description', 'featured_image', 'discount_percentage', 'start_date', 'end_date', 'category_id']),
                
                'featuredCatalogs' => Catalog::with('umkm:id,name,slug')
                    ->where('is_available', true)
                    ->where('is_featured', true)
                    ->orderBy('created_at', 'desc')
                    ->get(['id', 'name', 'slug', 'description', 'price', 'unit', 'featured_image', 'umkm_id', 'category', 'stock', 'is_featured']),

                'catalogs' => Catalog::with('umkm:id,name,slug')
                    ->withCount(['approvedReviews as reviews_count'])
                    ->withAvg('approvedReviews as average_rating', 'rating')
                    ->where('is_available', true)
                    ->orderBy('is_featured', 'desc')
                    ->orderBy('created_at', 'desc')
                    ->get(['id', 'name', 'slug', 'description', 'price', 'unit', 'featured_image', 'umkm_id', 'category', 'stock', 'is_featured']),

                'categories' => Catalog::where('is_available', true)
                    ->whereNotNull('category')
                    ->where('category', '!=', '')
                    ->select('category')
                    ->distinct()
                    ->pluck('category'),
            ];
        });
    }

    /**
     * Get homepage settings formatted
     */
    public static function getHomepageSettings(): array
    {
        $settings = self::getAllSettings();
        
        return [
            // General
            'site_name' => $settings['site_name'] ?? 'Batu Hampar',
            'site_tagline' => $settings['site_tagline'] ?? 'Badan Usaha Milik Nagari',
            'site_description' => $settings['site_description'] ?? 'BUMNag Batu Hampar',
            'site_keywords' => $settings['site_keywords'] ?? 'bumnag, batu hampar, nagari',
            'footer_copyright' => $settings['footer_copyright'] ?? '© 2026 Batu Hampar. All rights reserved.',
            
            // Hero Section
            'hero_title' => $settings['hero_title'] ?? 'Selamat Datang di',
            'hero_subtitle' => $settings['hero_subtitle'] ?? 'Batu Hampar',
            'hero_description' => $settings['hero_description'] ?? 'Badan Usaha Milik Nagari yang berkomitmen untuk kesejahteraan masyarakat',
            'hero_cta_primary_text' => $settings['hero_cta_primary_text'] ?? 'Jelajahi Produk',
            'hero_cta_primary_link' => $settings['hero_cta_primary_link'] ?? '/katalog',
            'hero_cta_secondary_text' => $settings['hero_cta_secondary_text'] ?? 'Tentang Kami',
            'hero_cta_secondary_link' => $settings['hero_cta_secondary_link'] ?? '/tentang',
            'hero_autoplay_duration' => (int) ($settings['hero_autoplay_duration'] ?? 5000),
            'hero_max_slides' => (int) ($settings['hero_max_slides'] ?? 5),
            
            // About Section
            'about_title' => $settings['about_title'] ?? 'Unit Usaha Kami',
            'about_description' => $settings['about_description'] ?? 'Berbagai unit usaha yang kami kelola',
            'about_cta_text' => $settings['about_cta_text'] ?? 'Lihat Semua Unit Usaha',
            
            // News Section
            'news_title' => $settings['news_title'] ?? 'Berita Terbaru',
            'news_description' => $settings['news_description'] ?? 'Informasi dan update terkini',
            'news_homepage_limit' => (int) ($settings['news_homepage_limit'] ?? 6),
            'news_cta_text' => $settings['news_cta_text'] ?? 'Lihat Semua Berita',
            
            // Reports Section
            'reports_title' => $settings['reports_title'] ?? 'Laporan & Transparansi',
            'reports_description' => $settings['reports_description'] ?? 'Laporan keuangan dan kegiatan',
            'reports_homepage_limit' => (int) ($settings['reports_homepage_limit'] ?? 6),
            'reports_cta_text' => $settings['reports_cta_text'] ?? 'Lihat Semua Laporan',
            
            // Catalog Section
            'catalog_title' => $settings['catalog_title'] ?? 'Kodai Kami',
            'catalog_description' => $settings['catalog_description'] ?? 'Produk-produk berkualitas dari unit usaha kami',
            'catalog_homepage_limit' => (int) ($settings['catalog_homepage_limit'] ?? 6),
            'catalog_cta_text' => $settings['catalog_cta_text'] ?? 'Lihat Semua Produk',
            
            // CTA Section
            'cta_title' => $settings['cta_title'] ?? 'Mari Berkembang Bersama',
            'cta_description' => $settings['cta_description'] ?? 'Bergabunglah dengan kami dalam membangun ekonomi nagari',
            'cta_primary_text' => $settings['cta_primary_text'] ?? 'Hubungi Kami',
            'cta_primary_link' => $settings['cta_primary_link'] ?? '#kontak',
            'cta_secondary_text' => $settings['cta_secondary_text'] ?? 'Pelajari Lebih Lanjut',
            'cta_secondary_link' => $settings['cta_secondary_link'] ?? '/tentang',
            
            // About Page
            'about_page_title' => $settings['about_page_title'] ?? 'Tentang Kami',
            'about_page_subtitle' => $settings['about_page_subtitle'] ?? 'Mengenal UMKM Batu Hampar',
            'about_page_description' => $settings['about_page_description'] ?? 'UMKM Batu Hampar adalah...',
            'about_vision_title' => $settings['about_vision_title'] ?? 'Visi Kami',
            'about_vision_content' => $settings['about_vision_content'] ?? 'Menjadi UMKM terdepan...',
            'about_mission_title' => $settings['about_mission_title'] ?? 'Misi Kami',
            'about_mission_content' => $settings['about_mission_content'] ?? '',
            'about_values_title' => $settings['about_values_title'] ?? 'Nilai-Nilai Kami',
            'about_values_content' => $settings['about_values_content'] ?? 'Integritas, Transparansi...',
            'about_team_title' => $settings['about_team_title'] ?? 'Tim Pengembang Website',
            'about_team_description' => $settings['about_team_description'] ?? 'Website ini dikembangkan oleh...',
            'about_team_logo_1' => $settings['about_team_logo_1'] ?? '',
            'about_team_name_1' => $settings['about_team_name_1'] ?? 'Pengabdian UNP',
            'about_team_logo_2' => $settings['about_team_logo_2'] ?? '',
            'about_team_name_2' => $settings['about_team_name_2'] ?? 'UMKM Batu Hampar',
            'about_team_logo_3' => $settings['about_team_logo_3'] ?? '',
            'about_team_name_3' => $settings['about_team_name_3'] ?? 'Nagari Batu Hampar',
            'about_team_logo_4' => $settings['about_team_logo_4'] ?? '',
            'about_team_name_4' => $settings['about_team_name_4'] ?? 'Kabupaten Agam',
        ];
    }

    /**
     * Clear all cache
     */
    public static function clearAll(): void
    {
        Cache::forget('all_settings');
        Cache::forget('grouped_permissions');
        Cache::forget('all_permissions');
        Cache::forget('all_roles');
        Cache::forget('permission_stats');
        Cache::forget('homepage_data');
    }

    /**
     * Clear settings cache
     */
    public static function clearSettingsCache(): void
    {
        Cache::forget('all_settings');
        Cache::forget('homepage_data');
    }

    /**
     * Clear permissions cache
     */
    public static function clearPermissionsCache(): void
    {
        Cache::forget('grouped_permissions');
        Cache::forget('all_permissions');
        Cache::forget('permission_stats');
    }

    /**
     * Clear roles cache
     */
    public static function clearRolesCache(): void
    {
        Cache::forget('all_roles');
        Cache::forget('permission_stats');
    }

    /**
     * Clear homepage cache
     */
    public static function clearHomepageCache(): void
    {
        Cache::forget('homepage_data');
    }
}
