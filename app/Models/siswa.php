<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class siswa extends Model
{
    protected $table = 'siswa';

    protected $fillable = [
        'nama_siswa',
        'nis',
        'id_kelas',
        'jenis_kelamin',
    ];
    public function kelas()
    {
        return $this->belongsTo(kelas::class, 'id_kelas');
    }
    public function pembayaranspp()
    {
        return $this->hasMany(PembayaranSPP::class, 'id_siswa');
    }
}
