<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Casts\AsCollection;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'user_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'customer_address',
        'customer_city',
        'customer_postal_code',
        'subtotal',
        'tax',
        'shipping_cost',
        'discount_amount',
        'total_amount',
        'status', // pending, paid, success, failed, cancelled, refunded
        'payment_method', // midtrans, bank_transfer, etc
        'transaction_id', // Midtrans transaction ID
        'snap_token',
        'notes',
        'payment_details', // JSON untuk menyimpan detail pembayaran dari Midtrans
        'paid_at',
        'tracking_status',
        'shipping_courier',
        'tracking_number',
        'tracking_notes',
        'status_history',
        'confirmed_at',
        'prepared_at',
        'shipped_at',
        'completed_at',
    ];

    protected $casts = [
        'payment_details' => 'json',
        'status_history' => 'array',
        'paid_at' => 'datetime',
        'confirmed_at' => 'datetime',
        'prepared_at' => 'datetime',
        'shipped_at' => 'datetime',
        'completed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $appends = ['status_badge', 'tracking_badge'];

    /**
     * Relasi ke OrderItem
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Relasi ke User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Generate unique order number
     */
    public static function generateOrderNumber()
    {
        do {
            $orderNumber = 'ORD-' . date('YmdHis') . '-' . strtoupper(substr(uniqid(), -6));
        } while (self::where('order_number', $orderNumber)->exists());

        return $orderNumber;
    }

    /**
     * Get status badge
     */
    public function getStatusBadgeAttribute()
    {
        if ($this->payment_method === 'cod') {
            if ($this->status === 'pending') {
                return ['label' => 'COD (Bayar di Tempat)', 'color' => 'warning'];
            }
            if (in_array($this->status, ['paid', 'success'])) {
                return ['label' => 'COD (Lunas)', 'color' => 'success'];
            }
        }

        $badges = [
            'pending' => ['label' => 'Menunggu', 'color' => 'warning'],
            'paid' => ['label' => 'Dibayar', 'color' => 'success'],
            'success' => ['label' => 'Berhasil', 'color' => 'success'],
            'failed' => ['label' => 'Gagal', 'color' => 'danger'],
            'cancelled' => ['label' => 'Dibatalkan', 'color' => 'secondary'],
            'refunded' => ['label' => 'Dikembalikan', 'color' => 'info'],
        ];

        return $badges[$this->status] ?? ['label' => 'Unknown', 'color' => 'secondary'];
    }

    /**
     * Check if order can be paid online
     */
    public function canBePaid(): bool
    {
        return $this->status === 'pending' && $this->payment_method !== 'cod';
    }

    /**
     * Check if order is COD
     */
    public function isCod(): bool
    {
        return $this->payment_method === 'cod';
    }

    /**
     * Check if order is paid
     */
    public function isPaid(): bool
    {
        return in_array($this->status, ['paid', 'success']);
    }

    /**
     * Update status
     */
    public function updateStatus($newStatus, $details = null)
    {
        $this->status = $newStatus;

        if ($newStatus === 'success' && !$this->paid_at) {
            $this->paid_at = now();
        }

        if ($details) {
            $this->payment_details = $details;
        }

        $this->save();
    }

    /**
     * Tracking Status Definitions
     */
    public static function getTrackingStatuses(): array
    {
        return [
            'menunggu konfirmasi' => [
                'key'         => 'menunggu konfirmasi',
                'label'       => 'Menunggu Konfirmasi',
                'step'        => 1,
                'color'       => 'amber',
                'badge_class' => 'bg-amber-100 text-amber-800 border-amber-300',
                'dot_class'   => 'bg-amber-500',
                'icon'        => 'clock',
                'description' => 'Pesanan telah masuk dan menunggu konfirmasi dari penjual.',
            ],
            'pesanan diterima' => [
                'key'         => 'pesanan diterima',
                'label'       => 'Pesanan Diterima',
                'step'        => 2,
                'color'       => 'blue',
                'badge_class' => 'bg-blue-100 text-blue-800 border-blue-300',
                'dot_class'   => 'bg-blue-500',
                'icon'        => 'check-circle',
                'description' => 'Pesanan telah dikonfirmasi dan diterima oleh pihak toko/penjual.',
            ],
            'pesanan di siapkan' => [
                'key'         => 'pesanan di siapkan',
                'label'       => 'Pesanan Disiapkan',
                'step'        => 3,
                'color'       => 'indigo',
                'badge_class' => 'bg-indigo-100 text-indigo-800 border-indigo-300',
                'dot_class'   => 'bg-indigo-500',
                'icon'        => 'cube',
                'description' => 'Produk sedang dikemas dan dipersiapkan untuk pengiriman.',
            ],
            'pesanan di antar' => [
                'key'         => 'pesanan di antar',
                'label'       => 'Pesanan Diantar',
                'step'        => 4,
                'color'       => 'purple',
                'badge_class' => 'bg-purple-100 text-purple-800 border-purple-300',
                'dot_class'   => 'bg-purple-500',
                'icon'        => 'truck',
                'description' => 'Pesanan sedang dalam proses perjalanan diantar ke alamat Anda.',
            ],
            'pesanan selesai' => [
                'key'         => 'pesanan selesai',
                'label'       => 'Pesanan Selesai',
                'step'        => 5,
                'color'       => 'emerald',
                'badge_class' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                'dot_class'   => 'bg-emerald-500',
                'icon'        => 'badge-check',
                'description' => 'Pesanan telah diterima oleh pembeli dan transaksi selesai.',
            ],
            'dibatalkan' => [
                'key'         => 'dibatalkan',
                'label'       => 'Dibatalkan',
                'step'        => 0,
                'color'       => 'rose',
                'badge_class' => 'bg-rose-100 text-rose-800 border-rose-300',
                'dot_class'   => 'bg-rose-500',
                'icon'        => 'x-circle',
                'description' => 'Pesanan telah dibatalkan.',
            ],
        ];
    }

    /**
     * Normalisasi string status tracking
     */
    public static function normalizeTrackingStatus(?string $status): string
    {
        $status = strtolower(trim((string) $status));
        if ($status === 'pesanan disiapkan') {
            return 'pesanan di siapkan';
        }
        if ($status === 'pesanan diantar') {
            return 'pesanan di antar';
        }
        if ($status === 'menunggu konfimasi') {
            return 'menunggu konfirmasi';
        }
        return $status ?: 'menunggu konfirmasi';
    }

    /**
     * Get tracking badge info attribute
     */
    public function getTrackingBadgeAttribute(): array
    {
        $statuses = self::getTrackingStatuses();
        $normalized = self::normalizeTrackingStatus($this->tracking_status);

        return $statuses[$normalized] ?? [
            'key'         => $normalized,
            'label'       => ucwords($normalized),
            'step'        => 1,
            'color'       => 'gray',
            'badge_class' => 'bg-gray-100 text-gray-800 border-gray-300',
            'dot_class'   => 'bg-gray-500',
            'icon'        => 'clock',
            'description' => 'Status pesanan sedang diperbarui.',
        ];
    }

    /**
     * Get current step number (1 to 5)
     */
    public function getTrackingStepAttribute(): int
    {
        return $this->tracking_badge['step'] ?? 1;
    }

    /**
     * Update tracking status dengan log history & timestamp
     */
    public function updateTrackingStatus(
        string $newStatus,
        ?string $note = null,
        ?string $courier = null,
        ?string $trackingNumber = null,
        ?string $actor = null
    ): void {
        $normalized = self::normalizeTrackingStatus($newStatus);
        $this->tracking_status = $normalized;

        if ($courier) {
            $this->shipping_courier = $courier;
        }
        if ($trackingNumber) {
            $this->tracking_number = $trackingNumber;
        }
        if ($note) {
            $this->tracking_notes = $note;
        }

        // Set timestamps
        $now = now();
        if ($normalized === 'pesanan diterima' && !$this->confirmed_at) {
            $this->confirmed_at = $now;
        } elseif ($normalized === 'pesanan di siapkan' && !$this->prepared_at) {
            $this->prepared_at = $now;
        } elseif ($normalized === 'pesanan di antar' && !$this->shipped_at) {
            $this->shipped_at = $now;
        } elseif ($normalized === 'pesanan selesai' && !$this->completed_at) {
            $this->completed_at = $now;
        }

        // Tambah ke history
        $statuses = self::getTrackingStatuses();
        $label = $statuses[$normalized]['label'] ?? ucwords($normalized);

        $history = $this->status_history ?? [];
        $history[] = [
            'status'     => $normalized,
            'title'      => $label,
            'time'       => $now->format('Y-m-d H:i:s'),
            'note'       => $note ?: ($statuses[$normalized]['description'] ?? null),
            'actor'      => $actor ?: (auth()->check() ? auth()->user()->name : 'Sistem'),
            'courier'    => $this->shipping_courier,
            'tracking_no'=> $this->tracking_number,
        ];

        $this->status_history = $history;
        $this->save();
    }
}
