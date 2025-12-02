<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    use HasFactory;

    // --- Table & Primary Key ---
    protected $table = 'Location';     // gunakan 'locations' jika tabelnya plural
    protected $primaryKey = 'locationId';
    public $incrementing = false;      // karena locationId diisi manual, bukan auto increment
    public $timestamps = false;        // tabel Location tidak memiliki created_at & updated_at

    // --- Mass Assignment ---
    protected $fillable = [
        'locationId',
        'province',
        'city',
        'district',
        'latitude',
        'longitude',
    ];

    // --- Relationships ---

    // Weather
    public function weathers()
    {
        return $this->hasMany(Weather::class, 'locationId', 'locationId');
    }

    // Climate
    public function climates()
    {
        return $this->hasMany(Climate::class, 'locationId', 'locationId');
    }

    // Satellite Imagery
    public function satellites()
    {
        return $this->hasMany(SatelliteImagery::class, 'locationId', 'locationId');
    }

    // Users
    public function users()
    {
        return $this->hasMany(User::class, 'locationId', 'locationId');
    }

    // Earthquake
    public function earthquakes()
    {
        return $this->hasMany(Earthquake::class, 'locationId', 'locationId');
    }

    // Air Quality
    public function airQualities()
    {
        return $this->hasMany(AirQuality::class, 'locationId', 'locationId');
    }

    // Volcano
    public function volcanoes()
    {
        return $this->hasMany(Volcano::class, 'locationId', 'locationId');
    }

    // --- Route Model Binding ---
    public function getRouteKeyName()
    {
        return 'locationId';
    }
}
