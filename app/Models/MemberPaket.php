<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MemberPaket extends Model
{
    protected $table = 'member_paket_gym';

    protected $fillable = [
        'member_id',
        'paket_gym_id',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    // Relationship to Member
    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    // Relationship to PaketGym
    public function paketGym()
    {
        return $this->belongsTo(PaketGym::class);
    }
}
