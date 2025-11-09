<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
       Schema::create('categories', function (Blueprint $table) {
    $table->id();                     // id (khoá chính tự tăng)
    $table->string('name');          // tên danh mục
    $table->text('description')->nullable(); // mô tả (cho phép null)
    $table->boolean('active')->default(1);   // trạng thái hiển thị (mặc định hiện)
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('categories');
    }
};
