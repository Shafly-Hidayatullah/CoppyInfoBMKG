<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LocationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->locationId,
            'provinsi' => $this->province,
            'kota' => $this->city,
            'kecamatan' => $this->district,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
        ];
    }
}