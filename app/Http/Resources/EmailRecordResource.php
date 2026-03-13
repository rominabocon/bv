<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EmailRecordResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $isAdmin = $request->user()?->role === 'admin';

        return [
            'id' => $this->id,
            'thread_id' => $this->thread_id,
            'client_id' => $this->client_id,
            'sender_email' => $isAdmin ? $this->sender_email : null,
            'recipient_emails' => $isAdmin ? $this->recipient_emails : null,
            'subject' => $this->subject,
            'body_excerpt' => $isAdmin ? $this->body_excerpt : null,
            'sent_at' => $this->sent_at?->toIso8601String(),
            'first_replied_at' => $this->first_replied_at?->toIso8601String(),
            'response_time_minutes' => $this->response_time_minutes,
            'sentiment_score' => $this->sentiment_score !== null ? (float) $this->sentiment_score : null,
            'sentiment_label' => $this->sentiment_label,
            'has_attachments' => $this->has_attachments,
            'flags' => $this->flags,
            'is_processed' => $this->is_processed,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
