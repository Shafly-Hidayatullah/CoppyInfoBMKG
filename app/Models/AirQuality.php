<?php
// 
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AirQuality extends Model
{
    use HasFactory;

    protected $table = 'Air_Quality'; // 1. Nama tabel
    protected $primaryKey = 'air_qualityId'; // 2. Primary key
    public $incrementing = false; // 3. Bukan auto-increment
    public $timestamps = false; // 4. Tidak ada timestamps

    protected $fillable = [ // 5. Fillable
        'air_qualityId',
        'locationId',
        'timestampId',
        'pm25_value',
    ];

    // Definisikan relasi (sesuai Class Diagram Anda)
    public function location() {
        return $this->belongsTo(Location::class, 'locationId');
    }
    public function timestamp() {
        return $this->belongsTo(Timestamp::class, 'timestampId');
    }
    
    // 6. Untuk Route-Model Binding
    public function getRouteKeyName()
    {
        return 'air_qualityId';
    }
}