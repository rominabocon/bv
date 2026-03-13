<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FreedcampTaskResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'freedcamp_task_id' => $this->freedcamp_task_id,
            'project_id' => $this->project_id,
            'client_id' => $this->client_id,
            'assignee_member_id' => $this->assignee_member_id,
            'title' => $this->title,
            'status' => $this->status,
            'due_date' => $this->due_date?->toDateString(),
            'completed_at' => $this->completed_at?->toIso8601String(),
            'naming_convention_valid' => $this->naming_convention_valid,
            'time_logged_minutes' => $this->time_logged_minutes,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
