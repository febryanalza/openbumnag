<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use App\Models\Catalog;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CatalogController extends Controller
{
    protected ImageService $imageService;

    public function __construct(ImageService $imageService)
    {
        $this->imageService = $imageService;
    }

    protected $categories = [
        'pertanian' => 'Pertanian',
        'peternakan' => 'Peternakan',
        'perikanan' => 'Perikanan',
        'kerajinan' => 'Kerajinan',
        'kuliner' => 'Kuliner',
        'jasa' => 'Jasa',
        'pariwisata' => 'Pariwisata',
        'lainnya' => 'Lainnya',
    ];

    protected $units = [
        'pcs'   => 'Pcs',
        'kg'    => 'Kg',
        'gram'  => 'Gram',
        'liter' => 'Liter',
        'ml'    => 'mL',
        'pack'  => 'Pack',
        'box'   => 'Box',
        'lusin' => 'Lusin',
        'unit'  => 'Unit',
        'paket' => 'Paket',
    ];

    /**
     * Dapatkan query UMKM sesuai peran pengguna.
     * Manager hanya bisa melihat UMKM miliknya.
     */
    private function getUmkmQuery()
    {
        $user = Auth::user();
        if ($user->hasRole('manager') && !$user->hasAnyRole(['super_admin', 'admin', 'content_manager'])) {
            return Umkm::where(function ($q) use ($user) {
                $q->where('manager_id', $user->id)
                  ->orWhere('submitted_by', $user->id);
            });
        }
        return Umkm::query();
    }

    /**
     * Dapatkan umkm_id filter untuk manager.
     */
    private function getManagerUmkmId(): ?int
    {
        $user = Auth::user();
        if ($user->hasRole('manager') && !$user->hasAnyRole(['super_admin', 'admin', 'content_manager'])) {
            return $user->managedUmkm()?->id ?? $user->umkm?->id;
        }
        return null;
    }

    /**
     * Display a listing of catalogs.
     */
    public function index(Request $request)
    {
        $query = Catalog::with('umkm');

        // Jika manager, batasi hanya ke UMKM-nya
        $managerUmkmId = $this->getManagerUmkmId();
        if ($managerUmkmId) {
            $query->where('umkm_id', $managerUmkmId);
        }

        // Search
        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by UMKM
        if (!$managerUmkmId && ($umkmId = $request->get('umkm_id'))) {
            $query->where('umkm_id', $umkmId);
        }

        // Filter by category
        if ($category = $request->get('category')) {
            $query->where('category', $category);
        }

        // Filter by availability
        if ($request->has('availability')) {
            $availability = $request->get('availability');
            if ($availability === 'available') {
                $query->where('is_available', true);
            } elseif ($availability === 'unavailable') {
                $query->where('is_available', false);
            }
        }

        // Filter by featured
        if ($request->has('featured') && $request->get('featured') === '1') {
            $query->where('is_featured', true);
        }

        // Sorting
        $sortField     = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');
        $allowedSortFields = ['name', 'price', 'stock', 'created_at', 'view_count'];

        if (in_array($sortField, $allowedSortFields)) {
            $query->orderBy($sortField, $sortDirection);
        }

        $catalogs = $query->paginate(12)->withQueryString();
        $umkms    = $this->getUmkmQuery()->active()->orderBy('name')->pluck('name', 'id');

        // Stats (dibatasi untuk manager)
        $statsQuery = Catalog::query();
        if ($managerUmkmId) {
            $statsQuery->where('umkm_id', $managerUmkmId);
        }

        $stats = [
            'total'        => (clone $statsQuery)->count(),
            'available'    => (clone $statsQuery)->where('is_available', true)->count(),
            'featured'     => (clone $statsQuery)->where('is_featured', true)->count(),
            'out_of_stock' => (clone $statsQuery)->where('stock', 0)->count(),
        ];

        return view('admin.catalogs.index', compact('catalogs', 'umkms', 'stats') + [
            'categories' => $this->categories,
        ]);
    }

    /**
     * Show the form for creating a new catalog.
     */
    public function create()
    {
        $umkms = $this->getUmkmQuery()->active()->orderBy('name')->pluck('name', 'id');

        return view('admin.catalogs.create', [
            'umkms'      => $umkms,
            'categories' => $this->categories,
            'units'      => $this->units,
        ]);
    }

    /**
     * Store a newly created catalog.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'umkm_id'       => ['required', 'exists:umkms,id'],
            'name'          => ['required', 'string', 'max:255'],
            'description'   => ['nullable', 'string'],
            'price'         => ['nullable', 'numeric', 'min:0'],
            'unit'          => ['nullable', 'string', 'max:50'],
            'stock'         => ['required', 'integer', 'min:0'],
            'sku'           => ['nullable', 'string', 'max:100', 'unique:catalogs,sku'],
            'category'      => ['nullable', 'string', 'max:100'],
            'featured_image'=> ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'images'        => ['nullable', 'array', 'max:10'],
            'images.*'      => ['image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'is_available'  => ['boolean'],
            'is_featured'   => ['boolean'],
            'specifications'=> ['nullable', 'string'],
        ], [
            'umkm_id.required'         => 'Pilih UMKM.',
            'name.required'            => 'Nama produk wajib diisi.',
            'stock.required'           => 'Stok wajib diisi.',
            'featured_image.image'     => 'File harus berupa gambar.',
            'featured_image.max'       => 'Ukuran gambar maksimal 2MB.',
            'images.max'               => 'Maksimal 10 gambar galeri.',
            'images.*.image'           => 'Semua file harus berupa gambar.',
            'images.*.max'             => 'Ukuran setiap gambar maksimal 2MB.',
        ]);

        // Pastikan manager hanya bisa buat catalog untuk UMKM-nya sendiri
        $managerUmkmId = $this->getManagerUmkmId();
        if ($managerUmkmId && $validated['umkm_id'] != $managerUmkmId) {
            abort(403, 'Anda hanya dapat menambah produk ke UMKM yang Anda kelola.');
        }

        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $this->imageService->processImage(
                $request->file('featured_image'),
                'catalogs',
                'featured',
                true
            );
        }

        // Handle multiple gallery images
        if ($request->hasFile('images')) {
            $uploadedImages = [];
            foreach ($request->file('images') as $image) {
                $uploadedImages[] = $this->imageService->processImage(
                    $image,
                    'catalogs/gallery',
                    'gallery',
                    true
                );
            }
            $validated['images'] = $uploadedImages;
        }

        $validated['is_available'] = $request->boolean('is_available');
        $validated['is_featured']  = $request->boolean('is_featured');

        // Parse specifications if JSON
        if (!empty($validated['specifications'])) {
            $specs = json_decode($validated['specifications'], true);
            $validated['specifications'] = is_array($specs) ? $specs : null;
        }

        $catalog = Catalog::create($validated);

        return redirect()
            ->route('admin.catalogs.index')
            ->with('success', "Produk {$catalog->name} berhasil ditambahkan.");
    }

    /**
     * Display the specified catalog.
     */
    public function show(Catalog $catalog)
    {
        // Pastikan manager hanya bisa lihat catalog UMKM-nya
        $managerUmkmId = $this->getManagerUmkmId();
        if ($managerUmkmId && $catalog->umkm_id !== $managerUmkmId) {
            abort(403);
        }

        $catalog->load('umkm');
        return view('admin.catalogs.show', compact('catalog') + [
            'categories' => $this->categories,
            'units'      => $this->units,
        ]);
    }

    /**
     * Show the form for editing the specified catalog.
     */
    public function edit(Catalog $catalog)
    {
        // Pastikan manager hanya bisa edit catalog UMKM-nya
        $managerUmkmId = $this->getManagerUmkmId();
        if ($managerUmkmId && $catalog->umkm_id !== $managerUmkmId) {
            abort(403);
        }

        $umkms = $this->getUmkmQuery()->active()->orderBy('name')->pluck('name', 'id');

        return view('admin.catalogs.edit', compact('catalog') + [
            'umkms'      => $umkms,
            'categories' => $this->categories,
            'units'      => $this->units,
        ]);
    }

    /**
     * Update the specified catalog.
     */
    public function update(Request $request, Catalog $catalog)
    {
        // Pastikan manager hanya bisa update catalog UMKM-nya
        $managerUmkmId = $this->getManagerUmkmId();
        if ($managerUmkmId && $catalog->umkm_id !== $managerUmkmId) {
            abort(403);
        }

        $validated = $request->validate([
            'umkm_id'               => ['required', 'exists:umkms,id'],
            'name'                  => ['required', 'string', 'max:255'],
            'slug'                  => ['nullable', 'string', 'max:255', Rule::unique('catalogs')->ignore($catalog->id)],
            'description'           => ['nullable', 'string'],
            'price'                 => ['nullable', 'numeric', 'min:0'],
            'unit'                  => ['nullable', 'string', 'max:50'],
            'stock'                 => ['required', 'integer', 'min:0'],
            'sku'                   => ['nullable', 'string', 'max:100', Rule::unique('catalogs')->ignore($catalog->id)],
            'category'              => ['nullable', 'string', 'max:100'],
            'featured_image'        => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'images'                => ['nullable', 'array', 'max:10'],
            'images.*'              => ['image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'remove_gallery_images' => ['nullable', 'array'],
            'remove_gallery_images.*'=> ['string'],
            'is_available'          => ['boolean'],
            'is_featured'           => ['boolean'],
            'specifications'        => ['nullable', 'string'],
            'remove_image'          => ['boolean'],
        ]);

        if ($managerUmkmId && $validated['umkm_id'] != $managerUmkmId) {
            abort(403, 'Anda hanya dapat memindahkan produk ke UMKM yang Anda kelola.');
        }

        // Handle featured image
        if ($request->boolean('remove_image') && $catalog->featured_image) {
            $this->imageService->deleteImage($catalog->featured_image);
            $validated['featured_image'] = null;
        } elseif ($request->hasFile('featured_image')) {
            $this->imageService->deleteImage($catalog->featured_image);
            $validated['featured_image'] = $this->imageService->processImage(
                $request->file('featured_image'),
                'catalogs',
                'featured',
                true
            );
        } else {
            unset($validated['featured_image']);
        }

        // Handle gallery images removal
        $currentImages  = $catalog->images ?? [];
        $imagesToRemove = $request->input('remove_gallery_images', []);

        if (!empty($imagesToRemove)) {
            foreach ($imagesToRemove as $imagePath) {
                $this->imageService->deleteImage($imagePath);
                $currentImages = array_filter($currentImages, fn($img) => $img !== $imagePath);
            }
        }

        // Handle new gallery images upload
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $currentImages[] = $this->imageService->processImage(
                    $image,
                    'catalogs/gallery',
                    'gallery',
                    true
                );
            }
        }

        $validated['images']       = array_values($currentImages);
        $validated['is_available'] = $request->boolean('is_available');
        $validated['is_featured']  = $request->boolean('is_featured');
        unset($validated['remove_image'], $validated['remove_gallery_images']);

        // Parse specifications if JSON
        if (!empty($validated['specifications'])) {
            $specs = json_decode($validated['specifications'], true);
            $validated['specifications'] = is_array($specs) ? $specs : null;
        }

        $catalog->update($validated);

        return redirect()
            ->route('admin.catalogs.index')
            ->with('success', "Produk {$catalog->name} berhasil diperbarui.");
    }

    /**
     * Remove the specified catalog.
     */
    public function destroy(Catalog $catalog)
    {
        $managerUmkmId = $this->getManagerUmkmId();
        if ($managerUmkmId && $catalog->umkm_id !== $managerUmkmId) {
            abort(403);
        }

        $name = $catalog->name;

        $this->imageService->deleteImage($catalog->featured_image);
        $this->imageService->deleteImages($catalog->images ?? []);

        $catalog->delete();

        return redirect()
            ->route('admin.catalogs.index')
            ->with('success', "Produk {$name} berhasil dihapus.");
    }

    /**
     * Handle bulk actions.
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => ['required', 'in:delete,make_available,make_unavailable,make_featured,remove_featured'],
            'ids'    => ['required', 'array'],
            'ids.*'  => ['integer'],
        ]);

        $ids    = $request->input('ids');
        $action = $request->input('action');
        $count  = 0;

        // Jika manager, pastikan hanya bisa bulk action pada UMKM-nya
        $managerUmkmId = $this->getManagerUmkmId();
        $query = Catalog::whereIn('id', $ids);
        if ($managerUmkmId) {
            $query->where('umkm_id', $managerUmkmId);
        }

        switch ($action) {
            case 'delete':
                $catalogs = $query->get();
                foreach ($catalogs as $catalog) {
                    if ($catalog->featured_image) {
                        Storage::disk('public')->delete($catalog->featured_image);
                    }
                    $catalog->delete();
                    $count++;
                }
                $message = "{$count} produk berhasil dihapus.";
                break;
            case 'make_available':
                $count   = $query->update(['is_available' => true]);
                $message = "{$count} produk berhasil diaktifkan.";
                break;
            case 'make_unavailable':
                $count   = $query->update(['is_available' => false]);
                $message = "{$count} produk berhasil dinonaktifkan.";
                break;
            case 'make_featured':
                $count   = $query->update(['is_featured' => true]);
                $message = "{$count} produk dijadikan unggulan.";
                break;
            case 'remove_featured':
                $count   = $query->update(['is_featured' => false]);
                $message = "{$count} produk dihapus dari unggulan.";
                break;
        }

        return back()->with('success', $message);
    }

    /**
     * Update stock quickly.
     */
    public function updateStock(Request $request, Catalog $catalog)
    {
        $managerUmkmId = $this->getManagerUmkmId();
        if ($managerUmkmId && $catalog->umkm_id !== $managerUmkmId) {
            abort(403);
        }

        $validated = $request->validate([
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        $catalog->update(['stock' => $validated['stock']]);

        return back()->with('success', "Stok {$catalog->name} berhasil diperbarui.");
    }
}
