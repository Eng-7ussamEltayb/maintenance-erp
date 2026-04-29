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
    Schema::create('settings', function (Blueprint $table) {
        $table->id();
        // إعدادات العقود
        $table->integer('new_contract_days')->default(30); // أيام العقد الجديد
        $table->integer('expiring_contract_days')->default(30); // أيام قبل الانتهاء
        // إعدادات الزيارات
        $table->integer('visit_reminder_days')->default(7); // التذكير بالزيارة قبل كم يوم
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
