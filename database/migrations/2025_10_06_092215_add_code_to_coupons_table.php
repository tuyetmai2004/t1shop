<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('coupons', function (Blueprint $table) {
            if (!Schema::hasColumn('coupons', 'code')) {
                $table->string('code', 32)->after('id');
                $table->unique('code');
            }
            if (!Schema::hasColumn('coupons', 'amount')) {
                $table->unsignedInteger('amount')->nullable();
            }
            if (!Schema::hasColumn('coupons', 'percent')) {
                $table->unsignedTinyInteger('percent')->nullable();
            }
            if (!Schema::hasColumn('coupons', 'min_order_amount')) {
                $table->unsignedInteger('min_order_amount')->default(0);
            }
            if (!Schema::hasColumn('coupons', 'max_discount')) {
                $table->unsignedInteger('max_discount')->nullable();
            }
            if (!Schema::hasColumn('coupons', 'max_uses')) {
                $table->unsignedInteger('max_uses')->nullable();
            }
            if (!Schema::hasColumn('coupons', 'max_uses_per_user')) {
                $table->unsignedInteger('max_uses_per_user')->nullable();
            }
            if (!Schema::hasColumn('coupons', 'starts_at')) {
                $table->timestamp('starts_at')->nullable();
            }
            if (!Schema::hasColumn('coupons', 'ends_at')) {
                $table->timestamp('ends_at')->nullable();
            }
            if (!Schema::hasColumn('coupons', 'active')) {
                $table->boolean('active')->default(true);
            }
            if (!Schema::hasColumn('coupons', 'meta')) {
                $table->json('meta')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('coupons', function (Blueprint $table) {
            // tuỳ bạn muốn rollback những cột nào
            if (Schema::hasColumn('coupons', 'code')) {
                $table->dropUnique(['code']);
                $table->dropColumn('code');
            }
            // các cột khác có thể drop tương tự
        });
    }
};
