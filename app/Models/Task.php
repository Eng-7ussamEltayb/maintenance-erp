<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Task extends Model
{
    // السماح بحفظ كافة الحقول القادمة من الفورم
    protected $guarded = [];

    // علاقة مع المهندس (المستخدم) لظهار اسمه في الجدول
public function engineer()
{
    // الربط بين المهمة والمستخدم (المهندس)
return $this->belongsTo(User::class, 'engineer_id');}

   public function site() {
return $this->belongsTo(Site::class, 'site_id');}

public function user() {
return $this->belongsTo(User::class, 'user_id');
}

public function customer() { return $this->belongsTo(Customer::class); }

    public function attachments()
    {
        return $this->hasMany(Attachment::class, 'entity_id')->where('attachment_type', 'task');
    }

    protected $casts = [
        'engineer_ids' => 'array',
        'requires_documentation' => 'boolean',
        'completed_at' => 'datetime',
        'acknowledged_at' => 'datetime',
        'on_route_at' => 'datetime',
        'arrived_at' => 'datetime',
        'started_at' => 'datetime',
        'paused_at' => 'datetime',
        'last_progress_at' => 'datetime',
    ];

    public function getPriorityLabelAttribute(): string
    {
        return match ($this->priority_level) {
            'urgent' => 'عاجلة',
            'high' => 'مرتفعة',
            'low' => 'منخفضة',
            default => 'متوسطة',
        };
    }

    public function getPriorityColorAttribute(): string
    {
        return match ($this->priority_level) {
            'urgent' => '#dc2626',
            'high' => '#ea580c',
            'low' => '#2563eb',
            default => '#ca8a04',
        };
    }

    public function getExecutionStageLabelAttribute(): string
    {
        return match ($this->execution_stage) {
            'acknowledged' => 'تم الاستلام',
            'on_route' => 'في الطريق',
            'arrived' => 'وصلت للموقع',
            'in_progress' => 'جارٍ التنفيذ',
            'waiting_customer' => 'بانتظار العميل',
            'blocked' => 'متوقف بسبب عائق',
            'completed' => 'تم الإنجاز',
            default => 'مُسندة',
        };
    }

    public function getBlockedReasonLabelAttribute(): ?string
    {
        if (!$this->blocked_reason_code) {
            return null;
        }

        return match ($this->blocked_reason_code) {
            'site_closed' => 'الموقع مغلق',
            'no_access' => 'لا يوجد تصريح دخول',
            'customer_no_response' => 'العميل لا يرد',
            'missing_parts' => 'قطعة غير متوفرة',
            'bigger_fault' => 'العطل أكبر من المتوقع',
            'customer_requested_delay' => 'تأجيل بطلب العميل',
            'safety_risk' => 'خطر سلامة',
            'missing_information' => 'بيانات الموقع غير مكتملة',
            default => 'عائق تشغيلي',
        };
    }

    public function getDurationMinutesAttribute(): ?int
    {
        $start = $this->started_at;
        $end = $this->completed_at ?: $this->paused_at ?: $this->last_progress_at;

        if (!$start || !$end) {
            return null;
        }

        return max(0, $start->diffInMinutes($end));
    }

    public function getDurationTextAttribute(): string
    {
        $minutes = $this->duration_minutes;
        if ($minutes === null) {
            return 'غير متاح';
        }

        $hours = intdiv($minutes, 60);
        $remaining = $minutes % 60;

        if ($hours > 0 && $remaining > 0) {
            return $hours . ' س ' . $remaining . ' د';
        }

        if ($hours > 0) {
            return $hours . ' ساعة';
        }

        return $remaining . ' دقيقة';
    }

    public function getIsOverdueAttribute(): bool
    {
        if ($this->status === 'done') {
            return false;
        }

        $referenceDate = $this->scheduled_date ?: optional($this->created_at)->toDateString();
        if (!$referenceDate) {
            return false;
        }

        return Carbon::parse($referenceDate)->lt(today());
    }

    public function getDocumentationCompletedAttribute(): bool
    {
        if (!$this->requires_documentation) {
            return true;
        }

        return $this->attachments()->exists();
    }
}

