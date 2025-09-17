<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kecamatan;

class KecamatanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kecamatans = [
            'Susukan',
            'Purwareja Klampok',
            'Mandiraja',
            'Purwanegara',
            'Bawang',
            'Banjarnegara',
            'Pagedongan',
            'Sigaluh',
            'Madukara',
            'Banjarmangu',
            'Wanadadi',
            'Rakit',
            'Punggelan',
            'Karangkobar',
            'Pagentan',
            'Pejawaran',
            'Batur',
            'Wanayasa',
            'Kalibening',
            'Pandanarum',
        ];

        foreach (array_unique($kecamatans) as $nama) {
            Kecamatan::create(['nama' => $nama]);
        }
    }
}
