<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Lấy id các danh mục cần dùng, key theo tên danh mục
        $needCategories = [
            'Áo đấu', 'Áo thun', 'Hoodie/Sweatshirt', 'Nón', 'Khăn/Cờ cổ vũ',
            'Lót chuột/Deskmat', 'Bình nước/Ly', 'Túi tote/Ba lô',
            'Sticker/Pin/Móc khóa', 'Figure/Mô hình', 'Poster/Photobook', 'Gấu bông',
        ];

        $cat = Category::whereIn('name', $needCategories)->pluck('id', 'name');

        $rows = [];
        $add = function (string $catName, string $name, string $desc, int $price, int $qty, string $image, bool $featured = false) use (&$rows, $cat) {
            if (!isset($cat[$catName])) {
                // Bỏ qua nếu danh mục chưa có (tránh lỗi khi CategorySeeder chưa chạy)
                return;
            }
            $rows[] = [
                'category_id' => $cat[$catName],
                'name'        => $name,
                'description' => $desc,
                'price'       => $price,     // VND
                'quantity'    => $qty,
                'image'       => $image,     // chỉ là tên file; đảm bảo file có trong storage/public
                'featured'    => $featured ? 1 : 0,
                'created_at'  => now(),
                'updated_at'  => now(),
            ];
        };

        // === SẢN PHẨM MẪU (có thể chỉnh số lượng/giá) ===
        // Áo đấu
        $add('Áo đấu', 'Áo thi đấu T1 2023 (Đỏ)', 'Áo đấu chính thức mùa giải 2023 của T1, màu đỏ.', 1200000, 50, 't1_jersey_red_2023.jpg', true);
        $add('Áo đấu', 'Áo thi đấu T1 2024 (Home Trắng)', 'Áo đấu Home 2024 của T1, phối trắng/đen.', 1300000, 40, 't1_jersey_home_2024.jpg');

        // Áo thun
        $add('Áo thun', 'Áo thun T1 Champions 2023', 'Áo thun kỷ niệm vô địch thế giới 2023 (logo + 4 sao).', 350000, 120, 't1_champions_tee_2023.jpg', true);
        $add('Áo thun', 'Áo thun Logo T1 Basic', 'Áo thun cotton logo T1 bản basic, form unisex.', 300000, 150, 't1_logo_tee_basic.jpg');

        // Hoodie / Sweatshirt
        $add('Hoodie/Sweatshirt', 'Hoodie T1 Logo', 'Hoodie nỉ có mũ, in logo T1 trước ngực.', 950000, 60, 't1_logo_hoodie_black.jpg');
        $add('Hoodie/Sweatshirt', 'Sweatshirt T1 Champions', 'Sweater không mũ, họa tiết Champions tinh tế.', 850000, 45, 't1_champions_sweatshirt.jpg');

        // Nón
        $add('Nón', 'Nón lưỡi trai T1 Black', 'Cap đen logo T1 thêu, khóa kim loại.', 450000, 80, 't1_cap_black.jpg');
        $add('Nón', 'Beanie T1 Red', 'Beanie len đỏ, tag T1 nhỏ.', 320000, 50, 't1_beanie_red.jpg');

        // Khăn/Cờ cổ vũ
        $add('Khăn/Cờ cổ vũ', 'Khăn cổ vũ T1 Red/Black', 'Khăn cổ vũ hai mặt đỏ/đen, chữ T1 nổi bật.', 250000, 100, 't1_scarf_red_black.jpg');

        // Lót chuột / Deskmat
        $add('Lót chuột/Deskmat', 'Deskmat T1 900x400', 'Deskmat chống trượt, mép bo, kích thước 900x400.', 590000, 70, 't1_deskmat_900x400.jpg', true);
        $add('Lót chuột/Deskmat', 'Mousepad T1 M Size', 'Mousepad size M bề mặt kiểm soát.', 290000, 90, 't1_mousepad_m.jpg');

        // Bình nước / Ly
        $add('Bình nước/Ly', 'Bình giữ nhiệt T1 500ml', 'Bình inox 500ml, giữ nhiệt tốt, logo T1.', 390000, 100, 't1_tumbler_500ml.jpg');
        $add('Bình nước/Ly', 'Ly sứ T1', 'Ly sứ 350ml in logo T1.', 220000, 120, 't1_mug_350ml.jpg');

        // Túi tote / Ba lô
        $add('Túi tote/Ba lô', 'Tote Bag T1 Logo', 'Tote vải canvas dày, in logo T1.', 420000, 70, 't1_tote_logo.jpg');
        $add('Túi tote/Ba lô', 'Ba lô mini T1', 'Backpack mini gọn nhẹ, phối đỏ/đen.', 690000, 40, 't1_mini_backpack.jpg');

        // Sticker / Pin / Móc khóa
        $add('Sticker/Pin/Móc khóa', 'Sticker set T1 (10 pcs)', 'Set 10 sticker phủ bóng, chống nước.', 120000, 150, 't1_sticker_set_10.jpg');
        $add('Sticker/Pin/Móc khóa', 'Móc khóa T1 Acrylic', 'Móc khóa mica trong suốt, logo T1.', 90000, 200, 't1_keychain_acrylic.jpg');

        // Figure / Mô hình
        $add('Figure/Mô hình', 'Figure T1 Chibi #1', 'Figure chibi tuyển thủ (phiên bản sưu tầm).', 900000, 25, 't1_chibi_figure_1.jpg');

        // Poster / Photobook
        $add('Poster/Photobook', 'Poster T1 World Champions (A2)', 'Poster giấy dày khổ A2, in offset sắc nét.', 150000, 100, 't1_poster_champions_a2.jpg');

        // Gấu bông
        $add('Gấu bông', 'Gấu bông T1 Mascot 30cm', 'Gấu bông linh vật T1 30cm.', 500000, 30, 't1_mascot_plush_30.jpg');

        // Loại bỏ trùng theo tên để upsert an toàn
        $rows = collect($rows)->unique('name')->values()->all();

        // Upsert theo 'name' (tên sp là duy nhất); cập nhật các trường còn lại nếu đã tồn tại
        Product::upsert(
            $rows,
            ['name'], // unique by
            ['category_id', 'description', 'price', 'quantity', 'image', 'featured', 'updated_at'] // fields to update
        );
    }
}
