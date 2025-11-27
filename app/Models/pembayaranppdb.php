<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pembayaranppdb extends Model
{
    protected $fillable = [
        'id_user',
        'id_siswa',
        'id_ppdb',
        'nominal',
        'order_date',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(user::class, 'id_user');
    }

    public function siswa()
    {
        return $this->belongsTo(siswa::class, 'id_siswa');
    }

    public function ppdb()
    {
        return $this->belongsTo(ppdb::class, 'id_ppdb');
    }
}
