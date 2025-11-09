<?php
// database/migrations/xxxx_xx_xx_xxxxxx_add_shipping_fields_to_orders.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::table('orders', function (Blueprint $t) {
      $t->string('ship_name',100)->nullable()->after('user_id');
      $t->string('ship_phone',20)->nullable();
      $t->string('ship_province',100)->nullable();
      $t->string('ship_district',100)->nullable();
      $t->string('ship_ward',100)->nullable();
      $t->string('ship_street',191)->nullable();
      $t->string('ship_note',500)->nullable();
    });
  }
  public function down(): void {
    Schema::table('orders', function (Blueprint $t) {
      $t->dropColumn(['ship_name','ship_phone','ship_province','ship_district','ship_ward','ship_street','ship_note']);
    });
  }
};
