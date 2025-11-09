<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ✅ Chỉ truyền tên class (::class)
        $this->call([
            CategorySeeder::class,   // phải trước để có category_id
            ProductSeeder::class,    // dùng category đã seed
            AdminUserSeeder::class,  // tạo user admin
            TeamPlayerSeeder::class,
               CouponSeeder::class, // seed team & player (bạn đã viết)
        ]);
    }
}
