<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_lembaga',
        'logo',
        'alamat',
        'deskripsi',
        'nama_pic',
        'telepon_pic',
    ];
}