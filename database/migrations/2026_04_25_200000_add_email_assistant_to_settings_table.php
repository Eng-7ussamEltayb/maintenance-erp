<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->string('company_name')->nullable()->after('mail_from_name');
            $table->string('n8n_webhook_url')->nullable()->after('company_name');
            $table->boolean('email_assistant_enabled')->default(false)->after('n8n_webhook_url');
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['company_name', 'n8n_webhook_url', 'email_assistant_enabled']);
        });
    }
};
