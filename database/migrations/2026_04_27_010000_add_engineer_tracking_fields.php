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
        if (Schema::hasTable('settings')) {
            Schema::table('settings', function (Blueprint $table) {
                if (!Schema::hasColumn('settings', 'engineer_tracking_enabled')) {
                    $table->boolean('engineer_tracking_enabled')->default(false);
                }
            });
        }

        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (!Schema::hasColumn('users', 'last_latitude')) {
                    $table->decimal('last_latitude', 10, 7)->nullable()->after('remember_token');
                }

                if (!Schema::hasColumn('users', 'last_longitude')) {
                    $table->decimal('last_longitude', 10, 7)->nullable()->after('last_latitude');
                }

                if (!Schema::hasColumn('users', 'last_location_at')) {
                    $table->timestamp('last_location_at')->nullable()->after('last_longitude');
                }

                if (!Schema::hasColumn('users', 'last_location_status')) {
                    $table->string('last_location_status', 30)->default('unknown')->after('last_location_at');
                }

                if (!Schema::hasColumn('users', 'location_onboarding_completed_at')) {
                    $table->timestamp('location_onboarding_completed_at')->nullable()->after('last_location_status');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('settings')) {
            Schema::table('settings', function (Blueprint $table) {
                if (Schema::hasColumn('settings', 'engineer_tracking_enabled')) {
                    $table->dropColumn('engineer_tracking_enabled');
                }
            });
        }

        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                $columns = [
                    'last_latitude',
                    'last_longitude',
                    'last_location_at',
                    'last_location_status',
                    'location_onboarding_completed_at',
                ];

                foreach ($columns as $column) {
                    if (Schema::hasColumn('users', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
};
