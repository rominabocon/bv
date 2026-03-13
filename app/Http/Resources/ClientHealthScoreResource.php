<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClientHealthScoreResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'client_id' => $this->client_id,
            'overall_score' => (float) $this->overall_score,
            'sentiment_score' => (float) $this->sentiment_score,
            'response_score' => (float) $this->response_score,
            'task_score' => (float) $this->task_score,
            'issue_score' => (float) $this->issue_score,
            'comm_score' => (float) $this->comm_score,
            'health_label' => $this->health_label,
            'calculated_at' => $this->calculated_at?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
