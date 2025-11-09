<?php
// database/migrations/xxxx_xx_xx_xxxxxx_add_rating_columns_to_products_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('products', function (Blueprint $t) {
            $t->unsignedInteger('rating_count')->default(0);
            $t->decimal('rating_avg', 3, 2)->default(0); // 0.00 .. 5.00
            $t->index(['rating_avg','rating_count']);
        });
    }
    public function down(): void {
        Schema::table('products', function (Blueprint $t) {
            $t->dropColumn(['rating_count','rating_avg']);
        });
    }
};
