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
        $request->validate([
            'mitra_ids' => 'required|array',
            'mitra_ids.*' => 'exists:mitras,id',
        ]);

        $kegiatan->mitras()->syncWithoutDetaching($request->mitra_ids);

        return back()->with('success', 'Mitra berhasil ditambahkan.');
    }

    public function bulkDelete(Request $request, Kegiatan $kegiatan)
    {
        if ($request->delete_all) {
            $kegiatan->mitras()->detach();
        } else {
            $request->validate([
                'selectedMitras' => 'required|array',
                'selectedMitras.*' => 'exists:mitras,id',
            ]);
            $kegiatan->mitras()->detach($request->selectedMitras);
        }

        return back()->with('success', 'Mitra berhasil dihapus.');
    }
}
