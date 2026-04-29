<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::create('visits', function (Blueprint $table) {
        $table->id();
        $table->foreignId('site_id')->constrained()->onDelete('cascade'); // ربط الزيارة بالموقع
        $table->integer('visit_number'); // رقم الزيارة (الأولى، الثانية...)
        $table->date('scheduled_date'); // التاريخ المجدول للزيارة
        $table->boolean('is_completed')->default(false); // حالة الزيارة (مكتملة أم لا)
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visits');
    }
};
