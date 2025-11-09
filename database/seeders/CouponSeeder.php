<?php

namespace Database\Seeders;

use App\Models\Coupon;
use Illuminate\Database\Seeder;

class CouponSeeder extends Seeder
{
    public function run(): void
    {
        Coupon::updateOrCreate(
            ['code' => 'T1WELCOME'],
            [
                'percent'          => 10,
                'amount'           => null,
                'min_order_amount' => 200000,
                'max_discount'     => 100000,
                'max_uses'         => null,
                'max_uses_per_user'=> 3,
                'starts_at'        => now()->subDay(),
                'ends_at'          => now()->addMonth(),
                'active'           => true,
            ]
        );

        Coupon::updateOrCreate(
            ['code' => 'GIAM50K'],
            [
                'amount'           => 50000,
                'percent'          => null,
                'min_order_amount' => 0,
                'max_discount'     => null,
                'max_uses'         => null,
                'max_uses_per_user'=> 1,
                'starts_at'        => now()->subDay(),
                'ends_at'          => now()->addMonths(2),
                'active'           => true,
            ]
        );
    }
}
