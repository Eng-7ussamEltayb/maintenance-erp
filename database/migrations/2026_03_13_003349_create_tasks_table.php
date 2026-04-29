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
    Schema::create('tasks', function (Blueprint $table) {
        $table->id();
        $table->string('task_type'); // نوع المهمة: visit, emergency, extra_visit
        $table->unsignedBigInteger('customer_id')->nullable();
        $table->unsignedBigInteger('site_id')->nullable();
        $table->unsignedBigInteger('visit_id')->nullable();
        $table->string('emergency_details')->nullable(); // وصف طوارئ ذكي
        $table->unsignedBigInteger('engineer_id'); // المهندس المكلف (ارتباط بجدول users)
        $table->text('description'); // تفاصيل المهمة
        $table->string('status')->default('progress'); // progress, done, canceled
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
