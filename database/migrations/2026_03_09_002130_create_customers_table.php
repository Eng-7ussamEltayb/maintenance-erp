<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   
public function up()
{
    Schema::create('customers', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // اسم العميل
        $table->string('customer_type')->nullable(); // نوع العميل
        $table->string('unified_number')->unique();
        $table->string('phone')->nullable(); // رقم الهاتف
        $table->string('email')->nullable(); // الايميل
        $table->string('city')->nullable(); // المدينة
        $table->string('district')->nullable(); // الحي
        $table->string('street')->nullable(); // الشارع
        $table->string('system_type')->nullable(); // نوع نظام السلامة
        $table->softDeletes();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
