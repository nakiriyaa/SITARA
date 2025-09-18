<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kegiatan;

class KegiatanSeeder extends Seeder
{
    public function run(): void
    {
        $kegiatans = [
            [
                'nama' => 'Susenas 2025',
                'tanggal_mulai' => '2025-09-01',
                'tanggal_selesai' => '2025-09-10',
            ],
            [
                'nama' => 'KCA 2025',
                'tanggal_mulai' => '2025-09-05',
                'tanggal_selesai' => '2025-09-15',
            ],
            [
                'nama' => 'Sensus Ekonomi 2026',
                'tanggal_mulai' => '2026-02-12',
                'tanggal_selesai' => '2026-09-20',
            ],
        ];

        foreach ($kegiatans as $kegiatan) {
            Kegiatan::create($kegiatan);
        }
    }
}
