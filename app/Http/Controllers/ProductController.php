<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use App\Models\Product;
use App\Models\Category;
use App\Models\Team;
use App\Models\Player;
use App\Models\Review;

class ProductController extends Controller
{
    /** Lấy danh sách sản phẩm cho trang chủ (ưu tiên featured) */
    private function getHomeProducts(Request $request, int $perPage): LengthAwarePaginator
    {
        $baseSelect = ['id','slug','name','price','image','created_at','category_id'];

        // Thử lấy sản phẩm featured trước
        $featured = Product::query()
            ->when(
                Schema::hasColumn('products', 'featured'),
                fn($q) => $q->where('featured', 1)
            )
            ->latest('id')
            ->select($baseSelect)
            ->with('category:id,name,slug')
            ->paginate($perPage)
            ->appends($request->query());   // giữ query string

        if ($featured->total() > 0) {
            return $featured;
        }

        // Nếu không có featured thì fallback: sản phẩm mới nhất
        return Product::query()
            ->latest('id')
            ->select($baseSelect)
            ->with('category:id,name,slug')
            ->paginate($perPage)
            ->appends($request->query());
    }

    /** Lấy 4 danh mục cho “Shop by Category” */
    private function getHomeCategories(): Collection
    {
        return Category::query()
            ->when(
                Schema::hasColumn('categories','active'),
                fn($q) => $q->where('active', 1)
            )
            ->when(
                Schema::hasColumn('categories','sort_order'),
                fn($q) => $q->orderBy('sort_order','asc'),
                fn($q) => $q->orderBy('id','asc')
            )
            ->limit(4)
            ->get(['id','name','slug','image']);
    }

    /** Lấy banner từ players; nếu trống trả fallback */
    private function getHomeBanners(): array
    {
        $team = Team::where('slug','t1-lol')->first();

        $players = Player::query()
            ->when($team, fn($q) => $q->where('team_id', $team->id))
            ->when(
                Schema::hasColumn('players','sort_order'),
                fn($q) => $q->orderBy('sort_order')
            )
            ->take(5)
            ->get(['id','name','slug','role','portrait','banner']);

        $hasPlayerRoute = Route::has('players.show');

        $banners = $players->map(function ($pl) use ($hasPlayerRoute) {
            $img = method_exists($pl, 'getBannerUrlAttribute')
                ? $pl->banner_url
                : ($pl->banner ?? '');

            return [
                'img'   => $img,
                'title' => $pl->name . ' — ' . ($pl->role ?? 'T1'),
                'sub'   => 'T1 (LoL)',
                'link'  => $hasPlayerRoute
                    ? route('players.show', $pl->slug ?? $pl->id)
                    : route('products.index'),
                'cta'   => $hasPlayerRoute ? 'Xem profile' : 'Shop Now',
            ];
        })->values()->all();

        if (!empty($banners)) {
            return $banners;
        }

        // Fallback banner nếu không có players
        return [
            [
                'img'   => 'https://images.unsplash.com/photo-1521417531039-7f0e3d692bf5?q=80&w=1600&auto=format&fit=crop',
                'title' => 'T1 – New Arrivals',
                'sub'   => 'Bộ sưu tập mới nhất.',
                'link'  => route('products.index'),
                'cta'   => 'Shop Now',
            ],
            [
                'img'   => 'https://images.unsplash.com/photo-1513542789411-b6a5d4f31634?q=80&w=1600&auto=format&fit=crop',
                'title' => 'Hoodie Collection',
                'sub'   => 'Giữ ấm — giữ phong độ.',
                'link'  => route('products.index', ['q' => 'hoodie']),
                'cta'   => 'Khám phá',
            ],
        ];
    }

    /** Trang chủ */
    public function home(Request $request)
    {
        $perPage    = max(9, min((int) $request->input('per_page', 9), 96));
        $products   = $this->getHomeProducts($request, $perPage);
        $categories = $this->getHomeCategories();
        $banners    = $this->getHomeBanners();

        return view('products.index', compact('products','categories','perPage','banners'));
    }

    /** GET /products */
    public function index(Request $request)
    {
        $perPage    = max(8, min((int) $request->input('per_page', 24), 96));
        $baseSelect = ['id','slug','name','price','image','created_at','category_id'];

        $products = Product::query()
            ->latest('id')
            ->select($baseSelect)
            ->with('category:id,name,slug')
            ->paginate($perPage)
            ->appends($request->query());

        return view('products.list', compact('products','perPage'));
    }

    /** GET /products/{product:slug} */
    public function show(Product $product)
    {
        // Eager load quan hệ cần thiết
        $product->load(['category:id,name,slug']);

        // Danh sách review (ưu tiên review đã duyệt nếu có cột 'approved')
        $reviewsQuery = $product->reviews()
            ->latest()
            ->with('user:id,name');

        if (Schema::hasColumn('reviews', 'approved')) {
            $reviewsQuery->where('approved', true);
        }

        $reviews = $reviewsQuery->paginate(5);

        // Review của chính user (nếu đã đăng nhập) để hiển thị form cập nhật
        $myReview = auth()->check()
            ? Review::where('user_id', auth()->id())
                ->where('product_id', $product->id)
                ->first()
            : null;

        return view('products.show', compact('product', 'reviews', 'myReview'));
    }

