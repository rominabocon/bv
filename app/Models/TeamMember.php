<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class TeamMember extends Model
{
    use HasFactory;

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'id',
        'name',
        'email',
        'outlook_user_id',
        'freedcamp_user_id',
        'airtable_record_id',
        'role',
        'is_active',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $member): void {
            if (!$member->getKey()) {
                $member->{$member->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    public function calendarEvents(): HasMany
    {
        return $this->hasMany(CalendarEvent::class, 'organizer_member_id');
    }

    public function freedcampTasks(): HasMany
    {
        return $this->hasMany(FreedcampTask::class, 'assignee_member_id');
    }

    public function timeEntries(): HasMany
    {
        return $this->hasMany(TimeEntry::class, 'member_id');
    }

    public function kpiSnapshots(): HasMany
    {
        return $this->hasMany(KpiSnapshot::class, 'member_id');
    }

    public function alerts(): HasMany
    {
        return $this->hasMany(Alert::class, 'member_id');
    }
}
