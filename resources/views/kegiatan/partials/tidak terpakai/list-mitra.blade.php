<div class="overflow-x-auto mt-4">
    <table class="min-w-full border border-gray-300 dark:border-gray-700 text-sm">
        <thead>
            <tr class="bg-gray-100 dark:bg-gray-700">
                <th class="px-3 py-2 border">#</th>
                <th class="px-3 py-2 border">Nama</th>
                <th class="px-3 py-2 border">Sobat ID</th>
                <th class="px-3 py-2 border">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($kegiatan->mitras as $index => $mitra)
                <tr>
                    <td class="px-3 py-2 border">{{ $index + 1 }}</td>
                    <td class="px-3 py-2 border">{{ $mitra->nama }}</td>
                    <td class="px-3 py-2 border">{{ $mitra->sobat_id }}</td>
                    <td class="px-3 py-2 border text-center">
                        <form action="{{ route('kegiatan.mitra.bulkDelete', $kegiatan->id) }}" method="POST"
                              onsubmit="return confirm('Yakin hapus mitra ini dari kegiatan?')">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="selectedMitras[]" value="{{ $mitra->id }}">
                            <button type="submit" class="bg-red-500 hover:bg-red-700 text-white px-2 py-1 rounded">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center text-gray-500 py-3">
                        Belum ada mitra ikut kegiatan
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Tombol Hapus Semua -->
    @if ($kegiatan->mitras->count() > 0)
        <form action="{{ route('kegiatan.mitra.bulkDelete', $kegiatan->id) }}" method="POST"
              onsubmit="return confirm('Yakin hapus semua mitra dari kegiatan ini?')" class="mt-3">
            @csrf
            @method('DELETE')
            <input type="hidden" name="delete_all" value="1">
            <div class="flex justify-end">
                <button style="width: 170px" type="submit"
                        class="bg-red-600 hover:bg-red-800 text-white px-4 py-2 rounded">
                    Hapus Semua
                </button>
            </div>
        </form>
    @endif
</div>
