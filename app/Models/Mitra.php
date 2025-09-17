<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mitra extends Model
{
    protected $fillable = [
        'sobat_id',
        'nama',
        'email',
        'posisi_id',
        'alamat',
        'tanggal_lahir',
        'hamil',
        'kecamatan_id',
    ];

    public function kecamatan()
    {
        return $this->belongsTo(Kecamatan::class);
    }

    public function posisi()
    {
        return $this->belongsTo(Posisi::class, 'posisi_id'); // pastikan 'posisi_id' sama dengan kolom di tabel
    }




    // app/Models/Mitra.php
    public function kegiatans()
    {
        return $this->belongsToMany(Kegiatan::class, 'kegiatan_mitras', 'mitra_id', 'kegiatan_id');
    }



    public function riwayatKegiatan()
    {
        return $this->belongsToMany(Kegiatan::class, 'riwayat_kegiatan_mitras')
            ->withPivot(['tanggal_selesai', 'catatan', 'hasil']);
    }
}
