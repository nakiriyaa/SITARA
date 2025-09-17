<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatKegiatanMitra extends Model
{
    protected $fillable = ['mitra_id', 'kegiatan_id', 'tanggal_selesai', 'catatan', 'hasil'];

    public function mitra()
    {
        return $this->belongsTo(Mitra::class);
    }

    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class);
    }
}
