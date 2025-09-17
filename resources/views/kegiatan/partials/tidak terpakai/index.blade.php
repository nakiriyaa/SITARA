<x-app-layout>
    <x-slot name="title">Mitra Kegiatan</x-slot>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Mitra Kegiatan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-visible shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <h1 class="font-semibold text-2xl mb-2 text-blue-500">{{ $kegiatan->nama }}</h1>
                    <hr class="mb-2">

                    <!-- Subkomponen untuk tambah mitra -->
                    {{-- @include('kegiatan.partials.add-mitra', [
                        'allMitras' => $allMitras,
                        'kegiatan' => $kegiatan,
                    ]) --}}

                    

                    <!-- Filter, Search, Reset -->
                    <div class="mb-4 flex justify-end items-center gap-2">
                        <a href="{{ route('kegiatan.mitra.index', $kegiatan->id) }}"
                            class="px-4 py-2 bg-gray-300 text-gray-700 text-sm rounded hover:bg-gray-400">
                            Reset
                        </a>

                        <!-- Filter Dropdown -->
                        <div class="relative inline-block text-left">
                            <button type="button" id="filterButton"
                                class="inline-flex items-center justify-center rounded-md border border-gray-300 shadow-sm 
                                           px-4 py-2 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 
                                           focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                Filter
                                <svg class="-mr-1 ml-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div id="filterDropdown"
                                class="hidden fixed z-50 w-72 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5">
                                <div class="p-4">
                                    <form method="GET" action="{{ route('kegiatan.mitra.index', $kegiatan->id) }}">
                                        <div class="mb-2">
                                            <label class="block text-sm font-medium text-gray-700">Posisi</label>
                                            <select name="posisi"
                                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                                                <option value="">-- Semua Posisi --</option>
                                                <option value="ketua" @selected(request('posisi') == 'ketua')>Ketua</option>
                                                <option value="anggota" @selected(request('posisi') == 'anggota')>Anggota</option>
                                            </select>
                                        </div>
                                        <div class="mb-2">
                                            <label class="block text-sm font-medium text-gray-700">Kecamatan</label>
                                            <select name="kecamatan"
                                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                                                <option value="">-- Semua Kecamatan --</option>
                                                @foreach ($kecamatans as $kec)
                                                    <option value="{{ $kec }}" @selected(request('kecamatan') == $kec)>
                                                        {{ $kec }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-2">
                                            <label class="block text-sm font-medium text-gray-700">Hamil</label>
                                            <select name="hamil"
                                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                                                <option value="" @selected(request('hamil') === null || request('hamil') === '')>-- Semua --</option>
                                                <option value="1" @selected(request('hamil') === '1')>Ya</option>
                                                <option value="0" @selected(request('hamil') === '0')>Tidak</option>
                                            </select>
                                        </div>
                                        <div class="flex justify-end gap-2 mt-2">
                                            <button type="submit"
                                                class="px-4 py-2 bg-indigo-600 text-white text-sm rounded hover:bg-indigo-700">
                                                Terapkan
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Search -->
                        <form method="GET" action="{{ route('kegiatan.mitra.index', $kegiatan->id) }}"
                            class="flex items-center gap-2 w-64">
                            <input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Cari nama atau Sobat ID"
                                class="border border-gray-300 rounded px-3 py-2 w-full text-sm">
                            <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white text-sm rounded hover:bg-blue-700">
                                Cari
                            </button>
                        </form>
                    </div>

                    <!-- Form Delete Checkbox -->
                    <form id="bulkDeleteForm" method="POST"
                        action="{{ route('kegiatan.mitra.bulkDelete', $kegiatan) }}">
                        @csrf
                        @method('DELETE')

                        <!-- Tabel Mitra -->
                        <table class="min-w-full border border-gray-200 dark:border-gray-700 text-sm">
                            <thead class="bg-gray-100 dark:bg-gray-700">
                                <tr>
                                    <th class="px-4 py-2 border">No</th>
                                    <th class="px-4 py-2 border">Sobat ID</th>
                                    <th class="px-4 py-2 border">Nama</th>
                                    <th class="px-4 py-2 border">Posisi</th>
                                    <th class="px-4 py-2 border">Kecamatan</th>
                                    <th class="px-4 py-2 border">Hamil</th>
                                    <th class="px-4 py-2 border text-center delete-mode hidden">✔</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($mitras as $index => $mitra)
                                    <tr class="hover:bg-gray-100 dark:hover:bg-gray-800 cursor-pointer row-select">
                                        <td class="px-4 py-2 border text-center">{{ $mitras->firstItem() + $index }}
                                        </td>
                                        <td class="px-4 py-2 border">{{ $mitra->sobat_id }}</td>
                                        <td class="px-4 py-2 border">{{ $mitra->nama }}</td>
                                        <td class="px-4 py-2 border">{{ $mitra->posisi?->nama ?? '-' }}</td>
                                        <td class="px-4 py-2 border">{{ $mitra->kecamatan?->nama ?? '-' }}</td>
                                        <td class="px-4 py-2 border text-center">
                                            <span
                                                class="px-4 py-1 rounded text-xs {{ $mitra->hamil === 'Ya' ? 'bg-green-500 text-white' : 'bg-gray-400 text-white' }}">
                                                {{ $mitra->hamil }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-2 border text-center delete-mode hidden">
                                            <input type="checkbox" name="selectedMitras[]" value="{{ $mitra->id }}"
                                                class="checkbox">
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-4 py-3 border text-center text-gray-500">
                                            Tidak ada mitra.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        <div class="flex justify-end mt-2">
                            <button type="button" id="toggleDelete"
                                class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">
                                Hapus?
                            </button>
                        </div>

                        <!-- Pilih Semua & tombol hapus -->
                        <div class="mt-3 flex justify-between items-center">
                            <div class="delete-mode hidden flex items-center gap-2">
                                <input type="checkbox" id="selectAll">
                                <label for="selectAll" class="text-sm text-gray-700">Pilih Semua</label>
                            </div>

                            <div class="flex gap-2">
                                <div id="deleteActions" class="delete-mode hidden flex gap-2">
                                    <button type="button" id="cancelDelete"
                                        class="px-4 py-2 bg-gray-400 text-white rounded hover:bg-gray-500">
                                        Batal
                                    </button>
                                    <button type="submit" id="confirmDelete"
                                        class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                                        Hapus
                                    </button>
                                </div>
                            </div>

                            <input type="hidden" name="delete_all" id="deleteAllInput" value="0">
                        </div>
                    </form>

                    <!-- Modal No Selection -->
                    <div id="noSelectionModal"
                        class="fixed inset-0 hidden z-50 flex items-center justify-center bg-black bg-opacity-40">
                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg w-full max-w-md p-6">
                            <h3 class="text-lg font-semibold mb-2 text-gray-900 dark:text-gray-100">Tidak ada data
                                terpilih</h3>
                            <p class="text-sm text-gray-700 dark:text-gray-300 mb-4">
                                Silakan pilih minimal satu mitra untuk dihapus.
                            </p>
                            <div class="text-right">
                                <button id="closeNoSelectionModal"
                                    class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                                    Tutup
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Konfirmasi -->
                    <div id="confirmDeleteModal"
                        class="fixed inset-0 hidden z-50 flex items-center justify-center bg-black bg-opacity-40">
                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg w-full max-w-md p-6">
                            <h3 class="text-lg font-semibold mb-2 text-gray-900 dark:text-gray-100">Konfirmasi Hapus
                            </h3>
                            <p class="text-sm text-gray-700 dark:text-gray-300 mb-4">
                                Apakah Anda yakin ingin menghapus mitra yang dipilih? Tindakan ini tidak dapat
                                dibatalkan.
                            </p>
                            <div class="flex justify-end gap-2">
                                <button id="cancelConfirmDelete"
                                    class="px-4 py-2 bg-gray-400 text-white rounded hover:bg-gray-500">
                                    Batal
                                </button>
                                <button id="proceedDelete"
                                    class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                                    Ya, Hapus
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-4">
                        {{ $mitras->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Filter Dropdown
            const button = document.getElementById('filterButton');
            const dropdown = document.getElementById('filterDropdown');
            button.addEventListener('click', e => {
                e.stopPropagation();
                dropdown.classList.toggle('hidden');
                const rect = button.getBoundingClientRect();
                dropdown.style.top = rect.bottom + 'px';
                dropdown.style.left = rect.left + 'px';
            });
            document.addEventListener('click', e => {
                if (!button.contains(e.target) && !dropdown.contains(e.target)) dropdown.classList.add(
                    'hidden');
            });

            const toggleDelete = document.getElementById('toggleDelete');
            const cancelDelete = document.getElementById('cancelDelete');
            const selectAll = document.getElementById('selectAll');
            const form = document.getElementById('bulkDeleteForm');
            const getCheckboxes = () => Array.from(document.querySelectorAll('input.checkbox'));

            const noSelectionModal = document.getElementById('noSelectionModal');
            const closeNoSelectionModal = document.getElementById('closeNoSelectionModal');
            const confirmDeleteModal = document.getElementById('confirmDeleteModal');
            const cancelConfirmDelete = document.getElementById('cancelConfirmDelete');
            const proceedDelete = document.getElementById('proceedDelete');

            // Mode delete toggle
            toggleDelete.addEventListener('click', () => {
                document.querySelectorAll('.delete-mode').forEach(el => el.classList.remove('hidden'));
                toggleDelete.classList.add('hidden');
            });
            cancelDelete.addEventListener('click', () => {
                document.querySelectorAll('.delete-mode').forEach(el => el.classList.add('hidden'));
                toggleDelete.classList.remove('hidden');
                getCheckboxes().forEach(cb => cb.checked = false);
                selectAll.checked = false;
            });

            // Select All checkbox
            selectAll.addEventListener('change', function() {
                getCheckboxes().forEach(cb => cb.checked = this.checked);
            });

            // Toggle row checkbox
            document.querySelectorAll('.row-select').forEach(row => {
                row.addEventListener('click', e => {
                    if (['INPUT', 'BUTTON', 'A', 'LABEL'].includes(e.target.tagName)) return;
                    const inDeleteMode = toggleDelete.classList.contains('hidden');
                    if (!inDeleteMode) return;
                    const cb = row.querySelector('input.checkbox');
                    if (cb) {
                        cb.checked = !cb.checked;
                    }
                });
            });

            // Submit form
            form.addEventListener('submit', e => {
                const selected = getCheckboxes().filter(cb => cb.checked);
                if (selected.length === 0) {
                    e.preventDefault();
                    noSelectionModal.classList.remove('hidden');
                } else {
                    e.preventDefault();
                    confirmDeleteModal.classList.remove('hidden');
                }
            });

            closeNoSelectionModal.addEventListener('click', () => noSelectionModal.classList.add('hidden'));
            cancelConfirmDelete.addEventListener('click', () => confirmDeleteModal.classList.add('hidden'));
            proceedDelete.addEventListener('click', () => {
                confirmDeleteModal.classList.add('hidden');
                // tandai delete_all jika selectAll dicentang
                if (selectAll.checked) {
                    document.getElementById('deleteAllInput').value = 1;
                }
                form.submit();
            });
        });
    </script>
</x-app-layout>
