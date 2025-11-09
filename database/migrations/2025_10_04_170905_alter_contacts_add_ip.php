<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('contacts', function (Blueprint $t) {
            $t->string('ip', 45)->nullable()->after('status');
            $t->string('user_agent', 512)->nullable()->after('ip'); // tùy chọn
        });
    }
    public function down(): void {
        Schema::table('contacts', function (Blueprint $t) {
            $t->dropColumn(['ip','user_agent']);
        });
    }


};
