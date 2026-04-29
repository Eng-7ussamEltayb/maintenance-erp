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
    Schema::create('work_areas', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // اسم المنطقة (مثل: الهيئة الملكية، ينبوع البحر)
        $table->text('description')->nullable(); // وصف اختياري للمنطقة
        $table->timestamps();
    });

    // إضافة عمود work_area_id إلى جدول المواقع (sites) لربط الموقع بالمنطقة
    Schema::table('sites', function (Blueprint $table) {
        // نتحقق أولاً حتى لا يحدث خطأ إذا كان العمود موجوداً مسبقاً
        if (!Schema::hasColumn('sites', 'work_area_id')) {
            $table->foreignId('work_area_id')->nullable()->constrained('work_areas')->nullOnDelete();
        }
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('work_areas');
    }
};
