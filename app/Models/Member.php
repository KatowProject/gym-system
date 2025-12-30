<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    protected $table = 'members';

    protected $fillable = [
        'user_id',
        'no_member',
        'nama',
        'tanggal_lahir',
        'alamat',
        'provinsi_id',
        'kabupaten_id',
        'kecamatan_id',
        'foto'
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function provinsi()
    {
        return $this->belongsTo(Provinsi::class);
    }

    public function kabupaten()
    {
        return $this->belongsTo(Kabupaten::class);
    }

    public function kecamatan()
    {
        return $this->belongsTo(Kecamatan::class);
    }

    public function pakets()
    {
        return $this->belongsToMany(PaketGym::class, 'member_paket_gym', 'member_id', 'paket_gym_id')
                    ->withPivot('tanggal_mulai', 'tanggal_selesai', 'status')
                    ->withTimestamps();
    }
}
