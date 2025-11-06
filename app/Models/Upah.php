<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Upah extends Model
{
    //
     protected $fillable = [
        'driver_id',
        'tanggal',
        'jumlah_km',
        'upah_per_km',
        'bonus driver',
        'total_upah',
        
     ];
}
