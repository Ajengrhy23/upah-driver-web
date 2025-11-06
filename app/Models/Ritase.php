<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ritase extends Model
{
    //
     protected $fillable = [
        'driver_id',
        'tanggal',
        'alamat_muat',
        'alamat_bongkar',
        'jarak_km',
        'upah_per_rit',
        'jumlah_rit',
        'total_upah',
        
     ];
}
