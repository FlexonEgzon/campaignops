<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CampaignResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'client_name' => $this->client_name,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'budget' => is_null($this->budget) ? null : number_format((float) $this->budget, 2, '.', ''),
            'status' => $this->status,
            'created_at' => $this->created_at,
        ];
    }
}
