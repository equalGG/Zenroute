<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    use HasFactory;

    // Menentukan nama tabel (opsional tapi disarankan)
    protected $table = 'jadwals';

    // Menentukan Primary Key kustom
    protected $primaryKey = 'id_kegiatan';

    // Memberi tahu Laravel bahwa ID kita adalah UUID (string), bukan angka (integer) auto-increment
    protected $keyType = 'string';
    public $incrementing = false;

    // Menentukan kolom mana saja yang boleh diisi melalui form (Keamanan Mass Assignment)
    protected $fillable = [
        'id_kegiatan',
        'user_id', 
        'tanggal', 
        'jam_mulai', 
        'deskripsi', 
        'durasi_kegiatan', 
        'jenis_kegiatan', 
        'prioritas',
        'status',
    ];
}