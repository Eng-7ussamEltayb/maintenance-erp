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
        Schema::create('activation_codes', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // الكود الفريد
            $table->integer('days_valid')->default(30); // عدد الأيام
            $table->boolean('is_used')->default(false); // هل تم استخدامه
            $table->text('description')->nullable(); // وصف الكود
            $table->timestamps();
        });

        Schema::create('activation_licenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('code_id')->constrained('activation_codes')->onDelete('cascade');
            $table->dateTime('activated_at'); // تاريخ التفعيل
            $table->dateTime('expires_at'); // تاريخ انتهاء الصلاحية
            $table->boolean('is_active')->default(true); // هل الترخيص نشط
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activation_licenses');
        Schema::dropIfExists('activation_codes');
    }
};
