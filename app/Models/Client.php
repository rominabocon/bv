<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Client extends Model
{
    use HasFactory;

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'id',
        'name',
        'primary_email',
        'email_domain',
    'division',
        'contract_hours',
        'monthly_rate',
        'is_active',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'contract_hours' => 'decimal:2',
        'monthly_rate' => 'decimal:2',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $client): void {
            if (!$client->getKey()) {
                $client->{$client->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    public function emailRecords(): HasMany
    {
        return $this->hasMany(EmailRecord::class);
    }

    public function calendarEvents(): HasMany
    {
        return $this->hasMany(CalendarEvent::class);
    }

    public function freedcampTasks(): HasMany
    {
        return $this->hasMany(FreedcampTask::class);
    }

    public function timeEntries(): HasMany
    {
        return $this->hasMany(TimeEntry::class);
    }

    public function kpiSnapshots(): HasMany
    {
        return $this->hasMany(KpiSnapshot::class);
    }

    public function alerts(): HasMany
    {
        return $this->hasMany(Alert::class);
    }

    public function healthScores(): HasMany
    {
        return $this->hasMany(ClientHealthScore::class);
    }
}
