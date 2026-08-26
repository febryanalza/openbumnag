<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/**
 * Status UMKM:
 * - pending: mendaftar via frontend, menunggu verifikasi admin
 * - active:  sudah diverifikasi dan aktif (default untuk UMKM yang dibuat admin)
 * - rejected: ditolak admin
 */

/**
 * App\Models\Umkm
 *
 * Merepresentasikan Unit Usaha Mikro, Kecil, dan Menengah (UMKM)
 * yang dikelola di bawah naungan BUMNag.
 * Setiap UMKM dapat memiliki satu manager (user dengan role 'manager').
 */
class Umkm extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'manager_id',
        'submitted_by',
        'name',
        'nagari_name',
        'slug',
        'tagline',
        'about',
        'vision',
        'mission',
        'values',
        'history',
        'logo',
        'banner',
        'images',
        'legal_entity_number',
        'established_date',
        'notary_name',
        'deed_number',
        'address',
        'postal_code',
        'phone',
        'fax',
        'email',
        'website',
        'facebook',
        'instagram',
        'twitter',
        'youtube',
        'tiktok',
        'whatsapp',
        'latitude',
        'longitude',
        'operating_hours',
        'is_active',
        'status',
        'rejection_reason',
    ];

    protected $casts = [
        'images'           => 'array',
        'operating_hours'  => 'array',
        'established_date' => 'date',
        'latitude'         => 'decimal:7',
        'longitude'        => 'decimal:7',
        'is_active'        => 'boolean',
    ];

    // Status constants
    const STATUS_PENDING  = 'pending';
    const STATUS_ACTIVE   = 'active';
    const STATUS_REJECTED = 'rejected';

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($umkm) {
            if (empty($umkm->slug)) {
                $umkm->slug = static::generateUniqueSlug($umkm->name);
            }
        });

        static::updating(function ($umkm) {
            if ($umkm->isDirty('name') && empty($umkm->slug)) {
                $umkm->slug = static::generateUniqueSlug($umkm->name, $umkm->id);
            }
        });
    }

    /**
     * Generate unique slug dari nama UMKM.
     */
    protected static function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $slug         = Str::slug($name);
        $originalSlug = $slug;
        $count        = 1;

        while (static::where('slug', $slug)
            ->when($ignoreId, fn($query) => $query->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        return $slug;
    }

    // ==================== SCOPES ====================

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function scopeRejected($query)
    {
        return $query->where('status', self::STATUS_REJECTED);
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isApproved(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function isRejected(): bool
    {
        return $this->status === self::STATUS_REJECTED;
    }

    // ==================== RELATIONSHIPS ====================

    /**
     * Manager yang mengelola UMKM ini.
     */
    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    /**
     * Katalog produk milik UMKM ini.
     */
    public function catalogs(): HasMany
    {
        return $this->hasMany(Catalog::class, 'umkm_id');
    }

    /**
     * User yang mendaftarkan UMKM ini (via form publik).
     */
    public function submittedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }
}
