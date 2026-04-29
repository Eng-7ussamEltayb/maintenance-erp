<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->string('priority_level')->default('medium')->after('task_type');
            $table->boolean('requires_documentation')->default(true)->after('description');
            $table->string('execution_stage')->nullable()->default('assigned')->after('status');
            $table->string('blocked_reason_code')->nullable()->after('execution_stage');
            $table->text('blocked_reason_note')->nullable()->after('blocked_reason_code');
            $table->timestamp('acknowledged_at')->nullable()->after('completed_at');
            $table->timestamp('on_route_at')->nullable()->after('acknowledged_at');
            $table->timestamp('arrived_at')->nullable()->after('on_route_at');
            $table->timestamp('started_at')->nullable()->after('arrived_at');
            $table->timestamp('paused_at')->nullable()->after('started_at');
            $table->timestamp('last_progress_at')->nullable()->after('paused_at');
        });
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn([
                'priority_level',
                'requires_documentation',
                'execution_stage',
                'blocked_reason_code',
                'blocked_reason_note',
                'acknowledged_at',
                'on_route_at',
                'arrived_at',
                'started_at',
                'paused_at',
                'last_progress_at',
            ]);
        });
    }
};
