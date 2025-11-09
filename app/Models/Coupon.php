<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Carbon;

class Coupon extends Model
{
    /* ============ Cột thật trong DB ============ */
    protected $fillable = [
        'code',
        'amount',              // số tiền giảm cố định (VND)
        'percent',             // % giảm
        'min_order_amount',    // đơn tối thiểu
        'max_discount',        // trần giảm
        'max_uses',            // tổng lượt dùng (null = ∞)
        'max_uses_per_user',   // lượt mỗi user
        'starts_at',           // thời gian bắt đầu
        'ends_at',             // thời gian kết thúc
        'active',              // bật/tắt
        'meta',                // JSON (có thể chứa total_uses ...)
    ];

    protected $casts = [
        'active'    => 'boolean',
        'starts_at' => 'datetime',
        'ends_at'   => 'datetime',
        'meta'      => 'array',
    ];

    /* ============ Quan hệ ============ */

    /** Pivot coupon_user có cột uses */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)
            ->withPivot('uses')
            ->withTimestamps()
            ->using(\Illuminate\Database\Eloquent\Relations\Pivot::class)
            ->as('usage');
    }

    /** Nhật ký sử dụng (nếu có bảng coupon_redemptions) */
    public function redemptions()
    {
        return $this->hasMany(CouponRedemption::class, 'coupon_id');
    }

    /* ============ Helpers gốc theo schema của bạn ============ */

    /** Còn hiệu lực theo thời gian + trạng thái + lượt dùng */
    public function isCurrentlyValid(): bool
    {
        if (!$this->active) return false;

        $now = Carbon::now();
        if ($this->starts_at && $now->lt($this->starts_at)) return false;
        if ($this->ends_at   && $now->gt($this->ends_at))   return false;

        // còn lượt toàn hệ thống?
        if (!is_null($this->max_uses)) {
            $totalUses = $this->total_used; // lấy từ accessor bên dưới
            if ($totalUses >= (int) $this->max_uses) return false;
        }

        // phải có amount hoặc percent
        return !is_null($this->amount) || !is_null($this->percent);
    }

    /** User này còn được dùng dựa theo max_uses_per_user */
    public function canUserUse(?int $userId): bool
    {
        if (!$userId) return true; // guest: không giới hạn per-user
        if (is_null($this->max_uses_per_user)) return true;

        $pivot = $this->users()->where('user_id', $userId)->first()?->usage;
        $used  = (int) ($pivot->uses ?? 0);
        return $used < (int) $this->max_uses_per_user;
    }

    /** Tính số tiền giảm cho subtotal (VND) */
    public function computeDiscount(int $subtotal): int
    {
        if ($subtotal <= 0) return 0;

        if ($this->min_order_amount && $subtotal < (int)$this->min_order_amount) {
            return 0;
        }

        $discount = 0;
        if (!is_null($this->percent)) {
            $discount = (int) floor($subtotal * ((int)$this->percent) / 100);
        } elseif (!is_null($this->amount)) {
            $discount = (int) $this->amount;
        }

        if (!is_null($this->max_discount)) {
            $discount = min($discount, (int)$this->max_discount);
        }

        return max(0, min($discount, $subtotal));
    }

    /** Ghi nhận lượt dùng vào pivot coupon_user (nếu muốn) */
    public function markUsedBy(?int $userId, int $count = 1): void
    {
        if (!$userId) return;

        $pivot = $this->users()->where('user_id', $userId)->first();
        if ($pivot) {
            $uses = (int) $pivot->usage->uses + $count;
            $this->users()->updateExistingPivot($userId, ['uses' => $uses]);
        } else {
            $this->users()->attach($userId, ['uses' => $count]);
        }
    }

    /* ============ “Cầu nối” để view/controller hiện có dùng được ============ */
    // Các accessor bên dưới tạo ra field ảo tương thích với code đã viết: type, value, ...
    protected $appends = [
        'type',
        'value',
        'max_discount_amount',
        'min_order_total',
        'usage_limit',
        'usage_per_user',
        'start_at',
        'end_at',
        'is_active',
        'total_used',
        'remaining_uses',
        'is_in_time_window',
        'is_currently_valid',
    ];

    public function getTypeAttribute(): string
    {
        return !is_null($this->percent) ? 'percent' : 'fixed';
    }

    public function getValueAttribute(): int
    {
        return !is_null($this->percent) ? (int) $this->percent : (int) ($this->amount ?? 0);
    }

    public function getMaxDiscountAmountAttribute(): ?int
    {
        return is_null($this->max_discount) ? null : (int) $this->max_discount;
    }

    public function getMinOrderTotalAttribute(): ?int
    {
        return is_null($this->min_order_amount) ? null : (int) $this->min_order_amount;
    }

    public function getUsageLimitAttribute(): ?int
    {
        return is_null($this->max_uses) ? null : (int) $this->max_uses;
    }

    public function getUsagePerUserAttribute(): ?int
    {
        return is_null($this->max_uses_per_user) ? null : (int) $this->max_uses_per_user;
    }

    public function getStartAtAttribute(): ?Carbon
    {
        return $this->starts_at;
    }

    public function setStartAtAttribute($value): void
    {
        $this->attributes['starts_at'] = $value;
    }

    public function getEndAtAttribute(): ?Carbon
    {
        return $this->ends_at;
    }

    public function setEndAtAttribute($value): void
    {
        $this->attributes['ends_at'] = $value;
    }

    public function getIsActiveAttribute(): bool
    {
        return (bool) $this->active;
    }

    public function setIsActiveAttribute($value): void
    {
        $this->attributes['active'] = (bool) $value;
    }

    /** Tổng lượt dùng: ưu tiên meta['total_uses'], fallback đếm redemptions nếu có */
    public function getTotalUsedAttribute(): int
    {
        if (is_array($this->meta ?? null) && array_key_exists('total_uses', $this->meta)) {
            return (int) ($this->meta['total_uses'] ?? 0);
        }
        try {
            return (int) $this->redemptions()->count();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    public function getRemainingUsesAttribute(): ?int
    {
        return is_null($this->max_uses) ? null : max(0, (int)$this->max_uses - $this->total_used);
    }

    public function getIsInTimeWindowAttribute(): bool
    {
        $now = now();
        if ($this->starts_at && $now->lt($this->starts_at)) return false;
        if ($this->ends_at   && $now->gt($this->ends_at))   return false;
        return true;
    }

    public function getIsCurrentlyValidAttribute(): bool
    {
        return $this->isCurrentlyValid();
    }
}
