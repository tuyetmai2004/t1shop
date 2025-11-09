<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('players', function (Blueprint $t) {
            $t->id();
            $t->foreignId('team_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->string('slug')->unique();
            $t->string('role')->nullable();          // TOP/JG/MID/ADC/SUP
            $t->string('number')->nullable();        // số áo (nếu có)
            $t->string('portrait')->nullable();      // ảnh vuông
            $t->string('banner')->nullable();        // ảnh ngang (hero)
            $t->boolean('featured')->default(false); // pick vào carousel
            $t->unsignedSmallInteger('sort_order')->default(0);
            $t->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('players');
    }
};
