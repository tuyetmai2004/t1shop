<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Schema; // ⬅️ đúng facade (chữ S hoa)

class AdminController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();

        $stats = [
            'revenue_total'  => (float) Order::sum('total_amount'),
            'revenue_today'  => (float) Order::whereDate('created_at', $today)->sum('total_amount'),
            'orders_total'   => Order::count(),
            'orders_today'   => Order::whereDate('created_at', $today)->count(),
            'products_total' => Product::count(),
            'users_total'    => User::count(),
        ];

        $recentOrders   = Order::with('user')->latest('id')->take(8)->get();
        $recentProducts = Product::with('category')->latest('id')->take(8)->get();

        // luôn có biến $lowStock để view khỏi lỗi
        $lowStock = collect();
        if (Schema::hasColumn('products', 'stock')) {
            $lowStock = Product::orderBy('stock')->take(8)->get();
        }

        return view('admin.dashboard', [
            'stats'          => $stats,
            'recentOrders'   => $recentOrders,
            'recentProducts' => $recentProducts,
            'lowStock'       => $lowStock,
        ]);
    }
}
