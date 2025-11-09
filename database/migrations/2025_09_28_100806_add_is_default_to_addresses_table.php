<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('addresses', function (Blueprint $table) {
            // Thêm cột đánh dấu địa chỉ mặc định
            $table->boolean('is_default')
                  ->default(false)
                  ->after('notes'); // đổi 'notes' thành cột phù hợp nếu khác

            // (không bắt buộc) index để query nhanh theo is_default
            $table->index('is_default');
        });
    }

    public function down(): void
    {
        Schema::table('addresses', function (Blueprint $table) {
            $table->dropIndex(['is_default']);
            $table->dropColumn('is_default');
        });
    }
};
