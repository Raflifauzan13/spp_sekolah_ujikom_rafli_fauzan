<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class kelas extends Model
{
    protected $fillable = [
        'tingkat',
        'id_jurusan',
        'rombel',
    ];

        public function  jurusan()
        {
            return $this->belongsTo(jurusan::class, 'id_jurusan');
        }

        public function siswa()
        {
            return $this->hasMany(siswa::class, 'id_kelas');
        }
}
