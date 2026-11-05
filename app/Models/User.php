<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

/**
 * App\Models\User
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @mixin \Eloquent
 */
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Check if user can access admin panel
     * Requires at least one role or permission
     */
    /**
     * Check if user can access admin panel (semua role yang punya akses panel)
     */
    public function canAccessAdmin(): bool
    {
        return $this->hasAnyRole(['super_admin', 'admin', 'manager', 'content_manager', 'editor', 'viewer'])
            || $this->hasAnyPermission(['access_admin', 'view_dashboard']);
    }

    /**
     * Check if user is a strict admin (should be auto-redirected to admin panel after login).
     * Manager role dikecualikan — mereka bisa akses admin, tapi tidak diredirect otomatis
     * agar bisa berbelanja / checkout sebagai pembeli biasa.
     */
    public function isStrictAdmin(): bool
    {
        return $this->hasAnyRole(['super_admin', 'admin', 'content_manager', 'editor', 'viewer'])
            || $this->hasAnyPermission(['access_admin', 'view_dashboard']);
    }

    /**
     * Check if user is super admin
     */
    public function isSuperAdmin(): bool
    {
        return $this->hasRole('super_admin');
    }

    /**
     * Check if user is manager
     */
    public function isManager(): bool
    {
        return $this->hasRole('manager');
    }

    /**
     * Check if user can manage users
     */
    public function canManageUsers(): bool
    {
        return $this->isSuperAdmin() 
            || $this->hasPermissionTo('manage_users');
    }

    /**
     * Check if user can manage content (news, catalogs, galleries)
     */
    public function canManageContent(): bool
    {
        return $this->isSuperAdmin()
            || $this->hasAnyPermission(['manage_news', 'manage_catalogs', 'manage_galleries']);
    }

    /**
     * Get the UMKM that this user manages.
     * (hanya berlaku jika user memiliki role 'manager')
     */
    public function umkm(): HasOne
    {
        return $this->hasOne(Umkm::class, 'manager_id');
    }

    /**
     * Get the managed UMKM model instance (either by manager_id or submitted_by).
     */
    public function managedUmkm(): ?Umkm
    {
        return Umkm::where('manager_id', $this->id)
            ->orWhere('submitted_by', $this->id)
            ->first();
    }

    /**
     * Cek apakah user memiliki toko/UMKM atau terafiliasi dengan toko tertentu yang aktif.
     */
    public function sellerUmkm(): ?Umkm
    {
        $umkm = Umkm::where(function($q) {
                $q->where('manager_id', $this->id)
                  ->orWhere('submitted_by', $this->id);
            })
            ->where(function($q) {
                $q->where('status', Umkm::STATUS_ACTIVE)
                  ->orWhere('is_active', true);
            })
            ->first();

        if ($umkm) {
            return $umkm;
        }

        // Jika super_admin atau admin, fallback ke UMKM aktif untuk kemudahan preview/manajemen toko
        if ($this->hasAnyRole(['super_admin', 'admin'])) {
            return Umkm::where('status', Umkm::STATUS_ACTIVE)->first() ?? Umkm::first();
        }

        if ($this->hasRole('manager')) {
            return Umkm::where('manager_id', $this->id)->first() 
                ?? Umkm::where('submitted_by', $this->id)->first();
        }

        return null;
    }

    /**
     * Cek apakah user berhak mengakses portal/halaman penjual
     */
    public function isSeller(): bool
    {
        return $this->sellerUmkm() !== null;
    }
}
