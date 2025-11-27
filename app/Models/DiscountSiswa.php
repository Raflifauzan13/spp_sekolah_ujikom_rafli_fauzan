<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DiscountSiswa extends Model
{
    use HasFactory;
    protected $table = 'discount_siswa';

    protected $fillable = [
        'id_siswa',
        'prestasi',
        'tipe',
        'total_discount',
        'semester',
    ];


    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa');
    }

    // Relasi ke pembayaran
    public function pembayaranspp()
    {
        return $this->hasMany(PembayaranSpp::class, 'id_discount_siswa');
    }
}
