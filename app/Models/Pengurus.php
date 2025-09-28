<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengurus extends Model
{
    protected $fillable = [
        'nama_pengurus',
        'email_pengurus',
        'hp_pengurus',
        'jabatan_pengurus',
        'foto_pengurus',
        'is_show'
    ];
}
