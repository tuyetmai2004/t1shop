<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Http\Controllers\CartController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PayPalController extends Controller
{
    /**
     * Tạo đơn PayPal (JS trên trang checkout sẽ gọi)
     * Route: POST /payment/paypal/create
     */
    public function create(Request $request)
    {
        try {
            // 1. Lấy tổng tiền từ giỏ
            /** @var \App\Http\Controllers\CartController $cartCtrl */
            $cartCtrl = app(CartController::class);
            $totals   = $cartCtrl->cartTotals();   // ['total' => 590000, ...]
            $amountVnd = (int) ($totals['total'] ?? 0);

            if ($amountVnd <= 0) {
                return response()->json([
                    'error' => 'Cart empty or total = 0',
                ], 400);
            }

            // 2. Đổi VND → USD (demo)
            // Sandbox của bạn để USD nên ta chia 24000
            $usd = round($amountVnd / 24000, 2);
            if ($usd < 1) {
                $usd = 1.00; // tối thiểu 1 USD để dễ test
            }

            // 3. Lấy access_token
            $accessToken = $this->getAccessToken();
            if (!$accessToken) {
                return response()->json([
                    'error' => 'Could not get PayPal access token',
                ], 500);
            }

            // 4. Gửi request tạo order tới PayPal
            $baseUrl = $this->baseUrl();
            $body = [
                'intent' => 'CAPTURE',
                'purchase_units' => [
                    [
                        'amount' => [
                            'currency_code' => $this->currency(), // 'USD'
                            'value'         => number_format($usd, 2, '.', ''),
                        ],
                        'description' => 'Thanh toán đơn hàng T1Shop',
                    ],
                ],
                'application_context' => [
                    'return_url' => route('paypal.return'),
                    'cancel_url' => route('paypal.cancel'),
                    'brand_name' => 'T1Shop',
                    'shipping_preference' => 'NO_SHIPPING',
                    'user_action' => 'PAY_NOW',
                ],
            ];

            $res = Http::withToken($accessToken)
                ->acceptJson()
                ->post($baseUrl . '/v2/checkout/orders', $body);

            if ($res->successful()) {
                $data = $res->json();

                // PayPal JS cần id để approve
                return response()->json([
                    'id'   => $data['id'] ?? null,
                    'data' => $data,
                ]);
            }

            Log::error('PayPal create order FAILED', [
                'status' => $res->status(),
                'body'   => $res->body(),
            ]);

            return response()->json([
                'error'   => 'PayPal create order failed',
                'details' => $res->json(),
            ], 500);
        } catch (\Throwable $e) {
            Log::error('PayPal create exception', [
                'msg' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ]);

            return response()->json([
                'error' => 'Exception: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Capture sau khi user approve
     * Route: POST /payment/paypal/capture
     * Body: { "orderID": "xxxx" }
     */
    public function capture(Request $request)
    {
        $orderId = $request->input('orderID');

        if (!$orderId) {
            return response()->json([
                'error' => 'Missing orderID',
            ], 400);
        }

        try {
            $accessToken = $this->getAccessToken();
            if (!$accessToken) {
                return response()->json([
                    'error' => 'Could not get PayPal access token',
                ], 500);
            }

            $baseUrl = $this->baseUrl();
            $res = Http::withToken($accessToken)
                ->acceptJson()
                ->post($baseUrl . "/v2/checkout/orders/{$orderId}/capture");

            if ($res->successful()) {
                $data = $res->json();

                // Ở đây bạn có thể tạo Order trong DB nếu muốn
                // ...

                return response()->json($data);
            }

            Log::error('PayPal capture FAILED', [
                'status' => $res->status(),
                'body'   => $res->body(),
            ]);

            return response()->json([
                'error'   => 'PayPal capture failed',
                'details' => $res->json(),
            ], 500);
        } catch (\Throwable $e) {
            Log::error('PayPal capture exception', [
                'msg' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ]);

            return response()->json([
                'error' => 'Exception: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Khi PayPal redirect về (nếu bạn dùng return_url)
     */
    public function return(Request $request)
    {
        // kiểu redirect sau khi thanh toán xong
        return redirect()->route('checkout')->with('success', 'Thanh toán PayPal thành công.');
    }

    public function cancel(Request $request)
    {
        return redirect()->route('checkout')->with('error', 'Bạn đã huỷ thanh toán PayPal.');
    }

    /* ==========================================================
     * PRIVATE
     * ========================================================== */

    /**
     * Lấy access_token từ PayPal
     */
    private function getAccessToken(): ?string
    {
        $clientId = config('services.paypal.client_id');
        $secret   = config('services.paypal.secret');

        // nếu null → chắc chắn .env chưa đúng key → trả null luôn
        if (empty($clientId) || empty($secret)) {
            Log::error('PayPal: client_id or secret is empty', [
                'client_id' => $clientId,
                'secret'    => $secret ? '***' : null,
            ]);
            return null;
        }

        $baseUrl = $this->baseUrl();

        $res = Http::asForm() // PayPal yêu cầu x-www-form-urlencoded
            ->withBasicAuth($clientId, $secret)
            ->post($baseUrl . '/v1/oauth2/token', [
                'grant_type' => 'client_credentials',
            ]);

        if ($res->ok()) {
            $data = $res->json();
            return $data['access_token'] ?? null;
        }

        Log::error('PayPal getAccessToken FAILED', [
            'status' => $res->status(),
            'body'   => $res->body(),
        ]);

        return null;
    }

    private function baseUrl(): string
    {
        $mode = config('services.paypal.mode', 'sandbox');
        return $mode === 'live'
            ? 'https://api.paypal.com'
            : 'https://api.sandbox.paypal.com';
    }

    private function currency(): string
    {
        return config('services.paypal.currency', 'USD');
    }
}
