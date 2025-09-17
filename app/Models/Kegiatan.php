<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    protected $fillable = [
        'nama',
        'tanggal_mulai',
        'tanggal_selesai',
    ];

    // app/Models/Kegiatan.php
    // public function mitras()
    // {
    //     // Relasi many-to-many ke mitras melalui tabel pivot kegiatan_mitras
    //     return $this->belongsToMany(Mitra::class, 'kegiatan_mitras', 'kegiatan_id', 'mitra_id');
    // }


    // Kegiatan.php
    public function mitras()
    {
        return $this->belongsToMany(Mitra::class, 'kegiatan_mitras')
            ->withPivot('id')
            ->withTimestamps();
    }



    public function riwayatMitras()
    {
        return $this->belongsToMany(Mitra::class, 'riwayat_kegiatan_mitras')
            ->withPivot(['tanggal_selesai', 'catatan', 'hasil']);
    }
}
