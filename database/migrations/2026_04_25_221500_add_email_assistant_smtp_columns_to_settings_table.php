<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->string('email_assistant_mail_host')->nullable()->after('email_assistant_enabled');
            $table->unsignedInteger('email_assistant_mail_port')->nullable()->after('email_assistant_mail_host');
            $table->string('email_assistant_mail_username')->nullable()->after('email_assistant_mail_port');
            $table->string('email_assistant_mail_password')->nullable()->after('email_assistant_mail_username');
            $table->string('email_assistant_mail_encryption')->nullable()->after('email_assistant_mail_password');
            $table->string('email_assistant_mail_from_address')->nullable()->after('email_assistant_mail_encryption');
            $table->string('email_assistant_mail_from_name')->nullable()->after('email_assistant_mail_from_address');
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'email_assistant_mail_host',
                'email_assistant_mail_port',
                'email_assistant_mail_username',
                'email_assistant_mail_password',
                'email_assistant_mail_encryption',
                'email_assistant_mail_from_address',
                'email_assistant_mail_from_name',
            ]);
        });
    }
};
