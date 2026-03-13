<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class CalendarEvent extends Model
{
    use HasFactory;

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'id',
        'client_id',
        'organizer_member_id',
        'title',
        'start_time',
        'end_time',
        'duration_minutes',
        'attendee_emails',
        'is_recurring',
        'has_follow_up_task',
        'outlook_event_id',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'attendee_emails' => 'array',
        'is_recurring' => 'boolean',
        'has_follow_up_task' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $event): void {
            if (!$event->getKey()) {
                $event->{$event->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function organizer(): BelongsTo
    {
        return $this->belongsTo(TeamMember::class, 'organizer_member_id');
    }
}
