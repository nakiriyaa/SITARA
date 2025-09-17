<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Mitra;
use App\Models\Kegiatan;

class KegiatanMitraFactory extends Factory
{
    public function definition(): array
    {
        return [
            'mitra_id' => Mitra::inRandomOrder()->first()->id ?? Mitra::factory(),
            'kegiatan_id' => Kegiatan::inRandomOrder()->first()->id ?? Kegiatan::factory(),
        ];
    }
}
