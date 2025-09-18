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

    public function mitras()
    {
        return $this->belongsToMany(Mitra::class, 'kegiatan_mitras')
            ->withPivot('id')
            ->withTimestamps();
    }
    
}
