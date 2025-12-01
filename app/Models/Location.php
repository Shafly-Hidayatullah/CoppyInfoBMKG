<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    use HasFactory;

    protected $primaryKey = 'locationId'; // Definisikan PK custom

    protected $fillable = ['city', 'province'];

    // Relasi ke Weather (One to Many)
    public function weathers()
    {
        return $this->hasMany(Weather::class, 'locationId', 'locationId');
    }

    // Relasi ke Climate
    public function climates()
    {
        return $this->hasMany(Climate::class, 'locationId', 'locationId');
    }

    // Relasi ke Satellite
    public function satellites()
    {
        return $this->hasMany(SatelliteImagery::class, 'locationId', 'locationId');
    }
}
