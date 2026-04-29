<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('owner', function (Blueprint $table) {
            $table->string('upgrade_price')->nullable()->after('linkedin');
            $table->longText('upgrade_features')->nullable()->after('upgrade_price');
        });
    }

    public function down(): void
    {
        Schema::table('owner', function (Blueprint $table) {
            $table->dropColumn(['upgrade_price', 'upgrade_features']);
        });
    }
};
