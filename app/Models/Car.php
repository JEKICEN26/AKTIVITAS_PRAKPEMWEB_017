<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    protected $fillable = ['nama_mobil', 'merk', 'tahun', 'harga', 'foto', 'deskripsi'];
}
