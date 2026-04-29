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
        Schema::create('sites', function (Blueprint $table) {
            $table->id();
            // ربط الموقع بجدول العملاء (إذا تم حذف العميل، تُحذف مواقعه)
            $table->foreignId('customer_id')->constrained()->onDelete('cascade'); 
            
            $table->string('site_name'); // اسم الموقع
            $table->string('manager_phone')->nullable();
            $table->text('google_maps_link')->nullable(); // رابط الخريطة
            $table->string('work_type'); // نوع العمل (صيانة أو إضافي)
            
            // حقول الصيانة الدورية
            $table->date('contract_start')->nullable();
            $table->date('contract_end')->nullable();
            $table->integer('routine_visits')->nullable();
            $table->integer('emergency_visits')->nullable();
            
            // حقول الأعمال الإضافية
            $table->text('work_description')->nullable();
            $table->date('work_start')->nullable();
            $table->date('expected_end')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sites');
    }
};
