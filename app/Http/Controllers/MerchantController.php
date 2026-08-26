<?php

namespace App\Http\Controllers;

use App\Models\Umkm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MerchantController extends Controller
{
    /**
     * Tampilkan form pendaftaran UMKM.
     * Hanya untuk user yang belum punya UMKM (pending atau active).
     */
    public function create()
    {
        $user = Auth::user();

        // Cek apakah user sudah punya UMKM yang didaftarkan
        $existingUmkm = Umkm::where('submitted_by', $user->id)
            ->orWhere('manager_id', $user->id)
            ->withTrashed()
            ->first();

        if ($existingUmkm) {
            return redirect()->route('merchant.status')
                ->with('info', 'Anda sudah memiliki pendaftaran UMKM.');
        }

        return view('merchant.register');
    }

    /**
     * Simpan pendaftaran UMKM baru.
     * Status awal: 'pending' (menunggu verifikasi admin)
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        // Validasi tidak ada pendaftaran yang sedang berjalan
        $existingUmkm = Umkm::where('submitted_by', $user->id)
            ->orWhere('manager_id', $user->id)
            ->first();

        if ($existingUmkm) {
            return redirect()->route('merchant.status')
                ->with('info', 'Anda sudah memiliki pendaftaran UMKM.');
        }

        $validated = $request->validate([
            'name'         => ['required', 'string', 'max:255'],
            'nagari_name'  => ['required', 'string', 'max:255'],
            'tagline'      => ['nullable', 'string', 'max:500'],
            'about'        => ['nullable', 'string', 'max:3000'],
            'address'      => ['nullable', 'string', 'max:500'],
            'phone'        => ['nullable', 'string', 'max:20'],
            'email'        => ['nullable', 'email', 'max:255'],
            'whatsapp'     => ['nullable', 'string', 'max:20'],
            'instagram'    => ['nullable', 'string', 'max:255'],
            'facebook'     => ['nullable', 'string', 'max:255'],
        ], [
            'name.required'        => 'Nama UMKM wajib diisi.',
            'nagari_name.required' => 'Nama Nagari wajib diisi.',
        ]);

        $umkm = Umkm::create([
            ...$validated,
            'submitted_by' => $user->id,
            'manager_id'   => $user->id, // User yang mendaftar otomatis sebagai calon manager
            'status'       => Umkm::STATUS_PENDING,
            'is_active'    => false, // Tidak aktif sampai diverifikasi admin
        ]);

        return redirect()->route('merchant.status')
            ->with('success', 'Pendaftaran UMKM "' . $umkm->name . '" berhasil dikirim! Admin akan memverifikasi dalam 1-3 hari kerja.');
    }

    /**
     * Tampilkan status pendaftaran UMKM milik user yang login.
     */
    public function status()
    {
        $user = Auth::user();

        $umkm = Umkm::where('submitted_by', $user->id)
            ->orWhere('manager_id', $user->id)
            ->withTrashed()
            ->first();

        return view('merchant.status', compact('umkm'));
    }
}
