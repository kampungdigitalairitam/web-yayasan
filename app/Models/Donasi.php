<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donasi extends Model
{
    protected $fillable = [
        'nama_donatur',
        'hp',
        'alamat',
        'pekerjaan',
        'jenis_donasi',
        'paket_waktu',
        'bukti_tf'
    ];
}
