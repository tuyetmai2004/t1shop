<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('products', function (Blueprint $t) {
            $t->unsignedInteger('discount_percent')->nullable()->default(0)->after('price');
            $t->unsignedBigInteger('price_sale')->nullable()->after('discount_percent');
            $t->timestamp('sale_start_at')->nullable()->after('price_sale');
            $t->timestamp('sale_end_at')->nullable()->after('sale_start_at');
        });
    }
    public function down(): void {
        Schema::table('products', function (Blueprint $t) {
            $t->dropColumn(['discount_percent','price_sale','sale_start_at','sale_end_at']);
        });
    }
};
