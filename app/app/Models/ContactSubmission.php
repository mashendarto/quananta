<?php

namespace App\Models;

use App\Enums\LeadStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactSubmission extends Model
{
    use HasFactory;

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
}
