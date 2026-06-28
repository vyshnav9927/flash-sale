<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    // ─── Order Status ─────────────────────────────────────────────────────────
    const STATUS_PENDING    = 0;
    const STATUS_CONFIRMED  = 1;
    const STATUS_PROCESSING = 2;
    const STATUS_SHIPPED    = 3;
    const STATUS_DELIVERED  = 4;
    const STATUS_CANCELLED  = 5;
    const STATUS_REFUNDED   = 6;
    
    

    const STATUS_LABELS = [
        self::STATUS_PENDING    => 'Pending',
        self::STATUS_CONFIRMED  => 'Confirmed',
        self::STATUS_PROCESSING => 'Processing',
        self::STATUS_SHIPPED    => 'Shipped',
        self::STATUS_DELIVERED  => 'Delivered',
        self::STATUS_CANCELLED  => 'Cancelled',
        self::STATUS_REFUNDED   => 'Refunded',
    ];

    // ─── Payment Status ───────────────────────────────────────────────────────
    const PAYMENT_UNPAID             = 0;
    const PAYMENT_PAID               = 1;
    const PAYMENT_PARTIALLY_REFUNDED = 2;
    const PAYMENT_REFUNDED           = 3;

    const PAYMENT_LABELS = [
        self::PAYMENT_UNPAID             => 'Unpaid',
        self::PAYMENT_PAID               => 'Paid',
        self::PAYMENT_PARTIALLY_REFUNDED => 'Partially Refunded',
        self::PAYMENT_REFUNDED           => 'Refunded',
    ];

    protected $fillable = [
        'order_number',
        'user_id',
        'status',
        'payment_status',
        'payment_method',
        'subtotal',
        'discount',
        'shipping_charge',
        'tax',
        'total',
        'shipping_name',
        'shipping_email',
        'shipping_phone',
        'shipping_address',
        'shipping_city',
        'shipping_state',
        'shipping_postal_code',
        'shipping_country',
        'coupon_code',
        'notes',
        'shipped_at',
        'delivered_at',
    ];

    protected $casts = [
        'status'          => 'integer',
        'payment_status'  => 'integer',
        'subtotal'        => 'decimal:2',
        'discount'        => 'decimal:2',
        'shipping_charge' => 'decimal:2',
        'tax'             => 'decimal:2',
        'total'           => 'decimal:2',
        'shipped_at'      => 'datetime',
        'delivered_at'    => 'datetime',
    ];

    // ─── Boot ─────────────────────────────────────────────────────────────────

    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            if (empty($order->order_number)) {
                $order->order_number = static::generateOrderNumber();
            }
        });
    }

    // ─── Relationships ────────────────────────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // ─── Accessors ────────────────────────────────────────────────────────────

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? 'Unknown';
    }

    public function getPaymentStatusLabelAttribute(): string
    {
        return self::PAYMENT_LABELS[$this->payment_status] ?? 'Unknown';
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────

    public function scopeByStatus($query, int $status)
    {
        return $query->where('status', $status);
    }

    public function scopePaid($query)
    {
        return $query->where('payment_status', self::PAYMENT_PAID);
    }

    // ─── Helpers ──────────────────────────────────────────────────────────────

    public static function generateOrderNumber(): string
    {
        $latest = static::withTrashed()->latest('id')->value('id') ?? 0;
        return 'ORD-' . date('Y') . '-' . str_pad($latest + 1, 6, '0', STR_PAD_LEFT);
    }

    public function isCancellable(): bool
    {
        return in_array($this->status, [self::STATUS_PENDING, self::STATUS_CONFIRMED]);
    }

    public function markAsShipped(): void
    {
        $this->update([
            'status'     => self::STATUS_SHIPPED,
            'shipped_at' => now(),
        ]);
    }

    public function markAsDelivered(): void
    {
        $this->update([
            'status'       => self::STATUS_DELIVERED,
            'delivered_at' => now(),
        ]);
    }
}