<?php

namespace App\Models;

use App\Enums\LeadStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Models\Activity;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class ContactSubmission extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'company',
        'service_interest',
        'message',
        'source_page',
        'status',
        'notes',
        'assigned_to',
        'responded_at',
    ];

    protected $casts = [
        'status' => LeadStatus::class,
        'responded_at' => 'datetime',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->useLogName('contact_submission');
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function activitiesAsSubject()
    {
        return $this->hasMany(Activity::class, 'subject_id');
    }
}
