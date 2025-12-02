<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SatelliteImagery extends Model
{
    use HasFactory;

    protected $primaryKey = 'imageryId'; // Memberitahu Laravel PK bukan 'id'

    protected $fillable = [
        'locationId',
        'temperature_surface',
        'recorded_at',
    ];

    // Relasi ke Location
    public function location()
    {
        return $this->belongsTo(Location::class, 'locationId', 'locationId');
    }
}
