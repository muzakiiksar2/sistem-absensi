<?php
// app/Models/Jadwal.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    use HasFactory;

    protected $table = 'jadwals';

    protected $fillable = [
        'user_id',
        'tanggal',
        'sesi',   // Pagi | Siang | Sore
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    // ── Relasi ──
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function absensi()
    {
        return $this->hasOne(Absensi::class);
    }

    public function izin()
    {
        return $this->hasOne(Izin::class);
    }
}