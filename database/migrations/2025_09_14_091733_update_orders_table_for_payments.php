<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        // Thêm các cột còn thiếu (không đụng gì cột cũ)
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders','code'))         $table->string('code')->nullable()->after('id');
            if (!Schema::hasColumn('orders','name'))         $table->string('name')->nullable()->after('user_id');
            if (!Schema::hasColumn('orders','phone'))        $table->string('phone')->nullable()->after('name');
            if (!Schema::hasColumn('orders','address'))      $table->string('address')->nullable()->after('phone');
            if (!Schema::hasColumn('orders','note'))         $table->string('note')->nullable()->after('address');

            if (!Schema::hasColumn('orders','subtotal'))     $table->unsignedBigInteger('subtotal')->default(0)->after('note');
            if (!Schema::hasColumn('orders','shipping_fee')) $table->unsignedBigInteger('shipping_fee')->default(0)->after('subtotal');
            if (!Schema::hasColumn('orders','tax'))          $table->unsignedBigInteger('tax')->default(0)->after('shipping_fee');
            if (!Schema::hasColumn('orders','total'))        $table->unsignedBigInteger('total')->default(0)->after('tax');
        });

        // Điền mã đơn cho các bản ghi cũ (nếu chưa có)
        $rows = DB::table('orders')->whereNull('code')->pluck('id');
        foreach ($rows as $id) {
            DB::table('orders')->where('id', $id)->update([
                'code' => 'ORD-'.Str::upper(Str::random(8)),
            ]);
        }

        // Thêm unique index cho code (sau khi đã điền dữ liệu)
        try {
            Schema::table('orders', function (Blueprint $table) {
                $table->unique('code', 'orders_code_unique');
            });
        } catch (\Throwable $e) {
            // bỏ qua nếu đã có
        }

        // CHUYỂN kiểu status/payment_method từ INT -> VARCHAR mà KHÔNG xoá cột
        // Dùng SQL thô (MySQL). Nếu bạn dùng SQLite/PostgreSQL, báo mình để mình đưa lệnh tương ứng.
        if (Schema::hasColumn('orders','status')) {
            DB::statement("ALTER TABLE orders MODIFY status VARCHAR(32) NOT NULL DEFAULT 'pending'");
            // map dữ liệu cũ: 0->pending, 1->paid, khác -> cancelled
            DB::statement("UPDATE orders SET status = CASE status WHEN '0' THEN 'pending' WHEN '1' THEN 'paid' ELSE 'cancelled' END");
        }

        if (Schema::hasColumn('orders','payment_method')) {
            DB::statement("ALTER TABLE orders MODIFY payment_method VARCHAR(16) NOT NULL DEFAULT 'cod'");
            // map dữ liệu cũ: 0->cod, 1->bank, 2->momo (tuỳ bạn), còn lại giữ nguyên
            DB::statement("UPDATE orders SET payment_method = CASE payment_method WHEN '0' THEN 'cod' WHEN '1' THEN 'bank' WHEN '2' THEN 'momo' ELSE payment_method END");
        }

        // (Tuỳ chọn) giữ lại total_amount (decimal) làm legacy; code mới dùng 'total' (bigint đồng)
    }

    public function down(): void
    {
        // Không revert đổi kiểu; chỉ xoá các cột mới thêm nếu cần
        Schema::table('orders', function (Blueprint $table) {
            foreach (['code','name','phone','address','note','subtotal','shipping_fee','tax','total'] as $col) {
                if (Schema::hasColumn('orders', $col)) {
                    $table->dropColumn($col);
                }
            }
            // Không xoá unique nếu đã tạo — an toàn để giữ
        });
    }
};
