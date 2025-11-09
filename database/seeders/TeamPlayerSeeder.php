<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Team;
use App\Models\Player;

class TeamPlayerSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            // TEAM: T1 (LoL)
            $t1 = Team::updateOrCreate(
                ['slug' => 't1-lol'],
                [
                    'name'       => 'T1 (LoL)',
                    'game'       => 'LoL',
                    'logo'       => 'teams/t1-logo.png', // storage/app/public/teams/t1-logo.png
                    'featured'   => true,
                    'sort_order' => 1,
                ]
            );

            // Danh sách 5 tuyển thủ T1 2025
            $players = [
                ['name' => 'Doran',     'role' => 'TOP',     'portrait' => 'players/doran.jpg',     'banner' => 'banners/doran-wide.jpg',     'sort_order' => 1],
                ['name' => 'Oner',      'role' => 'JUNGLE',  'portrait' => 'players/oner.jpg',      'banner' => 'banners/oner-wide.jpg',      'sort_order' => 2],
                ['name' => 'Faker',     'role' => 'MID',     'portrait' => 'players/faker.jpg',     'banner' => 'banners/faker-wide.jpg',     'featured' => true, 'sort_order' => 3],
                ['name' => 'Gumayusi',  'role' => 'ADC',     'portrait' => 'players/gumayusi.jpg',  'banner' => 'banners/gumayusi-wide.jpg',  'sort_order' => 4],
                ['name' => 'Keria',     'role' => 'SUPPORT', 'portrait' => 'players/keria.jpg',     'banner' => 'banners/keria-wide.jpg',     'sort_order' => 5],
            ];

            foreach ($players as $p) {
                // Chuẩn hoá dữ liệu
                $name  = trim($p['name']);
                $slug  = Str::slug($name);
                $role  = strtoupper($p['role'] ?? '');
                $data  = [
                    'team_id'    => $t1->id,
                    'name'       => $name,
                    'role'       => $role,
                    'portrait'   => $p['portrait'] ?? null,
                    'banner'     => $p['banner'] ?? null,
                    'featured'   => (bool)($p['featured'] ?? false),
                    'sort_order' => (int)($p['sort_order'] ?? 0),
                ];

                // Tạo/cập nhật theo slug để không bị trùng
                Player::updateOrCreate(['slug' => $slug], $data);
            }
        });
    }
}
