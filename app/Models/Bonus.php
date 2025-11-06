<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bonus extends Model
{
    protected $fillable = [
        'driver_id',
        'tanggal',
        'jenis_bonus',
        'Keterangan',
        'Nominal',
    
    ];
}
