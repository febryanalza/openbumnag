<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\CacheService;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Controller untuk mengatur semua konten halaman depan website.
 * Best Practice: 
 * - Memisahkan pengaturan homepage dari setting umum
 * - Mendukung multiple hero images dengan ordering
 * - Semua teks dapat diedit secara dinamis
 * - Cache otomatis di-clear saat ada perubahan
 */
class HomepageSettingController extends Controller
{
    protected ImageService $imageService;

    public function __construct(ImageService $imageService)
    {
        $this->imageService = $imageService;
}
    /**
     * Homepage setting sections with their keys and labels
     */
    protected array $sections = [
        'hero' => [
            'label' => 'Hero Section',
            'icon' => 'photo',
            'settings' => [
                'hero_title' => ['label' => 'Judul Hero', 'type' => 'text', 'placeholder' => 'Selamat Datang di'],
                'hero_subtitle' => ['label' => 'Sub Judul Hero', 'type' => 'text', 'placeholder' => 'Batu Hampar'],
                'hero_description' => ['label' => 'Deskripsi Hero', 'type' => 'textarea', 'placeholder' => 'Marketplace Nagari yang berkomitmen untuk kesejahteraan masyarakat'],
                'hero_cta_primary_text' => ['label' => 'Teks Tombol Utama', 'type' => 'text', 'placeholder' => 'Jelajahi Produk'],
                'hero_cta_primary_link' => ['label' => 'Link Tombol Utama', 'type' => 'text', 'placeholder' => '/katalog'],
                'hero_cta_secondary_text' => ['label' => 'Teks Tombol Sekunder', 'type' => 'text', 'placeholder' => 'Tentang Kami'],
                'hero_cta_secondary_link' => ['label' => 'Link Tombol Sekunder', 'type' => 'text', 'placeholder' => '/tentang'],
                'hero_autoplay_duration' => ['label' => 'Durasi Slide (ms)', 'type' => 'number', 'placeholder' => '5000'],
                'hero_max_slides' => ['label' => 'Maksimal Gambar Slider', 'type' => 'number', 'placeholder' => '5'],
            ],
        ],
        'about' => [
            'label' => 'Unit Usaha Section',
            'icon' => 'building-office',
            'settings' => [
                'about_title' => ['label' => 'Judul Section', 'type' => 'text', 'placeholder' => 'Unit Usaha Kami'],
                'about_description' => ['label' => 'Deskripsi Section', 'type' => 'textarea', 'placeholder' => 'Berbagai unit usaha yang kami kelola'],
                'about_cta_text' => ['label' => 'Teks Tombol', 'type' => 'text', 'placeholder' => 'Lihat Semua Unit Usaha'],
            ],
        ],
        'news' => [
            'label' => 'Berita Section',
            'icon' => 'newspaper',
            'settings' => [
                'news_title' => ['label' => 'Judul Section', 'type' => 'text', 'placeholder' => 'Berita Terbaru'],
                'news_description' => ['label' => 'Deskripsi Section', 'type' => 'textarea', 'placeholder' => 'Informasi dan update terkini'],
                'news_homepage_limit' => ['label' => 'Jumlah Berita Ditampilkan', 'type' => 'number', 'placeholder' => '6'],
                'news_cta_text' => ['label' => 'Teks Tombol', 'type' => 'text', 'placeholder' => 'Lihat Semua Berita'],
            ],
        ],
        'reports' => [
            'label' => 'Laporan Section',
            'icon' => 'document-chart-bar',
            'settings' => [
                'reports_title' => ['label' => 'Judul Section', 'type' => 'text', 'placeholder' => 'Laporan & Transparansi'],
                'reports_description' => ['label' => 'Deskripsi Section', 'type' => 'textarea', 'placeholder' => 'Laporan keuangan dan kegiatan'],
                'reports_homepage_limit' => ['label' => 'Jumlah Laporan Ditampilkan', 'type' => 'number', 'placeholder' => '6'],
                'reports_cta_text' => ['label' => 'Teks Tombol', 'type' => 'text', 'placeholder' => 'Lihat Semua Laporan'],
            ],
        ],
        'catalog' => [
            'label' => 'Katalog Section',
            'icon' => 'shopping-bag',
            'settings' => [
                'catalog_title' => ['label' => 'Judul Section', 'type' => 'text', 'placeholder' => 'Kodai Kami'],
                'catalog_description' => ['label' => 'Deskripsi Section', 'type' => 'textarea', 'placeholder' => 'Produk-produk berkualitas dari unit usaha kami'],
                'catalog_homepage_limit' => ['label' => 'Jumlah Produk Ditampilkan', 'type' => 'number', 'placeholder' => '6'],
                'catalog_cta_text' => ['label' => 'Teks Tombol', 'type' => 'text', 'placeholder' => 'Lihat Semua Produk'],
            ],
        ],
        'cta' => [
            'label' => 'Call to Action Section',
            'icon' => 'megaphone',
            'settings' => [
                'cta_title' => ['label' => 'Judul CTA', 'type' => 'text', 'placeholder' => 'Mari Berkembang Bersama'],
                'cta_description' => ['label' => 'Deskripsi CTA', 'type' => 'textarea', 'placeholder' => 'Bergabunglah dengan kami dalam membangun ekonomi nagari'],
                'cta_primary_text' => ['label' => 'Teks Tombol Utama', 'type' => 'text', 'placeholder' => 'Hubungi Kami'],
                'cta_primary_link' => ['label' => 'Link Tombol Utama', 'type' => 'text', 'placeholder' => '#kontak'],
                'cta_secondary_text' => ['label' => 'Teks Tombol Sekunder', 'type' => 'text', 'placeholder' => 'Pelajari Lebih Lanjut'],
                'cta_secondary_link' => ['label' => 'Link Tombol Sekunder', 'type' => 'text', 'placeholder' => '/tentang'],
            ],
        ],
        'about-page' => [
            'label' => 'Halaman Tentang Kami',
            'icon' => 'information-circle',
            'settings' => [
                'about_page_title' => ['label' => 'Judul Halaman', 'type' => 'text', 'placeholder' => 'Tentang Kami'],
                'about_page_subtitle' => ['label' => 'Sub Judul', 'type' => 'text', 'placeholder' => 'Mengenal UMKM Batu Hampar'],
                'about_page_description' => ['label' => 'Deskripsi Utama', 'type' => 'textarea', 'placeholder' => 'UMKM Batu Hampar adalah...'],
                'about_vision_title' => ['label' => 'Judul Visi', 'type' => 'text', 'placeholder' => 'Visi Kami'],
                'about_vision_content' => ['label' => 'Isi Visi', 'type' => 'textarea', 'placeholder' => 'Menjadi UMKM terdepan...'],
                'about_mission_title' => ['label' => 'Judul Misi', 'type' => 'text', 'placeholder' => 'Misi Kami'],
                'about_mission_content' => ['label' => 'Isi Misi', 'type' => 'textarea', 'placeholder' => '1. Meningkatkan kesejahteraan...'],
                'about_values_title' => ['label' => 'Judul Nilai-Nilai', 'type' => 'text', 'placeholder' => 'Nilai-Nilai Kami'],
                'about_values_content' => ['label' => 'Isi Nilai-Nilai', 'type' => 'textarea', 'placeholder' => 'Integritas, Transparansi...'],
                'about_team_title' => ['label' => 'Judul Tim Pengembang', 'type' => 'text', 'placeholder' => 'Tim Pengembang Website'],
                'about_team_description' => ['label' => 'Deskripsi Tim', 'type' => 'textarea', 'placeholder' => 'Website ini dikembangkan oleh...'],
                'about_team_logo_1' => ['label' => 'Logo Tim 1 (KKN UNP)', 'type' => 'image', 'placeholder' => ''],
                'about_team_name_1' => ['label' => 'Nama Tim 1', 'type' => 'text', 'placeholder' => 'Tim Pengabdian UNP'],
                'about_team_logo_2' => ['label' => 'Logo Tim 2 (BUMNag Lubas)', 'type' => 'image', 'placeholder' => ''],
                'about_team_name_2' => ['label' => 'Nama Tim 2', 'type' => 'text', 'placeholder' => 'UMKM Batu Hampar'],
                'about_team_logo_3' => ['label' => 'Logo Tim 3 (Nagari)', 'type' => 'image', 'placeholder' => ''],
                'about_team_name_3' => ['label' => 'Nama Tim 3', 'type' => 'text', 'placeholder' => 'Nagari Batu Hampar'],
                'about_team_logo_4' => ['label' => 'Logo Tim 4 (Kabupaten)', 'type' => 'image', 'placeholder' => ''],
                'about_team_name_4' => ['label' => 'Nama Tim 4', 'type' => 'text', 'placeholder' => 'Kabupaten Pesisir Selatan'],
            ],
        ],
        'general' => [
            'label' => 'Pengaturan Umum',
            'icon' => 'cog-6-tooth',
            'settings' => [
                'site_logo' => ['label' => 'Logo Website', 'type' => 'image', 'placeholder' => 'Upload logo website (PNG/JPG, maks 2MB)'],
                'site_logo_white' => ['label' => 'Logo Website (Versi Putih)', 'type' => 'image', 'placeholder' => 'Logo untuk background gelap (opsional)'],
                'site_favicon' => ['label' => 'Favicon', 'type' => 'image', 'placeholder' => 'Icon untuk tab browser (maks 512x512px)'],
                'site_name' => ['label' => 'Nama Website', 'type' => 'text', 'placeholder' => 'UMKM Batu Hampar'],
                'site_tagline' => ['label' => 'Tagline', 'type' => 'text', 'placeholder' => 'Marketplace Nagari'],
                'site_description' => ['label' => 'Deskripsi Website', 'type' => 'textarea', 'placeholder' => 'UMKM Batu Hampar adalah...'],
                'site_keywords' => ['label' => 'Keywords (SEO)', 'type' => 'text', 'placeholder' => 'umkm, batu hampar, nagari'],
                'footer_copyright' => ['label' => 'Teks Copyright', 'type' => 'text', 'placeholder' => '© 2026 UNP. All rights reserved.'],
            ],
        ],
    ];

