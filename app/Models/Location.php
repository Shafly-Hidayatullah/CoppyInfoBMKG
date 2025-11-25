<?php
// [cite: 10]
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    use HasFactory;

    protected $table = 'Location'; // 1. Beri tahu nama tabel yang benar
    protected $primaryKey = 'locationId'; // 2. Beri tahu nama primary key
    public $incrementing = false; // 3. Beri tahu primary key bukan auto-increment (jika tidak)
    public $timestamps = false; // 4. Beri tahu tidak ada kolom created_at/updated_at

    protected $fillable = [ // 5. Definisikan kolom yang boleh diisi
        'locationId',
        'province',
        'city',
        'district',
        'latitude',
        'longitude',
    ];

    // Definisikan relasi
    public function users() {
        return $this->hasMany(User::class, 'locationId');
    }
    public function earthquakes() {
        return $this->hasMany(Earthquake::class, 'locationId');
    }
    public function airQualities() {
        return $this->hasMany(AirQuality::class, 'locationId');
    }

    // 6. Untuk Route-Model Binding (Penting untuk Controller)
    public function getRouteKeyName()
    {
        return 'locationId';
    }
}