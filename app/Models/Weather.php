<?php
// 5026231175 Weather.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Weather extends Model
{
    use HasFactory;

    protected $table = 'weathers'; // Mendefinisikan nama tabel secara eksplisit
    protected $primaryKey = 'weatherId';

    protected $fillable = [
        'locationId',
        'temperature',
        'humidity',
        'wind_speed',
        'weather_condition',
        'weather_icon',
        'forecast_date',
    ];

    public function location()
    {
        return $this->belongsTo(Location::class, 'locationId', 'locationId');
    }
}
