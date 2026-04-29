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
        if (!Schema::hasTable('settings')) {
            return;
        }

        Schema::table('settings', function (Blueprint $table) {
            if (!Schema::hasColumn('settings', 'learn_bot_enabled')) {
                $table->boolean('learn_bot_enabled')->default(false)->after('engineer_tracking_enabled');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('settings') || !Schema::hasColumn('settings', 'learn_bot_enabled')) {
            return;
        }

        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn('learn_bot_enabled');
        });
    }
};
