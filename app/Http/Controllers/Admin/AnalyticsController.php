<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    // KPI nhanh: doanh thu/đơn theo tháng & theo năm
    public function summary(Request $request)
    {
        $year  = (int) ($request->query('year') ?? now('Asia/Ho_Chi_Minh')->year);
        $month = (int) now('Asia/Ho_Chi_Minh')->month;

        $revenue_year = (int) Order::paid()->whereYear('order_date', $year)->sum('total_amount');
        $orders_year  = (int) Order::paid()->whereYear('order_date', $year)->count();

        $revenue_month = (int) Order::paid()->whereYear('order_date', $year)->whereMonth('order_date', $month)->sum('total_amount');
        $orders_month  = (int) Order::paid()->whereYear('order_date', $year)->whereMonth('order_date', $month)->count();

        return response()->json(compact('year','revenue_year','orders_year','revenue_month','orders_month'));
    }

    // Doanh thu theo THÁNG
    public function revenueByMonth(Request $request)
    {
        $year = (int) ($request->query('year') ?? now('Asia/Ho_Chi_Minh')->year);

        $rows = Order::paid()
            ->selectRaw('DATE_FORMAT(order_date, "%Y-%m") as ym, SUM(total_amount) as revenue, COUNT(*) as orders_count')
            ->whereYear('order_date', $year)
            ->groupBy('ym')
            ->orderBy('ym')
            ->get();

        $labels = []; $revenue = []; $orders = [];
        for ($m = 1; $m <= 12; $m++) {
            $key = sprintf('%04d-%02d', $year, $m);
            $labels[] = $key;
            $row = $rows->firstWhere('ym', $key);
            $revenue[] = (int) ($row->revenue ?? 0);
            $orders[]  = (int) ($row->orders_count ?? 0);
        }

        return response()->json(compact('labels','revenue','orders','year'));
    }

    // Doanh thu theo QUÝ
    public function revenueByQuarter(Request $request)
    {
        $year = (int) ($request->query('year') ?? now('Asia/Ho_Chi_Minh')->year);

        $rows = Order::paid()
            ->selectRaw('QUARTER(order_date) as q, SUM(total_amount) as revenue, COUNT(*) as orders_count')
            ->whereYear('order_date', $year)
            ->groupBy('q')
            ->orderBy('q')
            ->get()
            ->keyBy('q');

        $labels = ['Q1','Q2','Q3','Q4'];
        $revenue = []; $orders = [];
        for ($q = 1; $q <= 4; $q++) {
            $row = $rows->get($q);
            $revenue[] = (int) ($row->revenue ?? 0);
            $orders[]  = (int) ($row->orders_count ?? 0);
        }

        return response()->json(compact('labels','revenue','orders','year'));
    }

    // Top sản phẩm bán chạy
    public function bestSellers(Request $request)
    {
        $limit = max(3, min((int) $request->query('limit', 5), 20));
        $year  = (int) ($request->query('year') ?? now('Asia/Ho_Chi_Minh')->year);

        $rows = DB::table('order_items as oi')
            ->join('orders as o', 'o.id', '=', 'oi.order_id')
            ->whereYear('o.order_date', $year)
            ->whereIn('o.status', Order::PAID_STATUSES())
            ->selectRaw('oi.product_id, SUM(oi.qty) as total_qty, SUM(oi.qty * oi.price) as revenue')
            ->groupBy('oi.product_id')
            ->orderByDesc('total_qty')
            ->limit($limit)
            ->get();

        $products = Product::whereIn('id', $rows->pluck('product_id'))->get()->keyBy('id');

        $items = $rows->map(function ($r) use ($products) {
            $p = $products->get($r->product_id);
            return [
                'product_id' => (int) $r->product_id,
                'name'       => $p->name ?? ('SP #'.$r->product_id),
                'total_qty'  => (int) $r->total_qty,
                'revenue'    => (int) $r->revenue,
            ];
        })->values();

        return response()->json(['items' => $items, 'year' => $year]);
    }
}
