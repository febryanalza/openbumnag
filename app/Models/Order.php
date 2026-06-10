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
    ];

    protected $casts = [
        'payment_details' => 'json',
        'paid_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $appends = ['status_badge'];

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
     * Check if order can be paid
     */
    public function canBePaid(): bool
    {
        return $this->status === 'pending';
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
}
