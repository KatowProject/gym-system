<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Instruktur extends Model
{
    use HasFactory;

    protected $table = 'instruktur';

    protected $fillable = [
        'nama_instruktur',
        'no_telp',
        'foto'
    ];

    public function jadwals()
    {
        return $this->hasMany(Jadwal::class);
    }
}
