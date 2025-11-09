<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Support\Facades\DB;

class ReviewPolicy
{
    use HandlesAuthorization;

    /**
     * Admin được phép mọi hành động.
     */
    public function before(User $user, string $ability): ?bool
    {
        return ($user->is_admin ?? false) ? true : null;
    }

    /**
     * Cho phép tạo (hoặc upsert) review nếu user đã từng mua product.
     * Chấp nhận cả Product lẫn int (product_id).
     */
    public function create(User $user, Product|int $product): bool
    {
        $productId = $product instanceof Product ? (int) $product->id : (int) $product;
        if ($productId <= 0) return false;

        return $this->hasBought($user->id, $productId);
    }

    /**
     * Chỉ chủ sở hữu review được update.
     */
    public function update(User $user, Review $review): bool
    {
        return (int) $review->user_id === (int) $user->id;
    }

    /**
     * Chỉ chủ sở hữu (hoặc admin qua before) được xoá.
     */
    public function delete(User $user, Review $review): bool
    {
        return (int) $review->user_id === (int) $user->id;
    }

    /* ================= Helpers ================= */

    /**
     * Trả về các trạng thái coi như đã thanh toán/hoàn tất.
     * Nếu dự án có Order::PAID_STATUSES(), dùng nó; nếu không dùng fallback.
     */
    protected function paidStatuses(): array
    {
        if (method_exists(Order::class, 'PAID_STATUSES')) {
            return (array) Order::PAID_STATUSES();
        }
        // Fallback tuỳ dự án của bạn
        return ['paid', 'completed', 'fulfilled', 'shipped', 'captured'];
    }

    /**
     * Kiểm tra user đã mua product này trong các đơn đã thanh toán chưa.
     */
    protected function hasBought(int $userId, int $productId): bool
    {
        return DB::table('orders as o')
            ->join('order_items as oi', 'oi.order_id', '=', 'o.id')
            ->where('o.user_id', $userId)
            ->whereIn('o.status', $this->paidStatuses())
            ->where('oi.product_id', $productId)
            ->exists();
    }
}
