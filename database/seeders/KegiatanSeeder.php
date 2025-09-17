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
                'nama' => 'Pelatihan Kesehatan',
                'tanggal_mulai' => '2025-09-01',
                'tanggal_selesai' => '2025-09-10',
            ],
            [
                'nama' => 'Sosialisasi Gizi',
                'tanggal_mulai' => '2025-09-05',
                'tanggal_selesai' => '2025-09-15',
            ],
            [
                'nama' => 'Pemeriksaan Ibu Hamil',
                'tanggal_mulai' => '2025-09-12',
                'tanggal_selesai' => '2025-09-20',
            ],
        ];

        foreach ($kegiatans as $kegiatan) {
            Kegiatan::create($kegiatan);
        }
    }
}
