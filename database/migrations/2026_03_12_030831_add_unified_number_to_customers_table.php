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
    // نسأل قاعدة البيانات: هل جدول العملاء لا يحتوي على عمود الرقم الموحد؟
    if (!Schema::hasColumn('customers', 'unified_number')) {
        
        // إذا لم يكن موجوداً، قم بإضافته
        Schema::table('customers', function (Blueprint $table) {
            $table->string('unified_number')->nullable()->after('phone');
        });
        
    }
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            // حذف الحقول في حال التراجع عن الميجريشن
            $table->dropColumn(['unified_number', 'type', 'system_name']);
        });
    }
};