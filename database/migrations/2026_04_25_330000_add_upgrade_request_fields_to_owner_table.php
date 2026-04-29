<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('owner', function (Blueprint $table) {
            $table->unsignedInteger('upgrade_request_count')->default(0)->after('upgrade_plans_json');
            $table->longText('last_upgrade_request_json')->nullable()->after('upgrade_request_count');
            $table->longText('upgrade_requests_log')->nullable()->after('last_upgrade_request_json');
        });
    }

    public function down(): void
    {
        Schema::table('owner', function (Blueprint $table) {
            $table->dropColumn([
                'upgrade_request_count',
                'last_upgrade_request_json',
                'upgrade_requests_log',
            ]);
        });
    }
};
