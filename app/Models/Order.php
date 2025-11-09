<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    /* ================== Constants ================== */
    // Status
    public const STATUS_PENDING     = 0; // Chờ xử lý
    public const STATUS_PROCESSING  = 1; // Đang xử lý / Đã xác nhận
    public const STATUS_DELIVERED   = 2; // Đã giao / Hoàn tất
    public const STATUS_CANCELLED   = 3; // Đã hủy
    public const STATUS_REFUNDED    = 4; // Hoàn tiền
    public const STATUS_OTHER       = 5; // Khác

    // Payment
    public const PAY_COD        = 0;
    public const PAY_TRANSFER   = 1;
    public const PAY_PAYPAL     = 2;
    public const PAY_MOMO       = 3;

    /* ================== Fillable ================== */
    protected $fillable = [
        'user_id',
        'order_date',
        'status',
        'payment_method',
        'total_amount',
        // payment columns (nếu có)
        'momo_order_id',
        'momo_request_id',
        'paypal_order_id',
        'paid_at',
        // Địa chỉ giao hàng (phương án B)
        'ship_name',
        'ship_phone',
        'ship_province',
        'ship_district',
        'ship_ward',
        'ship_street',
        'ship_note',
    ];

    /* ================== Casts ================== */
    protected $casts = [
        'order_date'      => 'datetime',
        'paid_at'         => 'datetime',
        // ➜ Nếu lưu VND không lẻ, cân nhắc đổi 'integer' để tránh sai số
        'total_amount'    => 'decimal:2',
        'status'          => 'integer',
        'payment_method'  => 'integer',
    ];

    /* ================== Relationships ================== */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    // Giữ tương thích nếu nơi khác còn gọi $order->details
    public function details(): HasMany
    {
        return $this->items();
    }

    /* ================== Maps & Labels ================== */
    public static function statusMap(): array
    {
        return [
            self::STATUS_PENDING    => 'Chờ xử lý',
            self::STATUS_PROCESSING => 'Đang xử lý',
            self::STATUS_DELIVERED  => 'Đã giao',
            self::STATUS_CANCELLED  => 'Đã hủy',
            self::STATUS_REFUNDED   => 'Hoàn tiền',
            self::STATUS_OTHER      => 'Khác',
        ];
    }

    public static function paymentMap(): array
    {
        return [
            self::PAY_COD      => 'COD',
            self::PAY_TRANSFER => 'Chuyển khoản',
            self::PAY_PAYPAL   => 'PayPal',
            self::PAY_MOMO     => 'MoMo',
        ];
    }

    // $order->status_label
    public function getStatusLabelAttribute(): string
    {
        return static::statusMap()[$this->status] ?? (string) $this->status;
    }

    // Alias để tương thích template cũ: $order->readable_status
    public function getReadableStatusAttribute(): string
    {
        return $this->status_label;
    }

    // $order->payment_label
    public function getPaymentLabelAttribute(): string
    {
        return static::paymentMap()[$this->payment_method] ?? (string) $this->payment_method;
    }

    // $order->status_badge_class (Tailwind)
    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING    => 'bg-yellow-100 text-yellow-800',
            self::STATUS_PROCESSING => 'bg-blue-100 text-blue-800',
            self::STATUS_DELIVERED  => 'bg-green-100 text-green-800',
            self::STATUS_CANCELLED  => 'bg-gray-100 text-gray-700',
            self::STATUS_REFUNDED   => 'bg-red-100 text-red-700',
            default                 => 'bg-slate-100 text-slate-700',
        };
    }

    /* ================== Helpers ================== */
    // $order->subtotal: tính theo items (price * qty|quantity)
    public function getSubtotalAttribute(): float
    {
        $items = $this->relationLoaded('items') ? $this->items : $this->items()->get();

        return (float) $items->sum(function ($it) {
            $qty   = (int) ($it->qty ?? $it->quantity ?? 0);
            $price = (float) ($it->price ?? 0);
            return $qty * $price;
        });
    }

    // Trạng thái “kết thúc” (không còn xử lý)
    public function isFinal(): bool
    {
        return in_array($this->status, [
            self::STATUS_DELIVERED,
            self::STATUS_CANCELLED,
            self::STATUS_REFUNDED,
        ], true);
    }

    // Luồng chuyển trạng thái hợp lệ để gắn vào các nút thao tác nhanh
    public function allowedNextStatuses(): array
    {
        $flow = [
            self::STATUS_PENDING    => [self::STATUS_PROCESSING, self::STATUS_CANCELLED],
            self::STATUS_PROCESSING => [self::STATUS_DELIVERED,  self::STATUS_CANCELLED],
            self::STATUS_DELIVERED  => [self::STATUS_REFUNDED],
            self::STATUS_CANCELLED  => [self::STATUS_REFUNDED],
            self::STATUS_REFUNDED   => [],
            self::STATUS_OTHER      => [],
        ];
        return $flow[$this->status] ?? [];
    }

    public function canTransitionTo(int $to): bool
    {
        return in_array($to, $this->allowedNextStatuses(), true);
    }

    /* ================== Scopes ================== */
    public function scopeStatus($q, $status)
    {
        if ($status === '' || $status === null) return $q;
        return $q->where('status', (int) $status);
    }

    public function scopeSearch($q, ?string $term = null)
    {
        $term = trim((string) $term);
        if ($term === '') return $q;

        return $q->where(function ($qq) use ($term) {
            if (ctype_digit($term)) {
                $qq->orWhere('id', (int) $term);
            }
            $qq->orWhereHas('user', function ($uq) use ($term) {
                $uq->where('name',  'like', "%{$term}%")
                   ->orWhere('email','like', "%{$term}%");
            });
        });
    }

    // ==== QUAN TRỌNG: dùng cho Analytics/Dashboard ====
/** Các trạng thái được tính vào doanh thu */
public static function PAID_STATUSES(): array
{
    // Với mapping status hiện tại của bạn, doanh thu nên tính cho:
    // - PROCESSING (đã xác nhận/đang xử lý)
    // - DELIVERED  (đã giao/hoàn tất)
    // (Không tính CANCELLED, REFUNDED, PENDING)
    return [self::STATUS_PROCESSING, self::STATUS_DELIVERED];
}

public function scopePaid($q)
{
    return $q->whereIn('status', self::PAID_STATUSES());
}


}
