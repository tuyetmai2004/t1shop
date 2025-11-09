<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index(Request $request)
{
    $q       = (string) $request->query('q', '');
    $perPage = (int) $request->query('per_page', 10);
    $perPage = in_array($perPage, [10, 25, 50, 100], true) ? $perPage : 10;

    $query = Category::query()
        ->when($q !== '', function ($qr) use ($q) {
            $qr->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                  ->orWhere('slug', 'like', "%{$q}%");
            });
        })
        ->withCount('products')
        ->orderByDesc('id');

    // ✅ paginate trên Builder -> ra Paginator
    $categories = $query->paginate($perPage);

    // ✅ thêm query string cho links()
    $categories->appends($request->query());

    return view('admin.categories.index', compact('categories', 'q', 'perPage'));
}

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'slug'        => ['nullable', 'string', 'max:255', 'unique:categories,slug'],
            'image'       => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_featured' => ['nullable', 'boolean'],
            'sort_order'  => ['nullable', 'integer'],
            'active'      => ['nullable', 'boolean'],
        ]);

        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        $data['is_featured'] = (bool) ($data['is_featured'] ?? false);
        $data['active']      = (bool) ($data['active'] ?? true);
        $data['sort_order']  = $data['sort_order'] ?? 0;

        Category::create($data);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Tạo danh mục thành công');
    }

    public function show(Category $category)
    {
        return view('admin.categories.show', compact('category'));
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'slug'        => [
                'nullable', 'string', 'max:255',
                Rule::unique('categories', 'slug')->ignore($category->id),
            ],
            'image'       => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_featured' => ['nullable', 'boolean'],
            'sort_order'  => ['nullable', 'integer'],
            'active'      => ['nullable', 'boolean'],
        ]);

        if (array_key_exists('slug', $data) && $data['slug'] === null) {
            unset($data['slug']);
        }

        $data['is_featured'] = array_key_exists('is_featured', $data)
            ? (bool) $data['is_featured']
            : $category->is_featured;

        $data['active'] = array_key_exists('active', $data)
            ? (bool) $data['active']
            : $category->active;

        $data['sort_order'] = $data['sort_order'] ?? $category->sort_order;

        $category->update($data);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Cập nhật danh mục thành công');
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Đã xoá danh mục');
    }

    public function bulkDestroy(Request $request)
    {
        $ids = (array) $request->input('ids', []);
        if (empty($ids)) {
            return back()->with('error', 'Không có mục nào được chọn');
        }

        Category::whereIn('id', $ids)->delete();

        return back()->with('success', 'Đã xoá '.count($ids).' danh mục');
    }
}
