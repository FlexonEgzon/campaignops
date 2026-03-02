<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CampaignLocationResource extends JsonResource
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
        'city' => $this->city,
        'type' => $this->type,
        'latitude' => $this->latitude,
        'longitude' => $this->longitude,
        'slots_per_day' => $this->pivot?->slots_per_day,
    ];
}
}
