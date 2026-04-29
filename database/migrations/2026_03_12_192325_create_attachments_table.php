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
    Schema::create('attachments', function (Blueprint $table) {
        $table->id();
        $table->string('file_path'); // مسار الملف في السيرفر
        $table->string('attachment_type'); // نوع الارتباط: customer, site, visit
        $table->unsignedBigInteger('entity_id'); // رقم العميل أو الموقع أو الزيارة
        $table->string('notes')->nullable(); // ملاحظات
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attachments');
    }
};
