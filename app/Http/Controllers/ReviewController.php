<?php
// app/Http/Controllers/ReviewController.php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReviewController extends Controller
{
    /**
     * POST /products/{product}/reviews
     */
    public function store(Product $product, Request $request)
    {
        // ✅ Truyền MODEL vào policy (create: Product)
        $this->authorize('create', [Review::class, $product]);

        $data = $request->validate([
            'rating'   => ['nullable','integer','min:1','max:5'],
            'title'    => ['nullable','string','max:150'],
            'body'     => ['nullable','string','max:2000'],
            'order_id' => ['nullable','integer'], // nếu có luồng “đã mua” bạn có thể bổ sung Rule exists + ownership
        ]);

        // Chuẩn hoá rating (mặc định 5 nếu thiếu)
        $rating = (int)($data['rating'] ?? 5);
        $rating = max(1, min(5, $rating));

        // Duyệt tự động hay chờ duyệt theo config/reviews.php
        $approved = ! (bool) config('reviews.moderation', false);

        // Một người chỉ 1 review/1 sản phẩm → update nếu đã tồn tại
        $review = Review::firstOrNew([
            'user_id'    => $request->user()->id,
            'product_id' => $product->id,
        ]);

        $review->fill([
            'rating'   => $rating,
            'title'    => $data['title'] ?? null,
            'body'     => $data['body']  ?? null,
            'order_id' => $data['order_id'] ?? $review->order_id,
            'approved' => $approved,
        ])->save();

        return back()->with('success', $approved
            ? 'Cảm ơn bạn đã đánh giá sản phẩm!'
            : 'Đã gửi đánh giá, vui lòng chờ duyệt.');
    }

    /**
     * PUT /products/{product}/reviews/{review}
     * (Nếu policy của bạn chỉ cần Review, không cần Product, có thể bỏ $product)
     */
    public function update(Product $product, Review $review, Request $request)
    {
        // Đảm bảo review thuộc đúng product trong URL (tránh sửa nhầm)
        if ((int)$review->product_id !== (int)$product->id) {
            abort(404);
        }

        $this->authorize('update', $review);

        $data = $request->validate([
            'rating' => ['sometimes','integer','min:1','max:5'],
            'title'  => ['nullable','string','max:150'],
            'body'   => ['nullable','string','max:2000'],
            // Cho phép admin/mod đổi trạng thái nếu policy cho phép
            'approved' => ['sometimes','boolean'],
        ]);

        if (array_key_exists('rating', $data)) {
            $data['rating'] = max(1, min(5, (int)$data['rating']));
        }

        // Nếu user thường: chặn thay đổi 'approved'
        if (! $request->user()->can('moderate-reviews')) {
            unset($data['approved']);
        }

        $review->update($data);

        return back()->with('success', 'Đã cập nhật đánh giá.');
    }

    /**
     * DELETE /products/{product}/reviews/{review}
     */
    public function destroy(Product $product, Review $review, Request $request)
    {
        if ((int)$review->product_id !== (int)$product->id) {
            abort(404);
        }

        $this->authorize('delete', $review);

        $review->delete();

        return back()->with('success', 'Đã xoá đánh giá.');
    }
}
