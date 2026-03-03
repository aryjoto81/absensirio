<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class absensi extends Model
{
    use HasFactory, Notifiable;

    protected $table='absensi';
    protected $fillable = [
        'nik',
        'tgl_absen',
        'jam_in',
        'jam_out',
        'foto_in',
        'foto_out',
        'lokasi',
    ];
}
