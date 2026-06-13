<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kustomisasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'tipe',
        'nama',
        'warna_bg',
        'warna_text',
        'warna_border'
    ];
}