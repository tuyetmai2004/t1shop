<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('contacts', function (Blueprint $t) {
            $t->foreignId('user_id')->nullable()->after('id')->constrained()->nullOnDelete();
            $t->string('ip', 45)->nullable()->after('status');
            $t->string('user_agent', 512)->nullable()->after('ip');

            // Tuỳ chọn
            $t->foreignId('handled_by')->nullable()->after('user_id')->constrained('users')->nullOnDelete();
            $t->timestamp('replied_at')->nullable()->after('status');
            $t->text('admin_notes')->nullable()->after('message');
            $t->string('source', 150)->nullable()->after('user_agent');
            $t->tinyInteger('priority')->default(0)->after('source');
            $t->tinyInteger('is_spam')->default(0)->after('priority');

            // Index
            $t->index(['status','created_at']);
            $t->index('email');
        });
    }

    public function down(): void {
        Schema::table('contacts', function (Blueprint $t) {
            $t->dropIndex(['contacts_status_created_at_index']);
            $t->dropIndex(['contacts_email_index']);

            $t->dropConstrainedForeignId('user_id');
            $t->dropConstrainedForeignId('handled_by');
            $t->dropColumn(['ip','user_agent','replied_at','admin_notes','source','priority','is_spam']);
        });
    }
};
