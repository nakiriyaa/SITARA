<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Posisi;

class PosisiSeeder extends Seeder
{
    public function run(): void
    {
        $posisiData = [
            ['nama' => 'Mitra Pendataan'],
            ['nama' => 'Mitra Pengolahan'],
            ['nama' => 'Mitra Pendataan dan Pengolahan'],
        ];

        foreach ($posisiData as $posisi) {
            Posisi::firstOrCreate(['nama' => $posisi['nama']]);
        }
    }
}
