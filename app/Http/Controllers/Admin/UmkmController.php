<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use App\Models\User;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class UmkmController extends Controller
{
    protected ImageService $imageService;

    public function __construct(ImageService $imageService)
    {
        $this->imageService = $imageService;
    }

    /**
     * Display a listing of UMKMs.
     */
    public function index(Request $request)
    {
        $query = Umkm::with('manager');

        // Search
        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nagari_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('status')) {
            if ($request->get('status') === 'active') {
                $query->where('is_active', true);
            } elseif ($request->get('status') === 'inactive') {
                $query->where('is_active', false);
            }
        }

        // Filter trashed
        if ($request->get('trashed') === 'only') {
            $query->onlyTrashed();
        }

        // Sorting
        $sortField     = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');
        $allowedSortFields = ['name', 'nagari_name', 'created_at', 'is_active'];

        if (in_array($sortField, $allowedSortFields)) {
            $query->orderBy($sortField, $sortDirection);
        }

        $umkms = $query->withCount('catalogs')->paginate(10)->withQueryString();

        // Stats (hanya UMKM yang sudah diverifikasi/active atau dibuat admin)
        $stats = [
            'total'    => Umkm::whereIn('status', ['active', 'rejected'])->orWhereNull('status')->count(),
            'active'   => Umkm::where('is_active', true)->where('status', 'active')->count(),
            'inactive' => Umkm::where('is_active', false)->where('status', 'active')->count(),
            'trashed'  => Umkm::onlyTrashed()->count(),
            'pending'  => Umkm::where('status', 'pending')->count(),
        ];

        return view('admin.umkms.index', compact('umkms', 'stats'));
    }

    /**
     * Tampilkan daftar pendaftaran UMKM yang menunggu verifikasi.
     */
    public function pendingRegistrations(Request $request)
    {
        $query = Umkm::with(['manager', 'submittedBy'])
            ->where('status', Umkm::STATUS_PENDING);

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nagari_name', 'like', "%{$search}%");
            });
        }

        $pendingUmkms = $query->orderBy('created_at', 'asc')->paginate(15);
        $pendingCount = Umkm::where('status', Umkm::STATUS_PENDING)->count();

        return view('admin.umkms.pending', compact('pendingUmkms', 'pendingCount'));
    }

    /**
     * Tampilkan detail UMKM untuk ditinjau admin.
     */
    public function review(Umkm $umkm)
    {
        $umkm->load(['manager', 'submittedBy', 'catalogs']);
        return view('admin.umkms.review', compact('umkm'));
    }

    /**
     * Approve pendaftaran UMKM.
     * User yang mendaftar otomatis jadi manager.
     */
    public function approve(Request $request, Umkm $umkm)
    {
        if (!$umkm->isPending()) {
            return back()->with('error', 'UMKM ini tidak dalam status menunggu verifikasi.');
        }

        // Update UMKM: status active, aktifkan
        $umkm->update([
            'status'    => Umkm::STATUS_ACTIVE,
            'is_active' => true,
            'rejection_reason' => null,
        ]);

        // Assign role 'manager' ke user yang mendaftar
        if ($umkm->manager_id) {
            $manager = User::find($umkm->manager_id);
            if ($manager) {
                // Hapus role 'user' dan assign 'manager'
                if (!$manager->hasRole('manager')) {
                    $manager->assignRole('manager');
                }
                Log::info('UMKM approved: manager role assigned', [
                    'umkm_id'    => $umkm->id,
                    'manager_id' => $manager->id,
                    'manager'    => $manager->name,
                ]);
            }
        }

        return redirect()->route('admin.umkms.pending')
            ->with('success', "UMKM {$umkm->name} berhasil diverifikasi dan diaktifkan.");
    }

    /**
     * Reject pendaftaran UMKM dengan alasan.
     */
    public function reject(Request $request, Umkm $umkm)
    {
        if (!$umkm->isPending()) {
            return back()->with('error', 'UMKM ini tidak dalam status menunggu verifikasi.');
        }

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:1000'],
        ], [
            'rejection_reason.required' => 'Alasan penolakan wajib diisi.',
        ]);

        $umkm->update([
            'status'           => Umkm::STATUS_REJECTED,
            'rejection_reason' => $validated['rejection_reason'],
            'is_active'        => false,
        ]);

        Log::info('UMKM registration rejected', [
            'umkm_id' => $umkm->id,
            'reason'  => $validated['rejection_reason'],
        ]);

        return redirect()->route('admin.umkms.pending')
            ->with('success', "Pendaftaran UMKM {$umkm->name} berhasil ditolak.");
    }

    /**
     * Show the form for creating a new UMKM.
     */
    public function create()
    {
        // Ambil user yang bisa dijadikan manager (belum jadi manager UMKM lain)
        $availableManagers = User::whereDoesntHave('umkm')
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        return view('admin.umkms.create', compact('availableManagers'));
    }

    /**
     * Store a newly created UMKM.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'manager_id'          => ['nullable', 'exists:users,id'],
            'name'                => ['required', 'string', 'max:255'],
            'nagari_name'         => ['required', 'string', 'max:255'],
            'tagline'             => ['nullable', 'string', 'max:500'],
            'about'               => ['nullable', 'string'],
            'vision'              => ['nullable', 'string'],
            'mission'             => ['nullable', 'string'],
            'values'              => ['nullable', 'string'],
            'history'             => ['nullable', 'string'],
            'logo'                => ['nullable', 'image', 'mimes:jpeg,png,jpg,svg,webp', 'max:2048'],
            'banner'              => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
            'legal_entity_number' => ['nullable', 'string', 'max:100'],
            'established_date'    => ['nullable', 'date'],
            'notary_name'         => ['nullable', 'string', 'max:255'],
            'deed_number'         => ['nullable', 'string', 'max:100'],
            'address'             => ['nullable', 'string'],
            'postal_code'         => ['nullable', 'string', 'max:10'],
            'phone'               => ['nullable', 'string', 'max:20'],
            'fax'                 => ['nullable', 'string', 'max:20'],
            'email'               => ['nullable', 'email', 'max:255'],
            'website'             => ['nullable', 'url', 'max:255'],
            'facebook'            => ['nullable', 'string', 'max:255'],
            'instagram'           => ['nullable', 'string', 'max:255'],
            'twitter'             => ['nullable', 'string', 'max:255'],
            'youtube'             => ['nullable', 'string', 'max:255'],
            'tiktok'              => ['nullable', 'string', 'max:255'],
            'whatsapp'            => ['nullable', 'string', 'max:20'],
            'latitude'            => ['nullable', 'numeric', 'between:-90,90'],
            'longitude'           => ['nullable', 'numeric', 'between:-180,180'],
            'is_active'           => ['boolean'],
        ], [
            'name.required'       => 'Nama UMKM wajib diisi.',
            'nagari_name.required'=> 'Nama Nagari wajib diisi.',
            'logo.image'          => 'Logo harus berupa gambar.',
            'logo.max'            => 'Ukuran logo maksimal 2MB.',
            'banner.image'        => 'Banner harus berupa gambar.',
            'banner.max'          => 'Ukuran banner maksimal 4MB.',
        ]);

        // Handle logo upload
        if ($request->hasFile('logo')) {
            $validated['logo'] = $this->imageService->processImage(
                $request->file('logo'),
                'umkm/logos',
                'logo',
                false
            );
        }

        // Handle banner upload
        if ($request->hasFile('banner')) {
            $validated['banner'] = $this->imageService->processImage(
                $request->file('banner'),
                'umkm/banners',
                'banner',
                true
            );
        }

        $validated['is_active'] = $request->boolean('is_active');

        $umkm = Umkm::create($validated);

        // Assign role 'manager' ke user yang dipilih
        if (!empty($validated['manager_id'])) {
            $manager = User::find($validated['manager_id']);
            if ($manager && !$manager->hasRole('manager')) {
                $manager->assignRole('manager');
            }
        }

        return redirect()
            ->route('admin.umkms.index')
            ->with('success', "UMKM {$umkm->name} berhasil ditambahkan.");
    }

    /**
     * Display the specified UMKM.
     */
    public function show(Umkm $umkm)
    {
        $umkm->load(['catalogs', 'manager']);
        return view('admin.umkms.show', compact('umkm'));
    }

    /**
     * Show the form for editing the specified UMKM.
     */
    public function edit(Umkm $umkm)
    {
        // User yang tersedia = belum jadi manager UMKM lain, ATAU sudah jadi manager UMKM ini
        $availableManagers = User::where(function ($q) use ($umkm) {
                $q->whereDoesntHave('umkm')
                  ->orWhereHas('umkm', fn($q2) => $q2->where('id', $umkm->id));
            })
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        return view('admin.umkms.edit', compact('umkm', 'availableManagers'));
    }

    /**
     * Update the specified UMKM.
     */
    public function update(Request $request, Umkm $umkm)
    {
        $validated = $request->validate([
            'manager_id'          => ['nullable', 'exists:users,id'],
            'name'                => ['required', 'string', 'max:255'],
            'nagari_name'         => ['required', 'string', 'max:255'],
            'slug'                => ['nullable', 'string', 'max:255', Rule::unique('umkms')->ignore($umkm->id)],
            'tagline'             => ['nullable', 'string', 'max:500'],
            'about'               => ['nullable', 'string'],
            'vision'              => ['nullable', 'string'],
            'mission'             => ['nullable', 'string'],
            'values'              => ['nullable', 'string'],
            'history'             => ['nullable', 'string'],
            'logo'                => ['nullable', 'image', 'mimes:jpeg,png,jpg,svg,webp', 'max:2048'],
            'banner'              => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
            'legal_entity_number' => ['nullable', 'string', 'max:100'],
            'established_date'    => ['nullable', 'date'],
            'notary_name'         => ['nullable', 'string', 'max:255'],
            'deed_number'         => ['nullable', 'string', 'max:100'],
            'address'             => ['nullable', 'string'],
            'postal_code'         => ['nullable', 'string', 'max:10'],
            'phone'               => ['nullable', 'string', 'max:20'],
            'fax'                 => ['nullable', 'string', 'max:20'],
            'email'               => ['nullable', 'email', 'max:255'],
            'website'             => ['nullable', 'url', 'max:255'],
            'facebook'            => ['nullable', 'string', 'max:255'],
            'instagram'           => ['nullable', 'string', 'max:255'],
            'twitter'             => ['nullable', 'string', 'max:255'],
            'youtube'             => ['nullable', 'string', 'max:255'],
            'tiktok'              => ['nullable', 'string', 'max:255'],
            'whatsapp'            => ['nullable', 'string', 'max:20'],
            'latitude'            => ['nullable', 'numeric', 'between:-90,90'],
            'longitude'           => ['nullable', 'numeric', 'between:-180,180'],
            'is_active'           => ['boolean'],
            'remove_logo'         => ['boolean'],
            'remove_banner'       => ['boolean'],
        ]);

        // Handle manager change
        $oldManagerId = $umkm->manager_id;
        $newManagerId = $validated['manager_id'] ?? null;

        if ($oldManagerId !== $newManagerId) {
            // Cabut role manager dari manager lama (jika tidak mengelola UMKM lain)
            if ($oldManagerId) {
                $oldManager = User::find($oldManagerId);
                if ($oldManager && Umkm::where('manager_id', $oldManagerId)->where('id', '!=', $umkm->id)->doesntExist()) {
                    $oldManager->removeRole('manager');
                }
            }
            // Assign role manager ke manager baru
            if ($newManagerId) {
                $newManager = User::find($newManagerId);
                if ($newManager && !$newManager->hasRole('manager')) {
                    $newManager->assignRole('manager');
                }
            }
        }

        // Handle logo
        if ($request->boolean('remove_logo') && $umkm->logo) {
            $this->imageService->deleteImage($umkm->logo);
            $validated['logo'] = null;
        } elseif ($request->hasFile('logo')) {
            $this->imageService->deleteImage($umkm->logo);
            $validated['logo'] = $this->imageService->processImage(
                $request->file('logo'),
                'umkm/logos',
                'logo',
                false
            );
        } else {
            unset($validated['logo']);
        }

        // Handle banner
        if ($request->boolean('remove_banner') && $umkm->banner) {
            $this->imageService->deleteImage($umkm->banner);
            $validated['banner'] = null;
        } elseif ($request->hasFile('banner')) {
            $this->imageService->deleteImage($umkm->banner);
            $validated['banner'] = $this->imageService->processImage(
                $request->file('banner'),
                'umkm/banners',
                'banner',
                true
            );
        } else {
            unset($validated['banner']);
        }

        $validated['is_active'] = $request->boolean('is_active');
        unset($validated['remove_logo'], $validated['remove_banner']);

        $umkm->update($validated);

        return redirect()
            ->route('admin.umkms.index')
            ->with('success', "UMKM {$umkm->name} berhasil diperbarui.");
    }

    /**
     * Soft delete the specified UMKM.
     */
    public function destroy(Umkm $umkm)
    {
        $name = $umkm->name;
        $umkm->delete();

        return redirect()
            ->route('admin.umkms.index')
            ->with('success', "UMKM {$name} berhasil dihapus.");
    }

    /**
     * Restore a soft deleted UMKM.
     */
    public function restore($id)
    {
        $umkm = Umkm::onlyTrashed()->findOrFail($id);
        $umkm->restore();

        return redirect()
            ->route('admin.umkms.index')
            ->with('success', "UMKM {$umkm->name} berhasil dipulihkan.");
    }

    /**
     * Permanently delete a UMKM.
     */
    public function forceDelete($id)
    {
        $umkm = Umkm::onlyTrashed()->findOrFail($id);
        $name = $umkm->name;

        // Cabut role manager
        if ($umkm->manager_id) {
            $manager = User::find($umkm->manager_id);
            if ($manager && Umkm::where('manager_id', $umkm->manager_id)->where('id', '!=', $umkm->id)->doesntExist()) {
                $manager->removeRole('manager');
            }
        }

        // Delete associated files
        if ($umkm->logo) {
            Storage::disk('public')->delete($umkm->logo);
        }
        if ($umkm->banner) {
            Storage::disk('public')->delete($umkm->banner);
        }
        if ($umkm->images) {
            foreach ($umkm->images as $image) {
                Storage::disk('public')->delete($image);
            }
        }

        $umkm->forceDelete();

        return redirect()
            ->route('admin.umkms.index', ['trashed' => 'only'])
            ->with('success', "UMKM {$name} berhasil dihapus permanen.");
    }

    /**
     * Handle bulk actions.
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => ['required', 'in:delete,restore,force_delete,activate,deactivate'],
            'ids'    => ['required', 'array'],
            'ids.*'  => ['integer'],
        ]);

        $ids    = $request->input('ids');
        $action = $request->input('action');
        $count  = 0;

        switch ($action) {
            case 'delete':
                $count   = Umkm::whereIn('id', $ids)->delete();
                $message = "{$count} UMKM berhasil dihapus.";
                break;
            case 'restore':
                $count   = Umkm::onlyTrashed()->whereIn('id', $ids)->restore();
                $message = "{$count} UMKM berhasil dipulihkan.";
                break;
            case 'force_delete':
                $umkms = Umkm::onlyTrashed()->whereIn('id', $ids)->get();
                foreach ($umkms as $umkm) {
                    if ($umkm->logo)   Storage::disk('public')->delete($umkm->logo);
                    if ($umkm->banner) Storage::disk('public')->delete($umkm->banner);
                    $umkm->forceDelete();
                    $count++;
                }
                $message = "{$count} UMKM berhasil dihapus permanen.";
                break;
            case 'activate':
                $count   = Umkm::whereIn('id', $ids)->update(['is_active' => true]);
                $message = "{$count} UMKM berhasil diaktifkan.";
                break;
            case 'deactivate':
                $count   = Umkm::whereIn('id', $ids)->update(['is_active' => false]);
                $message = "{$count} UMKM berhasil dinonaktifkan.";
                break;
        }

        return back()->with('success', $message);
    }
}
