<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('owner', function (Blueprint $table) {
            $table->longText('upgrade_plans_json')->nullable()->after('upgrade_features');
        });
    }

    public function down(): void
    {
        Schema::table('owner', function (Blueprint $table) {
            $table->dropColumn('upgrade_plans_json');
        });
    }
};
