<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('engineer_tracking_schedules')) {
            Schema::create('engineer_tracking_schedules', function (Blueprint $table) {
                $table->id();
                $table->unsignedTinyInteger('day_of_week');
                $table->time('start_time')->nullable();
                $table->time('end_time')->nullable();
                $table->boolean('is_enabled')->default(true);
                $table->timestamps();

                $table->unique('day_of_week');
            });
        }

        $exists = DB::table('engineer_tracking_schedules')->count() > 0;
        if ($exists) {
            return;
        }

        $now = now();
        $rows = [];
        for ($day = 0; $day <= 6; $day++) {
            $rows[] = [
                'day_of_week' => $day,
                'start_time' => '08:00:00',
                'end_time' => '17:00:00',
                'is_enabled' => $day !== 5, // Friday by default is off
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::table('engineer_tracking_schedules')->insert($rows);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('engineer_tracking_schedules');
    }
};

