<x-app-layout>
    <x-slot name="title">Data Kegiatan</x-slot>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Data Kegiatan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- ALERT -->
            @if (session('success'))
                <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-300">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                        <!-- Tombol Tambah -->
                        <a href="{{ route('kegiatan.create') }}"
                            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded text-sm">
                            + Tambah Kegiatan
                        </a>

                        <div class="flex items-center gap-2 flex-1 justify-end">

                            <!-- Reset -->
                            <a href="{{ route('kegiatan.index') }}"
                                class="h-10 px-4 text-sm bg-gray-500 text-white rounded-md hover:bg-gray-600 flex items-center">
                                Reset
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
                                        <button type="button"
                                            class="btnHapusKegiatan bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs"
                                            data-kegiatan-id="{{ $kegiatan->id }}"
                                            data-kegiatan-nama="{{ $kegiatan->nama }}">
                                            Hapus
                                        </button>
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

    <!-- Modal Konfirmasi Hapus Kegiatan -->
    <div id="modalHapusKegiatan"
        class="hidden fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-50">
        <div class="bg-white dark:bg-gray-800 p-6 rounded-md w-96">
            <h2 class="text-lg font-bold mb-4">Konfirmasi Hapus Kegiatan</h2>
            <p class="mb-4">Apakah Anda yakin ingin menghapus kegiatan <span id="namaKegiatanHapus"
                    class="font-semibold"></span>?</p>
            <form id="formHapusKegiatan" method="POST" action="">
                @csrf
                @method('DELETE')
                <div class="flex justify-end space-x-2">
                    <button type="button" id="btnBatalHapusKegiatan"
                        class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">Ya,
                        Hapus</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Function to show modal
            function showModal(modalId) {
                document.getElementById(modalId).classList.remove('hidden');
            }

            // Function to hide modal
            function hideModal(modalId) {
                document.getElementById(modalId).classList.add('hidden');
            }

            // Hapus Kegiatan functionality
            document.querySelectorAll('.btnHapusKegiatan').forEach(button => {
                button.addEventListener('click', function() {
                    const kegiatanId = this.getAttribute('data-kegiatan-id');
                    const kegiatanNama = this.getAttribute('data-kegiatan-nama');

                    // Set the form action
                    const form = document.getElementById('formHapusKegiatan');
                    form.action = "{{ route('kegiatan.destroy', 'kegiatan_id') }}".replace(
                        'kegiatan_id', kegiatanId);

                    // Set the kegiatan name in the modal
                    document.getElementById('namaKegiatanHapus').textContent = kegiatanNama;

                    // Show the modal
                    showModal('modalHapusKegiatan');
                });
            });

            // Close Hapus Modal
            document.getElementById('btnBatalHapusKegiatan')?.addEventListener('click', function() {
                hideModal('modalHapusKegiatan');
            });

            // Close modal when clicking outside
            document.getElementById('modalHapusKegiatan')?.addEventListener('click', function(e) {
                if (e.target === this) {
                    hideModal('modalHapusKegiatan');
                }
            });
        });
    </script>

</x-app-layout>
