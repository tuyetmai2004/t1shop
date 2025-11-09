<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id(); // BIGINT UNSIGNED
            $table->foreignId('user_id')->constrained('users'); // BIGINT UNSIGNED
            $table->dateTime('order_date')->nullable();
            $table->integer('status')->default(0);          // 0: chưa xử lý, 1: đã xử lý
            $table->integer('payment_method')->default(0);  // 0: COD, 1: chuyển khoản
            $table->decimal('total_amount', 12, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
