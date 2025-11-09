<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'quantity',
        'image',
        'featured',
        'discount_percent',
        'price_sale',
        'sale_start_at',
        'sale_end_at',
    ];

    protected $casts = [
        'images'           => 'array',
        'discount_percent' => 'integer',
        'price_sale'       => 'integer',
        'sale_start_at'    => 'datetime',
        'sale_end_at'      => 'datetime',
        'price'            => 'decimal:2',
        'quantity'         => 'integer',
        'featured'         => 'boolean',
        'created_at'       => 'datetime',
        'updated_at'       => 'datetime',
    ];

    protected $appends = ['image_url_resolved', 'price_text', 'is_new'];

    /* ---------------- Relations ---------------- */

    // TẤT CẢ review (không filter)
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    // Review đã duyệt
    public function approvedReviews(): HasMany
    {
        return $this->hasMany(Review::class)->where('approved', true);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /* ---------------- Routing ---------------- */

    public function getRouteKeyName()
    {
        return 'slug';
    }

    /* ---------------- Pricing helpers ---------------- */

    public function getFinalPriceAttribute(): int
    {
        $base = (int) ($this->price ?? 0);

        if ($this->is_in_sale_window) {
            if ($this->price_sale && $this->price_sale > 0 && $this->price_sale < $base) {
                return (int) $this->price_sale;
            }
            $p = (int) ($this->discount_percent ?? 0);
            if ($p > 0 && $p <= 100) {
                return (int) round($base * (100 - $p) / 100);
            }
        }
        return $base;
    }

    public function getIsOnSaleAttribute(): bool
    {
        return $this->is_in_sale_window && $this->final_price < (int) ($this->price ?? 0);
    }

    public function getEffectiveDiscountPercentAttribute(): int
    {
        $base  = (int) ($this->price ?? 0);
        $final = (int) $this->final_price;
        if ($base > 0 && $final < $base) {
            return (int) round(100 - ($final * 100 / $base));
        }
        return 0;
    }

    /* ---------------- Media / UI helpers ---------------- */

    public function getImageUrlResolvedAttribute(): string
    {
        $raw = trim((string) ($this->image ?? ''));
        if ($raw === '') return asset('images/placeholder.png');

        $v = str_replace('\\', '/', $raw);

        // URL tuyệt đối
        if (preg_match('#^https?://#i', $v)) return $v;

        // Cắt bớt prefix dư
        if (Str::contains($v, '/storage/')) {
            $v = Str::of($v)->afterLast('/storage/')->value();
        }
        $v = preg_replace('#^(public/|storage/)#', '', $v);
        $v = ltrim($v, '/');

        // Nếu chỉ là tên file -> thử vài thư mục quen dùng
        $candidates = Str::contains($v, '/')
            ? [$v]
            : [$v, "products/$v", "uploads/$v", "images/$v", "img/$v"];

        // 1) storage/app/public
        foreach ($candidates as $rel) {
            if (Storage::disk('public')->exists($rel)) {
                return asset('storage/' . $rel);
            }
        }

        // 2) public/
        foreach ($candidates as $rel) {
            if (file_exists(public_path($rel))) {
                return asset($rel);
            }
        }

        return asset('images/placeholder.png');
    }

    public function getPriceTextAttribute(): string
    {
        $p = (float) ($this->price ?? 0);
        return $p > 0 ? number_format($p, 0, ',', '.') . ' đ' : 'Liên hệ';
    }

    public function getIsNewAttribute(): bool
    {
        return $this->created_at ? $this->created_at->gt(now()->subDays(14)) : false;
    }

    /* ---------------- Ratings (fix 0.0) ---------------- */

    // Accessor GHI ĐÈ rating_avg (kể cả khi có cột trong DB)
    public function getRatingAvgAttribute(): float
    {
        $avg = $this->approvedReviews()->avg('rating');
        return round((float) ($avg ?? 0), 1);
    }

    // Accessor GHI ĐÈ rating_count
    public function getRatingCountAttribute(): int
    {
        return (int) $this->approvedReviews()->count();
    }
}
