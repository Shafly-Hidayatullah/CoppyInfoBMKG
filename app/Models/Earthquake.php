<?php
// 
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Earthquake extends Model
{
    use HasFactory;

    protected $table = 'Earthquake'; // 1. Nama tabel
    protected $primaryKey = 'earthquakeId'; // 2. Primary key
    public $incrementing = false; // 3. Bukan auto-increment
    public $timestamps = false; // 4. Tidak ada timestamps

    protected $fillable = [ // 5. Fillable
        'earthquakeId',
        'locationId',
        'depth',
        'timestampId',
        'tsunami_potential',
        'magnitude',
        'affected_distance',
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
        return 'earthquakeId';
    }
}