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
        Schema::table('tasks', function (Blueprint $table) {
            // إضافة عمود تقرير المهندس (نص طويل، ويسمح بأن يكون فارغاً في البداية)
            $table->text('engineer_report')->nullable()->after('status');
            
            // إضافة عمود وقت اكتمال المهمة
            $table->timestamp('completed_at')->nullable()->after('engineer_report');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn(['engineer_report', 'completed_at']);
        });
    }
};