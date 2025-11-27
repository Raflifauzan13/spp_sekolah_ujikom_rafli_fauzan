<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ppdb extends Model
{
    protected $fillable = [
        'nama_ppdb',
        'nominal',
    ];
    public function ppdb()
    {
        return $this->hasMany(ppdb::class, 'id_ppdb');
    }
}
