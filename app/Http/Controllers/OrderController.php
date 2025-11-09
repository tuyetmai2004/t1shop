<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

// ✉️ Mail
use App\Mail\OrderPlacedMail;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    /**
     * Cho phép chủ đơn hoặc admin hủy đơn khi đang Pending.
     */
    public function cancel(Order $order, Request $request): RedirectResponse
    {
        $user = $request->user();
        $isOwner = $order->user_id === ($user?->id);
        $isAdmin = $user && (method_exists($user, 'isAdmin') ? $user->isAdmin() : (bool)($user->is_admin ?? false));
        abort_unless($isOwner || $isAdmin, 403);

        if ((int) $order->status !== Order::STATUS_PENDING) {
            return back()->with('error', 'Chỉ có thể hủy đơn khi đơn đang chờ xử lý.');
        }

        DB::transaction(function () use ($order) {
            // (Tuỳ chọn) hoàn kho nếu bạn đã trừ kho khi confirm:
            // foreach ($order->items as $it) {
            //     Product::whereKey($it->product_id)->increment('stock', (int)($it->qty ?? $it->quantity ?? 0));
            // }
            $order->update(['status' => Order::STATUS_CANCELLED]);
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Đã hủy đơn hàng thành công.');
    }

    /**
     * Chuẩn hoá giỏ hàng session về dạng:
     *   $lines = [['product_id'=>int,'qty'=>int,'price'=>int], ...]
     *   $sum   = int (VND)
     */
    private function normalizeCart($sessionCart): array
    {
        $lines = [];
        $sum   = 0;

        $raw = (isset($sessionCart['items']) && is_array($sessionCart['items']))
            ? $sessionCart['items']
            : $sessionCart;

        foreach ((array) $raw as $key => $val) {
            $pid = (int)($val['product_id'] ?? $val['id'] ?? (is_numeric($key) ? $key : 0));

            if (is_array($val)) {
                $qty = (int)($val['qty'] ?? $val['quantity'] ?? $val['sl'] ?? 0);

                $rawPrice = $val['price'] ?? $val['unit_price'] ?? $val['unitPrice'] ?? $val['selling_price'] ?? null;
                if ($rawPrice === null || $rawPrice === '' || (int)$rawPrice === 0) {
                    $price = (int)(Product::find($pid)->price ?? 0);
                } else {
                    $price = is_string($rawPrice) ? (int)preg_replace('/\D/', '', $rawPrice) : (int)$rawPrice;
                }
            } else {
                $qty   = (int)$val; // [productId => qty]
                $price = (int)(Product::find($pid)->price ?? 0);
            }

            if ($pid > 0 && $qty > 0 && $price > 0) {
                $lines[] = ['product_id' => $pid, 'qty' => $qty, 'price' => $price];
                $sum    += $qty * $price;
            }
        }

        return [$lines, $sum];
    }

    /**
     * GET /checkout – hiển thị form điền thông tin (KHÔNG tạo đơn).
     * View: resources/views/checkout/create.blade.php
     */
    public function checkout(Request $request)
    {
        $cartSession = session('cart', []);
        [$lines, $subtotal] = $this->normalizeCart($cartSession);
        if (empty($lines)) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng của bạn đang trống.');
        }

        // Build $items để render tóm tắt
        $productIds = array_column($lines, 'product_id');
        $products   = Product::whereIn('id', $productIds)->get()->keyBy('id');

        $items = [];
        foreach ($lines as $ln) {
            $p = $products[$ln['product_id']] ?? null;
            $items[] = [
                'id'    => $ln['product_id'],
                'name'  => $p->name ?? ('SP #'.$ln['product_id']),
                'price' => $ln['price'],
                'qty'   => $ln['qty'],
                'total' => $ln['price'] * $ln['qty'],
                'image' => $p->image_url ?? $p->image ?? null,
                'url'   => route('products.show', $p->slug ?? $ln['product_id']),
            ];
        }

        // Prefill: old() -> users.def_ship_* -> đơn gần nhất.orders.ship_*
        $user = $request->user();
        $lastOrder = Order::where('user_id', $user->id)->latest('id')->first();

        $get = function (string $key, string $defField, string $orderField) use ($user, $lastOrder) {
            return old($key, $user->{$defField} ?? ($lastOrder->{$orderField} ?? ''));
        };

        $default = [
            'ship_name'     => $get('ship_name',     'def_ship_name',     'ship_name'),
            'ship_phone'    => $get('ship_phone',    'def_ship_phone',    'ship_phone'),
            'ship_province' => $get('ship_province', 'def_ship_province', 'ship_province'),
            'ship_district' => $get('ship_district', 'def_ship_district', 'ship_district'),
            'ship_ward'     => $get('ship_ward',     'def_ship_ward',     'ship_ward'),
            'ship_street'   => $get('ship_street',   'def_ship_street',   'ship_street'),
            'ship_note'     => $get('ship_note',     'def_ship_note',     'ship_note'),
            'save_default'  => old('save_default', false),
        ];

        return view('checkout.create', compact('items','subtotal','user','default'));
    }

    /**
     * POST /checkout/place – Đặt hàng (COD mặc định).
     * Copy địa chỉ ship_* vào orders, và (tuỳ chọn) lưu mặc định vào users.
     */
    public function placeCod(Request $request): RedirectResponse
    {
        $user = $request->user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Vui lòng đăng nhập để đặt hàng.');
        }

        // 1) Validate địa chỉ giao hàng
        $data = $request->validate([
            'ship_name'     => 'required|string|max:100',
            'ship_phone'    => 'required|string|max:20',
            'ship_province' => 'required|string|max:100',
            'ship_district' => 'required|string|max:100',
            'ship_ward'     => 'required|string|max:100',
            'ship_street'   => 'required|string|max:191',
            'ship_note'     => 'nullable|string|max:500',
            'save_default'  => 'sometimes|boolean',
        ]);

        // 2) Tính giỏ hàng
        [$lines, $sum] = $this->normalizeCart(session('cart', []));
        if ($sum <= 0 || empty($lines)) {
            Log::warning('COD sum invalid', ['cart' => session('cart')]);
            return back()->with('error', 'Tổng tiền không hợp lệ.')->withInput();
        }

        try {
            DB::beginTransaction();

            // 3) Tạo Order + "đóng băng" địa chỉ
            /** @var \App\Models\Order $order */
            $order = Order::create([
                'user_id'        => $user->id,
                'order_date'     => now(),
                'status'         => Order::STATUS_PENDING,
                'payment_method' => Order::PAY_COD,
                'total_amount'   => $sum,
                'ship_name'      => $data['ship_name'],
                'ship_phone'     => $data['ship_phone'],
                'ship_province'  => $data['ship_province'],
                'ship_district'  => $data['ship_district'],
                'ship_ward'      => $data['ship_ward'],
                'ship_street'    => $data['ship_street'],
                'ship_note'      => $data['ship_note'] ?? null,
            ]);

            // 4) Items
            $payload = [];
            foreach ($lines as $line) {
                $payload[] = [
                    'product_id' => $line['product_id'],
                    'price'      => $line['price'],
                    'qty'        => $line['qty'],
                ];
            }
            $order->items()->createMany($payload);

            // 5) Lưu làm địa chỉ mặc định nếu người dùng chọn
            if (!empty($data['save_default'])) {
                $user->update([
                    'def_ship_name'     => $data['ship_name'],
                    'def_ship_phone'    => $data['ship_phone'],
                    'def_ship_province' => $data['ship_province'],
                    'def_ship_district' => $data['ship_district'],
                    'def_ship_ward'     => $data['ship_ward'],
                    'def_ship_street'   => $data['ship_street'],
                    'def_ship_note'     => $data['ship_note'] ?? null,
                ]);
            }

            // 6) Auto set mặc định lần đầu nếu user chưa có (không cần tick)
            if (
                empty($user->def_ship_name) &&
                empty($user->def_ship_phone) &&
                empty($user->def_ship_province) &&
                empty($user->def_ship_district) &&
                empty($user->def_ship_ward) &&
                empty($user->def_ship_street)
            ) {
                $user->update([
                    'def_ship_name'     => $data['ship_name'],
                    'def_ship_phone'    => $data['ship_phone'],
                    'def_ship_province' => $data['ship_province'],
                    'def_ship_district' => $data['ship_district'],
                    'def_ship_ward'     => $data['ship_ward'],
                    'def_ship_street'   => $data['ship_street'],
                    'def_ship_note'     => $data['ship_note'] ?? null,
                ]);
            }

            // 6.5) ✉️ Gửi mail xác nhận — chỉ gửi SAU KHI commit thành công.
            // Ưu tiên queue để trả trang nhanh; nếu chưa bật queue, tạm dùng ->send()
            Mail::to($user->email)
                ->cc(config('mail.from.address')) // shop nhận bản sao
                ->queue(
                    (new OrderPlacedMail(
                        $order->load(['items.product', 'user'])
                    ))->afterCommit()
                );

            DB::commit();
            session()->forget('cart');

            return redirect()->route('orders.show', $order)
                ->with('success', 'Đặt hàng thành công (COD). Email xác nhận đã được gửi.');

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('placeCod failed', ['msg' => $e->getMessage()]);
            return back()->with('error', 'Đặt hàng thất bại! ' . $e->getMessage())->withInput();
        }
    }

    /**
     * GET /orders – Lịch sử đơn của tôi.
     */
    public function myOrders(Request $request): View
    {
        $userId = $request->user()->id;
        $status = $request->query('status');
        $per    = max(5, min((int)$request->query('per', 10), 50));

        $orders = Order::query()
            ->with(['items.product'])
            ->where('user_id', $userId)
            ->when(
                $status !== null && $status !== '',
                fn($q) => $q->where('status', (int)$status)
            )
            ->latest('id')
            ->paginate($per)
            ->appends($request->query());

        return view('orders.index', compact('orders', 'status', 'per'));
    }

    /**
     * GET /orders/{order} – chi tiết đơn (chủ đơn hoặc admin).
     */
    public function show(Order $order, Request $request): View
    {
        $user    = $request->user();
        $isOwner = $user && $order->user_id === $user->id;
        $isAdmin = $user && (method_exists($user, 'isAdmin') ? $user->isAdmin() : (bool)($user->is_admin ?? false));
        abort_unless($isOwner || $isAdmin, 403);

        $order->load(['items.product', 'user']);
        $details  = $order->items;

        $subtotal = $details->sum(function ($it) {
            $qty   = (int)($it->qty ?? $it->quantity ?? 0);
            $price = (int)($it->price ?? 0);
            return $qty * $price;
        });

        return view('orders.show', compact('order', 'details', 'subtotal'));
    }
}
