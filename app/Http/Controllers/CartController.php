<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Coupon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CartController extends Controller
{
    /** Session lưu dạng [product_id => qty] */
    private string $key = 'cart';

    /** Giới hạn số lượng cho mỗi item */
    private int $maxPerItem = 999;

    /** GET /cart */
    public function index(Request $request)
    {
        // Dùng helper để có đủ totals/discount
        $data = $this->cartTotals();

        if ($request->wantsJson()) {
            return response()->json($data);
        }

        // View có thể nhận cả items, subtotal, discount, total, coupon, count
        return view('cart.index', $data);
    }

    /** POST /cart/add hoặc POST /cart/add/{product?} */
    public function add(Request $request, ?Product $product = null)
    {
        if (!$product) {
            $pid = (int) $request->input('product_id');
            $product = Product::query()->findOrFail($pid);
        }

        if ($this->isInactive($product)) {
            return back()->with('error', 'Sản phẩm không khả dụng.');
        }

        $qty = (int) ($request->input('qty') ?? $request->input('quantity') ?? 1);
        $qty = max(1, min($qty, $this->maxPerItem));

        $cart = session($this->key, []);
        $cart[$product->id] = min(($cart[$product->id] ?? 0) + $qty, $this->maxPerItem);
        session([$this->key => $cart]);

        if ($request->wantsJson()) {
            return response()->json($this->cartTotals() + [
                'message' => 'Đã thêm vào giỏ hàng.',
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Đã thêm sản phẩm vào giỏ hàng!');
    }

    /** PATCH /cart/update/{product} */
    public function update(Request $request, Product $product)
    {
        $qty = (int) ($request->input('qty') ?? $request->input('quantity') ?? 0);
        $qty = max(0, min($qty, $this->maxPerItem));

        $cart = session($this->key, []);

        if ($qty === 0) {
            unset($cart[$product->id]);
        } else {
            if ($this->isInactive($product)) {
                unset($cart[$product->id]);
            } else {
                $cart[$product->id] = $qty;
            }
        }

        session([$this->key => $cart]);

        if ($request->wantsJson()) {
            return response()->json($this->cartTotals() + [
                'message' => 'Đã cập nhật số lượng.',
            ]);
        }

        return back()->with('success', 'Đã cập nhật số lượng.');
    }

    /** DELETE /cart/remove/{product} */
    public function remove(Request $request, Product $product)
    {
        $cart = session($this->key, []);
        unset($cart[$product->id]);
        session([$this->key => $cart]);

        if ($request->wantsJson()) {
            return response()->json($this->cartTotals() + [
                'message' => 'Đã xoá sản phẩm.',
            ]);
        }

        return back()->with('success', 'Đã xoá sản phẩm.');
    }

    /** DELETE /cart/clear */
    public function clear(Request $request)
    {
        session()->forget($this->key);

        if ($request->wantsJson()) {
            return response()->json([
                'message'  => 'Đã xoá toàn bộ giỏ hàng.',
                'items'    => [],
                'subtotal' => 0,
                'discount' => 0,
                'total'    => 0,
                'coupon'   => null,
                'count'    => 0,
            ]);
        }

        return back()->with('success', 'Đã xoá toàn bộ giỏ hàng.');
    }

    /**
     * Dựng danh sách item + tính subtotal từ session
     * @return array{0: array<int, array<string, mixed>>, 1: int}
     */
    private function buildCart(): array
    {
        $cart = session($this->key, []); // [id => qty]
        $items = [];
        $subtotal = 0;

        if (empty($cart)) return [$items, $subtotal];

        $products = Product::query()
            ->whereIn('id', array_keys($cart))
            ->get()
            ->keyBy('id');

        foreach ($cart as $pid => $qty) {
            $qty = max(1, min((int)$qty, $this->maxPerItem));

            $p = $products->get((int)$pid);
            if (!$p) continue;

            // Ưu tiên accessor final_price nếu có
            $unit = (int) ($p->final_price ?? $p->sale_price ?? $p->price ?? 0);
            if ($this->isInactive($p) || $unit <= 0) continue;

            $total = $unit * $qty;

            $items[$pid] = [
                'product_id' => $p->id,
                'name'       => $p->name,
                'unit_price' => $unit,
                'qty'        => $qty,
                'total'      => $total,
                'image'      => $this->image($p),
                'url'        => route('products.show', $p),
            ];

            $subtotal += $total;
        }

        return [$items, $subtotal];
    }

    /** Quy ước: nếu có cột active và = 0 thì coi như không khả dụng */
    private function isInactive(Product $p): bool
    {
        return (isset($p->active)) ? (int)$p->active === 0 : false;
    }

    private function image(Product $p): string
    {
        $raw = $p->image_url ?? $p->image ?? null;
        $fallback = asset('images/no-image.png');
        if (!$raw) return $fallback;

        $s = Str::of((string)$raw)->replace('\\', '/')->trim();

        if ($s->startsWith(['http://','https://'])) return (string)$s;

        $rel = (string) Str::of($s)->after('public/');
        if ($rel === (string)$s) $rel = (string) Str::of($s)->after('storage/');
        $rel = ltrim($rel, '/');
        if ($rel === '' && Str::contains($s, 'products/')) {
            $rel = 'products/' . (string) Str::of($s)->after('products/');
        }

        return $rel !== '' ? asset('storage/'.$rel) : $fallback;
    }

    /* ================== COUPON ================== */

    /**
     * Helper: Tính tổng tiền + áp mã giảm giá từ session
     * Trả về: ['items','subtotal','discount','total','coupon','count']
     */
    public function cartTotals(?array $items = null): array
    {
        if ($items === null) {
            [$items, $subtotal] = $this->buildCart();
        } else {
            $subtotal = array_sum(array_map(fn($it) => (int)($it['total'] ?? 0), $items));
        }

        $coupon = null;
        $discount = 0;

        if ($code = session('coupon.code')) {
            $coupon = Coupon::where('code', strtoupper($code))->first();
            if ($coupon && method_exists($coupon, 'isCurrentlyValid') && $coupon->isCurrentlyValid()
                && method_exists($coupon, 'canUserUse') && $coupon->canUserUse(optional(auth()->user())->id)) {
                // computeDiscount() là hàm tuỳ bạn định nghĩa trong model Coupon
                $discount = (int) $coupon->computeDiscount((int)$subtotal);
            } else {
                session()->forget('coupon'); // dọn mã hỏng/hết hạn
                $coupon = null;
            }
        }

        $total = max(0, (int)$subtotal - (int)$discount);
        $count = array_sum(array_map(fn($it) => (int)($it['qty'] ?? 0), $items));

        return compact('items','subtotal','discount','total','coupon','count');
    }

    /** POST /cart/apply-coupon */
    public function applyCoupon(Request $request)
    {
        $request->validate(['code' => ['required','string','max:32']]);
        $code = strtoupper(trim($request->input('code')));

        $coupon = Coupon::where('code',$code)->first();
        if (!$coupon) return back()->withErrors(['code'=>'Mã không tồn tại.']);
        if (method_exists($coupon, 'isCurrentlyValid') && !$coupon->isCurrentlyValid())
            return back()->withErrors(['code'=>'Mã đã hết hạn hoặc tạm khoá.']);
        if (method_exists($coupon, 'canUserUse') && !$coupon->canUserUse(optional($request->user())->id))
            return back()->withErrors(['code'=>'Bạn đã dùng tối đa số lần cho mã này.']);

        [, $subtotal] = $this->buildCart();
        $discount = (int) (method_exists($coupon, 'computeDiscount') ? $coupon->computeDiscount((int)$subtotal) : 0);
        if ($discount <= 0) return back()->withErrors(['code'=>'Giỏ hàng chưa đạt điều kiện áp mã.']);

        session(['coupon' => ['code' => $coupon->code]]);
        return back()->with('success', 'Đã áp dụng mã: '.$coupon->code);
    }

    /** DELETE /cart/remove-coupon */
    public function removeCoupon()
    {
        session()->forget('coupon');
        return back()->with('success', 'Đã gỡ mã giảm giá.');
    }

    /** GET /cart/totals — endpoint JSON cho AJAX */
    public function totals(Request $request): JsonResponse
    {
        return response()->json($this->cartTotals());
    }
}
