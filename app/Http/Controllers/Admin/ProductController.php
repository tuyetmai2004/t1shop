<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * GET /admin/products
     * Liệt kê + tìm kiếm + lọc theo danh mục
     */
    public function index(Request $request)
    {
        $q     = trim((string) $request->query('q', ''));
        $catId = $request->query('category_id');
        $per   = (int) $request->query('per', 20);
        $per   = in_array($per, [10, 20, 25, 50, 100], true) ? $per : 20;

        $query = Product::query()->with('category:id,name');

        if ($q !== '') {
            $query->where(function ($qq) use ($q) {
                $qq->where('name', 'like', "%{$q}%")
                   ->orWhere('slug', 'like', "%{$q}%");
            });
        }

        if (!empty($catId)) {
            $query->where('category_id', $catId);
        }

        // preserve query string parameters in pagination links
        $products = $query
            ->latest('id')
            ->paginate($per)
            ->appends($request->query());

        $categories = Category::query()
            ->orderBy('name')
            ->get(['id','name']);

        return view('admin.products.index', compact('products', 'categories', 'q', 'catId', 'per'));
    }

    /**
     * GET /admin/products/create
     */
    public function create()
    {
        $categories = Category::query()->orderBy('name')->get(['id','name']);
        return view('admin.products.create', compact('categories'));
    }

    /**
     * POST /admin/products
     */
    public function store(Request $request)
    {
        $data = $this->validateData($request);

        // slug tự sinh (và đảm bảo duy nhất)
        $data['slug'] = $this->ensureUniqueSlug(
            $data['slug'] ?: Str::slug($data['name'])
        );

        // upload ảnh (tùy chọn)
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product = Product::create($data);

        return redirect()
            ->route('admin.products.edit', $product)
            ->with('success', 'Đã tạo sản phẩm thành công.');
    }

    /**
     * GET /admin/products/{product}
     */
    public function show(Product $product)
    {
        return view('admin.products.show', compact('product'));
    }

    /**
     * GET /admin/products/{product}/edit
     */
    public function edit(Product $product)
    {
        $categories = Category::query()->orderBy('name')->get(['id','name']);
        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * PUT/PATCH /admin/products/{product}
     */
    public function update(Request $request, Product $product)
    {
        $data = $this->validateData($request, $product->id);

        // slug tự sinh nếu để trống, và đảm bảo duy nhất (không trùng sp khác)
        $newSlug = $data['slug'] ?: Str::slug($data['name']);
        if ($newSlug !== $product->slug) {
            $data['slug'] = $this->ensureUniqueSlug($newSlug, $product->id);
        } else {
            // giữ slug cũ nếu không đổi
            $data['slug'] = $product->slug;
        }

        // Upload ảnh mới -> xóa ảnh cũ (nếu có)
        if ($request->hasFile('image')) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()
            ->route('admin.products.edit', $product)
            ->with('success', 'Đã cập nhật sản phẩm.');
    }

    /**
     * DELETE /admin/products/{product}
     */
    public function destroy(Product $product)
    {
        // Xoá ảnh kèm theo (nếu có)
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Đã xoá sản phẩm.');
    }

    /**
     * Validate dữ liệu chung cho store/update
     */
    protected function validateData(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name'         => ['required','string','max:255'],
            'slug'         => [
                'nullable','string','max:255',
                Rule::unique('products','slug')->ignore($ignoreId),
            ],
            'category_id'  => ['required','exists:categories,id'],
            'price'        => ['required','numeric','min:0'],
            'sale_price'   => ['nullable','numeric','min:0','lte:price'],
            'stock'        => ['nullable','integer','min:0'],
            'featured'     => ['nullable','boolean'],
            'active'       => ['nullable','boolean'],
            'description'  => ['nullable','string'],
            'image'        => ['nullable','image','mimes:jpg,jpeg,png,webp','max:3072'], // 3MB
        ], [], [
            'name'        => 'Tên sản phẩm',
            'slug'        => 'Slug',
            'category_id' => 'Danh mục',
            'price'       => 'Giá',
            'sale_price'  => 'Giá khuyến mãi',
            'stock'       => 'Tồn kho',
            'featured'    => 'Nổi bật',
            'active'      => 'Kích hoạt',
            'description' => 'Mô tả',
            'image'       => 'Ảnh',
        ]) + [
            // bảo đảm checkbox trả về 0/1
            'featured' => (int) $request->boolean('featured'),
            'active'   => (int) $request->boolean('active'),
        ];
    }

    /**
     * Đảm bảo slug là duy nhất; nếu trùng, thêm hậu tố -2, -3, ...
     */
    protected function ensureUniqueSlug(string $baseSlug, ?int $ignoreId = null): string
    {
        $slug = Str::slug($baseSlug);
        $original = $slug;
        $i = 2;

        $exists = function ($s) use ($ignoreId) {
            $q = Product::where('slug', $s);
            if ($ignoreId) {
                $q->where('id', '<>', $ignoreId);
            }
            return $q->exists();
        };

        while ($exists($slug)) {
            $slug = $original . '-' . $i;
            $i++;
        }

        return $slug;
    }
}
