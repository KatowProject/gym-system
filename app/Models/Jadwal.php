<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    use HasFactory;

    protected $table = 'jadwals';

    protected $fillable = [
        'paket_gym_id',
        'instruktur_id',
        'hari',
        'jam_mulai',
        'jam_selesai'
    ];

    protected $casts = [
        'jam_mulai' => 'datetime:H:i',
        'jam_selesai' => 'datetime:H:i',
    ];

    public function paketGym()
    {
        return $this->belongsTo(PaketGym::class);
    }

    public function instruktur()
    {
        return $this->belongsTo(Instruktur::class);
    }
}
