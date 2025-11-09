<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    /**
     * Danh sách đơn hàng + lọc nhanh
     * GET /admin/orders  (admin.orders.index)
     */
    public function index(Request $request)
    {
        $q      = trim((string) $request->query('q', ''));   // tìm theo id / tên / email
        $status = $request->query('status');                 // lọc trạng thái
        $per    = max(10, min((int) $request->query('per', 20), 100));

        $orders = Order::query()
            ->with('user')
            ->when($q !== '', function ($qb) use ($q) {
                $qb->where(function ($qq) use ($q) {
                    if (ctype_digit($q)) {
                        $qq->orWhere('id', (int) $q); // tìm đúng ID
                    }
                    $qq->orWhereHas('user', function ($u) use ($q) {
                        $u->where('name',  'like', "%{$q}%")
                          ->orWhere('email','like', "%{$q}%");
                    });
                });
            })
            ->when($status !== null && $status !== '', fn ($qb) => $qb->where('status', (int) $status))
            ->latest('id')
            ->paginate($per)
            ->appends($request->query()); // ✅ giữ toàn bộ query string cho pagination

        return view('admin.orders.index', [
            'orders' => $orders,
            'q'      => $q,
            'status' => $status,
            'per'    => $per,
        ]);
    }

    /**
     * Xem chi tiết đơn
     * GET /admin/orders/{order}  (admin.orders.show)
     */
    public function show(Order $order)
    {
        $order->load(['items.product', 'user']);
        $subtotal = $order->items->sum(fn($it) => $it->price * $it->quantity);

        return view('admin.orders.show', compact('order', 'subtotal'));
    }

    /**
     * Cập nhật trạng thái đơn (select hoặc các action nhanh)
     * PATCH /admin/orders/{order}  (admin.orders.update)
     */
    public function update(Request $request, Order $order)
    {
        // Action nhanh (tùy chọn): confirm/ship/done/cancel/refund
        if ($action = $request->input('action')) {
            $map = [
                'confirm' => Order::STATUS_PROCESSING,
                'ship'    => Order::STATUS_DELIVERED,  // đổi nếu có trạng thái "đang giao"
                'done'    => Order::STATUS_DELIVERED,
                'cancel'  => Order::STATUS_CANCELLED,
                'refund'  => Order::STATUS_REFUNDED,
            ];

            if (isset($map[$action])) {
                $to = $map[$action];

                if ($order->canTransitionTo($to) || in_array($action, ['refund'], true)) {
                    $order->update(['status' => $to]);
                    return back()->with('ok', 'Đã cập nhật trạng thái đơn hàng.');
                }

                return back()->with('err', 'Trạng thái không hợp lệ cho thao tác này.');
            }
        }

        // Cập nhật qua select trạng thái
        $data = $request->validate([
            'status' => 'required|integer|min:0|max:5',
        ]);

        $order->update($data);

        return back()->with('ok', 'Đã cập nhật trạng thái đơn hàng.');
    }
}
