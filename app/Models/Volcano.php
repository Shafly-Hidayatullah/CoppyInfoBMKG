<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Volcano extends Model
{
    use HasFactory;

    protected $table = 'Volcano';
    protected $primaryKey = 'volcanoId';
    public $timestamps = false;

    protected $fillable = [
        'volcano_name',
        'locationId',
        'alert_level',
        'current_status',
        'activity_type',
        'radius',
        'timestampId'
    ];

    public function location()
    {
        return $this->belongsTo(Location::class, 'locationId', 'locationId');
    }
    
    public function timestamp() {
        return $this->belongsTo(Timestamp::class, 'timestampId');
    }
}
