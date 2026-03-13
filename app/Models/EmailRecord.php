<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class EmailRecord extends Model
{
    use HasFactory;

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'id',
        'graph_message_id',
        'thread_id',
        'client_id',
        'sender_email',
        'recipient_emails',
        'subject',
        'body_excerpt',
        'sent_at',
        'first_replied_at',
        'response_time_minutes',
        'sentiment_score',
        'sentiment_label',
        'has_attachments',
        'flags',
        'is_processed',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'recipient_emails' => 'array',
        'sent_at' => 'datetime',
        'first_replied_at' => 'datetime',
        'sentiment_score' => 'decimal:2',
        'has_attachments' => 'boolean',
        'flags' => 'array',
        'is_processed' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $record): void {
            if (!$record->getKey()) {
                $record->{$record->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }
}
