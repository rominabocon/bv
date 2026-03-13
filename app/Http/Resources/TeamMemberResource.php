<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TeamMemberResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $isAdmin = $request->user()?->role === 'admin';

        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $isAdmin ? $this->email : null,
            'role' => $this->role,
            'is_active' => $this->is_active,
            'outlook_user_id' => $isAdmin ? $this->outlook_user_id : null,
            'freedcamp_user_id' => $isAdmin ? $this->freedcamp_user_id : null,
            'airtable_record_id' => $isAdmin ? $this->airtable_record_id : null,
            'sop_score' => $this->when(isset($this->sop_score), $this->sop_score),
            'tasks_completed' => $this->when(isset($this->tasks_completed), $this->tasks_completed),
            'hours_logged' => $this->when(isset($this->hours_logged), $this->hours_logged),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
