<?php

// database/migrations/xxxx_xx_xx_xxxxxx_create_reviews_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('reviews', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $t->unsignedTinyInteger('rating'); // 1..5
            $t->string('title', 150)->nullable();
            $t->text('body')->nullable();
            $t->boolean('approved')->default(true);
            $t->timestamps();

            $t->unique(['user_id','product_id']); // 1 user chỉ 1 review / sản phẩm
            $t->index(['product_id','approved','rating']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('reviews');
    }
};
