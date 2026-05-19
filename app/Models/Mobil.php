<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mobil extends Model
{
    protected $fillable = [
        'merk',
        'nama_mobil',
        'tahun',
        'warna',
        'harga'
    ];
}