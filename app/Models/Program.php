<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Program extends Model
{
    protected $fillable = [
        'title',
        'program_type',
        'community_id',
        'partner_organization_id',
        'venue',
        'program_date',
        'start_time',
        'end_time',
        'expected_attendance',
        'actual_attendance',
        'status',
        'objective',
        'notes',
    ];

    protected $casts = [
        'program_date' => 'date',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
    ];

    public function community(): BelongsTo
    {
        return $this->belongsTo(Community::class);
    }

    public function partnerOrganization(): BelongsTo
    {
        return $this->belongsTo(PartnerOrganization::class);
    }

    public function isPlanned(): bool
    {
        return $this->status === 'Planned';
    }

    public function isOngoing(): bool
    {
        return $this->status === 'Ongoing';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'Completed';
    }

    public function isCancelled(): bool
    {
        return $this->status === 'Cancelled';
    }
}