<?php
// 5026231175 Climate.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Climate extends Model
{
    use HasFactory;

    protected $primaryKey = 'climateId'; // Memberitahu Laravel nama PK bukan 'id'

    protected $fillable = [
        'locationId',
        'rainfall_amount',
        'rainy_days',
        'record_date',
    ];

    // Relasi ke Location (One to One / Many depending on design)
    public function location()
    {
        return $this->belongsTo(Location::class, 'locationId', 'locationId');
    }
}
