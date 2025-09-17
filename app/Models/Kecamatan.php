<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kecamatan extends Model
{
    protected $fillable = ['nama'];

    public function mitras()
    {
        return $this->hasMany(Mitra::class);
    }
}
