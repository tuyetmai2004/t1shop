<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class MomoController extends Controller
{
    /**
     * Tạo đơn pending từ giỏ + gọi API createPayment của MoMo, sau đó redirect sang payUrl.
     * Route: POST /payment/momo/pay  (name: momo.pay)
     */
    public function pay(Request $request)
    {
        // 1) Lấy giỏ hàng từ session
        $cart = session('cart', []); // [product_id => qty]
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('warning', 'Giỏ hàng trống.');
        }

        // 2) Tính tiền
        $products = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');
        $subtotal = 0;
        $lines    = []; // để ghi OrderItem

        foreach ($cart as $pid => $qty) {
            $qty = (int) $qty;
            if (!isset($products[$pid]) || $qty <= 0) {
                continue;
            }

            $p     = $products[$pid];
            $price = (int) ($p->price ?? 0);
            $line  = $price * $qty;

            $subtotal += $line;
            $lines[] = [
                'product' => $p,
                'qty'     => $qty,
                'price'   => $price,
                'line'    => $line,
            ];
        }

        if ($subtotal <= 0) {
            return back()->with('error', 'Đặt hàng thất bại! Vui lòng thử lại.');
        }

        $shipping = $subtotal > 0 ? 5000 : 0;
        $tax      = (int) round($subtotal * 0.084);
        $total    = $subtotal + $shipping + $tax;

        // 3) Tạo Order pending trong DB
        $order = new Order();
        $order->user_id        = $request->user()->id;
        $order->code           = 'ORD-' . Str::upper(Str::random(8));
        $order->subtotal       = $subtotal;
        $order->shipping_fee   = $shipping;
        $order->tax            = $tax;
        $order->total          = $total;
        $order->payment_method = 'momo';
        $order->status         = 'pending';
        $order->save();

        // 3b) Lưu từng dòng sản phẩm
        foreach ($lines as $it) {
            $oi = new OrderItem();
            $oi->order_id   = $order->id;
            $oi->product_id = $it['product']->id;
            $oi->name       = $it['product']->name;   // cần cột name trong order_items
            $oi->price      = $it['price'];
            $oi->qty        = $it['qty'];
            $oi->subtotal   = $it['line'];            // cần cột subtotal trong order_items
            $oi->save();
        }

        // 4) Gọi MoMo create payment
        $endpoint    = env('MOMO_ENDPOINT', 'https://test-payment.momo.vn/v2/gateway/api/create');
        $partnerCode = env('MOMO_PARTNER_CODE');
        $accessKey   = env('MOMO_ACCESS_KEY');
        $secretKey   = env('MOMO_SECRET_KEY');

        // Khớp với .env: MOMO_REDIRECT_URL & MOMO_IPN_URL
        $returnUrl   = env('MOMO_REDIRECT_URL', url('/payment/momo/return'));
        $ipnUrl      = env('MOMO_IPN_URL',      url('/payment/momo/ipn'));

        $requestId   = (string) Str::uuid();
        $requestType = 'captureWallet';
        $extraData   = (string) $order->id; // để map ngược về DB nếu cần

        $rawSignature = "accessKey={$accessKey}"
            . "&amount={$order->total}"
            . "&extraData={$extraData}"
            . "&ipnUrl={$ipnUrl}"
            . "&orderId={$order->code}"
            . "&orderInfo=Thanh toan don hang {$order->code}"
            . "&partnerCode={$partnerCode}"
            . "&redirectUrl={$returnUrl}"
            . "&requestId={$requestId}"
            . "&requestType={$requestType}";

        $signature = hash_hmac('sha256', $rawSignature, $secretKey);

        $payload = [
            'partnerCode' => $partnerCode,
            'accessKey'   => $accessKey,
            'requestId'   => $requestId,
            'amount'      => (string) $order->total,
            'orderId'     => $order->code,
            'orderInfo'   => "Thanh toan don hang {$order->code}",
            'redirectUrl' => $returnUrl,
            'ipnUrl'      => $ipnUrl,
            'extraData'   => $extraData,
            'requestType' => $requestType,
            'signature'   => $signature,
            'lang'        => 'vi',
        ];

        $res = Http::asJson()->post($endpoint, $payload)->json();

        if (($res['resultCode'] ?? 99) !== 0 || empty($res['payUrl'])) {
            $order->status = 'cancelled';
            $order->save();
            return redirect()->route('cart.index')->with('error', 'Tạo giao dịch MoMo thất bại.');
        }

        return redirect()->away($res['payUrl']);
    }

    public function return(Request $request)
    {
        $code  = $request->get('orderId');
        $order = $code ? Order::where('code', $code)->first() : null;

        if ($order && $order->status === 'paid') {
            return redirect()->route('orders.show', $order)->with('success', 'Thanh toán thành công!');
        }

        return $order
            ? redirect()->route('orders.show', $order)->with('info', 'Đang xác nhận thanh toán…')
            : redirect()->route('cart.index')->with('warning', 'Không tìm thấy đơn hàng.');
    }

    public function ipn(Request $request)
    {
        $data = $request->all();

        if (!$this->validIpnSignature($data)) {
            return response()->json(['message' => 'invalid signature'], 400);
        }

        $code  = $data['orderId'] ?? null;
        $order = $code ? Order::where('code', $code)->first() : null;
        if (!$order) {
            return response()->json(['message' => 'order not found'], 404);
        }

        $amount = (int) ($data['amount'] ?? -1);
        $ok     = $amount === (int) $order->total && (int) ($data['resultCode'] ?? 99) === 0;

        if ($ok) {
            $order->status = 'paid';
            $order->save();
            session()->forget('cart');
        } else {
            $order->status = 'cancelled';
            $order->save();
        }

        return response()->json(['message' => 'ok']);
    }

    private function validIpnSignature(array $data): bool
    {
        if (!isset($data['signature'])) return false;

        $secretKey = env('MOMO_SECRET_KEY');
        $signature = $data['signature'];

        $filtered = $data;
        unset($filtered['signature']);
        ksort($filtered);

        $raw  = urldecode(http_build_query($filtered));
        $calc = hash_hmac('sha256', $raw, $secretKey);

        return hash_equals($signature, $calc);
    }
}