    /**
     * Display homepage settings management page.
     */
    public function index(Request $request)
    {
        $currentSection = $request->get('section', 'hero');
        
        // Validate section
        if (!array_key_exists($currentSection, $this->sections)) {
            $currentSection = 'hero';
        }

        // Get all current settings
        $settings = Setting::whereIn('key', $this->getAllSettingKeys())
            ->pluck('value', 'key')
            ->toArray();

        // Get hero images
        $heroImages = $this->getHeroImages();

        return view('admin.homepage-settings.index', [
            'sections' => $this->sections,
            'currentSection' => $currentSection,
            'settings' => $settings,
            'heroImages' => $heroImages,
        ]);
    }

    /**
     * Update homepage settings.
     */
    public function update(Request $request)
    {
        $section = $request->input('section', 'hero');
        
        // Validate section exists
        if (!array_key_exists($section, $this->sections)) {
            return back()->with('error', 'Section tidak valid.');
        }

        $sectionSettings = $this->sections[$section]['settings'];
        
        foreach ($sectionSettings as $key => $config) {
            // Handle file uploads for image type
            if ($config['type'] === 'image' && $request->hasFile("settings.{$key}")) {
                $file = $request->file("settings.{$key}");
                
                // Hapus gambar lama + thumbnail
                $oldSetting = Setting::where('key', $key)->first();
                if ($oldSetting && $oldSetting->value) {
                    $this->imageService->deleteImage($oldSetting->value);
                }
                
                // Tentukan folder & preset berdasarkan key
                [$folder, $preset] = match(true) {
                    str_starts_with($key, 'site_logo')   => ['site-logos', 'logo'],
                    str_starts_with($key, 'site_favicon') => ['site-logos', 'logo'],
                    str_starts_with($key, 'about_team_logo') => ['team-logos', 'logo'],
                    default => ['settings', 'featured'],
                };
                
                // Optimasi & simpan gambar
                $path = $this->imageService->processImage($file, $folder, $preset, false);
                
                Setting::updateOrCreate(
                    ['key' => $key],
                    [
                        'value'       => $path,
                        'type'        => 'image',
                        'group'       => 'homepage',
                        'description' => $config['label'],
                    ]
                );
                
                continue;
            }
            
            $value = $request->input("settings.{$key}");
            
            // Handle empty values - skip image types (they're uploaded, not text input)
            if (($value === null || $value === '') && $config['type'] !== 'image') {
                continue;
            }
            
            // Skip if no value and it's not an image upload
            if ($value === null && $config['type'] === 'image') {
                continue;
            }

            // Determine type for storage
            $type = match($config['type']) {
                'number' => 'number',
                'textarea' => 'textarea',
                'image' => 'image',
                default => 'text',
            };

            Setting::updateOrCreate(
                ['key' => $key],
                [
                    'value' => $value,
                    'type' => $type,
                    'group' => 'homepage',
                    'description' => $config['label'],
                ]
            );
        }

        // Clear cache
        CacheService::clearSettingsCache();
        CacheService::clearHomepageCache();

        return back()->with('success', 'Pengaturan ' . $this->sections[$section]['label'] . ' berhasil disimpan.');
    }

