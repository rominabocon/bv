<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class TimeEntry extends Model
{
    use HasFactory;

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'id',
        'freedcamp_entry_id',
        'task_id',
        'member_id',
        'client_id',
        'duration_minutes',
        'code_prefix',
        'title',
        'description',
        'logged_at',
        'sop_compliant',
        'sop_reviewed_at',
        'violation_types',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'logged_at' => 'datetime',
        'sop_compliant' => 'boolean',
    'sop_reviewed_at' => 'datetime',
        'violation_types' => 'array',
        'duration_minutes' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $entry): void {
            if (!$entry->getKey()) {
                $entry->{$entry->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    public function task(): BelongsTo
    {
        return $this->belongsTo(FreedcampTask::class, 'task_id');
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(TeamMember::class, 'member_id');
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }
}
