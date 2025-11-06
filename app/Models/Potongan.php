<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Potongan extends Model
{
    //
    protected $fillable = [
        'driver_id',
        'tanggal',
        'jenis_potongan',
        'keterangan',
        'nominal',

    ];
}
