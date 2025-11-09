<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Chỉ xử lý cho MySQL/MariaDB. Các DB khác thì bỏ qua để tránh lỗi.
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'mysql') {
            // Nâng kiểu cột price: DECIMAL(12,2) UNSIGNED NOT NULL DEFAULT 0
            DB::statement('ALTER TABLE products MODIFY price DECIMAL(12,2) UNSIGNED NOT NULL DEFAULT 0');

            // (tuỳ chọn) Đảm bảo quantity & featured có kiểu hợp lý nếu bạn cần
            // DB::statement('ALTER TABLE products MODIFY quantity INT UNSIGNED NOT NULL DEFAULT 0');
            // DB::statement('ALTER TABLE products MODIFY featured TINYINT(1) NOT NULL DEFAULT 0');
        } else {
            // Với sqlite/pgsql… bạn có thể bỏ qua hoặc tự viết lệnh tương ứng.
            // Để an toàn, không làm gì nếu không phải MySQL/MariaDB.
        }
    }

    public function down(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'mysql') {
            // Hạ về kích thước trước (điều chỉnh lại theo schema cũ của bạn nếu khác)
            DB::statement('ALTER TABLE products MODIFY price DECIMAL(8,2) UNSIGNED NOT NULL DEFAULT 0');
        } else {
            // No-op cho DB khác
        }
    }
};
