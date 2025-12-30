<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Helpers\Util;

class PaketGym extends Model
{
    use HasFactory;

    protected $table = 'paket_gym';

    protected $fillable = [
        'nama_paket',
        'harga',
        'durasi',
        'deskripsi',
        'gambar'
    ];

    protected $casts = [
        'harga' => 'integer',
    ];

    public function jadwals()
    {
        return $this->hasMany(Jadwal::class);
    }

    public function members()
    {
        return $this->belongsToMany(Member::class, 'member_paket_gym', 'paket_gym_id', 'member_id')
                    ->withPivot('tanggal_mulai', 'tanggal_selesai', 'status')
                    ->withTimestamps();
    }

    public function getFormattedHargaAttribute()
    {
        return Util::formatRupiah($this->harga);
    }
}
