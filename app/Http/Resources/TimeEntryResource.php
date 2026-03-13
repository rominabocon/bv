<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TimeEntryResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'freedcamp_entry_id' => $this->freedcamp_entry_id,
            'task_id' => $this->task_id,
            'member_id' => $this->member_id,
            'client_id' => $this->client_id,
            'duration_minutes' => $this->duration_minutes,
            'code_prefix' => $this->code_prefix,
            'title' => $this->title,
            'description' => $this->description,
            'logged_at' => $this->logged_at?->toIso8601String(),
            'sop_compliant' => $this->sop_compliant,
            'violation_types' => $this->violation_types,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