    /**
     * Hero images management page.
     */
    public function heroImages()
    {
        $heroImages = $this->getHeroImages();
        $maxSlides = (int) Setting::get('hero_max_slides', 5);

        return view('admin.homepage-settings.hero-images', [
            'heroImages' => $heroImages,
            'maxSlides' => $maxSlides,
        ]);
    }

    /**
     * Upload hero image.
     */
    public function uploadHeroImage(Request $request)
    {
        $request->validate([
            'image' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'], // Max 5MB
            'title' => ['nullable', 'string', 'max:255'],
        ]);

        $heroImages = $this->getHeroImages();
        $maxSlides = (int) Setting::get('hero_max_slides', 10);

        if (count($heroImages) >= $maxSlides) {
            return back()->with('error', "Maksimal {$maxSlides} gambar hero yang dapat diupload.");
        }

        // Upload hero image – optimasi ke preset banner (lebar penuh)
        $file = $request->file('image');
        $path = $this->imageService->processImage($file, 'hero-images', 'banner', false);

        // Add to hero images array
        $slideNumber = count($heroImages) + 1;
        $title = $request->filled('title')
            ? trim((string) $request->input('title'))
            : 'Hero Slide ' . $slideNumber;

        $heroImages[] = [
            'path' => $path,
            'title' => $title,
            'order' => count($heroImages),
        ];

        // Save to settings
        $this->saveHeroImages($heroImages);

        // Clear cache
        CacheService::clearSettingsCache();
        CacheService::clearHomepageCache();

        return back()->with('success', 'Gambar hero berhasil diupload.');
    }

