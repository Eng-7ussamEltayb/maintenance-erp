<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->unsignedInteger('email_assistant_generate_used')->default(0)->after('email_assistant_enabled');
            $table->unsignedInteger('email_assistant_generate_limit')->default(100)->after('email_assistant_generate_used');
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'email_assistant_generate_limit',
                'email_assistant_generate_used',
            ]);
        });
    }
};
