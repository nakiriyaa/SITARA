<!-- resources/views/kegiatan/mitra/index.blade.php -->
<x-app-layout>
    <x-slot name="title">Mitra Kegiatan</x-slot>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Mitra {{ $kegiatan->nama }}
        </h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-10">

        <!-- ALERT -->
        @if (session('success'))
            <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-300">
                {{ session('success') }}
            </div>
        @endif

        <!-- ================== MITRA YANG BELUM JOIN ================== -->
        <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-6">

            <div class="flex justify-between">
                <h3 class="text-lg font-bold mt-2">Tambah Mitra ke Kegiatan</h3>

                <div class="flex items-center space-x-2 mb-2">
                    <a href="{{ route('kegiatan.mitra.index', $kegiatan) }}"
                        class="h-10 px-4 text-sm bg-gray-500 text-white rounded-md hover:bg-gray-600 flex items-center">
                        Reset
                    </a>

                    <!-- Filter -->
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" type="button"
                            class="h-10 px-4 text-sm bg-blue-600 text-white rounded-md hover:bg-blue-700 flex items-center">
                            Filter
                        </button>

                        <div x-show="open" @click.outside="open = false"
                            class="absolute mt-2 w-72 bg-white dark:bg-gray-800 shadow-lg rounded-md p-4 z-10">
                            <form method="GET" class="space-y-3">
                                <select name="add_posisi" class="border-gray-300 rounded-md shadow-sm w-full">
                                    <option value="">-- Semua Posisi --</option>
                                    @foreach ($posisis as $p)
                                        <option value="{{ $p->id }}" @selected($addPosisi == $p->id)>
                                            {{ $p->nama }}</option>
                                    @endforeach
                                </select>

                                <select name="add_kecamatan" class="border-gray-300 rounded-md shadow-sm w-full">
                                    <option value="">-- Semua Kecamatan --</option>
                                    @foreach ($kecamatans as $k)
                                        <option value="{{ $k->id }}" @selected($addKecamatan == $k->id)>
                                            {{ $k->nama }}</option>
                                    @endforeach
                                </select>

                                <select name="add_hamil" class="border-gray-300 rounded-md shadow-sm w-full">
                                    <option value="">-- Semua Status Hamil --</option>
                                    <option value="1" @selected($addHamil === '1')>Ya</option>
                                    <option value="0" @selected($addHamil === '0')>Tidak</option>
                                </select>

                                <div class="flex justify-end">
                                    <button type="submit"
                                        class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 w-full">Terapkan</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Search -->
                    <form method="GET" class="flex">
                        <input type="text" name="add_search" value="{{ $addSearch }}"
                            placeholder="Cari nama / SOBAT ID"
                            class="h-10 px-3 text-sm border-gray-300 rounded-l-md shadow-sm">
                        <button type="submit"
                            class="h-10 px-4 text-sm bg-blue-600 text-white rounded-r-md hover:bg-blue-700">Cari</button>
                    </form>
                </div>
            </div>

            <!-- Form Add Mitra -->
            <form id="addMitraForm" method="POST" action="{{ route('kegiatan.mitra.store', $kegiatan) }}">
                @csrf

                <table class="min-w-full border border-gray-200 dark:border-gray-700 text-sm">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-3 py-2 border">SOBAT ID</th>
                            <th class="px-3 py-2 border">Nama</th>
                            <th class="px-3 py-2 border">Posisi</th>
                            <th class="px-3 py-2 border">Kecamatan</th>
                            <th class="px-3 py-2 border">Hamil</th>
                            <th class="px-3 py-2 border"><input type="checkbox" id="selectAllNotJoined"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($notJoinedMitras as $m)
                            <tr class="border-t cursor-pointer">
                                <td class="px-3 py-2 border">{{ $m->sobat_id }}</td>
                                <td class="px-3 py-2 border">{{ $m->nama }}</td>
                                <td class="px-3 py-2 border">{{ $m->posisi->nama ?? '-' }}</td>
                                <td class="px-3 py-2 border">{{ $m->kecamatan->nama ?? '-' }}</td>
                                <td class="px-3 py-2 border text-center">
                                    @if ($m->hamil === 'Ya')
                                        <span class="inline-block px-7 py-1 bg-green-500 text-white rounded text-xs">
                                            Ya
                                        </span>
                                    @else
                                        <span class="inline-block px-5 py-1 bg-gray-400 text-white rounded text-xs">
                                            Tidak
                                        </span>
                                    @endif
                                </td>
                                <td class="px-3 py-2 border text-center">
                                    <input type="checkbox" name="mitra_ids[]" value="{{ $m->id }}">
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-3">Tidak ada mitra tersedia.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <!-- Button Tambah -->
                <div class="mt-3 flex justify-end gap-1">

                    <!-- Batal -->
                    <a href="{{ route('kegiatan.index') }}"
                        class="h-10 px-5 text-sm bg-gray-500 text-white rounded-md hover:bg-gray-600 flex items-center">
                        Batal
                    </a>

                    <button type="button" id="btnAddSelected"
                        class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                        Tambah Terpilih
                    </button>
                </div>

                <div class="mt-3">{{ $notJoinedMitras->links() }}</div>
            </form>

            <!-- Modal Tambah -->
            <div id="modalAdd"
                class="hidden fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-50">
                <div class="bg-white dark:bg-gray-800 p-6 rounded-md w-96">
                    <h2 class="text-lg font-bold mb-4">Konfirmasi Tambah Mitra</h2>
                    <p class="mb-4">Apakah Anda yakin ingin menambahkan mitra yang dipilih ke kegiatan ini?</p>
                    <div class="flex justify-end space-x-2">
                        <button id="btnCancelAdd"
                            class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">Batal</button>
                        <button id="btnConfirmAdd"
                            class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">Ya, Tambah</button>
                    </div>
                </div>
            </div>

            <!-- Modal No Selection for Add -->
            <div id="modalNoSelectionAdd"
                class="hidden fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-50">
                <div class="bg-white dark:bg-gray-800 p-6 rounded-md w-96">
                    <h2 class="text-lg font-bold mb-4">Peringatan</h2>
                    <p class="mb-4">Anda belum memilih mitra untuk ditambahkan.</p>
                    <div class="flex justify-end">
                        <button id="btnCloseNoSelectionAdd"
                            class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Tutup</button>
                    </div>
                </div>
            </div>

            <hr class="mt-6">

            <!-- ================== MITRA SUDAH JOIN ================== -->
            <div class="flex justify-between mt-2">
                <h3 class="text-lg font-bold mt-2">Mitra yang Sudah Join</h3>

                <div class="flex items-center space-x-2 mb-2">
                    <a href="{{ route('kegiatan.mitra.index', $kegiatan) }}"
                        class="h-10 px-4 text-sm bg-gray-500 text-white rounded-md hover:bg-gray-600 flex items-center">
                        Reset
                    </a>

                    <!-- Filter -->
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" type="button"
                            class="h-10 px-4 text-sm bg-blue-600 text-white rounded-md hover:bg-blue-700 flex items-center">
                            Filter
                        </button>
                        <div x-show="open" @click.outside="open = false"
                            class="absolute mt-2 w-72 bg-white dark:bg-gray-800 shadow-lg rounded-md p-4 z-10">
                            <form method="GET" class="space-y-3">
                                <select name="posisi" class="border-gray-300 rounded-md shadow-sm w-full">
                                    <option value="">-- Semua Posisi --</option>
                                    @foreach ($posisis as $p)
                                        <option value="{{ $p->id }}" @selected($posisi == $p->id)>
                                            {{ $p->nama }}</option>
                                    @endforeach
                                </select>
                                <select name="kecamatan" class="border-gray-300 rounded-md shadow-sm w-full">
                                    <option value="">-- Semua Kecamatan --</option>
                                    @foreach ($kecamatans as $k)
                                        <option value="{{ $k->id }}" @selected($kecamatan == $k->id)>
                                            {{ $k->nama }}</option>
                                    @endforeach
                                </select>
                                <select name="hamil" class="border-gray-300 rounded-md shadow-sm w-full">
                                    <option value="">-- Semua Status Hamil --</option>
                                    <option value="1" @selected($hamil === '1')>Ya</option>
                                    <option value="0" @selected($hamil === '0')>Tidak</option>
                                </select>
                                <div class="flex justify-end">
                                    <button type="submit"
                                        class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 w-full">Terapkan</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Search -->
                    <form method="GET" class="flex">
                        <input type="text" name="search" value="{{ $search }}"
                            placeholder="Cari nama / SOBAT ID"
                            class="h-10 px-3 text-sm border-gray-300 rounded-l-md shadow-sm">
                        <button type="submit"
                            class="h-10 px-4 text-sm bg-blue-600 text-white rounded-r-md hover:bg-blue-700">Cari</button>
                    </form>
                </div>
            </div>

            <!-- Form Hapus -->
            <form id="deleteMitraForm" method="POST" action="{{ route('kegiatan.mitra.bulkDelete', $kegiatan) }}">
                @csrf
                @method('DELETE')

                <table class="min-w-full border border-gray-200 dark:border-gray-700 text-sm">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-3 py-2 border">SOBAT ID</th>
                            <th class="px-3 py-2 border">Nama</th>
                            <th class="px-3 py-2 border">Posisi</th>
                            <th class="px-3 py-2 border">Kecamatan</th>
                            <th class="px-3 py-2 border">Hamil</th>
                            <th class="px-3 py-2 border check-column hidden"><input type="checkbox"
                                    id="selectAllJoined">
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($mitras as $m)
                            <tr class="border-t cursor-pointer" id="mitra-row-{{ $m->id }}">
                                <td class="px-3 py-2 border">{{ $m->sobat_id }}</td>
                                <td class="px-3 py-2 border">{{ $m->nama }}</td>
                                <td class="px-3 py-2 border">{{ $m->posisi->nama ?? '-' }}</td>
                                <td class="px-3 py-2 border">{{ $m->kecamatan->nama ?? '-' }}</td>
                                <td class="px-3 py-2 border text-center">
                                    @if ($m->hamil === 'Ya')
                                        <span class="inline-block px-7 py-1 bg-green-500 text-white rounded text-xs">
                                            Ya
                                        </span>
                                    @else
                                        <span class="inline-block px-5 py-1 bg-gray-400 text-white rounded text-xs">
                                            Tidak
                                        </span>
                                    @endif
                                </td>
                                <td class="px-3 py-2 border text-center check-column hidden">
                                    <input type="checkbox" name="selectedMitras[]" value="{{ $m->id }}">
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-3">Belum ada mitra.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <!-- Button Container -->
                <div class="my-2 flex justify-end space-x-2">
                    <!-- Initial "Hapus?" button -->
                    <button type="button" id="btnShowDeleteOptions"
                        class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">
                        Hapus?
                    </button>

                    <!-- Hidden delete and cancel buttons (initially hidden) -->
                    <div id="deleteOptionsContainer" class="hidden flex space-x-2">
                        <button type="button" id="btnDeleteSelectedModal"
                            class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                            Hapus Terpilih
                        </button>
                        <button type="button" id="btnCancelDeleteOptions"
                            class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">
                            Batal
                        </button>
                    </div>
                </div>

                <div class="mt-3">{{ $mitras->links() }}</div>
            </form>

            <!-- Modal Hapus -->
            <div id="modalDelete"
                class="hidden fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-50">
                <div class="bg-white dark:bg-gray-800 p-6 rounded-md w-96">
                    <h2 class="text-lg font-bold mb-4">Konfirmasi Hapus Mitra</h2>
                    <p class="mb-4">Apakah Anda yakin ingin menghapus mitra yang dipilih dari kegiatan ini?</p>
                    <div class="flex justify-end space-x-2">
                        <button id="btnCancelDelete"
                            class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">Batal</button>
                        <button id="btnConfirmDelete"
                            class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">Ya, Hapus</button>
                    </div>
                </div>
            </div>

            <!-- Modal No Selection for Delete -->
            <div id="modalNoSelectionDelete"
                class="hidden fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-50">
                <div class="bg-white dark:bg-gray-800 p-6 rounded-md w-96">
                    <h2 class="text-lg font-bold mb-4">Peringatan</h2>
                    <p class="mb-4">Anda belum memilih mitra untuk dihapus.</p>
                    <div class="flex justify-end">
                        <button id="btnCloseNoSelectionDelete"
                            class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Tutup</button>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- SCRIPT SELECT ALL & TOGGLE ROW -->
    <script>
        document.getElementById('selectAllJoined')?.addEventListener('change', function(e) {
            document.querySelectorAll('input[name="selectedMitras[]"]').forEach(cb => cb.checked = e.target
                .checked);
        });
        document.getElementById('selectAllNotJoined')?.addEventListener('change', function(e) {
            document.querySelectorAll('input[name="mitra_ids[]"]').forEach(cb => cb.checked = e.target.checked);
        });

        function toggleCheckboxOnRowClick(tableSelector, checkboxName) {
            document.querySelectorAll(tableSelector + ' tbody tr').forEach(row => {
                row.addEventListener('click', function(e) {
                    if (e.target.type !== 'checkbox') {
                        const cb = row.querySelector(`input[name="${checkboxName}"]`);
                        if (cb) cb.checked = !cb.checked;
                    }
                });
            });
        }

        toggleCheckboxOnRowClick('form#addMitraForm', 'mitra_ids[]');
        toggleCheckboxOnRowClick('form#deleteMitraForm', 'selectedMitras[]');

        // Function to count selected checkboxes
        function countSelected(selector) {
            return document.querySelectorAll(`input[name="${selector}"]:checked`).length;
        }

        // Function to toggle check column visibility
        function toggleCheckColumn(show) {
            const checkColumns = document.querySelectorAll('.check-column');
            checkColumns.forEach(column => {
                if (show) {
                    column.classList.remove('hidden');
                } else {
                    column.classList.add('hidden');
                    // Also uncheck all checkboxes when hiding the column
                    document.querySelectorAll('input[name="selectedMitras[]"]').forEach(cb => {
                        cb.checked = false;
                    });
                }
            });
        }

        // Add Mitra functionality
        document.getElementById('btnAddSelected')?.addEventListener('click', function() {
            const selectedCount = countSelected('mitra_ids[]');

            if (selectedCount === 0) {
                document.getElementById('modalNoSelectionAdd').classList.remove('hidden');
                return;
            }

            document.getElementById('modalAdd').classList.remove('hidden');
        });

        document.getElementById('btnCancelAdd')?.addEventListener('click', function() {
            document.getElementById('modalAdd').classList.add('hidden');
        });

        document.getElementById('btnConfirmAdd')?.addEventListener('click', function() {
            document.getElementById('addMitraForm').submit();
        });

        document.getElementById('btnCloseNoSelectionAdd')?.addEventListener('click', function() {
            document.getElementById('modalNoSelectionAdd').classList.add('hidden');
        });

        // Delete Options Toggle
        document.getElementById('btnShowDeleteOptions')?.addEventListener('click', function() {
            document.getElementById('btnShowDeleteOptions').classList.add('hidden');
            document.getElementById('deleteOptionsContainer').classList.remove('hidden');
            toggleCheckColumn(true); // Show check column
        });

        document.getElementById('btnCancelDeleteOptions')?.addEventListener('click', function() {
            document.getElementById('deleteOptionsContainer').classList.add('hidden');
            document.getElementById('btnShowDeleteOptions').classList.remove('hidden');
            toggleCheckColumn(false); // Hide check column
        });

        // Delete Mitra functionality
        document.getElementById('btnDeleteSelectedModal')?.addEventListener('click', function() {
            const selectedCount = countSelected('selectedMitras[]');

            if (selectedCount === 0) {
                document.getElementById('modalNoSelectionDelete').classList.remove('hidden');
                return;
            }

            document.getElementById('modalDelete').classList.remove('hidden');
        });

        document.getElementById('btnCancelDelete')?.addEventListener('click', function() {
            document.getElementById('modalDelete').classList.add('hidden');
        });

        document.getElementById('btnConfirmDelete')?.addEventListener('click', function() {
            document.getElementById('deleteMitraForm').submit();
        });

        document.getElementById('btnCloseNoSelectionDelete')?.addEventListener('click', function() {
            document.getElementById('modalNoSelectionDelete').classList.add('hidden');
        });

        // Initialize - hide check column on page load
        document.addEventListener('DOMContentLoaded', function() {
            toggleCheckColumn(false);
        });
    </script>

    <style>
        tr:hover {
            background-color: #f9fafb;
        }

        .dark tr:hover {
            background-color: #374151;
        }
    </style>

</x-app-layout>
