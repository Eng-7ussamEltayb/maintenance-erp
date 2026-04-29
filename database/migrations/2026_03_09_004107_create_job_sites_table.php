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
    Schema::create('job_sites', function (Blueprint $table) {
        $table->id();
        $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade'); // ربط الموقع بالعميل
        $table->string('site_name'); // اسم الموقع
        $table->enum('location_method', ['google_maps', 'manual']); // طريقة إدراج الموقع
        $table->string('location_detail')->nullable(); // رابط الخريطة أو العنوان المباشر
        $table->enum('service_type', ['صيانة', 'أعمال إضافية']); // نوع الخدمة
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_sites');
    }
};
