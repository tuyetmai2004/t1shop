<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('coupons', function (Blueprint $t) {
      $t->id();
      $t->string('code', 32)->unique();            // T1SALE20
      $t->enum('type', ['percent','fixed']);       // % hoặc số tiền
      $t->unsignedInteger('value');                // 20 (20%) hoặc 50000 (50k)
      $t->unsignedInteger('max_discount')->nullable(); // trần giảm (cho %)
      $t->unsignedInteger('min_order')->default(0);    // đơn tối thiểu (VND)
      $t->boolean('combinable')->default(false);       // có cộng dồn KM khác?
      $t->unsignedInteger('usage_limit')->nullable();  // tổng số lần toàn hệ thống
      $t->unsignedInteger('per_user_limit')->nullable(); // số lần/1 user
      $t->timestamp('starts_at')->nullable();
      $t->timestamp('ends_at')->nullable();
      $t->boolean('is_active')->default(true);
      $t->timestamps();
    });
  }
  public function down(): void { Schema::dropIfExists('coupons'); }
};
