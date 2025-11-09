<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            // thêm sau cột name
            $table->string('image')->nullable()->after('name');   // vd: "categories/xxx.jpg"
            $table->string('slug')->nullable()->unique()->after('name'); // slug duy nhất
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropUnique(['slug']);          // xoá unique index
            $table->dropColumn(['image', 'slug']); // xoá cột
        });
    }
};
