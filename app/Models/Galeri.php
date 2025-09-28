<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    protected $fillable = [
        'ctg_galeri',
        'pict_galeri'
    ];

    protected $casts = [
        "pict_galeri" => "array"
    ];
}
