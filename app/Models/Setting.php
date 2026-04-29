<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    // هذه هي القائمة البيضاء للأعمدة المسموح بتعديلها
    protected $fillable = [
        'new_contract_days',
        'expiring_contract_days',
        'visit_reminder_days',
        'mail_enabled',
        'mail_mailer',
        'mail_host',
        'mail_port',
        'mail_username',
        'mail_password',
        'mail_encryption',
        'mail_from_address',
        'mail_from_name',
        'logo_image',
        'logo_path',
        'background_image',
        'background_path',
        'company_name',
        'n8n_webhook_url',
        'email_assistant_enabled',
        'email_assistant_mail_host',
        'email_assistant_mail_port',
        'email_assistant_mail_username',
        'email_assistant_mail_password',
        'email_assistant_mail_encryption',
        'email_assistant_mail_from_address',
        'email_assistant_mail_from_name',
        'email_assistant_generate_limit',
        'email_assistant_generate_used',
        'engineer_tracking_enabled',
        'learn_bot_enabled',
    ];

    protected $casts = [
        'mail_enabled' => 'boolean',
        'email_assistant_enabled' => 'boolean',
        'engineer_tracking_enabled' => 'boolean',
        'learn_bot_enabled' => 'boolean',
    ];

    public function getResolvedLogoPathAttribute(): ?string
    {
        $path = $this->logo_path;

        if (! $path && $this->logo_image) {
            $path = 'logos/' . ltrim($this->logo_image, '/');
        }

        if (! $path) {
            return null;
        }

        $path = ltrim(str_replace('\\', '/', $path), '/');

        if (str_starts_with($path, 'storage/')) {
            $path = substr($path, 8);
        }

        return $path !== '' ? $path : null;
    }

    public function getLogoUrlAttribute(): ?string
    {
        $path = $this->resolved_logo_path;

        return $path ? url('/storage/' . $path) : null;
    }

    public function getResolvedBackgroundPathAttribute(): ?string
    {
        $path = $this->background_path;

        if (! $path && $this->background_image) {
            $path = 'backgrounds/' . ltrim($this->background_image, '/');
        }

        if (! $path) {
            return null;
        }

        $path = ltrim(str_replace('\\', '/', $path), '/');

        if (str_starts_with($path, 'storage/')) {
            $path = substr($path, 8);
        }

        return $path !== '' ? $path : null;
    }

    public function getBackgroundUrlAttribute(): ?string
    {
        $path = $this->resolved_background_path;

        return $path ? url('/storage/' . $path) : null;
    }
}
