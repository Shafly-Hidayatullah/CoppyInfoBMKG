<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EarthquakeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id_gempa' => $this->earthquakeId,
            'magnitudo' => $this->magnitude,
            'kedalaman_km' => $this->depth,
            'potensi_tsunami' => $this->tsunami_potential,
            'jarak_terdampak_km' => $this->affected_distance,

            // Ini akan memanggil LocationResource jika relasi 'location' di-load
            'lokasi' => new LocationResource($this->whenLoaded('location')),
            
            // Ini akan memanggil TimestampResource jika relasi 'timestamp' di-load
            'waktu' => new TimestampResource($this->whenLoaded('timestamp')),
        ];
    }
}