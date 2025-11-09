<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // lưu id Google (string vì rất dài)
            $table->string('google_id', 64)->nullable()->index()->after('remember_token');
            // ảnh avatar Google (tuỳ chọn)
            $table->string('google_avatar')->nullable()->after('google_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['google_id', 'google_avatar']);
        });
    }
};
