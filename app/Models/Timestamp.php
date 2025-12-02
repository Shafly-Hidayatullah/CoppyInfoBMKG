<?php
// [cite: 10]
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Timestamp extends Model
{
    use HasFactory;

    protected $table = 'Timestamp'; // 1. Nama tabel
    protected $primaryKey = 'timestampId'; // 2. Primary key
    public $incrementing = false; // 3. Bukan auto-increment
    public $timestamps = false; // 4. Tidak ada timestamps

    protected $fillable = [ // 5. Fillable
        'timestampId',
        'year',
        'month',
        'day',
        'hour',
        'minute',
        'second',
    ];
    
    // 6. Untuk Route-Model Binding
    public function getRouteKeyName()
    {
        return 'timestampId';
    }
}