    /**
     * Update hero image order.
     */
    public function updateHeroImageOrder(Request $request)
    {
        $request->validate([
            'order' => ['required', 'array'],
            'order.*' => ['integer'],
        ]);

        $heroImages = $this->getHeroImages();
        $newOrder = $request->input('order');
        
        // Reorder images
        $reorderedImages = [];
        foreach ($newOrder as $index) {
            if (isset($heroImages[$index])) {
                $heroImages[$index]['order'] = count($reorderedImages);
                $reorderedImages[] = $heroImages[$index];
            }
        }

        $this->saveHeroImages($reorderedImages);

        // Clear cache
        CacheService::clearSettingsCache();
        CacheService::clearHomepageCache();

        return response()->json(['success' => true, 'message' => 'Urutan gambar berhasil diperbarui.']);
    }

    /**
     * Update hero image title.
     */
    public function updateHeroImageTitle(Request $request, int $index)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ]);

        $heroImages = $this->getHeroImages();
        
        if (!isset($heroImages[$index])) {
            return back()->with('error', 'Gambar tidak ditemukan.');
        }

        $heroImages[$index]['title'] = $request->input('title');
        $this->saveHeroImages($heroImages);

        // Clear cache
        CacheService::clearSettingsCache();
        CacheService::clearHomepageCache();

        return back()->with('success', 'Judul gambar berhasil diperbarui.');
    }

    /**
     * Delete hero image.
     */
    public function deleteHeroImage(int $index)
    {
        $heroImages = $this->getHeroImages();
        
        if (!isset($heroImages[$index])) {
            return back()->with('error', 'Gambar tidak ditemukan.');
        }

        // Delete file from storage
        $imagePath = $heroImages[$index]['path'];
        if (Storage::disk('public')->exists($imagePath)) {
            Storage::disk('public')->delete($imagePath);
        }

        // Remove from array
        unset($heroImages[$index]);
        
        // Re-index and update order
        $heroImages = array_values($heroImages);
        foreach ($heroImages as $i => &$image) {
            $image['order'] = $i;
        }

        $this->saveHeroImages($heroImages);

        // Clear cache
        CacheService::clearSettingsCache();
        CacheService::clearHomepageCache();

        return back()->with('success', 'Gambar hero berhasil dihapus.');
    }

    /**
     * Get all setting keys from all sections.
     */
    protected function getAllSettingKeys(): array
    {
        $keys = [];
        foreach ($this->sections as $section) {
            $keys = array_merge($keys, array_keys($section['settings']));
        }
        return $keys;
    }

    /**
     * Get hero images from settings.
     */
    protected function getHeroImages(): array
    {
        $heroImagesData = Setting::get('hero_images', []);
        
        // Handle both array (already decoded) and string (JSON) formats
        if (is_string($heroImagesData)) {
            $heroImages = json_decode($heroImagesData, true) ?? [];
        } else {
            $heroImages = is_array($heroImagesData) ? $heroImagesData : [];
        }
        
        // Ensure all images have proper structure (supports 'title', legacy 'alt', or plain string path)
        $normalized = [];
        foreach (array_values($heroImages) as $index => $image) {
            $defaultTitle = 'Hero Slide ' . ($index + 1);

            if (is_string($image)) {
                $normalized[] = [
                    'path'  => $image,
                    'title' => $defaultTitle,
                    'order' => $index,
                ];
                continue;
            }

            if (is_object($image)) {
                $image = (array) $image;
            }

            if (is_array($image) && !empty($image['path'] ?? $image['file_path'] ?? null)) {
                $title = $image['title'] ?? $image['alt'] ?? null;
                $normalized[] = [
                    'path'  => $image['path'] ?? $image['file_path'],
                    'title' => (is_string($title) && trim($title) !== '') ? $title : $defaultTitle,
                    'order' => isset($image['order']) ? (int) $image['order'] : $index,
                ];
            }
        }

        return $normalized;
    }

    /**
     * Save hero images to settings.
     */
    protected function saveHeroImages(array $heroImages): void
    {
        Setting::updateOrCreate(
            ['key' => 'hero_images'],
            [
                'value' => json_encode($heroImages),
                'type' => 'json',
                'group' => 'homepage',
                'description' => 'Hero slider images',
            ]
        );
    }
}
