<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClientResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'primary_email' => $this->primary_email,
            'email_domain' => $this->email_domain,
            'contract_hours' => (float) $this->contract_hours,
            'monthly_rate' => (float) $this->monthly_rate,
            'is_active' => $this->is_active,
            'latest_health_score' => $this->when(
                $this->relationLoaded('latestHealthScore') && $this->latestHealthScore,
                new ClientHealthScoreResource($this->latestHealthScore)
            ),
            'open_alerts_count' => $this->when(isset($this->open_alerts_count), $this->open_alerts_count),
            'hours_this_month' => $this->when(isset($this->hours_this_month), $this->hours_this_month),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
