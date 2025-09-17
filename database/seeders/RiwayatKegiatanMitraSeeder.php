<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RiwayatKegiatanMitra;

class RiwayatKegiatanMitraSeeder extends Seeder
{
    public function run(): void
    {
        $riwayat = [
            [
                'mitra_id' => 1,
                'kegiatan_id' => 3,
                'tanggal_selesai' => '2025-08-20',
                'catatan' => 'Mengikuti dengan baik',
                'hasil' => 'Sertifikat penyuluhan',
            ],
        ];

        foreach ($riwayat as $item) {
            RiwayatKegiatanMitra::create($item);
        }
    }
}
