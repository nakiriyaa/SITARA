<?php

namespace App\Http\Controllers;

use App\Models\Mitra;
use App\Models\Kegiatan;
use Illuminate\Http\Request;
use App\Models\KegiatanMitra;

class KegiatanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = Kegiatan::query()->latest();

        if ($search) {
            $query->where('nama', 'like', "%{$search}%");
        }

        $kegiatans = $query->orderBy('id', 'desc')->paginate(10)->withQueryString();

        return view('kegiatan.index', compact('kegiatans', 'search'));
    }

    public function create()
    {
        // Semua mitra untuk dropdown
        $mitras = Mitra::all()->map(function ($m) {
            return [
                'id' => $m->id,
                'nama' => $m->nama,
                'sobat_id' => $m->sobat_id
            ];
        });

        return view('kegiatan.create', compact('mitras'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
        ]);

        // Simpan data kegiatan
        Kegiatan::create($request->only(['nama', 'tanggal_mulai', 'tanggal_selesai']));

        return redirect()->route('kegiatan.index')
            ->with('success', 'Kegiatan berhasil dibuat.');
    }

    public function edit($id)
    {
        $kegiatan = Kegiatan::with('mitras')->findOrFail($id);

        // Panggil helper dari controller Mitra
        $mitraController = new \App\Http\Controllers\MitraController();
        $allMitras = $mitraController->getAllMitrasForKegiatan();

        return view('kegiatan.edit', compact('kegiatan', 'allMitras'));
    }

    public function update(Request $request, Kegiatan $kegiatan)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
        ]);

        // Update hanya data kegiatan
        $kegiatan->update($request->only(['nama', 'tanggal_mulai', 'tanggal_selesai']));

        return redirect()->route('kegiatan.index')
            ->with('success', 'Kegiatan berhasil diperbarui.');
    }

    public function destroy(Kegiatan $kegiatan)
    {
        try {
            // Delete related records in kegiatan_mitra table first
            KegiatanMitra::where('kegiatan_id', $kegiatan->id)->delete();
            
            // Then delete the kegiatan
            $kegiatan->delete();

            return redirect()->route('kegiatan.index')
                ->with('success', 'Kegiatan berhasil dihapus.');
                
        } catch (\Exception $e) {
            return redirect()->route('kegiatan.index')
                ->with('error', 'Terjadi kesalahan saat menghapus kegiatan.');
        }
    }
}