<?php
// 
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'User'; // 1. Nama tabel
    protected $primaryKey = 'userId'; // 2. Primary key
    public $incrementing = false; // 3. Bukan auto-increment
    public $timestamps = false; // 4. Tidak ada timestamps

    protected $fillable = [ // 5. Fillable
        'userId',
        'locationId',
        'timestampId',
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
        return 'userId';
    }
}