<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Mitra;
use App\Models\Posisi;
use App\Models\Kegiatan;
use App\Models\Kecamatan;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;



class MitraController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search    = $request->get('search');
        $posisi    = $request->get('posisi');
        $kecamatan = $request->get('kecamatan');
        $hamil     = $request->get('hamil');
        $tanggal   = $request->get('tanggal');
        $bulan     = $request->get('bulan');
        $tahun     = $request->get('tahun');

        $mitras = Mitra::query();

        $mitras->with(['kecamatan', 'posisi']); // eager load kecamatan + posisi


        // Search
        $mitras->when($search, function ($q, $search) {
            $q->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%$search%")
                    ->orWhere('sobat_id', 'like', "%$search%")
                    ->orWhereHas('posisi', fn($q2) => $q2->where('nama', 'like', "%$search%"))
                    ->orWhereHas('kecamatan', fn($q2) => $q2->where('nama', 'like', "%$search%"));
            });
        });



        // Filter
        $mitras->when($posisi, fn($q) => $q->where('posisi_id', $posisi));
        $mitras->when($kecamatan, fn($q) => $q->where('kecamatan_id', $kecamatan));
        $mitras->when($hamil !== null && $hamil !== '', fn($q) => $q->where('hamil', $hamil == 1 ? 'Ya' : 'Tidak'));

        // Filter kegiatan
        if ($tanggal) {
            $mitras->whereDoesntHave('kegiatans', function ($q) use ($tanggal) {
                $q->where('tanggal_mulai', '<=', $tanggal)
                    ->where('tanggal_selesai', '>=', $tanggal);
            });
        }

        if ($bulan && $tahun) {
            $start = Carbon::create($tahun, $bulan, 1)->startOfMonth();
            $end   = Carbon::create($tahun, $bulan, 1)->endOfMonth();

            $mitras->whereDoesntHave('kegiatans', function ($q) use ($start, $end) {
                $q->where(function ($qq) use ($start, $end) {
                    // kegiatan mulai di dalam bulan
                    $qq->whereBetween('tanggal_mulai', [$start, $end])
                        // kegiatan selesai di dalam bulan
                        ->orWhereBetween('tanggal_selesai', [$start, $end])
                        // kegiatan menutupi seluruh bulan
                        ->orWhere(function ($q2) use ($start, $end) {
                            $q2->where('tanggal_mulai', '<', $start)
                                ->where('tanggal_selesai', '>', $end);
                        });
                });
            });
        }

        if ($tahun && !$bulan) {
            $start = Carbon::create($tahun, 1, 1)->startOfYear();
            $end   = Carbon::create($tahun, 12, 31)->endOfYear();

            $mitras->whereDoesntHave('kegiatans', function ($q) use ($start, $end) {
                $q->where(function ($qq) use ($start, $end) {
                    $qq->whereBetween('tanggal_mulai', [$start, $end])
                        ->orWhereBetween('tanggal_selesai', [$start, $end])
                        ->orWhere(function ($q2) use ($start, $end) {
                            $q2->where('tanggal_mulai', '<', $start)
                                ->where('tanggal_selesai', '>', $end);
                        });
                });
            });
        }


        // Ambil kecamatan unik
        $kecamatans = Kecamatan::orderBy('nama')->get();
        $posisis = Posisi::orderBy('nama')->get();

        $mitras = $mitras->orderBy('sobat_id', 'asc')->paginate(10)->withQueryString();

        if ($request->ajax()) {
            return view('mitra.partials.table', compact('mitras'))->render();
        }

        return view('mitra.index', compact(
            'mitras',
            'search',
            'posisi',
            'kecamatan',
            'hamil',
            'tanggal',
            'bulan',
            'tahun',
            'posisis',
            'kecamatans',
        ));
    }



    public function getAllMitrasForKegiatan()
    {
        // Ambil semua mitra beserta relasi posisi dan kecamatan
        $mitras = Mitra::with(['posisi', 'kecamatan'])->get()->map(function ($m) {
            return [
                'id' => $m->id,
                'nama' => $m->nama,
                'sobat_id' => $m->sobat_id,
                'posisi' => $m->posisi?->nama ?? '-',        // nama posisi
                'kecamatan' => $m->kecamatan?->nama ?? '-',  // nama kecamatan
                'hamil' => $m->hamil === 'Ya' ? 'Ya' : 'Tidak', // format hamil
            ];
        });

        return $mitras;
    }

    public function removeKegiatan(Mitra $mitra, Kegiatan $kegiatan)
    {
        $mitra->kegiatans()->detach($kegiatan->id);

        return back()->with('success', 'Kegiatan berhasil dihapus dari mitra.');
    }

    public function addKegiatan(Request $request, Mitra $mitra)
    {
        $request->validate([
            'kegiatan_id' => 'required|exists:kegiatans,id',
        ]);

        $mitra->kegiatans()->syncWithoutDetaching([$request->kegiatan_id]);

        return back()->with('success', 'Kegiatan berhasil ditambahkan ke mitra.');
    }




    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $posisis = Posisi::all();
        $kecamatans = Kecamatan::all();
        return view('mitra.create', compact('posisis', 'kecamatans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'sobat_id' => 'required|string',
            'nama' => 'required|string',
            'email' => 'required|email',
            'posisi_id' => 'required|string',       // Bisa id atau nama baru
            'kecamatan_id' => 'required|string',    // Bisa id atau nama baru
            'alamat' => 'required|string',
            'tanggal_lahir' => 'required|date',
            'hamil' => 'required|in:Ya,Tidak',
        ]);

        // Posisi baru
        if (!is_numeric($request->posisi_id)) {
            $posisi = Posisi::firstOrCreate(['nama' => $request->posisi_id]);
            $request->merge(['posisi_id' => $posisi->id]);
        }

        // Kecamatan baru
        if (!is_numeric($request->kecamatan_id)) {
            $kecamatan = Kecamatan::firstOrCreate(['nama' => $request->kecamatan_id]);
            $request->merge(['kecamatan_id' => $kecamatan->id]);
        }

        Mitra::create($request->all());

        return redirect()->route('mitra.index')->with('success', 'Mitra berhasil ditambahkan');
    }

    // Fungsi import Excel
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        $path = $request->file('file')->getRealPath();

        // baca semua baris excel
        $data = Excel::toArray([], $request->file('file'));

        // ambil sheet pertama
        $rows = $data[0];

        // skip header, mulai dari baris ke-2
        foreach (array_slice($rows, 1) as $row) {
            // mapping kolom sesuai urutan di excel
            $sobat_id      = $row[0];
            $nama          = $row[1];
            $email         = $row[2];
            $posisiNama    = $row[3];
            $kecamatanNama = $row[4];
            $alamat        = $row[5];
            $tanggalLahir  = $row[6];
            $hamil         = $row[7];

            // cari atau buat posisi
            $posisi = Posisi::firstOrCreate(['nama' => $posisiNama]);

            // cari atau buat kecamatan
            $kecamatan = Kecamatan::firstOrCreate(['nama' => $kecamatanNama]);

            // konversi tanggal excel ke format Y-m-d
            if (is_numeric($tanggalLahir)) {
                $tanggalLahir = Date::excelToDateTimeObject($tanggalLahir)->format('Y-m-d');
            }

            // simpan data mitra
            Mitra::create([
                'sobat_id'     => $sobat_id,
                'nama'         => $nama,
                'email'        => $email,
                'posisi_id'    => $posisi->id,
                'kecamatan_id' => $kecamatan->id,
                'alamat'       => $alamat,
                'tanggal_lahir' => $tanggalLahir,
                'hamil'        => $hamil,
            ]);
        }

        return redirect()->back()->with('success', 'Data mitra berhasil diimport.');
    }


    public function export()
    {
        $export = new class implements FromCollection, WithHeadings, WithMapping {
            public function collection()
            {
                return \App\Models\Mitra::with(['posisi', 'kecamatan'])->get();
            }

            public function headings(): array
            {
                return [
                    'Sobat ID',
                    'Nama',
                    'Email',
                    'Posisi',
                    'Kecamatan',
                    'Alamat',
                    'Tanggal Lahir',
                    'Hamil',
                ];
            }

            public function map($mitra): array
            {
                return [
                    $mitra->sobat_id,
                    $mitra->nama,
                    $mitra->email,
                    $mitra->posisi?->nama ?? '',
                    $mitra->kecamatan?->nama ?? '',
                    $mitra->alamat,
                    $mitra->tanggal_lahir,
                    $mitra->hamil,
                ];
            }
        };

        return Excel::download($export, 'mitra.xlsx');
    }



    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Mitra $mitra)
    {
        $posisis = Posisi::orderBy('nama')->get();
        $kecamatans = Kecamatan::orderBy('nama')->get();

        // Ambil kegiatan dari relasi pivot, order seperti KegiatanController
        $kegiatans = $mitra->kegiatans()
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        // Ambil kegiatan yang belum diikuti mitra
        $availableKegiatans = Kegiatan::whereDoesntHave('mitras', function ($q) use ($mitra) {
            $q->where('mitra_id', $mitra->id);
        })->orderBy('nama')->get();

        return view('mitra.edit', compact(
            'mitra',
            'posisis',
            'kecamatans',
            'kegiatans',
            'availableKegiatans'
        ));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Mitra $mitra)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'posisi_id' => 'required|exists:posisis,id',     // harus salah satu id di tabel posisis
            'kecamatan_id' => 'required|exists:kecamatans,id', // harus salah satu id di tabel kecamatans
            'alamat' => 'required|string',
            'tanggal_lahir' => 'required|date',
            'hamil' => 'required|in:Ya,Tidak',
        ]);

        $mitra->update($validated);

        return redirect()->route('mitra.index')->with('success', 'Mitra berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Mitra $mitra)
    {
        $mitra->delete();

        return redirect()->route('mitra.index')->with('success', 'Mitra berhasil dihapus.');
    }
}
