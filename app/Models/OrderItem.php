<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    use HasFactory;

    protected $table = 'order_items';

    // Bảng của bạn CÓ created_at/updated_at -> giữ mặc định true, KHÔNG set $timestamps = false

    protected $fillable = [
        'order_id',
        'product_id',
        'name',      // nếu có cột, còn không có thì bỏ dòng này
        'price',
        'qty',       // cột thật trong DB
        'quantity',  // alias để mass-assign
        'note',      // có trong schema
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'qty'   => 'integer',
    ];

    /* ========= Relationships ========= */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /* ========= Aliases & Computed ========= */
    // quantity <-> qty
    public function getQuantityAttribute(): int
    {
        return (int)($this->attributes['qty'] ?? 0);
    }
    public function setQuantityAttribute($value): void
    {
        $this->attributes['qty'] = (int)$value;
    }

    // làm sạch giá khi set (chấp nhận "590.000đ")
    public function setPriceAttribute($value): void
    {
        if (is_string($value)) {
            $value = preg_replace('/[^\d.]/', '', $value);
        }
        $this->attributes['price'] = (float)$value;
    }

    // Tổng dòng = price * qty (không dùng subtotal)
    public function getLineTotalAttribute(): float
    {
        $qty   = (int)($this->attributes['qty'] ?? 0);
        $price = (float)($this->attributes['price'] ?? 0);
        return (float)($price * $qty);
    }
}
