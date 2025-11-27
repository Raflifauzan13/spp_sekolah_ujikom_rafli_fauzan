<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pembayaranspp extends Model
{
    protected $fillable = [
        'id_user',
        'id_siswa',
        'id_spp',
        'id_discount_siswa',
        'bulan',
        'final_nominal',
        'jumlah_bayar',
        'status',
        'order_date',
    ];
    public function siswa()
    {
    return $this->belongsTo(Siswa::class, 'id_siswa');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function spp()
    {
        return $this->belongsTo(Spp::class, 'id_spp');
    }
    public function discount()
    {
        return $this->belongsTo(DiscountSiswa::class, 'id_discount_siswa');
    }
}
