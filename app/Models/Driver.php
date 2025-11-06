<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    //
    protected $fillable = [
        'nik',
        'nama_driver',
        'alamat',
        'no_telepon',
        'no_sim',
        'nama_keluarga_1',
        'no_telp_kel_1',
        'nama_keluarga_2',
        'no_telp_kel_2',
        'pengalaman_kerja_1',
        'pengalaman_kerja_2', 
        
    ];
}
