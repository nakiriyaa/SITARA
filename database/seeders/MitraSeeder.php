<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mitra;
use App\Models\Kecamatan;
use App\Models\Posisi;

class MitraSeeder extends Seeder
{
    public function run(): void
    {
        $mitras = [
            ['sobat_id' => 'SOB001', 'nama' => 'Budi Santoso', 'email' => 'budi@example.com', 'posisi' => 'Mitra Pendataan', 'kecamatan' => 'Banjarnegara', 'alamat' => 'Jl. Melati No. 10', 'tanggal_lahir' => '1990-05-15', 'hamil' => 'Tidak'],
            ['sobat_id' => 'SOB002', 'nama' => 'Ani Lestari', 'email' => 'ani@example.com', 'posisi' => 'Mitra Pengolahan', 'kecamatan' => 'Punggelan', 'alamat' => 'Jl. Kenanga No. 5', 'tanggal_lahir' => '1995-08-20', 'hamil' => 'Ya'],
            // ['sobat_id' => 'SOB003', 'nama' => 'Dedi Firmansyah', 'email' => 'dedi@example.com', 'posisi' => 'Mitra Pendataan dan Pengolahan', 'kecamatan' => 'Purwanegara', 'alamat' => 'Jl. Mawar No. 3', 'tanggal_lahir' => '1992-03-12', 'hamil' => 'Tidak'],
            // ['sobat_id' => 'SOB004', 'nama' => 'Siti Nurhaliza', 'email' => 'siti@example.com', 'posisi' => 'Mitra Pendataan', 'kecamatan' => 'Mandiraja', 'alamat' => 'Jl. Anggrek No. 7', 'tanggal_lahir' => '1998-11-25', 'hamil' => 'Ya'],
            // ['sobat_id' => 'SOB005', 'nama' => 'Rina Marlina', 'email' => 'rina@example.com', 'posisi' => 'Mitra Pengolahan', 'kecamatan' => 'Banjarmangu', 'alamat' => 'Jl. Dahlia No. 12', 'tanggal_lahir' => '1994-06-08', 'hamil' => 'Tidak'],
            // ['sobat_id' => 'SOB006', 'nama' => 'Fajar Pratama', 'email' => 'fajar@example.com', 'posisi' => 'Mitra Pendataan', 'kecamatan' => 'Pandanarum', 'alamat' => 'Jl. Bougenville No. 4', 'tanggal_lahir' => '1991-09-18', 'hamil' => 'Tidak'],
            // ['sobat_id' => 'SOB007', 'nama' => 'Maya Sari', 'email' => 'maya@example.com', 'posisi' => 'Mitra Pendataan dan Pengolahan', 'kecamatan' => 'Pejawaran', 'alamat' => 'Jl. Camelia No. 8', 'tanggal_lahir' => '1993-02-10', 'hamil' => 'Ya'],
            // ['sobat_id' => 'SOB008', 'nama' => 'Ahmad Rifai', 'email' => 'ahmad@example.com', 'posisi' => 'Mitra Pengolahan', 'kecamatan' => 'Rakit', 'alamat' => 'Jl. Melur No. 6', 'tanggal_lahir' => '1989-12-05', 'hamil' => 'Tidak'],
            // ['sobat_id' => 'SOB009', 'nama' => 'Dewi Anggraeni', 'email' => 'dewi@example.com', 'posisi' => 'Mitra Pendataan', 'kecamatan' => 'Karangkobar', 'alamat' => 'Jl. Flamboyan No. 15', 'tanggal_lahir' => '1996-04-22', 'hamil' => 'Ya'],
            // ['sobat_id' => 'SOB010', 'nama' => 'Rizky Hidayat', 'email' => 'rizky@example.com', 'posisi' => 'Mitra Pendataan dan Pengolahan', 'kecamatan' => 'Madukara', 'alamat' => 'Jl. Kenanga No. 20', 'tanggal_lahir' => '1990-07-14', 'hamil' => 'Tidak'],
            // ['sobat_id' => 'SOB011', 'nama' => 'Nina Kartika', 'email' => 'nina@example.com', 'posisi' => 'Mitra Pendataan', 'kecamatan' => 'Batur', 'alamat' => 'Jl. Teratai No. 9', 'tanggal_lahir' => '1992-01-05', 'hamil' => 'Tidak'],
            // ['sobat_id' => 'SOB012', 'nama' => 'Joko Prasetyo', 'email' => 'joko@example.com', 'posisi' => 'Mitra Pengolahan', 'kecamatan' => 'Wanadadi', 'alamat' => 'Jl. Sakura No. 11', 'tanggal_lahir' => '1988-03-23', 'hamil' => 'Tidak'],
            // ['sobat_id' => 'SOB013', 'nama' => 'Lia Putri', 'email' => 'lia@example.com', 'posisi' => 'Mitra Pendataan dan Pengolahan', 'kecamatan' => 'Pagentan', 'alamat' => 'Jl. Melati No. 14', 'tanggal_lahir' => '1995-09-30', 'hamil' => 'Ya'],
            // ['sobat_id' => 'SOB014', 'nama' => 'Rudy Hartono', 'email' => 'rudy@example.com', 'posisi' => 'Mitra Pendataan', 'kecamatan' => 'Kalibening', 'alamat' => 'Jl. Anggrek No. 17', 'tanggal_lahir' => '1991-06-12', 'hamil' => 'Tidak'],
            // ['sobat_id' => 'SOB015', 'nama' => 'Sari Indah', 'email' => 'sari@example.com', 'posisi' => 'Mitra Pengolahan', 'kecamatan' => 'Purwareja Klampok', 'alamat' => 'Jl. Bougenville No. 19', 'tanggal_lahir' => '1993-11-18', 'hamil' => 'Ya'],
        ];

        foreach ($mitras as $data) {
            // cari kecamatan_id
            $kecamatan = Kecamatan::firstOrCreate(['nama' => $data['kecamatan']]);

            // cari posisi_id
            $posisi = Posisi::firstWhere('nama', $data['posisi']);

            Mitra::create([
                'sobat_id'      => $data['sobat_id'],
                'nama'          => $data['nama'],
                'email'         => $data['email'],
                'posisi_id'     => $posisi->id,
                'kecamatan_id'  => $kecamatan->id,
                'alamat'        => $data['alamat'],
                'tanggal_lahir' => $data['tanggal_lahir'],
                'hamil'         => $data['hamil'],
            ]);
        }
    }
}
