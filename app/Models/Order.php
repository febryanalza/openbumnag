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
        'tracking_status', // pending, processing, shipped, in_transit, delivered, cancelled
        'shipping_carrier',
        'courier_name',
        'tracking_number',
        'shipped_at',
        'delivered_at',
    ];

    protected $casts = [
        'payment_details' => 'json',
        'paid_at' => 'datetime',
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $appends = ['status_badge', 'tracking_badge'];

    /**
     * Relasi ke OrderTracking (Timeline pelacakan)
     */
    public function trackings(): HasMany
    {
        return $this->hasMany(OrderTracking::class)->orderBy('created_at', 'desc');
    }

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
     * Check if payment method is COD (Cash on Delivery)
     */
    public function isCod(): bool
    {
        return strtolower($this->payment_method ?? '') === 'cod';
    }

    /**
     * Get status badge
     */
    public function getStatusBadgeAttribute()
    {
        if ($this->isCod() && $this->status === 'pending') {
            return ['label' => 'COD (Menunggu Pengiriman)', 'color' => 'warning'];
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

    // Tracking status constants
    const TRACKING_STATUSES = [
        'pending'    => 'Menunggu Diproses',
        'processing' => 'Diproses',
        'shipped'    => 'Dikirim ke Kurir',
        'in_transit' => 'Dalam Pengiriman',
        'delivered'  => 'Sampai Tujuan',
        'cancelled'  => 'Dibatalkan',
    ];

    /**
     * Get tracking badge for UI
     */
    public function getTrackingBadgeAttribute()
    {
        $labels = [
            'pending'    => ['label' => 'Menunggu', 'color' => 'yellow'],
            'processing' => ['label' => 'Diproses', 'color' => 'blue'],
            'shipped'    => ['label' => 'Dikirim', 'color' => 'indigo'],
            'in_transit' => ['label' => 'Dalam Pengiriman', 'color' => 'purple'],
            'delivered'  => ['label' => 'Terkirim', 'color' => 'green'],
            'cancelled'  => ['label' => 'Dibatalkan', 'color' => 'red'],
        ];
        // fallback to pending if null
        $status = $this->tracking_status ?? 'pending';
        return $labels[$status] ?? ['label' => 'Tidak Diketahui', 'color' => 'gray'];
    }

    /**
     * Check if order can be paid online
     */
    public function canBePaid(): bool
    {
        return $this->status === 'pending' && !$this->isCod();
    }

    /**
     * Check if order is paid
     */
    public function isPaid(): bool
    {
        return in_array($this->status, ['paid', 'success']);
    }

    public function getCourierNameAttribute($value)
    {
        return $value ?? ($this->attributes['shipping_carrier'] ?? null);
    }

    /**
     * Helper untuk mencatat log timeline tracking
     */
    public function addTrackingEvent(string $status, string $title, ?string $description = null, ?string $location = null): OrderTracking
    {
        return $this->trackings()->create([
            'status'      => $status,
            'title'       => $title,
            'description' => $description,
            'location'    => $location,
        ]);
    }

    /**
     * Stepper status pesanan ala Shopee:
     * 1. Pesanan Dibuat
     * 2. Pembayaran Terverifikasi (atau COD Dikonfirmasi)
     * 3. Sedang Dikemas
     * 4. Sedang Dikirim
     * 5. Selesai / Sampai
     */
    public function getShopeeStepsAttribute(): array
    {
        $trackingStatus = $this->tracking_status ?? 'pending';
        $isCancelled = in_array($this->status, ['cancelled', 'failed']) || $trackingStatus === 'cancelled';

        $steps = [
            [
                'key'         => 'placed',
                'title'       => 'Pesanan Dibuat',
                'description' => 'Pesanan berhasil dibuat',
                'time'        => $this->created_at,
                'status'      => 'completed',
                'icon'        => 'document-text',
            ],
            [
                'key'         => 'paid',
                'title'       => $this->isCod() ? 'COD Dikonfirmasi' : 'Pembayaran Terverifikasi',
                'description' => $this->isCod() ? 'Pesanan disetujui untuk dikirim' : 'Pembayaran berhasil dikonfirmasi',
                'time'        => $this->paid_at ?? ($this->isCod() ? $this->created_at : null),
                'status'      => 'pending',
                'icon'        => 'credit-card',
            ],
            [
                'key'         => 'processing',
                'title'       => 'Sedang Dikemas',
                'description' => 'Penjual sedang menyiapkan produk',
                'time'        => null,
                'status'      => 'pending',
                'icon'        => 'cube',
            ],
            [
                'key'         => 'shipped',
                'title'       => 'Sedang Dikirim',
                'description' => $this->courier_name ? "Diserahkan ke {$this->courier_name}" : 'Dalam proses pengiriman kurir',
                'time'        => $this->shipped_at,
                'status'      => 'pending',
                'icon'        => 'truck',
            ],
            [
                'key'         => 'delivered',
                'title'       => 'Pesanan Selesai',
                'description' => 'Paket telah diterima pelanggan',
                'time'        => $this->delivered_at,
                'status'      => 'pending',
                'icon'        => 'check-circle',
            ],
        ];

        if ($isCancelled) {
            foreach ($steps as &$s) {
                if ($s['key'] !== 'placed') {
                    $s['status'] = 'cancelled';
                }
            }
            return $steps;
        }

        // Tentukan kelulusan tahapan
        $isPaid = $this->isPaid() || ($this->isCod() && in_array($trackingStatus, ['processing', 'shipped', 'in_transit', 'delivered']));
        if ($isPaid) {
            $steps[1]['status'] = 'completed';
        } elseif ($this->status === 'pending' && !$this->isCod()) {
            $steps[1]['status'] = 'current';
        }

        if (in_array($trackingStatus, ['processing', 'shipped', 'in_transit', 'delivered'])) {
            $steps[2]['status'] = 'completed';
        } elseif ($trackingStatus === 'pending' && $isPaid) {
            $steps[2]['status'] = 'current';
        }

        if (in_array($trackingStatus, ['shipped', 'in_transit', 'delivered'])) {
            $steps[3]['status'] = (in_array($trackingStatus, ['delivered'])) ? 'completed' : 'current';
        }

        if ($trackingStatus === 'delivered') {
            $steps[4]['status'] = 'completed';
        }

        return $steps;
    }

    /**
     * Update status
     */
    public function updateStatus($newStatus, $details = null)
    {
        $this->status = $newStatus;

        if (in_array($newStatus, ['paid', 'success']) && !$this->paid_at) {
            $this->paid_at = now();
        }

        if ($details) {
            $this->payment_details = $details;
        }

        $this->save();
    }
}
