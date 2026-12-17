<?php

namespace Database\Seeders;

use App\Models\Catalog;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Gallery;
use App\Models\News;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Promotion;
use App\Models\Report;
use App\Models\Review;
use App\Models\Setting;
use App\Models\TeamMember;
use App\Models\Umkm;
use App\Models\User;
use App\Services\CacheService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class MarketplaceDemoSeeder extends Seeder
{
    /**
     * Ringkasan jumlah data yang di-seed untuk ditampilkan di command.
     */
    public static array $summary = [];

    /**
     * Daftar akun demo yang dibuat.
     */
    public static array $demoAccounts = [];

    /**
     * Daftar nomor pesanan demo untuk uji fitur lacak pesanan.
     */
    public static array $demoOrders = [];

    public function run(): void
    {
        self::$summary = [];
        self::$demoAccounts = [];
        self::$demoOrders = [];

        // 1. Pastikan Roles & Permissions tersedia
        $this->call(RolePermissionSeeder::class);
        $this->ensureReviewPermissions();

        // 2. Buat aset gambar & file dummy agar tampilan tidak broken
        $assets = $this->generateDemoAssets();

        // 3. Seed Settings (Homepage + Contact + Social) dengan branding Marketplace Nagari
        $this->seedSettings($assets);

        // 4. Seed Users untuk seluruh role
        $users = $this->seedUsers();

        // 5. Seed Categories (news, report, promotion)
        $categories = $this->seedCategories();

        // 6. Seed UMKMs (active, pending, rejected)
        $umkms = $this->seedUmkms($users, $assets);

        // 7. Seed Catalogs (Produk UMKM)
        $catalogs = $this->seedCatalogs($umkms, $assets);

        // 8. Seed Promotions (active, featured, expired)
        $promotions = $this->seedPromotions($categories, $users, $assets);

        // 9. Seed Orders & Order Items (semua status pembayaran & tracking)
        $this->seedOrders($users, $catalogs);

        // 10. Seed Reviews (approved, pending, rejected pada Catalog & Promotion)
        $this->seedReviews($catalogs, $promotions);

        // 11. Seed News (published, featured, draft)
        $this->seedNews($categories, $users, $assets);

        // 12. Seed Reports (financial, activity, annual - published & draft)
        $this->seedReports($categories, $users, $assets);

        // 13. Seed Galleries (beberapa album)
        $this->seedGalleries($users, $assets);

        // 14. Seed Team Members
        $this->seedTeamMembers($assets);

        // 15. Seed Contacts (new, read, replied)
        $this->seedContacts($users);

        // Bersihkan cache aplikasi agar perubahan langsung tampil
        CacheService::clearAll();
    }

    protected function ensureReviewPermissions(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $reviewPermissions = [
            'review.view-any',
            'review.view',
            'review.approve',
            'review.reject',
            'review.delete',
        ];

        foreach ($reviewPermissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        if ($superAdmin = Role::where('name', 'super_admin')->first()) {
            $superAdmin->givePermissionTo($reviewPermissions);
        }

        if ($admin = Role::where('name', 'admin')->first()) {
            $admin->givePermissionTo($reviewPermissions);
        }
    }

    protected function generateDemoAssets(): array
    {
        $disk = Storage::disk('public');

        $svgTemplates = [
            'demo/hero-1.svg'       => ['Marketplace Nagari', 'Produk Unggulan UMKM Batu Hampar', '#BB3E00', '#F7AD45'],
            'demo/hero-2.svg'       => ['Belanja Langsung dari Nagari', 'Kualitas Asli, Dukung Ekonomi Lokal', '#1E3A2F', '#657C6A'],
            'demo/umkm-rendang.svg' => ['Dapur Rendang Uni Eli', 'Kuliner Khas Minangkabau', '#9A3412', '#EA580C'],
            'demo/umkm-songket.svg' => ['Galeri Tenun & Songket', 'Kerajinan Tradisional Nagari', '#7C2D12', '#D97706'],
            'demo/umkm-kopi.svg'    => ['Kopi & Rempah Bukit Barisan', 'Hasil Bumi Pilihan', '#3F2E21', '#78350F'],
            'demo/umkm-madu.svg'    => ['Madu Hutan & Agrowisata', 'Alami dari Alam Nagari', '#14532D', '#16A34A'],
            'demo/prod-kuliner.svg' => ['Kuliner Nagari', 'Cita Rasa Autentik Minang', '#B45309', '#F59E0B'],
            'demo/prod-kerajinan.svg' => ['Kerajinan Tangan', 'Karya Pengrajin Lokal', '#991B1B', '#DC2626'],
            'demo/prod-pertanian.svg' => ['Hasil Pertanian', 'Segar dari Kebun Nagari', '#166534', '#22C55E'],
            'demo/prod-herbal.svg'  => ['Minuman & Herbal', 'Alami dan Menyehatkan', '#0F766E', '#14B8A6'],
            'demo/promo-banner.svg' => ['Promo Spesial Nagari', 'Diskon Produk UMKM Pilihan', '#BE123C', '#FB7185'],
            'demo/news-cover.svg'   => ['Berita Marketplace Nagari', 'Informasi & Kegiatan Terkini', '#1D4ED8', '#3B82F6'],
            'demo/gallery-1.svg'    => ['Galeri Marketplace Nagari', 'Dokumentasi UMKM & Kegiatan', '#4338CA', '#6366F1'],
            'demo/gallery-2.svg'    => ['Bazar & Pelatihan UMKM', 'Nagari Batu Hampar', '#0369A1', '#0EA5E9'],
            'demo/team-avatar.svg'  => ['Pengurus', 'Marketplace Nagari', '#334155', '#64748B'],
        ];

        foreach ($svgTemplates as $path => [$title, $subtitle, $color1, $color2]) {
            $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="1200" height="750" viewBox="0 0 1200 750">
  <defs>
    <linearGradient id="g" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="{$color1}"/>
      <stop offset="100%" stop-color="{$color2}"/>
    </linearGradient>
  </defs>
  <rect width="1200" height="750" fill="url(#g)"/>
  <circle cx="1050" cy="140" r="180" fill="#ffffff" fill-opacity="0.08"/>
  <circle cx="160" cy="640" r="220" fill="#ffffff" fill-opacity="0.08"/>
  <text x="50%" y="46%" dominant-baseline="middle" text-anchor="middle" fill="#ffffff" font-family="Arial, sans-serif" font-size="54" font-weight="bold">{$title}</text>
  <text x="50%" y="56%" dominant-baseline="middle" text-anchor="middle" fill="#ffffff" fill-opacity="0.9" font-family="Arial, sans-serif" font-size="28">{$subtitle}</text>
</svg>
SVG;
            $disk->put($path, $svg);
        }

        // File dokumen laporan dummy agar fitur download laporan berjalan tanpa error
        $reportContent = "LAPORAN TRANSPARANSI MARKETPLACE NAGARI BATU HAMPAR\n"
            . "====================================================\n"
            . "Dokumen dummy ini dibuat otomatis untuk memperagakan fitur unduh laporan.\n"
            . "Total UMKM Aktif: 4 Unit\n"
            . "Total Produk Terdaftar: 12 Produk\n"
            . "Status: Publik / Transparansi Nagari\n";

        $disk->put('demo/laporan-marketplace-nagari.txt', $reportContent);

        return [
            'hero_1'         => 'demo/hero-1.svg',
            'hero_2'         => 'demo/hero-2.svg',
            'umkm_rendang'   => 'demo/umkm-rendang.svg',
            'umkm_songket'   => 'demo/umkm-songket.svg',
            'umkm_kopi'      => 'demo/umkm-kopi.svg',
            'umkm_madu'      => 'demo/umkm-madu.svg',
            'prod_kuliner'   => 'demo/prod-kuliner.svg',
            'prod_kerajinan' => 'demo/prod-kerajinan.svg',
            'prod_pertanian' => 'demo/prod-pertanian.svg',
            'prod_herbal'    => 'demo/prod-herbal.svg',
            'promo'          => 'demo/promo-banner.svg',
            'news'           => 'demo/news-cover.svg',
            'gallery_1'      => 'demo/gallery-1.svg',
            'gallery_2'      => 'demo/gallery-2.svg',
            'team'           => 'demo/team-avatar.svg',
            'report_file'    => 'demo/laporan-marketplace-nagari.txt',
            'report_size'    => strlen($reportContent),
        ];
    }

    protected function seedSettings(array $assets): void
    {
        $heroImages = json_encode([
            [
                'path'  => $assets['hero_1'],
                'title' => 'Marketplace Nagari Batu Hampar',
                'alt'   => 'Marketplace Nagari Batu Hampar',
                'order' => 1,
            ],
            [
                'path'  => $assets['hero_2'],
                'title' => 'Belanja Produk UMKM Nagari',
                'alt'   => 'Belanja Produk UMKM Nagari',
                'order' => 2,
            ],
        ]);

        $settings = [
            // General Settings (Marketplace Nagari)
            ['key' => 'site_name', 'value' => 'Marketplace Nagari Batu Hampar', 'type' => 'text', 'group' => 'homepage', 'description' => 'Nama Website', 'order' => 1],
            ['key' => 'site_tagline', 'value' => 'Marketplace Nagari', 'type' => 'text', 'group' => 'homepage', 'description' => 'Tagline', 'order' => 2],
            ['key' => 'site_description', 'value' => 'Marketplace Nagari Batu Hampar — Platform digital resmi untuk memasarkan produk UMKM lokal, berita nagari, dan transparansi pengelolaan ekonomi masyarakat.', 'type' => 'textarea', 'group' => 'homepage', 'description' => 'Deskripsi Website', 'order' => 3],
            ['key' => 'site_keywords', 'value' => 'marketplace nagari, batu hampar, umkm, nagari, produk lokal, sumatera barat', 'type' => 'text', 'group' => 'homepage', 'description' => 'Keywords (SEO)', 'order' => 4],
            ['key' => 'footer_copyright', 'value' => '© 2026 Marketplace Nagari Batu Hampar. All rights reserved.', 'type' => 'text', 'group' => 'homepage', 'description' => 'Teks Copyright', 'order' => 5],

            // Hero Section
            ['key' => 'hero_title', 'value' => 'Selamat Datang di', 'type' => 'text', 'group' => 'homepage', 'description' => 'Judul Hero', 'order' => 10],
            ['key' => 'hero_subtitle', 'value' => 'Marketplace Nagari Batu Hampar', 'type' => 'text', 'group' => 'homepage', 'description' => 'Sub Judul Hero', 'order' => 11],
            ['key' => 'hero_description', 'value' => 'Marketplace Nagari yang menghubungkan produk UMKM unggulan lokal dengan pembeli secara mudah, aman, dan transparan untuk kesejahteraan masyarakat.', 'type' => 'textarea', 'group' => 'homepage', 'description' => 'Deskripsi Hero', 'order' => 12],
            ['key' => 'hero_cta_primary_text', 'value' => 'Jelajahi Produk', 'type' => 'text', 'group' => 'homepage', 'description' => 'Teks Tombol Utama', 'order' => 13],
            ['key' => 'hero_cta_primary_link', 'value' => '/katalog', 'type' => 'text', 'group' => 'homepage', 'description' => 'Link Tombol Utama', 'order' => 14],
            ['key' => 'hero_cta_secondary_text', 'value' => 'Tentang Kami', 'type' => 'text', 'group' => 'homepage', 'description' => 'Teks Tombol Sekunder', 'order' => 15],
            ['key' => 'hero_cta_secondary_link', 'value' => '/tentang', 'type' => 'text', 'group' => 'homepage', 'description' => 'Link Tombol Sekunder', 'order' => 16],
            ['key' => 'hero_autoplay_duration', 'value' => '5000', 'type' => 'number', 'group' => 'homepage', 'description' => 'Durasi Slide (ms)', 'order' => 17],
            ['key' => 'hero_max_slides', 'value' => '5', 'type' => 'number', 'group' => 'homepage', 'description' => 'Maksimal Gambar Slider', 'order' => 18],
            ['key' => 'hero_images', 'value' => $heroImages, 'type' => 'json', 'group' => 'homepage', 'description' => 'Hero slider images', 'order' => 19],

            // About Section (UMKM)
            ['key' => 'about_title', 'value' => 'UMKM Mitra Kami', 'type' => 'text', 'group' => 'homepage', 'description' => 'Judul Section UMKM', 'order' => 20],
            ['key' => 'about_description', 'value' => 'Berbagai pelaku UMKM terbaik di Marketplace Nagari Batu Hampar yang menghadirkan produk berkualitas asli daerah.', 'type' => 'textarea', 'group' => 'homepage', 'description' => 'Deskripsi Section UMKM', 'order' => 21],
            ['key' => 'about_cta_text', 'value' => 'Lihat Semua UMKM', 'type' => 'text', 'group' => 'homepage', 'description' => 'Teks Tombol UMKM', 'order' => 22],

            // News Section
            ['key' => 'news_title', 'value' => 'Berita Terbaru', 'type' => 'text', 'group' => 'homepage', 'description' => 'Judul Section Berita', 'order' => 30],
            ['key' => 'news_description', 'value' => 'Informasi dan kabar terkini seputar kegiatan UMKM dan Marketplace Nagari.', 'type' => 'textarea', 'group' => 'homepage', 'description' => 'Deskripsi Section Berita', 'order' => 31],
            ['key' => 'news_homepage_limit', 'value' => '6', 'type' => 'number', 'group' => 'homepage', 'description' => 'Jumlah Berita Ditampilkan', 'order' => 32],
            ['key' => 'news_cta_text', 'value' => 'Lihat Semua Berita', 'type' => 'text', 'group' => 'homepage', 'description' => 'Teks Tombol Berita', 'order' => 33],

            // Reports Section
            ['key' => 'reports_title', 'value' => 'Laporan & Transparansi', 'type' => 'text', 'group' => 'homepage', 'description' => 'Judul Section Laporan', 'order' => 40],
            ['key' => 'reports_description', 'value' => 'Laporan keuangan dan kegiatan Marketplace Nagari secara terbuka untuk transparansi publik.', 'type' => 'textarea', 'group' => 'homepage', 'description' => 'Deskripsi Section Laporan', 'order' => 41],
            ['key' => 'reports_homepage_limit', 'value' => '6', 'type' => 'number', 'group' => 'homepage', 'description' => 'Jumlah Laporan Ditampilkan', 'order' => 42],
            ['key' => 'reports_cta_text', 'value' => 'Lihat Semua Laporan', 'type' => 'text', 'group' => 'homepage', 'description' => 'Teks Tombol Laporan', 'order' => 43],

            // Catalog Section
            ['key' => 'catalog_title', 'value' => 'Kadai Produk Nagari', 'type' => 'text', 'group' => 'homepage', 'description' => 'Judul Section Katalog', 'order' => 50],
            ['key' => 'catalog_description', 'value' => 'Temukan produk kuliner, kerajinan, kopi, dan hasil bumi pilihan langsung dari pelaku UMKM Nagari.', 'type' => 'textarea', 'group' => 'homepage', 'description' => 'Deskripsi Section Katalog', 'order' => 51],
            ['key' => 'catalog_homepage_limit', 'value' => '6', 'type' => 'number', 'group' => 'homepage', 'description' => 'Jumlah Produk Ditampilkan', 'order' => 52],
            ['key' => 'catalog_cta_text', 'value' => 'Lihat Semua Produk', 'type' => 'text', 'group' => 'homepage', 'description' => 'Teks Tombol Katalog', 'order' => 53],

            // CTA Section
            ['key' => 'cta_title', 'value' => 'Mari Berkembang Bersama', 'type' => 'text', 'group' => 'homepage', 'description' => 'Judul CTA', 'order' => 60],
            ['key' => 'cta_description', 'value' => 'Daftarkan UMKM Anda atau belanja produk lokal terbaik melalui Marketplace Nagari Batu Hampar.', 'type' => 'textarea', 'group' => 'homepage', 'description' => 'Deskripsi CTA', 'order' => 61],
            ['key' => 'cta_primary_text', 'value' => 'Hubungi Kami', 'type' => 'text', 'group' => 'homepage', 'description' => 'Teks Tombol Utama CTA', 'order' => 62],
            ['key' => 'cta_primary_link', 'value' => '/kontak', 'type' => 'text', 'group' => 'homepage', 'description' => 'Link Tombol Utama CTA', 'order' => 63],
            ['key' => 'cta_secondary_text', 'value' => 'Pelajari Lebih Lanjut', 'type' => 'text', 'group' => 'homepage', 'description' => 'Teks Tombol Sekunder CTA', 'order' => 64],
            ['key' => 'cta_secondary_link', 'value' => '/tentang', 'type' => 'text', 'group' => 'homepage', 'description' => 'Link Tombol Sekunder CTA', 'order' => 65],

            // About Page Settings
            ['key' => 'about_page_title', 'value' => 'Tentang Kami', 'type' => 'text', 'group' => 'homepage', 'description' => 'Judul Halaman Tentang', 'order' => 70],
            ['key' => 'about_page_subtitle', 'value' => 'Mengenal Marketplace Nagari Batu Hampar', 'type' => 'text', 'group' => 'homepage', 'description' => 'Sub Judul Halaman Tentang', 'order' => 71],
            ['key' => 'about_page_description', 'value' => 'Marketplace Nagari Batu Hampar adalah ekosistem perdagangan digital milik nagari yang berkomitmen memajukan UMKM lokal, memperluas jangkauan pasar, dan meningkatkan kesejahteraan masyarakat secara berkelanjutan.', 'type' => 'textarea', 'group' => 'homepage', 'description' => 'Deskripsi Utama Halaman Tentang', 'order' => 72],
            ['key' => 'about_vision_title', 'value' => 'Visi Kami', 'type' => 'text', 'group' => 'homepage', 'description' => 'Judul Visi', 'order' => 73],
            ['key' => 'about_vision_content', 'value' => 'Menjadi Marketplace Nagari terdepan yang mandiri, profesional, dan berkelanjutan dalam menggerakkan ekonomi digital masyarakat nagari.', 'type' => 'textarea', 'group' => 'homepage', 'description' => 'Isi Visi', 'order' => 74],
            ['key' => 'about_mission_title', 'value' => 'Misi Kami', 'type' => 'text', 'group' => 'homepage', 'description' => 'Judul Misi', 'order' => 75],
            ['key' => 'about_mission_content', 'value' => "1. Memfasilitasi pemasaran digital produk UMKM Nagari secara luas\n2. Meningkatkan kualitas produk dan literasi digital pelaku usaha\n3. Menyediakan transaksi yang mudah, aman, dan transparan\n4. Mendorong pertumbuhan ekonomi lokal dan lapangan kerja baru\n5. Membangun kemitraan strategis dengan pemerintah dan komunitas", 'type' => 'textarea', 'group' => 'homepage', 'description' => 'Isi Misi', 'order' => 76],
            ['key' => 'about_values_title', 'value' => 'Nilai-Nilai Kami', 'type' => 'text', 'group' => 'homepage', 'description' => 'Judul Nilai-Nilai', 'order' => 77],
            ['key' => 'about_values_content', 'value' => 'Integritas • Transparansi • Profesionalisme • Inovasi • Keberlanjutan • Kebersamaan', 'type' => 'textarea', 'group' => 'homepage', 'description' => 'Isi Nilai-Nilai', 'order' => 78],
            ['key' => 'about_team_title', 'value' => 'Tim Pengembang Website', 'type' => 'text', 'group' => 'homepage', 'description' => 'Judul Tim Pengembang', 'order' => 79],
            ['key' => 'about_team_description', 'value' => 'Website Marketplace Nagari ini dikembangkan melalui kolaborasi antara Tim Pengabdian UNP, Pengelola Marketplace Nagari Batu Hampar, Pemerintah Nagari Batu Hampar, dan Pemerintah Daerah.', 'type' => 'textarea', 'group' => 'homepage', 'description' => 'Deskripsi Tim Pengembang', 'order' => 80],
            ['key' => 'about_team_name_1', 'value' => 'KKN UNP', 'type' => 'text', 'group' => 'homepage', 'description' => 'Nama Tim 1', 'order' => 82],
            ['key' => 'about_team_name_2', 'value' => 'Marketplace Nagari Batu Hampar', 'type' => 'text', 'group' => 'homepage', 'description' => 'Nama Tim 2', 'order' => 84],
            ['key' => 'about_team_name_3', 'value' => 'Nagari Batu Hampar', 'type' => 'text', 'group' => 'homepage', 'description' => 'Nama Tim 3', 'order' => 86],
            ['key' => 'about_team_name_4', 'value' => 'Kabupaten Pesisir Selatan', 'type' => 'text', 'group' => 'homepage', 'description' => 'Nama Tim 4', 'order' => 88],

            // Contact Settings
            ['key' => 'contact_address', 'value' => 'Jl. Raya Nagari Batu Hampar No. 10, Kecamatan Koto XI Tarusan, Kabupaten Pesisir Selatan, Sumatera Barat', 'type' => 'textarea', 'group' => 'contact', 'description' => 'Alamat lengkap', 'order' => 1],
            ['key' => 'contact_phone', 'value' => '0751-7654321', 'type' => 'text', 'group' => 'contact', 'description' => 'Nomor telepon', 'order' => 2],
            ['key' => 'contact_email', 'value' => 'info@marketplacenagari.id', 'type' => 'text', 'group' => 'contact', 'description' => 'Email', 'order' => 3],
            ['key' => 'contact_whatsapp', 'value' => '6281234567890', 'type' => 'text', 'group' => 'contact', 'description' => 'Nomor WhatsApp (dengan kode negara)', 'order' => 4],

            // Social Media
            ['key' => 'social_facebook', 'value' => 'https://facebook.com/marketplacenagari', 'type' => 'text', 'group' => 'social', 'description' => 'URL Facebook', 'order' => 1],
            ['key' => 'social_instagram', 'value' => 'https://instagram.com/marketplacenagari', 'type' => 'text', 'group' => 'social', 'description' => 'URL Instagram', 'order' => 2],
            ['key' => 'social_twitter', 'value' => 'https://twitter.com/marketplacenagari', 'type' => 'text', 'group' => 'social', 'description' => 'URL Twitter/X', 'order' => 3],
            ['key' => 'social_youtube', 'value' => 'https://youtube.com/@marketplacenagari', 'type' => 'text', 'group' => 'social', 'description' => 'URL YouTube', 'order' => 4],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(['key' => $setting['key']], $setting);
        }

        self::$summary['Settings'] = count($settings);
    }

    protected function seedUsers(): array
    {
        $password = Hash::make('password123');

        $accounts = [
            'super_admin'     => ['name' => 'Super Admin Marketplace Nagari', 'email' => 'admin@marketplacenagari.id', 'role' => 'super_admin'],
            'admin'           => ['name' => 'Staf Admin Nagari', 'email' => 'staf.admin@marketplacenagari.id', 'role' => 'admin'],
            'manager_rendang' => ['name' => 'Uni Eli (Owner Dapur Rendang)', 'email' => 'manager.rendang@marketplacenagari.id', 'role' => 'manager'],
            'manager_songket' => ['name' => 'Ibu Rahma (Owner Galeri Songket)', 'email' => 'manager.songket@marketplacenagari.id', 'role' => 'manager'],
            'manager_kopi'    => ['name' => 'Pak Hendra (Owner Kopi Bukit Barisan)', 'email' => 'manager.kopi@marketplacenagari.id', 'role' => 'manager'],
            'content_manager' => ['name' => 'Rina Pengelola Konten', 'email' => 'konten@marketplacenagari.id', 'role' => 'content_manager'],
            'editor'          => ['name' => 'Dedi Editor Berita', 'email' => 'editor@marketplacenagari.id', 'role' => 'editor'],
            'viewer'          => ['name' => 'Pengawas Nagari', 'email' => 'viewer@marketplacenagari.id', 'role' => 'viewer'],
            'customer_1'      => ['name' => 'Budi Santoso', 'email' => 'budi@pelanggan.id', 'role' => 'user'],
            'customer_2'      => ['name' => 'Siti Aminah', 'email' => 'siti@pelanggan.id', 'role' => 'user'],
            'customer_3'      => ['name' => 'Andi Pratama', 'email' => 'andi@pelanggan.id', 'role' => 'user'],
        ];

        $users = [];
        foreach ($accounts as $key => $acc) {
            $user = User::updateOrCreate(
                ['email' => $acc['email']],
                [
                    'name'              => $acc['name'],
                    'password'          => $password,
                    'email_verified_at' => now(),
                ]
            );
            $user->syncRoles([$acc['role']]);
            $users[$key] = $user;

            self::$demoAccounts[] = [
                'Role'     => $acc['role'],
                'Nama'     => $acc['name'],
                'Email'    => $acc['email'],
                'Password' => 'password123',
            ];
        }

        self::$summary['Users'] = count($users);

        return $users;
    }

    protected function seedCategories(): array
    {
        $items = [
            // News
            'news_umum' => [
                'name'        => 'Berita Nagari',
                'slug'        => 'berita-nagari',
                'description' => 'Berita umum seputar Marketplace Nagari dan ekonomi lokal',
                'type'        => 'news',
                'icon'        => 'heroicon-o-newspaper',
                'color'       => '#3b82f6',
                'is_active'   => true,
                'order'       => 1,
            ],
            'news_kegiatan' => [
                'name'        => 'Kegiatan UMKM',
                'slug'        => 'kegiatan-umkm',
                'description' => 'Pelatihan, bazar, dan acara pemberdayaan UMKM Nagari',
                'type'        => 'news',
                'icon'        => 'heroicon-o-calendar',
                'color'       => '#10b981',
                'is_active'   => true,
                'order'       => 2,
            ],
            'news_pengumuman' => [
                'name'        => 'Pengumuman',
                'slug'        => 'pengumuman',
                'description' => 'Pengumuman resmi dari pengelola Marketplace Nagari',
                'type'        => 'news',
                'icon'        => 'heroicon-o-megaphone',
                'color'       => '#f59e0b',
                'is_active'   => true,
                'order'       => 3,
            ],
            // Reports
            'report_keuangan' => [
                'name'        => 'Laporan Keuangan',
                'slug'        => 'laporan-keuangan',
                'description' => 'Laporan keuangan berkala Marketplace Nagari',
                'type'        => 'report',
                'icon'        => 'heroicon-o-currency-dollar',
                'color'       => '#8b5cf6',
                'is_active'   => true,
                'order'       => 4,
            ],
            'report_kegiatan' => [
                'name'        => 'Laporan Kegiatan',
                'slug'        => 'laporan-kegiatan',
                'description' => 'Laporan pelaksanaan program dan pembinaan UMKM',
                'type'        => 'report',
                'icon'        => 'heroicon-o-document-text',
                'color'       => '#06b6d4',
                'is_active'   => true,
                'order'       => 5,
            ],
            // Promotions
            'promo_produk' => [
                'name'        => 'Produk Unggulan',
                'slug'        => 'produk-unggulan',
                'description' => 'Diskon dan penawaran spesial produk unggulan UMKM',
                'type'        => 'promotion',
                'icon'        => 'heroicon-o-star',
                'color'       => '#eab308',
                'is_active'   => true,
                'order'       => 6,
            ],
            'promo_paket' => [
                'name'        => 'Paket Hemat',
                'slug'        => 'paket-hemat',
                'description' => 'Bundling oleh-oleh dan paket hemat khas Nagari',
                'type'        => 'promotion',
                'icon'        => 'heroicon-o-gift',
                'color'       => '#ec4899',
                'is_active'   => true,
                'order'       => 7,
            ],
        ];

        $categories = [];
        foreach ($items as $key => $data) {
            $categories[$key] = Category::updateOrCreate(['slug' => $data['slug']], $data);
        }

        self::$summary['Categories'] = count($categories);

        return $categories;
    }

    protected function seedUmkms(array $users, array $assets): array
    {
        $hours = [
            'senin'  => '08:00 - 17:00',
            'selasa' => '08:00 - 17:00',
            'rabu'   => '08:00 - 17:00',
            'kamis'  => '08:00 - 17:00',
            'jumat'  => '08:00 - 16:30',
            'sabtu'  => '09:00 - 15:00',
            'minggu' => 'Tutup',
        ];

        $items = [
            'rendang' => [
                'manager_id'          => $users['manager_rendang']->id,
                'submitted_by'        => $users['manager_rendang']->id,
                'name'                => 'Dapur Rendang Uni Eli',
                'nagari_name'         => 'Nagari Batu Hampar',
                'slug'                => 'dapur-rendang-uni-eli',
                'tagline'             => 'Rendang Otentik Resep Turun-Temurun Minangkabau',
                'about'               => '<p>Dapur Rendang Uni Eli memproduksi aneka rendang daging, rendang paru, dan dendeng balado tanpa bahan pengawet dengan kemasan vakum siap kirim ke seluruh Indonesia melalui Marketplace Nagari.</p>',
                'vision'              => '<p>Memperkenalkan cita rasa kuliner asli Nagari Batu Hampar ke pasar nasional.</p>',
                'mission'             => '<ul><li>Menggunakan rempah segar hasil petani lokal</li><li>Menjaga standar higienis dan halal</li><li>Memberdayakan ibu-ibu rumah tangga di Nagari</li></ul>',
                'values'              => '<ul><li>Halal</li><li>Higienis</li><li>Otentik</li></ul>',
                'history'             => '<p>Berdiri sejak 2019 dari usaha rumahan dan kini telah melayani ribuan pengiriman kuliner khas Minang.</p>',
                'logo'                => $assets['umkm_rendang'],
                'banner'              => $assets['umkm_rendang'],
                'legal_entity_number' => 'NIB-1301020019281',
                'established_date'    => '2019-05-12',
                'address'             => 'Jorong Pasar Baru, Nagari Batu Hampar',
                'postal_code'         => '25654',
                'phone'               => '081275100001',
                'email'               => 'dapurrendang@marketplacenagari.id',
                'instagram'           => '@dapurrendangunieli',
                'whatsapp'            => '6281275100001',
                'operating_hours'     => $hours,
                'is_active'           => true,
                'status'              => Umkm::STATUS_ACTIVE,
            ],
            'songket' => [
                'manager_id'          => $users['manager_songket']->id,
                'submitted_by'        => $users['manager_songket']->id,
                'name'                => 'Galeri Tenun & Songket Batu Hampar',
                'nagari_name'         => 'Nagari Batu Hampar',
                'slug'                => 'galeri-tenun-songket-batu-hampar',
                'tagline'             => 'Karya Tenun Halus & Kerajinan Tradisional Nagari',
                'about'               => '<p>Galeri Tenun & Songket Batu Hampar menghimpun para pengrajin tenun, sulaman, dan anyaman bambu berkualitas tinggi untuk kebutuhan busana adat maupun suvenir modern.</p>',
                'vision'              => '<p>Melestarikan warisan tenun Minangkabau agar tetap hidup dan bernilai ekonomi tinggi.</p>',
                'mission'             => '<ul><li>Mengembangkan motif tenun khas nagari</li><li>Menghadirkan produk kriya siap pakai</li><li>Membina generasi muda pengrajin tenun</li></ul>',
                'values'              => '<ul><li>Kreativitas</li><li>Kualitas</li><li>Pelestarian Budaya</li></ul>',
                'history'             => '<p>Didirikan oleh kelompok pengrajin perempuan Nagari Batu Hampar pada tahun 2018.</p>',
                'logo'                => $assets['umkm_songket'],
                'banner'              => $assets['umkm_songket'],
                'legal_entity_number' => 'NIB-1301020019282',
                'established_date'    => '2018-08-20',
                'address'             => 'Jorong Koto Tinggi, Nagari Batu Hampar',
                'postal_code'         => '25654',
                'phone'               => '081275100002',
                'email'               => 'galerisongket@marketplacenagari.id',
                'instagram'           => '@songketbatuhampar',
                'whatsapp'            => '6281275100002',
                'operating_hours'     => $hours,
                'is_active'           => true,
                'status'              => Umkm::STATUS_ACTIVE,
            ],
            'kopi' => [
                'manager_id'          => $users['manager_kopi']->id,
                'submitted_by'        => $users['manager_kopi']->id,
                'name'                => 'Kopi & Rempah Bukit Barisan',
                'nagari_name'         => 'Nagari Batu Hampar',
                'slug'                => 'kopi-rempah-bukit-barisan',
                'tagline'             => 'Kopi Petik Merah & Rempah Pilihan Lereng Bukit Barisan',
                'about'               => '<p>Menyediakan biji kopi arabika dan robusta petik merah, kulit manis pilihan, serta jahe merah olahan langsung dari kebun petani Nagari Batu Hampar.</p>',
                'vision'              => '<p>Menjadikan kopi dan rempah nagari sebagai komoditas unggulan berdaya saing tinggi.</p>',
                'mission'             => '<ul><li>Menerapkan panen petik merah dan pascapanen terstandar</li><li>Memberikan harga adil bagi petani</li><li>Menjual langsung ke konsumen melalui Marketplace Nagari</li></ul>',
                'values'              => '<ul><li>Segar</li><li>Alami</li><li>Adil bagi Petani</li></ul>',
                'history'             => '<p>Kelompok tani kopi yang bertransformasi menjadi UMKM pengolahan kopi bubuk dan roasted bean sejak 2021.</p>',
                'logo'                => $assets['umkm_kopi'],
                'banner'              => $assets['umkm_kopi'],
                'legal_entity_number' => 'NIB-1301020019283',
                'established_date'    => '2021-02-10',
                'address'             => 'Jorong Bukit Indah, Nagari Batu Hampar',
                'postal_code'         => '25654',
                'phone'               => '081275100003',
                'email'               => 'kopibukitbarisan@marketplacenagari.id',
                'instagram'           => '@kopibukitbarisan.id',
                'whatsapp'            => '6281275100003',
                'operating_hours'     => $hours,
                'is_active'           => true,
                'status'              => Umkm::STATUS_ACTIVE,
            ],
            'madu' => [
                'manager_id'          => $users['manager_rendang']->id,
                'submitted_by'        => $users['manager_rendang']->id,
                'name'                => 'Madu Hutan & Herbal Nagari',
                'nagari_name'         => 'Nagari Batu Hampar',
                'slug'                => 'madu-hutan-herbal-nagari',
                'tagline'             => 'Madu Murni & Produk Herbal Alami Sumatera Barat',
                'about'               => '<p>Madu hutan murni, minyak kelapa murni (VCO), dan teh daun gambir khas daerah yang diproses secara alami tanpa campuran bahan kimia.</p>',
                'vision'              => '<p>Menyediakan produk kesehatan alami berkualitas dari kekayaan alam nagari.</p>',
                'mission'             => '<ul><li>Menjaga kemurnian madu hutan dan herbal</li><li>Mendukung pelestarian hutan nagari</li></ul>',
                'values'              => '<ul><li>Murni</li><li>Alami</li><li>Lestari</li></ul>',
                'history'             => '<p>Dikembangkan oleh komunitas pencari madu lestari Nagari Batu Hampar sejak 2022.</p>',
                'logo'                => $assets['umkm_madu'],
                'banner'              => $assets['umkm_madu'],
                'legal_entity_number' => 'NIB-1301020019284',
                'established_date'    => '2022-06-01',
                'address'             => 'Jorong Rimbo Lestari, Nagari Batu Hampar',
                'postal_code'         => '25654',
                'phone'               => '081275100004',
                'email'               => 'madunagari@marketplacenagari.id',
                'instagram'           => '@maduhutannagari',
                'whatsapp'            => '6281275100004',
                'operating_hours'     => $hours,
                'is_active'           => true,
                'status'              => Umkm::STATUS_ACTIVE,
            ],
            // Pending UMKM (untuk memperagakan fitur verifikasi admin & status merchant)
            'pending_umkm' => [
                'manager_id'          => null,
                'submitted_by'        => $users['customer_2']->id,
                'name'                => 'Keripik Balado Mak Siti',
                'nagari_name'         => 'Nagari Batu Hampar',
                'slug'                => 'keripik-balado-mak-siti',
                'tagline'             => 'Keripik Singkong Balado Renyah & Pedas Manis',
                'about'               => '<p>Usaha camilan keripik singkong balado rumahan yang sedang mengajukan pendaftaran sebagai mitra UMKM di Marketplace Nagari.</p>',
                'address'             => 'Jorong Sungai Sariak, Nagari Batu Hampar',
                'postal_code'         => '25654',
                'phone'               => '081275100005',
                'email'               => 'siti@pelanggan.id',
                'whatsapp'            => '6281275100005',
                'operating_hours'     => $hours,
                'is_active'           => false,
                'status'              => Umkm::STATUS_PENDING,
            ],
            // Rejected UMKM (untuk memperagakan fitur penolakan + alasan)
            'rejected_umkm' => [
                'manager_id'          => null,
                'submitted_by'        => $users['customer_3']->id,
                'name'                => 'Usaha Elektronik Mandiri',
                'nagari_name'         => 'Nagari Batu Hampar',
                'slug'                => 'usaha-elektronik-mandiri',
                'tagline'             => 'Aksesori & Peralatan Elektronik',
                'about'               => '<p>Pendaftaran percobaan untuk memperagakan status UMKM ditolak oleh admin.</p>',
                'address'             => 'Jorong Pasar Baru, Nagari Batu Hampar',
                'postal_code'         => '25654',
                'phone'               => '081275100006',
                'email'               => 'andi@pelanggan.id',
                'whatsapp'            => '6281275100006',
                'operating_hours'     => $hours,
                'is_active'           => false,
                'status'              => Umkm::STATUS_REJECTED,
                'rejection_reason'    => 'Dokumen legalitas usaha dan foto produk belum lengkap. Silakan lengkapi profil usaha lalu ajukan kembali.',
            ],
        ];

        $umkms = [];
        foreach ($items as $key => $data) {
            $umkms[$key] = Umkm::updateOrCreate(['slug' => $data['slug']], $data);
        }

        self::$summary['UMKM (4 Aktif, 1 Pending, 1 Ditolak)'] = count($umkms);

        return $umkms;
    }

    protected function seedCatalogs(array $umkms, array $assets): array
    {
        $items = [
            'rendang_daging' => [
                'umkm_id'        => $umkms['rendang']->id,
                'name'           => 'Rendang Daging Sapi Asli Minang 500g',
                'slug'           => 'rendang-daging-sapi-asli-minang-500g',
                'description'    => 'Rendang daging sapi pilihan dimasak perlahan selama 7 jam dengan santan kelapa segar dan rempah asli Nagari Batu Hampar. Dikemas vakum higienis, tahan hingga 30 hari di suhu ruang.',
                'price'          => 135000,
                'unit'           => 'pack (500g)',
                'stock'          => 45,
                'sku'            => 'MN-RND-001',
                'category'       => 'Kuliner',
                'featured_image' => $assets['prod_kuliner'],
                'images'         => [$assets['prod_kuliner'], $assets['umkm_rendang']],
                'is_available'   => true,
                'is_featured'    => true,
                'view_count'     => 342,
                'specifications' => ['Berat Bersih' => '500 gram', 'Ketahanan' => '30 hari suhu ruang', 'Sertifikasi' => 'Halal MUI & P-IRT'],
            ],
            'rendang_paru' => [
                'umkm_id'        => $umkms['rendang']->id,
                'name'           => 'Rendang Paru Kering Renyah 250g',
                'slug'           => 'rendang-paru-kering-renyah-250g',
                'description'    => 'Paru sapi diiris tipis, digoreng renyah, lalu dibalut bumbu rendang kering yang gurih dan pedas pas. Cocok sebagai lauk praktis maupun oleh-oleh.',
                'price'          => 75000,
                'unit'           => 'pack (250g)',
                'stock'          => 30,
                'sku'            => 'MN-RND-002',
                'category'       => 'Kuliner',
                'featured_image' => $assets['prod_kuliner'],
                'images'         => [$assets['prod_kuliner']],
                'is_available'   => true,
                'is_featured'    => true,
                'view_count'     => 218,
                'specifications' => ['Berat Bersih' => '250 gram', 'Level Pedas' => 'Sedang', 'Kemasan' => 'Standing Pouch Vakum'],
            ],
            'dendeng_balado' => [
                'umkm_id'        => $umkms['rendang']->id,
                'name'           => 'Dendeng Batokok Lado Merah 300g',
                'slug'           => 'dendeng-batokok-lado-merah-300g',
                'description'    => 'Daging sapi empuk yang dibakar ringan dan dipipihkan, disajikan terpisah dengan sambal lado merah khas Minangkabau.',
                'price'          => 95000,
                'unit'           => 'pack (300g)',
                'stock'          => 20,
                'sku'            => 'MN-RND-003',
                'category'       => 'Kuliner',
                'featured_image' => $assets['prod_kuliner'],
                'images'         => [$assets['prod_kuliner']],
                'is_available'   => true,
                'is_featured'    => false,
                'view_count'     => 165,
                'specifications' => ['Berat Bersih' => '300 gram', 'Sambal' => 'Terpisah dalam pouch', 'Ketahanan' => '14 hari'],
            ],
            'songket_selendang' => [
                'umkm_id'        => $umkms['songket']->id,
                'name'           => 'Selendang Songket Tenun Benang Emas',
                'slug'           => 'selendang-songket-tenun-benang-emas',
                'description'    => 'Selendang tenun tangan asli pengrajin Nagari Batu Hampar menggunakan benang emas berkualitas dengan motif Pucuak Rabuang.',
                'price'          => 485000,
                'unit'           => 'helai',
                'stock'          => 12,
                'sku'            => 'MN-SGK-001',
                'category'       => 'Kerajinan',
                'featured_image' => $assets['prod_kerajinan'],
                'images'         => [$assets['prod_kerajinan'], $assets['umkm_songket']],
                'is_available'   => true,
                'is_featured'    => true,
                'view_count'     => 289,
                'specifications' => ['Ukuran' => '200 x 55 cm', 'Bahan' => 'Katun & Benang Emas', 'Teknik' => 'ATBM (Alat Tenun Bukan Mesin)'],
            ],
            'tas_anyaman' => [
                'umkm_id'        => $umkms['songket']->id,
                'name'           => 'Tas Anyaman Pandan Motif Minang',
                'slug'           => 'tas-anyaman-pandan-motif-minang',
                'description'    => 'Tas tangan elegan dari anyaman daun pandan pilihan dengan aksen kain songket di bagian depan dan furing katun halus.',
                'price'          => 165000,
                'unit'           => 'pcs',
                'stock'          => 18,
                'sku'            => 'MN-SGK-002',
                'category'       => 'Kerajinan',
                'featured_image' => $assets['prod_kerajinan'],
                'images'         => [$assets['prod_kerajinan']],
                'is_available'   => true,
                'is_featured'    => false,
                'view_count'     => 140,
                'specifications' => ['Dimensi' => '30 x 22 x 10 cm', 'Bahan' => 'Pandan Alam & Songket', 'Warna' => 'Natural / Marun'],
            ],
            'peci_songket' => [
                'umkm_id'        => $umkms['songket']->id,
                'name'           => 'Peci Songket Eksklusif Nagari',
                'slug'           => 'peci-songket-eksklusif-nagari',
                'description'    => 'Peci berbahan kain songket tenun halus, nyaman dipakai untuk acara resmi, ibadah, maupun suvenir khas Sumatera Barat.',
                'price'          => 85000,
                'unit'           => 'pcs',
                'stock'          => 25,
                'sku'            => 'MN-SGK-003',
                'category'       => 'Kerajinan',
                'featured_image' => $assets['prod_kerajinan'],
                'images'         => [$assets['prod_kerajinan']],
                'is_available'   => true,
                'is_featured'    => false,
                'view_count'     => 112,
                'specifications' => ['Ukuran Tersedia' => 'No. 5 - 9', 'Tinggi' => '9 cm', 'Motif' => 'Itiak Pulang Patang'],
            ],
            'kopi_arabika' => [
                'umkm_id'        => $umkms['kopi']->id,
                'name'           => 'Kopi Arabika Bukit Barisan 250g (Medium Roast)',
                'slug'           => 'kopi-arabika-bukit-barisan-250g',
                'description'    => 'Single origin kopi arabika petik merah dari ketinggian 1.300 mdpl. Karakter rasa floral, sedikit citrus, dan aftertaste manis karamel.',
                'price'          => 68000,
                'unit'           => 'pouch (250g)',
                'stock'          => 60,
                'sku'            => 'MN-KPI-001',
                'category'       => 'Pertanian',
                'featured_image' => $assets['prod_pertanian'],
                'images'         => [$assets['prod_pertanian'], $assets['umkm_kopi']],
                'is_available'   => true,
                'is_featured'    => true,
                'view_count'     => 410,
                'specifications' => ['Proses' => 'Full Washed', 'Roast Level' => 'Medium', 'Pilihan' => 'Biji / Bubuk Halus / Kasar'],
            ],
            'kopi_robusta' => [
                'umkm_id'        => $umkms['kopi']->id,
                'name'           => 'Kopi Robusta Kampung Bubuk Halus 500g',
                'slug'           => 'kopi-robusta-kampung-bubuk-halus-500g',
                'description'    => 'Kopi robusta sangrai gelap dengan aroma kuat dan body tebal, cocok untuk kopi tubruk maupun campuran susu.',
                'price'          => 55000,
                'unit'           => 'pouch (500g)',
                'stock'          => 50,
                'sku'            => 'MN-KPI-002',
                'category'       => 'Pertanian',
                'featured_image' => $assets['prod_pertanian'],
                'images'         => [$assets['prod_pertanian']],
                'is_available'   => true,
                'is_featured'    => false,
                'view_count'     => 195,
                'specifications' => ['Berat Bersih' => '500 gram', 'Roast Level' => 'Medium-Dark', 'Asal' => 'Nagari Batu Hampar'],
            ],
            'kulit_manis' => [
                'umkm_id'        => $umkms['kopi']->id,
                'name'           => 'Kulit Manis (Cassia Vera) Grade A 200g',
                'slug'           => 'kulit-manis-cassia-vera-grade-a-200g',
                'description'    => 'Kayu manis kualitas ekspor pilihan dengan aroma harum tajam, cocok untuk bumbu masakan, minuman herbal, dan kue.',
                'price'          => 38000,
                'unit'           => 'pack (200g)',
                'stock'          => 4, // Stok menipis untuk demo
                'sku'            => 'MN-KPI-003',
                'category'       => 'Pertanian',
                'featured_image' => $assets['prod_pertanian'],
                'images'         => [$assets['prod_pertanian']],
                'is_available'   => true,
                'is_featured'    => false,
                'view_count'     => 98,
                'specifications' => ['Grade' => 'A (Premium)', 'Kadar Air' => '< 12%', 'Kemasan' => 'Ziplock Food Grade'],
            ],
            'madu_hutan' => [
                'umkm_id'        => $umkms['madu']->id,
                'name'           => 'Madu Hutan Murni Nagari 500ml',
                'slug'           => 'madu-hutan-murni-nagari-500ml',
                'description'    => 'Madu hutan asli 100% murni tanpa pemanasan dan tanpa campuran gula, dipanen secara lestari dari hutan sekitar Nagari Batu Hampar.',
                'price'          => 145000,
                'unit'           => 'botol (500ml)',
                'stock'          => 35,
                'sku'            => 'MN-MDU-001',
                'category'       => 'Minuman & Herbal',
                'featured_image' => $assets['prod_herbal'],
                'images'         => [$assets['prod_herbal'], $assets['umkm_madu']],
                'is_available'   => true,
                'is_featured'    => true,
                'view_count'     => 305,
                'specifications' => ['Volume' => '500 ml', 'Kemasan' => 'Botol Kaca Segel', 'Kemurnian' => '100% Raw Honey'],
            ],
            'vco_kelapa' => [
                'umkm_id'        => $umkms['madu']->id,
                'name'           => 'Virgin Coconut Oil (VCO) Cold Pressed 250ml',
                'slug'           => 'virgin-coconut-oil-cold-pressed-250ml',
                'description'    => 'Minyak kelapa murni hasil proses cold-pressed dari kelapa segar petani nagari. Jernih, harum alami, bermanfaat untuk kesehatan dan perawatan kulit.',
                'price'          => 52000,
                'unit'           => 'botol (250ml)',
                'stock'          => 28,
                'sku'            => 'MN-MDU-002',
                'category'       => 'Minuman & Herbal',
                'featured_image' => $assets['prod_herbal'],
                'images'         => [$assets['prod_herbal']],
                'is_available'   => true,
                'is_featured'    => true,
                'view_count'     => 174,
                'specifications' => ['Volume' => '250 ml', 'Metode' => 'Cold Pressed', 'Masa Simpan' => '12 bulan'],
            ],
            'teh_kawa' => [
                'umkm_id'        => $umkms['madu']->id,
                'name'           => 'Teh Daun Kopi (Kawa Daun) Celup Isi 20',
                'slug'           => 'teh-daun-kopi-kawa-daun-celup-20',
                'description'    => 'Minuman tradisional khas Minangkabau dari daun kopi pilihan yang disangrai, kaya antioksidan dan rendah kafein. (Demo produk stok habis)',
                'price'          => 32000,
                'unit'           => 'box (20 kantong)',
                'stock'          => 0, // Demo produk habis
                'sku'            => 'MN-MDU-003',
                'category'       => 'Minuman & Herbal',
                'featured_image' => $assets['prod_herbal'],
                'images'         => [$assets['prod_herbal']],
                'is_available'   => false,
                'is_featured'    => false,
                'view_count'     => 88,
                'specifications' => ['Isi' => '20 kantong celup', 'Komposisi' => '100% Daun Kopi Sangrai'],
            ],
        ];

        $catalogs = [];
        foreach ($items as $key => $data) {
            $catalogs[$key] = Catalog::updateOrCreate(['slug' => $data['slug']], $data);
        }

        self::$summary['Catalogs (Produk)'] = count($catalogs);

        return $catalogs;
    }

    protected function seedPromotions(array $categories, array $users, array $assets): array
    {
        $items = [
            'promo_rendang_paket' => [
                'category_id'         => $categories['promo_paket']->id,
                'user_id'             => $users['content_manager']->id,
                'title'               => 'Paket Oleh-Oleh Minang Hemat (Rendang + Kopi Arabika)',
                'slug'                => 'paket-oleh-oleh-minang-hemat',
                'excerpt'             => 'Hemat 20% untuk pembelian paket bundling Rendang Daging 500g dan Kopi Arabika Bukit Barisan 250g.',
                'description'         => '<p>Nikmati paket bundling spesial dari Marketplace Nagari Batu Hampar! Dalam satu paket Anda mendapatkan 1 pack Rendang Daging Sapi 500g dari Dapur Rendang Uni Eli dan 1 pouch Kopi Arabika Bukit Barisan 250g.</p><p>Cocok untuk hantaran keluarga maupun stok lauk dan kopi favorit di rumah.</p>',
                'featured_image'      => $assets['promo'],
                'images'              => [$assets['promo'], $assets['prod_kuliner']],
                'original_price'      => 203000,
                'discount_price'      => 162000,
                'discount_percentage' => 20,
                'promotion_type'      => 'package',
                'contact_person'      => 'Admin Marketplace Nagari',
                'contact_phone'       => '6281234567890',
                'contact_email'       => 'promo@marketplacenagari.id',
                'location'            => 'Nagari Batu Hampar & Pengiriman Nasional',
                'terms_conditions'    => 'Berlaku selama persediaan masih ada. Tidak dapat digabungkan dengan promo lainnya.',
                'start_date'          => now()->subDays(5),
                'end_date'            => now()->addDays(30),
                'status'              => 'active',
                'is_featured'         => true,
                'views'               => 276,
            ],
            'promo_songket' => [
                'category_id'         => $categories['promo_produk']->id,
                'user_id'             => $users['content_manager']->id,
                'title'               => 'Diskon 15% Koleksi Selendang Songket Tenun Asli',
                'slug'                => 'diskon-15-selendang-songket-tenun-asli',
                'excerpt'             => 'Potongan harga spesial 15% untuk seluruh koleksi selendang songket tenun tangan bulan ini.',
                'description'         => '<p>Dukung pengrajin tenun lokal Nagari Batu Hampar dengan memiliki koleksi selendang songket benang emas asli ATBM. Setiap pembelian sudah termasuk kotak kemasan eksklusif.</p>',
                'featured_image'      => $assets['prod_kerajinan'],
                'images'              => [$assets['prod_kerajinan']],
                'original_price'      => 485000,
                'discount_price'      => 412250,
                'discount_percentage' => 15,
                'promotion_type'      => 'product',
                'contact_person'      => 'Ibu Rahma',
                'contact_phone'       => '6281275100002',
                'contact_email'       => 'galerisongket@marketplacenagari.id',
                'location'            => 'Galeri Tenun Batu Hampar',
                'terms_conditions'    => 'Berlaku untuk pembelian minimal 1 helai selendang.',
                'start_date'          => now()->subDays(3),
                'end_date'            => now()->addDays(25),
                'status'              => 'active',
                'is_featured'         => true,
                'views'               => 194,
            ],
            'promo_madu' => [
                'category_id'         => $categories['promo_produk']->id,
                'user_id'             => $users['manager_rendang']->id,
                'title'               => 'Promo Sehat Alami: Madu Hutan + VCO Cold Pressed',
                'slug'                => 'promo-sehat-alami-madu-hutan-vco',
                'excerpt'             => 'Kombinasi madu hutan murni 500ml dan VCO 250ml dengan harga lebih hemat.',
                'description'         => '<p>Jaga daya tahan tubuh keluarga dengan produk alami langsung dari alam Nagari Batu Hampar. Dapatkan potongan harga spesial untuk pembelian paket Madu Hutan + VCO.</p>',
                'featured_image'      => $assets['prod_herbal'],
                'images'              => [$assets['prod_herbal']],
                'original_price'      => 197000,
                'discount_price'      => 175000,
                'discount_percentage' => 11,
                'promotion_type'      => 'package',
                'contact_person'      => 'Pengelola Madu Nagari',
                'contact_phone'       => '6281275100004',
                'contact_email'       => 'madunagari@marketplacenagari.id',
                'location'            => 'Nagari Batu Hampar',
                'terms_conditions'    => 'Stok terbatas setiap minggu sesuai hasil panen madu.',
                'start_date'          => now()->subDays(2),
                'end_date'            => now()->addDays(20),
                'status'              => 'active',
                'is_featured'         => false,
                'views'               => 132,
            ],
            'promo_expired' => [
                'category_id'         => $categories['promo_paket']->id,
                'user_id'             => $users['content_manager']->id,
                'title'               => 'Flash Sale Festival Nagari (Berakhir)',
                'slug'                => 'flash-sale-festival-nagari-berakhir',
                'excerpt'             => 'Contoh data promo yang sudah melewati masa berlaku untuk demo filter admin.',
                'description'         => '<p>Promo spesial dalam rangka Festival UMKM Nagari yang telah berakhir.</p>',
                'featured_image'      => $assets['promo'],
                'images'              => [$assets['promo']],
                'original_price'      => 150000,
                'discount_price'      => 105000,
                'discount_percentage' => 30,
                'promotion_type'      => 'event',
                'contact_person'      => 'Admin Marketplace Nagari',
                'contact_phone'       => '6281234567890',
                'contact_email'       => 'promo@marketplacenagari.id',
                'location'            => 'Lapangan Nagari Batu Hampar',
                'terms_conditions'    => 'Promo telah berakhir.',
                'start_date'          => now()->subDays(40),
                'end_date'            => now()->subDays(10),
                'status'              => 'expired',
                'is_featured'         => false,
                'views'               => 410,
            ],
        ];

        $promotions = [];
        foreach ($items as $key => $data) {
            $promotions[$key] = Promotion::updateOrCreate(['slug' => $data['slug']], $data);
        }

        self::$summary['Promotions (3 Aktif, 1 Expired)'] = count($promotions);

        return $promotions;
    }

    protected function seedOrders(array $users, array $catalogs): void
    {
        $ordersSpec = [
            [
                'order_number'         => 'ORD-DEMO-2026-0001',
                'user_id'              => $users['customer_1']->id,
                'customer_name'        => $users['customer_1']->name,
                'customer_email'       => $users['customer_1']->email,
                'customer_phone'       => '081234560001',
                'customer_address'     => 'Jl. Khatib Sulaiman No. 45, Padang Utara',
                'customer_city'        => 'Padang',
                'customer_postal_code' => '25136',
                'shipping_cost'        => 18000,
                'discount_amount'      => 10000,
                'status'               => 'success',
                'payment_method'       => 'midtrans',
                'transaction_id'       => 'TRX-DEMO-0001',
                'paid_at'              => now()->subDays(6),
                'tracking_status'      => 'pesanan selesai',
                'shipping_courier'     => 'JNE Reguler',
                'tracking_number'      => 'JNE8827162534ID',
                'tracking_notes'       => 'Paket diterima langsung oleh Budi Santoso.',
                'confirmed_at'         => now()->subDays(6)->addHours(1),
                'prepared_at'          => now()->subDays(5)->addHours(2),
                'shipped_at'           => now()->subDays(4),
                'completed_at'         => now()->subDays(2),
                'notes'                => 'Mohon bungkus rapi untuk oleh-oleh.',
                'items'                => [
                    [$catalogs['rendang_daging'], 2],
                    [$catalogs['kopi_arabika'], 1],
                ],
                'history'              => [
                    ['status' => 'menunggu konfirmasi', 'title' => 'Menunggu Konfirmasi', 'time' => now()->subDays(6)->format('Y-m-d H:i:s'), 'note' => 'Pesanan dibuat dan pembayaran Midtrans terverifikasi.', 'actor' => 'Sistem'],
                    ['status' => 'pesanan diterima', 'title' => 'Pesanan Diterima', 'time' => now()->subDays(6)->addHours(1)->format('Y-m-d H:i:s'), 'note' => 'Pesanan dikonfirmasi oleh penjual.', 'actor' => 'Uni Eli'],
                    ['status' => 'pesanan di siapkan', 'title' => 'Pesanan Disiapkan', 'time' => now()->subDays(5)->format('Y-m-d H:i:s'), 'note' => 'Produk sedang dikemas dengan bubble wrap.', 'actor' => 'Uni Eli'],
                    ['status' => 'pesanan di antar', 'title' => 'Pesanan Diantar', 'time' => now()->subDays(4)->format('Y-m-d H:i:s'), 'note' => 'Diserahkan ke kurir JNE Reguler.', 'actor' => 'Uni Eli', 'courier' => 'JNE Reguler', 'tracking_no' => 'JNE8827162534ID'],
                    ['status' => 'pesanan selesai', 'title' => 'Pesanan Selesai', 'time' => now()->subDays(2)->format('Y-m-d H:i:s'), 'note' => 'Paket telah diterima oleh pembeli.', 'actor' => 'Sistem'],
                ],
            ],
            [
                'order_number'         => 'ORD-DEMO-2026-0002',
                'user_id'              => $users['customer_1']->id,
                'customer_name'        => $users['customer_1']->name,
                'customer_email'       => $users['customer_1']->email,
                'customer_phone'       => '081234560001',
                'customer_address'     => 'Jl. Khatib Sulaiman No. 45, Padang Utara',
                'customer_city'        => 'Padang',
                'customer_postal_code' => '25136',
                'shipping_cost'        => 20000,
                'discount_amount'      => 0,
                'status'               => 'paid',
                'payment_method'       => 'midtrans',
                'transaction_id'       => 'TRX-DEMO-0002',
                'paid_at'              => now()->subDays(2),
                'tracking_status'      => 'pesanan di antar',
                'shipping_courier'     => 'J&T Express',
                'tracking_number'      => 'JP9912345678',
                'tracking_notes'       => 'Paket sedang dalam perjalanan menuju alamat tujuan.',
                'confirmed_at'         => now()->subDays(2)->addHours(1),
                'prepared_at'          => now()->subDays(1)->addHours(2),
                'shipped_at'           => now()->subHours(12),
                'completed_at'         => null,
                'notes'                => 'Tolong sertakan kartu ucapan.',
                'items'                => [
                    [$catalogs['songket_selendang'], 1],
                ],
                'history'              => [
                    ['status' => 'menunggu konfirmasi', 'title' => 'Menunggu Konfirmasi', 'time' => now()->subDays(2)->format('Y-m-d H:i:s'), 'note' => 'Pembayaran diterima.', 'actor' => 'Sistem'],
                    ['status' => 'pesanan diterima', 'title' => 'Pesanan Diterima', 'time' => now()->subDays(2)->addHours(1)->format('Y-m-d H:i:s'), 'note' => 'Pesanan diterima Galeri Tenun.', 'actor' => 'Ibu Rahma'],
                    ['status' => 'pesanan di siapkan', 'title' => 'Pesanan Disiapkan', 'time' => now()->subDays(1)->format('Y-m-d H:i:s'), 'note' => 'Sedang dikemas dengan kotak eksklusif.', 'actor' => 'Ibu Rahma'],
                    ['status' => 'pesanan di antar', 'title' => 'Pesanan Diantar', 'time' => now()->subHours(12)->format('Y-m-d H:i:s'), 'note' => 'Dalam pengiriman via J&T Express.', 'actor' => 'Ibu Rahma', 'courier' => 'J&T Express', 'tracking_no' => 'JP9912345678'],
                ],
            ],
            [
                'order_number'         => 'ORD-DEMO-2026-0003',
                'user_id'              => $users['customer_2']->id,
                'customer_name'        => $users['customer_2']->name,
                'customer_email'       => $users['customer_2']->email,
                'customer_phone'       => '081234560002',
                'customer_address'     => 'Jl. Sudirman No. 18, Bukittinggi',
                'customer_city'        => 'Bukittinggi',
                'customer_postal_code' => '26113',
                'shipping_cost'        => 15000,
                'discount_amount'      => 0,
                'status'               => 'paid',
                'payment_method'       => 'midtrans',
                'transaction_id'       => 'TRX-DEMO-0003',
                'paid_at'              => now()->subDay(),
                'tracking_status'      => 'pesanan di siapkan',
                'shipping_courier'     => 'SiCepat REG',
                'tracking_number'      => null,
                'tracking_notes'       => 'Pesanan sedang dikemas oleh tim UMKM.',
                'confirmed_at'         => now()->subHours(18),
                'prepared_at'          => now()->subHours(6),
                'shipped_at'           => null,
                'completed_at'         => null,
                'notes'                => 'Kopi tolong digiling halus.',
                'items'                => [
                    [$catalogs['kopi_arabika'], 2],
                    [$catalogs['kulit_manis'], 1],
                ],
                'history'              => [
                    ['status' => 'menunggu konfirmasi', 'title' => 'Menunggu Konfirmasi', 'time' => now()->subDay()->format('Y-m-d H:i:s'), 'note' => 'Pesanan masuk.', 'actor' => 'Sistem'],
                    ['status' => 'pesanan diterima', 'title' => 'Pesanan Diterima', 'time' => now()->subHours(18)->format('Y-m-d H:i:s'), 'note' => 'Pesanan dikonfirmasi Pak Hendra.', 'actor' => 'Pak Hendra'],
                    ['status' => 'pesanan di siapkan', 'title' => 'Pesanan Disiapkan', 'time' => now()->subHours(6)->format('Y-m-d H:i:s'), 'note' => 'Kopi sedang digiling dan dikemas.', 'actor' => 'Pak Hendra'],
                ],
            ],
            [
                'order_number'         => 'ORD-DEMO-2026-0004',
                'user_id'              => $users['customer_2']->id,
                'customer_name'        => $users['customer_2']->name,
                'customer_email'       => $users['customer_2']->email,
                'customer_phone'       => '081234560002',
                'customer_address'     => 'Jorong Pasar Baru, Nagari Batu Hampar',
                'customer_city'        => 'Pesisir Selatan',
                'customer_postal_code' => '25654',
                'shipping_cost'        => 0,
                'discount_amount'      => 0,
                'status'               => 'pending',
                'payment_method'       => 'cod',
                'transaction_id'       => null,
                'paid_at'              => null,
                'tracking_status'      => 'pesanan diterima',
                'shipping_courier'     => 'Kurir Lokal Nagari',
                'tracking_number'      => null,
                'tracking_notes'       => 'Pesanan COD diterima, siap diantar sore ini.',
                'confirmed_at'         => now()->subHours(3),
                'prepared_at'          => null,
                'shipped_at'           => null,
                'completed_at'         => null,
                'notes'                => 'Bayar di tempat saat kurir tiba.',
                'items'                => [
                    [$catalogs['madu_hutan'], 1],
                    [$catalogs['vco_kelapa'], 2],
                ],
                'history'              => [
                    ['status' => 'menunggu konfirmasi', 'title' => 'Menunggu Konfirmasi', 'time' => now()->subHours(5)->format('Y-m-d H:i:s'), 'note' => 'Pesanan COD dibuat.', 'actor' => 'Sistem'],
                    ['status' => 'pesanan diterima', 'title' => 'Pesanan Diterima', 'time' => now()->subHours(3)->format('Y-m-d H:i:s'), 'note' => 'Pesanan COD dikonfirmasi penjual.', 'actor' => 'Uni Eli'],
                ],
            ],
            [
                'order_number'         => 'ORD-DEMO-2026-0005',
                'user_id'              => $users['customer_3']->id,
                'customer_name'        => $users['customer_3']->name,
                'customer_email'       => $users['customer_3']->email,
                'customer_phone'       => '081234560003',
                'customer_address'     => 'Jl. Pemuda No. 88, Painan',
                'customer_city'        => 'Pesisir Selatan',
                'customer_postal_code' => '25611',
                'shipping_cost'        => 12000,
                'discount_amount'      => 0,
                'status'               => 'pending',
                'payment_method'       => 'midtrans',
                'transaction_id'       => null,
                'paid_at'              => null,
                'tracking_status'      => 'menunggu konfirmasi',
                'shipping_courier'     => null,
                'tracking_number'      => null,
                'tracking_notes'       => 'Menunggu pembayaran dari pembeli.',
                'confirmed_at'         => null,
                'prepared_at'          => null,
                'shipped_at'           => null,
                'completed_at'         => null,
                'notes'                => null,
                'items'                => [
                    [$catalogs['rendang_paru'], 2],
                    [$catalogs['peci_songket'], 1],
                ],
                'history'              => [
                    ['status' => 'menunggu konfirmasi', 'title' => 'Menunggu Konfirmasi', 'time' => now()->subHours(2)->format('Y-m-d H:i:s'), 'note' => 'Pesanan dibuat, menunggu pembayaran.', 'actor' => 'Sistem'],
                ],
            ],
            [
                'order_number'         => 'ORD-DEMO-2026-0006',
                'user_id'              => $users['customer_3']->id,
                'customer_name'        => $users['customer_3']->name,
                'customer_email'       => $users['customer_3']->email,
                'customer_phone'       => '081234560003',
                'customer_address'     => 'Jl. Pemuda No. 88, Painan',
                'customer_city'        => 'Pesisir Selatan',
                'customer_postal_code' => '25611',
                'shipping_cost'        => 12000,
                'discount_amount'      => 0,
                'status'               => 'cancelled',
                'payment_method'       => 'cod',
                'transaction_id'       => null,
                'paid_at'              => null,
                'tracking_status'      => 'dibatalkan',
                'shipping_courier'     => null,
                'tracking_number'      => null,
                'tracking_notes'       => 'Dibatalkan atas permintaan pembeli karena perubahan alamat.',
                'confirmed_at'         => null,
                'prepared_at'          => null,
                'shipped_at'           => null,
                'completed_at'         => null,
                'notes'                => 'Salah pilih jumlah pesanan.',
                'items'                => [
                    [$catalogs['tas_anyaman'], 1],
                ],
                'history'              => [
                    ['status' => 'menunggu konfirmasi', 'title' => 'Menunggu Konfirmasi', 'time' => now()->subDays(3)->format('Y-m-d H:i:s'), 'note' => 'Pesanan dibuat.', 'actor' => 'Sistem'],
                    ['status' => 'dibatalkan', 'title' => 'Dibatalkan', 'time' => now()->subDays(3)->addHours(2)->format('Y-m-d H:i:s'), 'note' => 'Dibatalkan oleh admin atas permintaan pembeli.', 'actor' => 'Staf Admin Nagari'],
                ],
            ],
        ];

        foreach ($ordersSpec as $spec) {
            $subtotal = 0;
            foreach ($spec['items'] as [$catalog, $qty]) {
                $subtotal += ($catalog->price * $qty);
            }
            $totalAmount = max(0, $subtotal + $spec['shipping_cost'] - $spec['discount_amount']);

            $order = Order::updateOrCreate(
                ['order_number' => $spec['order_number']],
                [
                    'user_id'              => $spec['user_id'],
                    'customer_name'        => $spec['customer_name'],
                    'customer_email'       => $spec['customer_email'],
                    'customer_phone'       => $spec['customer_phone'],
                    'customer_address'     => $spec['customer_address'],
                    'customer_city'        => $spec['customer_city'],
                    'customer_postal_code' => $spec['customer_postal_code'],
                    'subtotal'             => $subtotal,
                    'tax'                  => 0,
                    'shipping_cost'        => $spec['shipping_cost'],
                    'discount_amount'      => $spec['discount_amount'],
                    'total_amount'         => $totalAmount,
                    'status'               => $spec['status'],
                    'payment_method'       => $spec['payment_method'],
                    'transaction_id'       => $spec['transaction_id'],
                    'notes'                => $spec['notes'],
                    'paid_at'              => $spec['paid_at'],
                    'tracking_status'      => $spec['tracking_status'],
                    'shipping_courier'     => $spec['shipping_courier'],
                    'tracking_number'      => $spec['tracking_number'],
                    'tracking_notes'       => $spec['tracking_notes'],
                    'status_history'       => $spec['history'],
                    'confirmed_at'         => $spec['confirmed_at'],
                    'prepared_at'          => $spec['prepared_at'],
                    'shipped_at'           => $spec['shipped_at'],
                    'completed_at'         => $spec['completed_at'],
                ]
            );

            // Reset order items agar tidak duplikat saat seeder dijalankan ulang
            $order->items()->delete();
            foreach ($spec['items'] as [$catalog, $qty]) {
                OrderItem::create([
                    'order_id'      => $order->id,
                    'catalog_id'    => $catalog->id,
                    'product_name'  => $catalog->name,
                    'product_price' => $catalog->price,
                    'quantity'      => $qty,
                    'subtotal'      => $catalog->price * $qty,
                ]);
            }

            self::$demoOrders[] = [
                'Order Number' => $order->order_number,
                'Pembayaran'   => strtoupper($order->payment_method) . ' (' . $order->status . ')',
                'Tracking'     => $order->tracking_status,
                'Total'        => 'Rp ' . number_format($order->total_amount, 0, ',', '.'),
            ];
        }

        self::$summary['Orders & Order Items'] = count($ordersSpec);
    }

    protected function seedReviews(array $catalogs, array $promotions): void
    {
        $reviews = [
            // Approved Catalog Reviews
            [
                'reviewable_type'      => Catalog::class,
                'reviewable_id'        => $catalogs['rendang_daging']->id,
                'reviewer_name'        => 'Budi Santoso',
                'reviewer_email'       => 'budi@pelanggan.id',
                'rating'               => 5,
                'comment'              => 'Rendangnya empuk sekali dan bumbunya meresap sampai ke dalam! Kemasan vakum aman sampai ke Padang. Pasti pesan lagi.',
                'status'               => Review::STATUS_APPROVED,
                'helpful_count'        => 12,
                'is_verified_purchase' => true,
            ],
            [
                'reviewable_type'      => Catalog::class,
                'reviewable_id'        => $catalogs['rendang_daging']->id,
                'reviewer_name'        => 'Dewi Lestari',
                'reviewer_email'       => 'dewi.lestari@example.com',
                'rating'               => 5,
                'comment'              => 'Cita rasa asli Minang, tidak terlalu pedas sehingga anak-anak juga suka. Pengiriman lewat Marketplace Nagari cepat.',
                'status'               => Review::STATUS_APPROVED,
                'helpful_count'        => 7,
                'is_verified_purchase' => true,
            ],
            [
                'reviewable_type'      => Catalog::class,
                'reviewable_id'        => $catalogs['kopi_arabika']->id,
                'reviewer_name'        => 'Rizky Pratama',
                'reviewer_email'       => 'rizky.p@example.com',
                'rating'               => 5,
                'comment'              => 'Aroma kopinya wangi banget pas baru dibuka. Roasting-nya pas untuk seduh V60 maupun tubruk.',
                'status'               => Review::STATUS_APPROVED,
                'helpful_count'        => 9,
                'is_verified_purchase' => true,
            ],
            [
                'reviewable_type'      => Catalog::class,
                'reviewable_id'        => $catalogs['songket_selendang']->id,
                'reviewer_name'        => 'Nadia Putri',
                'reviewer_email'       => 'nadia.putri@example.com',
                'rating'               => 5,
                'comment'              => 'Tenunannya sangat halus dan benang emasnya berkilau elegan. Sangat bangga dengan karya pengrajin Nagari.',
                'status'               => Review::STATUS_APPROVED,
                'helpful_count'        => 5,
                'is_verified_purchase' => true,
            ],
            [
                'reviewable_type'      => Catalog::class,
                'reviewable_id'        => $catalogs['madu_hutan']->id,
                'reviewer_name'        => 'Siti Aminah',
                'reviewer_email'       => 'siti@pelanggan.id',
                'rating'               => 4,
                'comment'              => 'Madu murni asli, rasa manis alaminya khas hutan. Kemasan botol kaca aman dilapisi bubble wrap tebal.',
                'status'               => Review::STATUS_APPROVED,
                'helpful_count'        => 4,
                'is_verified_purchase' => true,
            ],
            // Approved Promotion Review
            [
                'reviewable_type'      => Promotion::class,
                'reviewable_id'        => $promotions['promo_rendang_paket']->id,
                'reviewer_name'        => 'Budi Santoso',
                'reviewer_email'       => 'budi@pelanggan.id',
                'rating'               => 5,
                'comment'              => 'Paket bundling ini super hemat! Dapat rendang dan kopi sekaligus dengan kualitas terbaik.',
                'status'               => Review::STATUS_APPROVED,
                'helpful_count'        => 6,
                'is_verified_purchase' => true,
            ],
            // Pending Reviews (untuk demo moderasi admin)
            [
                'reviewable_type'      => Catalog::class,
                'reviewable_id'        => $catalogs['rendang_paru']->id,
                'reviewer_name'        => 'Fajar Nugroho',
                'reviewer_email'       => 'fajar.n@example.com',
                'rating'               => 4,
                'comment'              => 'Parunya renyah dan tidak bau amis. Menunggu ulasan ini disetujui admin.',
                'status'               => Review::STATUS_PENDING,
                'helpful_count'        => 0,
                'is_verified_purchase' => false,
            ],
            // Rejected Review (untuk demo moderasi admin)
            [
                'reviewable_type'      => Catalog::class,
                'reviewable_id'        => $catalogs['kopi_robusta']->id,
                'reviewer_name'        => 'Akun Spam Demo',
                'reviewer_email'       => 'spam@example.com',
                'rating'               => 1,
                'comment'              => 'Contoh ulasan spam yang ditolak oleh moderator.',
                'status'               => Review::STATUS_REJECTED,
                'admin_notes'          => 'Terdeteksi sebagai komentar tidak relevan / spam.',
                'helpful_count'        => 0,
                'is_verified_purchase' => false,
            ],
        ];

        foreach ($reviews as $review) {
            Review::updateOrCreate(
                [
                    'reviewable_type' => $review['reviewable_type'],
                    'reviewable_id'   => $review['reviewable_id'],
                    'reviewer_email'  => $review['reviewer_email'],
                    'status'          => $review['status'],
                ],
                $review
            );
        }

        self::$summary['Reviews (6 Approved, 1 Pending, 1 Rejected)'] = count($reviews);
    }

    protected function seedNews(array $categories, array $users, array $assets): void
    {
        $articles = [
            [
                'category_id'      => $categories['news_umum']->id,
                'user_id'          => $users['content_manager']->id,
                'title'            => 'Peluncuran Resmi Marketplace Nagari Batu Hampar untuk Digitalisasi UMKM',
                'slug'             => 'peluncuran-resmi-marketplace-nagari-batu-hampar',
                'excerpt'          => 'Marketplace Nagari Batu Hampar resmi diluncurkan sebagai wadah pemasaran digital terpadu bagi seluruh pelaku UMKM lokal.',
                'content'          => '<p>Pemerintah Nagari Batu Hampar bersama pengelola ekonomi lokal resmi meluncurkan <strong>Marketplace Nagari Batu Hampar</strong>. Platform ini hadir untuk mempermudah masyarakat dan wisatawan mendapatkan produk asli daerah secara daring.</p><p>Melalui fitur katalog terintegrasi, pembayaran online Midtrans, opsi bayar di tempat (COD), serta pelacakan pesanan real-time, diharapkan omzet pelaku UMKM meningkat secara signifikan.</p>',
                'featured_image'   => $assets['news'],
                'status'           => 'published',
                'is_featured'      => true,
                'views'            => 520,
                'published_at'     => now()->subDays(12),
                'meta_title'       => 'Peluncuran Marketplace Nagari Batu Hampar',
                'meta_description' => 'Digitalisasi UMKM melalui platform Marketplace Nagari Batu Hampar.',
                'meta_keywords'    => 'marketplace nagari, umkm, batu hampar',
            ],
            [
                'category_id'      => $categories['news_kegiatan']->id,
                'user_id'          => $users['editor']->id,
                'title'            => 'Pelatihan Foto Produk & Kemasan Modern Bagi 30 Pelaku UMKM Nagari',
                'slug'             => 'pelatihan-foto-produk-kemasan-modern-umkm-nagari',
                'excerpt'          => 'Sebanyak 30 pelaku UMKM mengikuti pelatihan teknik foto produk dan pengemasan higienis agar makin menarik di etalase digital.',
                'content'          => '<p>Pengelola Marketplace Nagari menyelenggarakan workshop fotografi produk menggunakan ponsel pintar serta standar pengemasan aman kirim. Kegiatan ini bertujuan meningkatkan daya saing produk lokal di pasar daring.</p><p>Peserta langsung mempraktikkan cara menata pencahayaan dan menulis deskripsi produk yang informatif.</p>',
                'featured_image'   => $assets['gallery_2'],
                'status'           => 'published',
                'is_featured'      => true,
                'views'            => 315,
                'published_at'     => now()->subDays(8),
                'meta_title'       => 'Pelatihan Foto Produk UMKM Nagari',
                'meta_description' => 'Workshop peningkatan kualitas visual produk UMKM di Marketplace Nagari.',
                'meta_keywords'    => 'pelatihan umkm, foto produk, marketplace nagari',
            ],
            [
                'category_id'      => $categories['news_kegiatan']->id,
                'user_id'          => $users['content_manager']->id,
                'title'            => 'Kopi Arabika Bukit Barisan Tembus Pesanan Hingga Luar Provinsi',
                'slug'             => 'kopi-arabika-bukit-barisan-tembus-luar-provinsi',
                'excerpt'          => 'Produk kopi petik merah binaan Marketplace Nagari kini rutin dikirim ke Jakarta, Bandung, dan Pekanbaru.',
                'content'          => '<p>Sejak bergabung di Marketplace Nagari, penjualan Kopi Arabika Bukit Barisan mengalami peningkatan hingga 65%. Pembeli dari luar Sumatera Barat kini dapat memesan langsung dan memantau status pengiriman melalui fitur lacak pesanan.</p>',
                'featured_image'   => $assets['umkm_kopi'],
                'status'           => 'published',
                'is_featured'      => false,
                'views'            => 248,
                'published_at'     => now()->subDays(5),
                'meta_title'       => 'Kopi Arabika Bukit Barisan Tembus Pasar Nasional',
                'meta_description' => 'Kisah sukses UMKM kopi lokal di Marketplace Nagari.',
                'meta_keywords'    => 'kopi arabika, umkm sukses, marketplace nagari',
            ],
            [
                'category_id'      => $categories['news_pengumuman']->id,
                'user_id'          => $users['super_admin']->id,
                'title'            => 'Pendaftaran Mitra UMKM Baru Gelombang II Kini Dibuka Secara Online',
                'slug'             => 'pendaftaran-mitra-umkm-baru-gelombang-ii',
                'excerpt'          => 'Pelaku usaha di Nagari Batu Hampar kini dapat mendaftarkan tokonya langsung melalui menu Daftar UMKM di website.',
                'content'          => '<p>Marketplace Nagari membuka kesempatan bagi seluruh pelaku usaha kuliner, kerajinan, pertanian, dan jasa di Nagari Batu Hampar untuk bergabung sebagai mitra resmi. Cukup buat akun pelanggan, lalu isi formulir pendaftaran UMKM dan tunggu verifikasi admin.</p>',
                'featured_image'   => $assets['hero_1'],
                'status'           => 'published',
                'is_featured'      => false,
                'views'            => 410,
                'published_at'     => now()->subDays(2),
                'meta_title'       => 'Pendaftaran Mitra UMKM Gelombang II',
                'meta_description' => 'Cara mendaftar menjadi mitra UMKM di Marketplace Nagari.',
                'meta_keywords'    => 'daftar umkm, mitra marketplace nagari',
            ],
            [
                'category_id'      => $categories['news_umum']->id,
                'user_id'          => $users['editor']->id,
                'title'            => 'Draf: Rencana Bazar Akbar Akhir Tahun Marketplace Nagari',
                'slug'             => 'draf-rencana-bazar-akbar-akhir-tahun',
                'excerpt'          => 'Artikel draf untuk memperagakan status draft dan fitur publish/preview di panel admin.',
                'content'          => '<p>Artikel ini masih berstatus draf dan hanya tampil di panel admin atau halaman preview sebelum dipublikasikan.</p>',
                'featured_image'   => $assets['news'],
                'status'           => 'draft',
                'is_featured'      => false,
                'views'            => 0,
                'published_at'     => null,
                'meta_title'       => 'Draf Bazar Akbar Marketplace Nagari',
                'meta_description' => 'Draf berita bazar akhir tahun.',
                'meta_keywords'    => 'bazar, marketplace nagari',
            ],
        ];

        foreach ($articles as $article) {
            News::updateOrCreate(['slug' => $article['slug']], $article);
        }

        self::$summary['News (4 Published, 1 Draft)'] = count($articles);
    }

    protected function seedReports(array $categories, array $users, array $assets): void
    {
        $reports = [
            [
                'category_id'  => $categories['report_keuangan']->id,
                'user_id'      => $users['super_admin']->id,
                'title'        => 'Laporan Keuangan Triwulan I Tahun 2026 Marketplace Nagari',
                'slug'         => 'laporan-keuangan-q1-2026-marketplace-nagari',
                'description'  => 'Ringkasan arus kas, total transaksi UMKM, dan realisasi anggaran operasional Triwulan I 2026.',
                'type'         => 'financial',
                'period'       => 'Q1-2026',
                'year'         => 2026,
                'quarter'      => 1,
                'file_path'    => $assets['report_file'],
                'file_type'    => 'txt',
                'file_size'    => $assets['report_size'],
                'cover_image'  => $assets['news'],
                'content'      => '<p>Laporan ini menyajikan rincian transaksi penjualan UMKM, biaya operasional platform, dan kontribusi pendapatan nagari selama periode Januari–Maret 2026 secara transparan.</p>',
                'status'       => 'published',
                'downloads'    => 64,
                'published_at' => now()->subDays(30),
            ],
            [
                'category_id'  => $categories['report_kegiatan']->id,
                'user_id'      => $users['content_manager']->id,
                'title'        => 'Laporan Kegiatan Pembinaan & Digitalisasi UMKM Semester I 2026',
                'slug'         => 'laporan-kegiatan-pembinaan-umkm-semester-1-2026',
                'description'  => 'Rekapitulasi pelatihan, pendampingan pemasaran, dan pertumbuhan jumlah mitra UMKM aktif.',
                'type'         => 'activity',
                'period'       => 'Sem-1-2026',
                'year'         => 2026,
                'quarter'      => 2,
                'file_path'    => $assets['report_file'],
                'file_type'    => 'txt',
                'file_size'    => $assets['report_size'],
                'cover_image'  => $assets['gallery_2'],
                'content'      => '<p>Selama Semester I 2026, Marketplace Nagari telah melaksanakan 4 kali pelatihan digital marketing, 2 kali bazar nagari, serta kurasi produk untuk seluruh mitra UMKM.</p>',
                'status'       => 'published',
                'downloads'    => 42,
                'published_at' => now()->subDays(15),
            ],
            [
                'category_id'  => $categories['report_keuangan']->id,
                'user_id'      => $users['super_admin']->id,
                'title'        => 'Laporan Tahunan Pengelolaan Marketplace Nagari 2025',
                'slug'         => 'laporan-tahunan-marketplace-nagari-2025',
                'description'  => 'Laporan pertanggungjawaban tahunan penuh tahun buku 2025 untuk keterbukaan informasi publik.',
                'type'         => 'annual',
                'period'       => '2025',
                'year'         => 2025,
                'quarter'      => null,
                'file_path'    => $assets['report_file'],
                'file_type'    => 'txt',
                'file_size'    => $assets['report_size'],
                'cover_image'  => $assets['hero_2'],
                'content'      => '<p>Dokumen pertanggungjawaban tahunan mencakup capaian transaksi, evaluasi program kerja, serta rencana pengembangan layanan Marketplace Nagari tahun berikutnya.</p>',
                'status'       => 'published',
                'downloads'    => 118,
                'published_at' => now()->subDays(90),
            ],
            [
                'category_id'  => $categories['report_kegiatan']->id,
                'user_id'      => $users['editor']->id,
                'title'        => 'Draf Laporan Bulanan Operasional Marketplace Nagari',
                'slug'         => 'draf-laporan-bulanan-operasional-marketplace-nagari',
                'description'  => 'Contoh laporan berstatus draft untuk demo alur publikasi di panel admin.',
                'type'         => 'monthly',
                'period'       => 'Des-2026',
                'year'         => 2026,
                'month'        => 12,
                'file_path'    => $assets['report_file'],
                'file_type'    => 'txt',
                'file_size'    => $assets['report_size'],
                'cover_image'  => $assets['news'],
                'content'      => '<p>Draf laporan bulanan yang sedang menunggu verifikasi sebelum dipublikasikan.</p>',
                'status'       => 'draft',
                'downloads'    => 0,
                'published_at' => null,
            ],
        ];

        foreach ($reports as $report) {
            Report::updateOrCreate(['slug' => $report['slug']], $report);
        }

        self::$summary['Reports (3 Published, 1 Draft)'] = count($reports);
    }

    protected function seedGalleries(array $users, array $assets): void
    {
        $galleries = [
            [
                'user_id'      => $users['content_manager']->id,
                'title'        => 'Etalase Produk Unggulan Marketplace Nagari',
                'description'  => 'Koleksi produk kuliner, kopi, dan kerajinan unggulan karya masyarakat Nagari Batu Hampar.',
                'file_path'    => $assets['gallery_1'],
                'file_type'    => 'image',
                'mime_type'    => 'image/svg+xml',
                'file_size'    => 1024,
                'type'         => 'product',
                'album'        => 'Produk UMKM',
                'taken_date'   => now()->subDays(20)->toDateString(),
                'photographer' => 'Tim Media Nagari',
                'location'     => 'Galeri Marketplace Nagari',
                'is_featured'  => true,
                'order'        => 1,
                'views'        => 180,
            ],
            [
                'user_id'      => $users['content_manager']->id,
                'title'        => 'Pelatihan Foto Produk & Pemasaran Digital',
                'description'  => 'Suasana pelatihan pemasaran daring bagi pelaku UMKM Nagari Batu Hampar.',
                'file_path'    => $assets['gallery_2'],
                'file_type'    => 'image',
                'mime_type'    => 'image/svg+xml',
                'file_size'    => 1024,
                'type'         => 'activity',
                'album'        => 'Kegiatan Nagari',
                'taken_date'   => now()->subDays(14)->toDateString(),
                'photographer' => 'Tim Media Nagari',
                'location'     => 'Balai Nagari Batu Hampar',
                'is_featured'  => true,
                'order'        => 2,
                'views'        => 145,
            ],
            [
                'user_id'      => $users['manager_rendang']->id,
                'title'        => 'Proses Memasak Rendang Tradisional',
                'description'  => 'Proses pengolahan rendang daging sapi dengan rempah alami di Dapur Rendang Uni Eli.',
                'file_path'    => $assets['umkm_rendang'],
                'file_type'    => 'image',
                'mime_type'    => 'image/svg+xml',
                'file_size'    => 1024,
                'type'         => 'product',
                'album'        => 'Produk UMKM',
                'taken_date'   => now()->subDays(10)->toDateString(),
                'photographer' => 'Uni Eli',
                'location'     => 'Dapur Rendang Uni Eli',
                'is_featured'  => true,
                'order'        => 3,
                'views'        => 210,
            ],
            [
                'user_id'      => $users['manager_songket']->id,
                'title'        => 'Menenun Songket Benang Emas ATBM',
                'description'  => 'Pengrajin sedang menenun motif Pucuak Rabuang pada alat tenun tradisional.',
                'file_path'    => $assets['umkm_songket'],
                'file_type'    => 'image',
                'mime_type'    => 'image/svg+xml',
                'file_size'    => 1024,
                'type'         => 'activity',
                'album'        => 'Kerajinan Tradisional',
                'taken_date'   => now()->subDays(7)->toDateString(),
                'photographer' => 'Ibu Rahma',
                'location'     => 'Galeri Tenun Batu Hampar',
                'is_featured'  => false,
                'order'        => 4,
                'views'        => 130,
            ],
            [
                'user_id'      => $users['manager_kopi']->id,
                'title'        => 'Panen Kopi Petik Merah Bukit Barisan',
                'description'  => 'Petani memilih buah kopi matang sempurna untuk menjaga cita rasa kopi arabika nagari.',
                'file_path'    => $assets['umkm_kopi'],
                'file_type'    => 'image',
                'mime_type'    => 'image/svg+xml',
                'file_size'    => 1024,
                'type'         => 'activity',
                'album'        => 'Pertanian Nagari',
                'taken_date'   => now()->subDays(4)->toDateString(),
                'photographer' => 'Pak Hendra',
                'location'     => 'Perkebunan Bukit Barisan',
                'is_featured'  => false,
                'order'        => 5,
                'views'        => 115,
            ],
        ];

        foreach ($galleries as $gallery) {
            Gallery::updateOrCreate(
                ['title' => $gallery['title']],
                $gallery
            );
        }

        self::$summary['Galleries'] = count($galleries);
    }

    protected function seedTeamMembers(array $assets): void
    {
        $members = [
            [
                'name'      => 'H. Syamsul Bahri',
                'position'  => 'Direktur Marketplace Nagari',
                'division'  => 'Pimpinan',
                'bio'       => 'Memimpin arah strategis pengembangan ekonomi digital dan kemitraan UMKM di Nagari Batu Hampar.',
                'photo'     => $assets['team'],
                'email'     => 'direktur@marketplacenagari.id',
                'phone'     => '081275101001',
                'order'     => 1,
                'is_active' => true,
            ],
            [
                'name'      => 'Yuliana Sari, S.E.',
                'position'  => 'Bendahara & Transparansi Keuangan',
                'division'  => 'Keuangan',
                'bio'       => 'Mengelola pencatatan keuangan, rekonsiliasi pembayaran, serta penyusunan laporan transparansi publik.',
                'photo'     => $assets['team'],
                'email'     => 'keuangan@marketplacenagari.id',
                'phone'     => '081275101002',
                'order'     => 2,
                'is_active' => true,
            ],
            [
                'name'      => 'Rahmat Hidayat, S.Kom.',
                'position'  => 'Koordinator Platform Digital & UMKM',
                'division'  => 'Teknologi & Kemitraan',
                'bio'       => 'Mendampingi onboarding pelaku UMKM, pengelolaan katalog produk, dan layanan operasional website.',
                'photo'     => $assets['team'],
                'email'     => 'teknologi@marketplacenagari.id',
                'phone'     => '081275101003',
                'order'     => 3,
                'is_active' => true,
            ],
            [
                'name'      => 'Fitriani, S.I.Kom.',
                'position'  => 'Kepala Pemasaran & Publikasi',
                'division'  => 'Pemasaran',
                'bio'       => 'Mengelola kampanye promosi produk unggulan, berita kegiatan, serta komunikasi dengan pelanggan.',
                'photo'     => $assets['team'],
                'email'     => 'pemasaran@marketplacenagari.id',
                'phone'     => '081275101004',
                'order'     => 4,
                'is_active' => true,
            ],
        ];

        foreach ($members as $member) {
            TeamMember::updateOrCreate(['email' => $member['email']], $member);
        }

        self::$summary['Team Members'] = count($members);
    }

    protected function seedContacts(array $users): void
    {
        $contacts = [
            [
                'name'       => 'Ahmad Fauzi',
                'email'      => 'ahmad.fauzi@example.com',
                'phone'      => '081365441122',
                'subject'    => 'Pemesanan Rendang dalam Jumlah Besar untuk Acara',
                'message'    => 'Halo admin Marketplace Nagari, apakah bisa memesan 25 pack Rendang Daging untuk acara kantor minggu depan? Mohon info diskon grosirnya.',
                'status'     => 'new',
                'reply'      => null,
                'replied_at' => null,
                'replied_by' => null,
            ],
            [
                'name'       => 'Lina Marlina',
                'email'      => 'lina.marlina@example.com',
                'phone'      => '085274118899',
                'subject'    => 'Cara Mendaftar Sebagai Mitra UMKM Kerajinan',
                'message'    => 'Saya pengrajin sulaman di Jorong Koto Tinggi. Dokumen apa saja yang perlu disiapkan untuk mendaftar di Marketplace Nagari?',
                'status'     => 'read',
                'reply'      => null,
                'replied_at' => null,
                'replied_by' => null,
            ],
            [
                'name'       => 'Budi Santoso',
                'email'      => 'budi@pelanggan.id',
                'phone'      => '081234560001',
                'subject'    => 'Konfirmasi Pengiriman Pesanan ORD-DEMO-2026-0001',
                'message'    => 'Terima kasih, paket rendang dan kopi sudah saya terima dengan sangat baik dan rapi.',
                'status'     => 'replied',
                'reply'      => 'Sama-sama Bapak Budi! Terima kasih telah mendukung UMKM lokal melalui Marketplace Nagari Batu Hampar.',
                'replied_at' => now()->subDay(),
                'replied_by' => $users['admin']->id,
            ],
        ];

        foreach ($contacts as $contact) {
            Contact::updateOrCreate(
                ['email' => $contact['email'], 'subject' => $contact['subject']],
                $contact
            );
        }

        self::$summary['Contacts (New, Read, Replied)'] = count($contacts);
    }
}
