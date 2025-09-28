<table class="min-w-full border border-gray-200 dark:border-gray-700 text-sm">
    <thead class="bg-gray-100 dark:bg-gray-700">
        <tr>
            <th class="px-4 py-2 border">No</th>
            <th class="px-4 py-2 border">Sobat ID</th>
            <th class="px-4 py-2 border">Nama</th>
            <th class="px-4 py-2 border">Posisi</th>
            <th class="px-4 py-2 border">Kecamatan</th>
            <th class="px-4 py-2 border">Hamil</th>
            <th class="px-4 py-2 border">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($mitras as $mitra)
            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800">
                <td class="px-4 py-2 border text-center">{{ $mitra->id }}</td>
                <td class="px-4 py-2 border">{{ $mitra->sobat_id }}</td>
                <td class="px-4 py-2 border">{{ $mitra->nama }}</td>
                <td class="px-4 py-2 border">{{ $mitra->posisi?->nama ?? '-' }}</td>
                <td class="px-4 py-2 border">{{ $mitra->kecamatan?->nama ?? '-' }}</td>
                <td class="px-4 py-2 border text-center">
                    @if ($mitra->hamil === 'Ya')
                        <span class="px-6 py-1 bg-green-500 text-white rounded text-xs">Ya</span>
                    @else
                        <span class="px-4 py-1 bg-gray-400 text-white rounded text-xs">Tidak</span>
                    @endif
                </td>
                <td class="px-4 py-2 border text-center space-x-2">
                    <a href="{{ route('mitra.edit', $mitra) }}"
                        class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-1 rounded text-xs">Edit</a>
                    <form action="{{ route('mitra.destroy', $mitra) }}" method="POST" class="inline">
                        @csrf @method('DELETE')
                        <button type="button"
                            class="btnHapusMitra bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs"
                            data-mitra-id="{{ $mitra->id }}" data-mitra-nama="{{ $mitra->nama }}">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="10" class="px-4 py-3 border text-center text-gray-500">Tidak ada data mitra.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="mt-4">
    {{ $mitras->links() }}
</div>
