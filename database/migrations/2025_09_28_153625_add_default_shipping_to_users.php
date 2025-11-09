<?php
// database/migrations/xxxx_xx_xx_xxxxxx_add_default_shipping_to_users.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::table('users', function (Blueprint $t) {
      $t->string('def_ship_name',100)->nullable()->after('email');
      $t->string('def_ship_phone',20)->nullable();
      $t->string('def_ship_province',100)->nullable();
      $t->string('def_ship_district',100)->nullable();
      $t->string('def_ship_ward',100)->nullable();
      $t->string('def_ship_street',191)->nullable();
      $t->string('def_ship_note',500)->nullable();
    });
  }
  public function down(): void {
    Schema::table('users', function (Blueprint $t) {
      $t->dropColumn([
        'def_ship_name','def_ship_phone','def_ship_province','def_ship_district',
        'def_ship_ward','def_ship_street','def_ship_note'
      ]);
    });
  }
};
