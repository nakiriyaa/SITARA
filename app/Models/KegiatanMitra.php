<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KegiatanMitra extends Model
{
    protected $fillable = ['mitra_id', 'kegiatan_id'];

    public function mitra()
    {
        return $this->belongsTo(Mitra::class);
    }

    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class);
    }
}
