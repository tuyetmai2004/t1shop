<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    /**
     * GET /admin/coupons
     */
    public function index(Request $r)
    {
        $q        = trim((string) $r->query('q', ''));
        $status   = $r->query('status');   // on|off|null
        $validity = $r->query('validity'); // active|upcoming|expired|null
        $perPage  = (int) $r->query('per_page', 10);
        $perPage  = in_array($perPage, [10,25,50,100], true) ? $perPage : 10;

        $codes = Coupon::query()
            ->when($status === 'on',  fn($qr) => $qr->where('is_active', 1))
            ->when($status === 'off', fn($qr) => $qr->where('is_active', 0))
            ->when($validity === 'active', function($qr){
                $now = now();
                $qr->where(function($w) use ($now){
                    $w->whereNull('start_at')->orWhere('start_at','<=',$now);
                })->where(function($w) use ($now){
                    $w->whereNull('end_at')->orWhere('end_at','>=',$now);
                });
            })
            ->when($validity === 'upcoming', fn($qr) => $qr->whereNotNull('start_at')->where('start_at','>',now()))
            ->when($validity === 'expired',  fn($qr) => $qr->whereNotNull('end_at')->where('end_at','<',now()))
            ->when($q !== '', fn($qr) => $qr->where('code','like',"%{$q}%"))
            ->orderByDesc('id')
            ->paginate($perPage);

        $codes->appends($r->query());

        return view('admin.coupons.index', compact('codes','q','status','validity','perPage'));
    }

    /**
     * GET /admin/coupons/create
     */
    public function create()
    {
        return view('admin.coupons.create');
    }

    /**
     * POST /admin/coupons
     */
    public function store(Request $r)
    {
        $data = $r->validate([
            'code'                => ['required','string','max:50','unique:coupons,code'],
            'title'               => ['nullable','string','max:255'],
            'description'         => ['nullable','string','max:2000'],
            'type'                => ['required','in:percent,fixed'],
            'value'               => ['required','integer','min:1'],
            'max_discount_amount' => ['nullable','integer','min:1'],
            'min_order_total'     => ['nullable','integer','min:0'],
            'usage_limit'         => ['nullable','integer','min:1'],
            'usage_per_user'      => ['required','integer','min:1'],
            'start_at'            => ['nullable','date'],
            'end_at'              => ['nullable','date','after_or_equal:start_at'],
            'is_active'           => ['sometimes','boolean'],
        ],[
            'code.unique' => 'Code đã tồn tại.',
            'end_at.after_or_equal' => 'Ngày kết thúc phải sau hoặc bằng ngày bắt đầu.',
        ]);

        // Chuẩn hoá dữ liệu
        $data['is_active'] = (bool)($data['is_active'] ?? false);
        if (($data['type'] ?? 'percent') === 'fixed') {
            // Nếu giảm cố định thì không cần trần
            $data['max_discount_amount'] = null;
        }

        Coupon::create($data);

        return redirect()
            ->route('admin.coupons.index')
            ->with('ok', 'Tạo mã giảm giá thành công.');
    }

    /**
     * GET /admin/coupons/{coupon}
     */
    public function show(Coupon $coupon)
    {
        $coupon->load(['redemptions' => fn($q) => $q->latest('redeemed_at')->limit(20)]);
        return view('admin.coupons.show', ['code' => $coupon]);
    }
}
