<?php

namespace App\Imports;

use App\Models\Mitra;
use App\Models\Kecamatan;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class MitrasImport implements ToModel, WithHeadingRow
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        // Ambil kecamatan id dari nama
        $kecamatan = Kecamatan::firstOrCreate(['nama' => $row['kecamatan'] ?? '']);

        return new Mitra([
            'sobat_id'      => $row['sobat_id'] ?? null,
            'nama'          => $row['nama'] ?? null,
            'email'         => $row['email'] ?? null,
            'posisi'        => $row['posisi'] ?? 'Anggota',
            'kecamatan_id'  => $kecamatan->id,
            'alamat'        => $row['alamat'] ?? null,
            'tanggal_lahir' => isset($row['tanggal_lahir']) ? \Carbon\Carbon::parse($row['tanggal_lahir'])->format('Y-m-d') : null,
            'hamil'         => $row['hamil'] ?? 'Tidak',
        ]);
    }
}
