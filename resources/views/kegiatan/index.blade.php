<x-app-layout>
    <x-slot name="title">Data Kegiatan</x-slot>
    <x-slot name="header">
        <h2 class="font-semibold textc-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Data Kegiatan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                        <!-- Tombol Tambah -->
                        <a href="{{ route('kegiatan.create') }}"
                            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded text-sm">
                            + Tambah Kegiatan
                        </a>

                        <!-- Search -->
                        <form method="GET" action="{{ route('kegiatan.index') }}"
                            class="flex items-center gap-2 w-64">
                            <input type="text" name="search" value="{{ $search ?? '' }}"
                                placeholder="Cari nama kegiatan"
                                class="border border-gray-300 rounded px-3 py-2 w-full text-sm">
                            <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white text-sm rounded hover:bg-blue-700">
                                Cari
                            </button>
                        </form>
                    </div>

                    <!-- Tabel -->
                    <table class="min-w-full border border-gray-200 dark:border-gray-700 text-sm">
                        <thead class="bg-gray-100 dark:bg-gray-700">
                            <tr>
                                <th class="px-4 py-2 border text-center">No</th>
                                <th class="px-4 py-2 border">Nama</th>
                                <th class="px-4 py-2 border">Tanggal Mulai</th>
                                <th class="px-4 py-2 border">Tanggal Selesai</th>
                                <th class="px-4 py-2 border text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($kegiatans as $index => $kegiatan)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800">
                                    <td class="px-4 py-2 border text-center">
                                        {{ $kegiatans->firstItem() + $index }}
                                    </td>
                                    <td class="px-4 py-2 border">{{ $kegiatan->nama }}</td>
                                    <td class="px-4 py-2 border">
                                        {{ \Carbon\Carbon::parse($kegiatan->tanggal_mulai)->format('d-m-Y') }}
                                    </td>
                                    <td class="px-4 py-2 border">
                                        {{ \Carbon\Carbon::parse($kegiatan->tanggal_selesai)->format('d-m-Y') }}
                                    </td>
                                    <td class="px-4 py-2 border text-center space-x-2">
                                        <a href="{{ route('kegiatan.edit', $kegiatan) }}"
                                            class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-1 rounded text-xs">
                                            Edit
                                        </a>
                                        <a href="{{ route('kegiatan.mitra.index', $kegiatan->id) }}"
                                            class="bg-indigo-500 hover:bg-indigo-600 text-white px-4 py-1 rounded text-xs">
                                            Lihat Mitra
                                        </a>
                                        <form action="{{ route('kegiatan.destroy', $kegiatan) }}" method="POST"
                                            class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs"
                                                onclick="return confirm('Yakin hapus kegiatan ini?')">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-3 border text-center text-gray-500">
                                        Tidak ada data kegiatan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <!-- Pagination -->
                    <div class="mt-4">
                        {{ $kegiatans->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
