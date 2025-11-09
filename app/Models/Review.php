<?php
// app/Models/Review.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    protected $fillable = [
        'user_id', 'product_id', 'order_id',
        'rating', 'title', 'body', 'approved',
    ];

    protected $casts = [
        'rating'   => 'integer',
        'approved' => 'boolean',
    ];

    /* ================= Imports ================= */
    // Nhớ import các model liên quan
    // (Nếu namespace khác, chỉnh lại cho khớp dự án bạn)
    public function user(): BelongsTo    { return $this->belongsTo(User::class); }
    public function product(): BelongsTo { return $this->belongsTo(Product::class); }
    public function order(): BelongsTo   { return $this->belongsTo(Order::class); }

    /* ================= Scopes ================== */
    public function scopeApproved($q) { return $q->where('approved', true); }

    /* ================= Hooks =================== */
    protected static function booted(): void
    {
        // Chuẩn hoá rating 1..5 trước khi lưu
        static::saving(function (Review $r) {
            $r->rating = max(1, min(5, (int) $r->rating));
        });

        // Dùng 1 hàm tĩnh theo product_id để tránh tạo "fake model"
        $recalc = function (int $productId): void {
            if ($productId <= 0) return;

            $agg = static::query()
                ->where('product_id', $productId)
                ->approved()
                ->selectRaw('COUNT(*) AS cnt, COALESCE(AVG(rating),0) AS avg')
                ->first();

            // Lưu ý: cột aggregate ở bảng products là rating_count & rating_avg
            Product::query()
                ->whereKey($productId)
                ->update([
                    'rating_count' => (int) ($agg->cnt ?? 0),
                    'rating_avg'   => round((float) ($agg->avg ?? 0), 2),
                ]);
        };

        static::created(function (Review $r) use ($recalc) {
            $recalc((int) $r->product_id);
        });

        static::updated(function (Review $r) use ($recalc) {
            // Chỉ recalc khi các field ảnh hưởng aggregate thay đổi
            if ($r->wasChanged(['product_id', 'approved', 'rating'])) {
                $recalc((int) $r->product_id);

                // Nếu product_id đổi → recalc cho product cũ để trừ đi
                if ($r->wasChanged('product_id')) {
                    $old = (int) $r->getOriginal('product_id');
                    if ($old && $old !== (int) $r->product_id) {
                        $recalc($old);
                    }
                }
            }
        });

        static::deleted(function (Review $r) use ($recalc) {
            $recalc((int) $r->product_id);
        });
    }
}
