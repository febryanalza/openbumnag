<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;

/**
 * ImageService – Centralized image processing service.
 *
 * Handles: resize → compress → WebP conversion → thumbnail generation.
 * Semua controller yang upload gambar menggunakan service ini.
 *
 * Manfaat:
 * - Kompresi otomatis (ukuran file turun 60-80%)
 * - Resize otomatis (tidak menyimpan gambar 4000x3000px untuk thumbnail)
 * - Generate thumbnail (untuk loading listing admin yang cepat)
 * - Konversi ke WebP (30-50% lebih kecil dari JPEG)
 */
class ImageService
{
    protected ImageManager $manager;

    // Konfigurasi preset untuk berbagai jenis gambar
    protected array $presets = [
        // Gambar utama produk (featured image)
        'featured' => [
            'maxWidth'  => 1200,
            'maxHeight' => 900,
            'quality'   => 82,
        ],
        // Thumbnail untuk listing admin & katalog
        'thumbnail' => [
            'width'   => 400,
            'height'  => 300,
            'quality' => 75,
        ],
        // Banner hero & profil (lebar penuh)
        'banner' => [
            'maxWidth'  => 1920,
            'maxHeight' => 800,
            'quality'   => 80,
        ],
        // Logo & ikon kecil
        'logo' => [
            'maxWidth'  => 400,
            'maxHeight' => 400,
            'quality'   => 88,
        ],
        // Foto profil anggota tim
        'avatar' => [
            'maxWidth'  => 600,
            'maxHeight' => 600,
            'quality'   => 82,
        ],
        // Galeri umum
        'gallery' => [
            'maxWidth'  => 1600,
            'maxHeight' => 1200,
            'quality'   => 82,
        ],
        // Gambar konten inline (TinyMCE)
        'content' => [
            'maxWidth'  => 1200,
            'maxHeight' => 900,
            'quality'   => 80,
        ],
    ];

    public function __construct()
    {
        $this->manager = new ImageManager(new GdDriver());
    }

    /**
     * Proses, optimasi, dan simpan gambar yang diupload.
     *
     * @param UploadedFile $file        File yang diupload
     * @param string       $directory   Folder tujuan (tanpa leading slash)
     * @param string       $preset      Preset konfigurasi ('featured','banner','logo','avatar','gallery','content')
     * @param bool         $thumbnail   Apakah generate thumbnail juga?
     * @return string                   Path yang disimpan di DB (relatif dari storage/public)
     */
    public function processImage(
        UploadedFile $file,
        string $directory,
        string $preset = 'featured',
        bool $thumbnail = true
    ): string {
        try {
            $config    = $this->presets[$preset] ?? $this->presets['featured'];
            $storagePath = storage_path('app/public/' . $directory);

            // Pastikan direktori ada
            if (!is_dir($storagePath)) {
                mkdir($storagePath, 0755, true);
            }

            // Buat filename unik dengan ekstensi webp
            $filename = Str::uuid() . '.webp';
            $fullPath = $storagePath . '/' . $filename;

            // Load gambar dengan Intervention Image
            $image = $this->manager->read($file->getRealPath());

            // Resize jika melebihi ukuran maksimal (pertahankan aspect ratio)
            if (isset($config['maxWidth'])) {
                $image->scaleDown($config['maxWidth'], $config['maxHeight']);
            } elseif (isset($config['width'])) {
                $image->cover($config['width'], $config['height']);
            }

            // Encode ke WebP dan simpan
            $image->toWebp($config['quality'])->save($fullPath);

            $relativePath = $directory . '/' . $filename;

            // Generate thumbnail jika diminta
            if ($thumbnail) {
                $this->generateThumbnail($fullPath, $storagePath, $filename);
            }

            Log::info('Image processed successfully', [
                'original_name' => $file->getClientOriginalName(),
                'original_size' => $file->getSize(),
                'saved_path'    => $relativePath,
                'preset'        => $preset,
            ]);

            return $relativePath;

        } catch (\Throwable $e) {
            // Fallback: jika Intervention Image gagal (misal GD tidak ada),
            // simpan gambar asli tanpa processing
            Log::warning('ImageService processing failed, falling back to raw upload', [
                'error'         => $e->getMessage(),
                'original_name' => $file->getClientOriginalName(),
            ]);

            return $file->store($directory, 'public');
        }
    }

    /**
     * Generate thumbnail dari gambar yang sudah diproses.
     * Thumbnail disimpan di subfolder /thumbs/ dalam direktori yang sama.
     *
     * @param string $sourcePath  Path lengkap ke file sumber
     * @param string $storageDir  Path direktori storage
     * @param string $filename    Nama file (untuk disimpan dengan nama sama di thumbs/)
     */
    public function generateThumbnail(
        string $sourcePath,
        string $storageDir,
        string $filename
    ): void {
        try {
            $thumbConfig = $this->presets['thumbnail'];
            $thumbDir    = $storageDir . '/thumbs';

            if (!is_dir($thumbDir)) {
                mkdir($thumbDir, 0755, true);
            }

            $this->manager
                ->read($sourcePath)
                ->cover($thumbConfig['width'], $thumbConfig['height'])
                ->toWebp($thumbConfig['quality'])
                ->save($thumbDir . '/' . $filename);

        } catch (\Throwable $e) {
            // Thumbnail generation adalah operasi non-critical
            Log::warning('Thumbnail generation failed', [
                'error'    => $e->getMessage(),
                'source'   => $sourcePath,
            ]);
        }
    }

    /**
     * Hapus gambar beserta thumbnail-nya dari storage.
     *
     * @param string|null $path Path relatif dari storage public (e.g. 'catalogs/uuid.webp')
     */
    public function deleteImage(?string $path): void
    {
        if (!$path) {
            return;
        }

        // Hapus gambar utama
        Storage::disk('public')->delete($path);

        // Hapus thumbnail jika ada
        $pathInfo  = pathinfo($path);
        $thumbPath = $pathInfo['dirname'] . '/thumbs/' . $pathInfo['basename'];
        Storage::disk('public')->delete($thumbPath);
    }

    /**
     * Hapus multiple gambar sekaligus (untuk gallery).
     *
     * @param array $paths Array of relative paths
     */
    public function deleteImages(array $paths): void
    {
        foreach ($paths as $path) {
            $this->deleteImage($path);
        }
    }

    /**
     * Get thumbnail URL dari path gambar utama.
     * Berguna di Blade views untuk menampilkan thumbnail.
     *
     * @param string|null $path Path relatif gambar utama
     * @return string|null      Path thumbnail jika ada, fallback ke path utama
     */
    public static function thumbPath(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        $pathInfo  = pathinfo($path);
        $thumbPath = $pathInfo['dirname'] . '/thumbs/' . $pathInfo['basename'];

        if (Storage::disk('public')->exists($thumbPath)) {
            return $thumbPath;
        }

        // Fallback ke gambar utama jika thumbnail tidak ada
        return $path;
    }
}
