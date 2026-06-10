<?php
// app/Models/Izin.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Izin extends Model
{
    use HasFactory;

    protected $table = 'izins';

    protected $fillable = [
        'user_id',
        'jadwal_id',
        'tanggal',
        'alasan',
        'bukti_path',
        'status',       // menunggu | disetujui | ditolak
        'catatan_admin',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    // ── Relasi ──
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class);
    }
}