    /** GET /products/search */
    public function search(Request $request)
    {
        $keyword = trim((string) $request->query('q',''));
        $perPage = max(8, min((int) $request->input('per_page', 24), 96));
        $sort    = $request->query('sort', 'relevant');
        $min     = $request->query('min_price');
        $max     = $request->query('max_price');
        $cat     = $request->filled('category') ? (int) $request->query('category') : null;

        $categories = Category::query()
            ->when(
                Schema::hasColumn('categories','sort_order'),
                fn($q) => $q->orderBy('sort_order','asc'),
                fn($q) => $q->orderBy('name','asc')
            )
            ->get(['id','name']);

        // Nếu không có keyword thì trả view rỗng
        if ($keyword === '') {
            return view('products.search_results', [
                'products'   => collect(),
                'keyword'    => $keyword,
                'perPage'    => $perPage,
                'sort'       => $sort,
                'min'        => $min,
                'max'        => $max,
                'cat'        => $cat,
                'categories' => $categories,
            ]);
        }

        $baseSelect = ['id','slug','name','price','image','created_at','category_id'];

        $q = Product::query()
            ->select($baseSelect)
            ->with('category:id,name,slug');

        // Tìm theo tên / mô tả
        $q->where(function ($qr) use ($keyword) {
            $kw = "%{$keyword}%";
            $qr->where('name', 'like', $kw)
               ->orWhere('description', 'like', $kw);
        });

        // Lọc giá
        if (is_numeric($min)) {
            $q->where('price', '>=', (float) $min);
        }
        if (is_numeric($max)) {
            $q->where('price', '<=', (float) $max);
        }
        if (!is_null($cat)) {
            $q->where('category_id', $cat);
        }

        // Sắp xếp
        switch ($sort) {
            case 'price_asc':
                $q->orderBy('price','asc')->orderByDesc('id');
                break;
            case 'price_desc':
                $q->orderBy('price','desc')->orderByDesc('id');
                break;
            case 'newest':
                $q->orderByDesc('id');
                break;
            default: // relevant
                $q->orderByRaw(
                    "CASE WHEN name LIKE ? THEN 0 WHEN name LIKE ? THEN 1 ELSE 2 END",
                    [$keyword.'%','%'.$keyword.'%']
                )->orderByDesc('id');
        }

        $products = $q->paginate($perPage)->appends($request->query());

        return view('products.search_results', compact(
            'products','keyword','perPage','sort','min','max','cat','categories'
        ));
    }

    /** GET /products/sale */
    public function sale(Request $request)
    {
        $perPage = max(8, min((int) $request->input('per_page', 24), 96));
        $sort    = $request->query('sort', 'newest'); // newest | price_asc | price_desc | discount_desc

        $now = now();

        $q = Product::query()
            // chỉ sản phẩm đang trong khung giờ KM
            ->where(function ($qr) use ($now) {
                $qr->whereNull('sale_start_at')
                   ->orWhere('sale_start_at', '<=', $now);
            })
            ->where(function ($qr) use ($now) {
                $qr->whereNull('sale_end_at')
                   ->orWhere('sale_end_at', '>=', $now);
            })
            // có KM: price_sale < price hoặc discount_percent > 0
            ->where(function ($qr) {
                $qr->where(function ($w) {
                    $w->whereNotNull('price_sale')
                      ->whereColumn('price_sale', '<', 'price');
                })->orWhere(function ($w) {
                    $w->whereNotNull('discount_percent')
                      ->where('discount_percent', '>', 0);
                });
            })
            ->with('category:id,name,slug');

        // Sắp xếp
        switch ($sort) {
            case 'price_asc':
                $q->orderByRaw(
                    'COALESCE(NULLIF(price_sale,0), ROUND(price*(100-IFNULL(discount_percent,0))/100)) ASC'
                )->orderByDesc('id');
                break;

            case 'price_desc':
                $q->orderByRaw(
                    'COALESCE(NULLIF(price_sale,0), ROUND(price*(100-IFNULL(discount_percent,0))/100)) DESC'
                )->orderByDesc('id');
                break;

            case 'discount_desc':
                $q->orderByRaw('
                    CASE
                        WHEN price > 0 THEN
                            (100 - (COALESCE(NULLIF(price_sale,0),
                                ROUND(price*(100-IFNULL(discount_percent,0))/100)
                            ) * 100 / price))
                        ELSE 0
                    END DESC
                ')->orderByDesc('id');
                break;

            default: // newest
                $q->orderByDesc('id');
        }

        $products = $q->paginate($perPage)->appends($request->query());

        return view(
            view()->exists('products.sale') ? 'products.sale' : 'products.list',
            compact('products','perPage','sort')
        );
    }
}
