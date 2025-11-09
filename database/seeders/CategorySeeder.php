<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['name'=>'Áo đấu',               'slug'=>'ao-dau',               'image'=>'categories/ao-dau.jpg',               'is_featured'=>1,'sort_order'=>1, 'description'=>null],
            ['name'=>'Áo thun',              'slug'=>'ao-thun',              'image'=>'categories/ao-thun.jpg',              'is_featured'=>1,'sort_order'=>2, 'description'=>null],
            ['name'=>'Hoodie/Sweatshirt',    'slug'=>'hoodie-sweatshirt',    'image'=>'categories/hoodie-sweatshirt.jpg',    'is_featured'=>1,'sort_order'=>3, 'description'=>null],
            ['name'=>'Lót chuột/Deskmat',    'slug'=>'lot-chuot-deskmat',    'image'=>'categories/lot-chuot-deskmat.jpg',    'is_featured'=>1,'sort_order'=>4, 'description'=>null],
            ['name'=>'Phụ kiện',             'slug'=>'phu-kien',             'image'=>'categories/phu-kien.jpg',             'is_featured'=>1,'sort_order'=>5, 'description'=>null],
            // Nếu muốn thêm Sale:
            // ['name'=>'Sale', 'slug'=>'sale', 'image'=>'categories/sale.jpg', 'is_featured'=>0,'sort_order'=>99, 'description'=>null],
        ];

        foreach ($rows as $r) {
            // slug “chuẩn hoá” để tránh lỗi nếu lỡ sửa tay
            $slug  = Str::slug($r['slug'] ?: $r['name']);
            $image = ltrim(str_replace('\\','/',$r['image'] ?? ''), '/');

            // chỉ set image nếu file thật sự tồn tại trong storage/public
            $hasFile = $image !== ''
                && (Storage::disk('public')->exists($image)
                    || file_exists(public_path('storage/'.$image)));

            Category::updateOrCreate(
                ['slug' => $slug],
                [
                    'name'        => $r['name'],
                    'slug'        => $slug,
                    'image'       => $hasFile ? $image : null,   // thiếu file -> để null (sẽ fallback placeholder)
                    'is_featured' => (bool)($r['is_featured'] ?? false),
                    'sort_order'  => (int)($r['sort_order']  ?? 0),
                    'description' => $r['description'] ?? null,
                    'active'      => true, // hiển thị
                ]
            );
        }
    }
}
