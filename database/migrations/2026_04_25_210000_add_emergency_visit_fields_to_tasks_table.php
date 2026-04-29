<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->string('emergency_visit_kind')->nullable()->after('emergency_details'); // contract | independent
            $table->unsignedInteger('emergency_visit_number')->nullable()->after('emergency_visit_kind');
        });
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn(['emergency_visit_kind', 'emergency_visit_number']);
        });
    }
};
