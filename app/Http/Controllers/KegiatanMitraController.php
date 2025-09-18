<?php

namespace App\Http\Controllers;

use App\Models\Mitra;
use App\Models\Kegiatan;
use Illuminate\Http\Request;

class KegiatanMitraController extends Controller
{
    public function index(Kegiatan $kegiatan, Request $request)
    {
        // FILTER MITRA YANG SUDAH JOIN
        $search    = $request->get('search');
        $posisi    = $request->get('posisi');
        $kecamatan = $request->get('kecamatan');
        $hamil     = $request->get('hamil');

        $mitrasQuery = $kegiatan->mitras()->with(['posisi', 'kecamatan']);

        if ($search) {
            $mitrasQuery->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('sobat_id', 'like', "%{$search}%");
            });
        }
        if ($posisi) {
            $mitrasQuery->where('posisi_id', $posisi);
        }
        if ($kecamatan) {
            $mitrasQuery->where('kecamatan_id', $kecamatan);
        }
        if ($hamil !== null && $hamil !== '') {
            $mitrasQuery->where('hamil', $hamil == '1' ? 'Ya' : 'Tidak');
        }

        $mitras = $mitrasQuery
            ->orderBy('sobat_id', 'asc')
            ->paginate(10)
            ->withQueryString();

        // FILTER MITRA YANG BELUM JOIN (gunakan prefix add_ agar tidak bentrok)
        $addSearch    = $request->get('add_search');
        $addPosisi    = $request->get('add_posisi');
        $addKecamatan = $request->get('add_kecamatan');
        $addHamil     = $request->get('add_hamil');

        $notJoinedQuery = Mitra::with(['posisi', 'kecamatan'])
            ->whereDoesntHave('kegiatans', function ($q) use ($kegiatan) {
                $q->where('kegiatan_id', $kegiatan->id);
            });

        if ($addSearch) {
            $notJoinedQuery->where(function ($q) use ($addSearch) {
                $q->where('nama', 'like', "%{$addSearch}%")
                    ->orWhere('sobat_id', 'like', "%{$addSearch}%");
            });
        }
        if ($addPosisi) {
            $notJoinedQuery->where('posisi_id', $addPosisi);
        }
        if ($addKecamatan) {
            $notJoinedQuery->where('kecamatan_id', $addKecamatan);
        }
        if ($addHamil !== null && $addHamil !== '') {
            $notJoinedQuery->where('hamil', $addHamil == '1' ? 'Ya' : 'Tidak');
        }

        $notJoinedMitras = $notJoinedQuery
            ->orderBy('sobat_id', 'asc')
            ->paginate(10, ['*'], 'notJoinedPage')
            ->withQueryString();

        // --- PENTING: ambil data dropdown dan kirim ke view ---
        $posisis = \App\Models\Posisi::orderBy('nama')->get();      // <-- pastikan variabel ini ada
        $kecamatans = \App\Models\Kecamatan::orderBy('nama')->get();

        return view('kegiatan.mitra.index', compact(
            'kegiatan',
            'mitras',
            'notJoinedMitras',
            'posisis',      // <-- dikirim ke blade
            'kecamatans',
            'search',
            'posisi',
            'kecamatan',
            'hamil',
            'addSearch',
            'addPosisi',
            'addKecamatan',
            'addHamil'
        ));
    }

    public function store(Request $request, Kegiatan $kegiatan)
    {
        if ($request->has('select_all') && $request->select_all) {
            // --- Tambahkan semua hasil filter (notJoinedQuery) ---
            $notJoinedQuery = Mitra::whereDoesntHave('kegiatans', function ($q) use ($kegiatan) {
                $q->where('kegiatan_id', $kegiatan->id);
            });

            if ($request->add_search) {
                $notJoinedQuery->where(function ($q) use ($request) {
                    $q->where('nama', 'like', "%{$request->add_search}%")
                        ->orWhere('sobat_id', 'like', "%{$request->add_search}%");
                });
            }
            if ($request->add_posisi) {
                $notJoinedQuery->where('posisi_id', $request->add_posisi);
            }
            if ($request->add_kecamatan) {
                $notJoinedQuery->where('kecamatan_id', $request->add_kecamatan);
            }
            if ($request->add_hamil !== null && $request->add_hamil !== '') {
                $notJoinedQuery->where('hamil', $request->add_hamil == '1' ? 'Ya' : 'Tidak');
            }

            $mitraIds = $notJoinedQuery->pluck('id');
            $kegiatan->mitras()->syncWithoutDetaching($mitraIds);

            return back()->with('success', 'Semua mitra sesuai filter berhasil ditambahkan.');
        } else {
            // --- Tambahkan mitra terpilih (checkbox per halaman) ---
            $request->validate([
                'mitra_ids' => 'required|array',
                'mitra_ids.*' => 'exists:mitras,id',
            ]);

            $kegiatan->mitras()->syncWithoutDetaching($request->mitra_ids);

            return back()->with('success', 'Mitra berhasil ditambahkan.');
        }
    }


    public function bulkDelete(Request $request, Kegiatan $kegiatan)
    {
        if ($request->has('delete_all') && $request->delete_all) {
            // --- Hapus semua hasil filter ---
            $joinedQuery = $kegiatan->mitras();

            if ($request->search) {
                $joinedQuery->where(function ($q) use ($request) {
                    $q->where('nama', 'like', "%{$request->search}%")
                        ->orWhere('sobat_id', 'like', "%{$request->search}%");
                });
            }
            if ($request->posisi) {
                $joinedQuery->where('posisi_id', $request->posisi);
            }
            if ($request->kecamatan) {
                $joinedQuery->where('kecamatan_id', $request->kecamatan);
            }
            if ($request->hamil !== null && $request->hamil !== '') {
                $joinedQuery->where('hamil', $request->hamil == '1' ? 'Ya' : 'Tidak');
            }

            $ids = $joinedQuery->pluck('mitras.id'); // ambil semua ID hasil filter
            $kegiatan->mitras()->detach($ids);

            return back()->with('success', 'Semua mitra sesuai filter berhasil dihapus.');
        } else {
            // --- Hapus mitra yang dipilih (per halaman) ---
            $request->validate([
                'selectedMitras' => 'required|array',
                'selectedMitras.*' => 'exists:mitras,id',
            ]);

            $kegiatan->mitras()->detach($request->selectedMitras);

            return back()->with('success', 'Mitra berhasil dihapus.');
        }
    }
}
