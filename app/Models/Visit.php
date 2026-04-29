<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Visit extends Model
{
    protected $fillable = ['site_id', 'visit_number', 'scheduled_date', 'is_completed'];

    public function site()
    {
        return $this->belongsTo(Site::class);
    }

    // علاقة الزيارة بمرفقاتها
    public function attachments()
    {
        return $this->hasMany(Attachment::class, 'entity_id')->where('attachment_type', 'visit');
    }
    
}