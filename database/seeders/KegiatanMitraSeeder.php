<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KegiatanMitra;

class KegiatanMitraSeeder extends Seeder
{
    public function run(): void
    {
        $relasi = [
            ['mitra_id' => 1, 'kegiatan_id' => 1],
            ['mitra_id' => 1, 'kegiatan_id' => 2],
            ['mitra_id' => 2, 'kegiatan_id' => 2],
            ['mitra_id' => 3, 'kegiatan_id' => 3],
        ];

        foreach ($relasi as $item) {
            KegiatanMitra::create($item);
        }
    }
}
