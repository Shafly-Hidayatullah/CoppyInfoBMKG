<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AirQualityResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id_kualitas_udara' => $this->air_qualityId,
            'nilai_pm25' => $this->pm25_value,
            'lokasi' => new LocationResource($this->whenLoaded('location')),
            'waktu_pengukuran' => new TimestampResource($this->whenLoaded('timestamp')),
        ];
    }
}