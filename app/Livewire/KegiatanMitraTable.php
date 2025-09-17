<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Mitra;
use App\Models\Kegiatan;
use App\Models\Posisi;
use App\Models\Kecamatan;

class KegiatanMitraTable extends Component
{
    use WithPagination;

    public $kegiatanId;

    // filter joined
    public $search = '';
    public $posisi = '';
    public $kecamatan = '';
    public $hamil = '';

    // filter not joined
    public $addSearch = '';
    public $addPosisi = '';
    public $addKecamatan = '';
    public $addHamil = '';

    // checkbox selection
    public $selectedJoined = [];
    public $selectedNotJoined = [];

    protected $paginationTheme = 'tailwind';

    protected $updatesQueryString = [
        'search',
        'posisi',
        'kecamatan',
        'hamil',
        'addSearch',
        'addPosisi',
        'addKecamatan',
        'addHamil'
    ];

    protected $listeners = [
        'toggleSelectAllJoined',
        'toggleSelectAllNotJoined',
    ];

    public function render()
    {
        $kegiatan = Kegiatan::findOrFail($this->kegiatanId);

        // --- Query joined mitra ---
        $mitrasQuery = $kegiatan->mitras()->with(['posisi', 'kecamatan']);

        if ($this->search) {
            $mitrasQuery->where(function ($q) {
                $q->where('nama', 'like', "%{$this->search}%")
                    ->orWhere('sobat_id', 'like', "%{$this->search}%");
            });
        }
        if ($this->posisi) {
            $mitrasQuery->where('posisi_id', $this->posisi);
        }
        if ($this->kecamatan) {
            $mitrasQuery->where('kecamatan_id', $this->kecamatan);
        }
        if ($this->hamil !== '') {
            $mitrasQuery->where('hamil', $this->hamil == '1' ? 'Ya' : 'Tidak');
        }

        $mitras = $mitrasQuery->orderBy('sobat_id')->paginate(10, ['*'], 'joinedPage');

        // --- Query not joined mitra ---
        $notJoinedQuery = Mitra::with(['posisi', 'kecamatan'])
            ->whereDoesntHave('kegiatans', function ($q) use ($kegiatan) {
                $q->where('kegiatan_id', $kegiatan->id);
            });

        if ($this->addSearch) {
            $notJoinedQuery->where(function ($q) {
                $q->where('nama', 'like', "%{$this->addSearch}%")
                    ->orWhere('sobat_id', 'like', "%{$this->addSearch}%");
            });
        }
        if ($this->addPosisi) {
            $notJoinedQuery->where('posisi_id', $this->addPosisi);
        }
        if ($this->addKecamatan) {
            $notJoinedQuery->where('kecamatan_id', $this->addKecamatan);
        }
        if ($this->addHamil !== '') {
            $notJoinedQuery->where('hamil', $this->addHamil == '1' ? 'Ya' : 'Tidak');
        }

        $notJoinedMitras = $notJoinedQuery->orderBy('sobat_id')->paginate(10, ['*'], 'notJoinedPage');

        return view('livewire.kegiatan-mitra-table', [
            'kegiatan' => $kegiatan,
            'mitras' => $mitras,
            'notJoinedMitras' => $notJoinedMitras,
            'posisis' => Posisi::orderBy('nama')->get(),
            'kecamatans' => Kecamatan::orderBy('nama')->get(),
        ]);
    }

    // --- Add selected mitras ---
    public function addSelectedMitras()
    {
        $kegiatan = Kegiatan::findOrFail($this->kegiatanId);
        if (!empty($this->selectedNotJoined)) {
            $kegiatan->mitras()->attach($this->selectedNotJoined);
            session()->flash('success', 'Mitra berhasil ditambahkan.');
            $this->selectedNotJoined = [];
            $this->resetPage();
        }
    }

    // --- Delete selected joined mitras ---
    public function deleteSelectedMitras()
    {
        $kegiatan = Kegiatan::findOrFail($this->kegiatanId);
        if (!empty($this->selectedJoined)) {
            $kegiatan->mitras()->detach($this->selectedJoined);
            session()->flash('success', 'Mitra berhasil dihapus.');
            $this->selectedJoined = [];
            $this->resetPage();
        }
    }

    // --- Delete all joined mitras ---
    public function deleteAll()
    {
        $kegiatan = Kegiatan::findOrFail($this->kegiatanId);
        $kegiatan->mitras()->detach();
        session()->flash('success', 'Semua mitra berhasil dihapus.');
        $this->selectedJoined = [];
        $this->resetPage();
    }

    // --- Toggle select all checkboxes ---
    public function toggleSelectAllJoined()
    {
        $kegiatan = Kegiatan::findOrFail($this->kegiatanId);
        $currentPageIds = $kegiatan->mitras()
            ->when($this->search, fn($q) => $q->where('nama', 'like', "%{$this->search}%")->orWhere('sobat_id', 'like', "%{$this->search}%"))
            ->when($this->posisi, fn($q) => $q->where('posisi_id', $this->posisi))
            ->when($this->kecamatan, fn($q) => $q->where('kecamatan_id', $this->kecamatan))
            ->when($this->hamil !== '', fn($q) => $q->where('hamil', $this->hamil == '1' ? 'Ya' : 'Tidak'))
            ->orderBy('sobat_id')
            ->pluck('id')
            ->toArray();

        if (count(array_diff($currentPageIds, $this->selectedJoined)) > 0) {
            $this->selectedJoined = array_unique(array_merge($this->selectedJoined, $currentPageIds));
        } else {
            $this->selectedJoined = array_diff($this->selectedJoined, $currentPageIds);
        }
    }

    public function toggleSelectAllNotJoined()
    {
        $kegiatan = Kegiatan::findOrFail($this->kegiatanId);
        $currentPageIds = Mitra::whereDoesntHave('kegiatans', fn($q) => $q->where('kegiatan_id', $kegiatan->id))
            ->when($this->addSearch, fn($q) => $q->where('nama', 'like', "%{$this->addSearch}%")->orWhere('sobat_id', 'like', "%{$this->addSearch}%"))
            ->when($this->addPosisi, fn($q) => $q->where('posisi_id', $this->addPosisi))
            ->when($this->addKecamatan, fn($q) => $q->where('kecamatan_id', $this->addKecamatan))
            ->when($this->addHamil !== '', fn($q) => $q->where('hamil', $this->addHamil == '1' ? 'Ya' : 'Tidak'))
            ->orderBy('sobat_id')
            ->pluck('id')
            ->toArray();

        if (count(array_diff($currentPageIds, $this->selectedNotJoined)) > 0) {
            $this->selectedNotJoined = array_unique(array_merge($this->selectedNotJoined, $currentPageIds));
        } else {
            $this->selectedNotJoined = array_diff($this->selectedNotJoined, $currentPageIds);
        }
    }
}
