<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ZenSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'waktu_mulai',
        'waktu_selesai',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];
}