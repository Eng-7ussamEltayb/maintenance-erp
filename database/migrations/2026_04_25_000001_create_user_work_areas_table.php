<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_work_areas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('work_area_id')->constrained('work_areas')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['user_id', 'work_area_id']);
        });

        // نقل التخصيصات الحالية من users.work_area_id إلى الجدول الوسيط
        $rows = DB::table('users')
            ->whereNotNull('work_area_id')
            ->select('id as user_id', 'work_area_id')
            ->get();

        foreach ($rows as $row) {
            DB::table('user_work_areas')->updateOrInsert(
                ['user_id' => $row->user_id, 'work_area_id' => $row->work_area_id],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('user_work_areas');
    }
};
