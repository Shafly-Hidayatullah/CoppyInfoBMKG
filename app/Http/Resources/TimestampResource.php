<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TimestampResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->timestampId,
            'tahun' => $this->year,
            'bulan' => $this->month,
            'tanggal' => $this->day,
            'jam' => $this->hour,
            'menit' => $this->minute,
            'detik' => $this->second,
            
            // Contoh 'computed property' (properti tambahan)
            'full_datetime' => "{$this->day}-{$this->month}-{$this->year} {$this->hour}:{$this->minute}:{$this->second}"
        ];
    }
}