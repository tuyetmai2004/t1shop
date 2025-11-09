<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * GET /categories
     * Liệt kê danh mục đang active.
     */
    public function index()
    {
        $categories = Category::query()
            ->where('active', 1)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(12);

        return view('categories.index', compact('categories'));
    }

    /**
     * GET /categories/{key}
     * {key} có thể là ID hoặc SLUG.
     * - Tự redirect 301 về URL slug nếu người dùng vào bằng ID (SEO-friendly).
     */
    public function show(string $key, Request $request)
    {
        // Sanitize per_page (6–96)
        $perPage = (int) $request->query('per_page', 12);
        if ($perPage < 6)  $perPage = 6;
        if ($perPage > 96) $perPage = 96;

        $isNumeric = is_numeric($key);

        // Tìm category theo id nếu là số, ngược lại theo slug
        $category = Category::query()
            ->when($isNumeric,
                fn ($q) => $q->whereKey((int) $key),
                fn ($q) => $q->where('slug', $key)
            )
            ->where('active', 1)
            ->firstOrFail();

        // Nếu user vào bằng ID nhưng có slug => redirect sang slug (giữ query)
        if ($isNumeric && !empty($category->slug)) {
            return redirect()
                ->route('categories.show', $category->slug)
                ->withHeaders(['Cache-Control' => 'no-cache'])
                ->setStatusCode(301);
        }

        // Lấy sản phẩm: không lọc 'active' vì bảng products hiện không có cột đó
        $products = $category->products()
            ->with('category')
            ->orderByDesc('featured')   // đưa hàng nổi bật lên trước (nếu có cột featured)
            ->orderByDesc('id')
            ->paginate($perPage)
            ->appends($request->query());

        // Nếu người dùng ở page vượt quá tổng trang (do đổi per_page), đưa về trang cuối
        if ($products->isEmpty() && $products->lastPage() > 0 && $products->currentPage() > $products->lastPage()) {
            $params = $request->query();
            $params['page'] = $products->lastPage();
            return redirect()->route('categories.show', [$category->slug ?: $category->getKey(), $params]);
        }

        return view('categories.show', [
            'category' => $category,
            'products' => $products,
        ]);
    }
}
