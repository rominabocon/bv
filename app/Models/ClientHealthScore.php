<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class ClientHealthScore extends Model
{
    use HasFactory;

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'id',
        'client_id',
        'overall_score',
        'sentiment_score',
        'response_score',
        'task_score',
        'issue_score',
        'comm_score',
        'health_label',
        'calculated_at',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'overall_score' => 'decimal:2',
        'sentiment_score' => 'decimal:2',
        'response_score' => 'decimal:2',
        'task_score' => 'decimal:2',
        'issue_score' => 'decimal:2',
        'comm_score' => 'decimal:2',
        'calculated_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $score): void {
            if (!$score->getKey()) {
                $score->{$score->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }
}
