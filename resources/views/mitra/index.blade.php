<!-- resources/views/mitra/index.blade.php -->
<x-app-layout>
    <x-slot name="title">Data Mitra</x-slot>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Data Mitra') }}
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
            @if (session('error'))
                <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-300">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">

                        <!-- Tombol Tambah -->
                        <a href="{{ route('mitra.create') }}"
                            class="inline-flex items-center bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded text-sm">
                            <!-- Ikon Plus -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                            </svg>
                            Tambah Mitra
                        </a>


                        {{-- Tombol export --}}
                        <a href="{{ route('mitra.export') }}"
                            class="inline-flex items-center bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded text-sm">
                            <!-- Icon download -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4" />
                            </svg>
                            Export Data
                        </a>


                        <div class="flex items-center gap-2 flex-1 justify-end">

                            <!-- Reset -->
                            <button type="button" id="resetButton"
                                class="h-9 px-4 text-sm bg-gray-500 text-white rounded-md hover:bg-gray-600 flex items-center">
                                Reset
                            </button>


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
                                    class="fixed hidden z-50 w-72 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5">
                                    <div class="p-4">
                                        <form id="filterForm" method="GET" action="{{ route('mitra.index') }}">

                                            <!-- Posisi -->
                                            <div class="mb-2">
                                                <label class="block text-sm font-medium text-gray-700">Posisi</label>
                                                <select name="posisi"
                                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                                                    <option value="">-- Semua Posisi --</option>
                                                    @foreach ($posisis as $pos)
                                                        <option value="{{ $pos->id }}"
                                                            @selected($posisi == $pos->id)>{{ $pos->nama }}</option>
                                                    @endforeach

                                                </select>
                                            </div>

                                            <!-- Kecamatan -->
                                            <div class="mb-2">
                                                <label class="block text-sm font-medium text-gray-700">Kecamatan</label>
                                                <select name="kecamatan"
                                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                                                    <option value="">-- Semua Kecamatan --</option>
                                                    @foreach ($kecamatans as $kec)
                                                        <option value="{{ $kec->id }}"
                                                            @selected($kecamatan == $kec->id)>{{ $kec->nama }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <!-- Hamil -->
                                            <div class="mb-2">
                                                <label class="block text-sm font-medium text-gray-700">Hamil</label>
                                                <select name="hamil"
                                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                                                    <option value="" @selected(request('hamil') === null || request('hamil') === '')>-- Semua --
                                                    </option>
                                                    <option value="1" @selected(request('hamil') === '1')>Ya</option>
                                                    <option value="0" @selected(request('hamil') === '0')>Tidak</option>
                                                </select>
                                            </div>

                                            <!-- Filter kegiatan -->
                                            <div class="mb-2">
                                                <label class="block text-sm font-medium text-gray-700">Tanggal
                                                    kegiatan</label>
                                                <input type="date" name="tanggal" value="{{ $tanggal ?? '' }}"
                                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                                            </div>
                                            <div class="mb-2 flex gap-2">
                                                <div class="flex-1">
                                                    <label class="block text-sm font-medium text-gray-700">Bulan</label>
                                                    <select name="bulan"
                                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                                                        <option value="">-- Bulan --</option>
                                                        @for ($i = 1; $i <= 12; $i++)
                                                            <option value="{{ $i }}"
                                                                @selected($bulan == $i)>{{ $i }}
                                                            </option>
                                                        @endfor
                                                    </select>
                                                </div>
                                                <div class="flex-1">
                                                    <label class="block text-sm font-medium text-gray-700">Tahun</label>
                                                    <input type="number" name="tahun" value="{{ $tahun ?? '' }}"
                                                        placeholder="Tahun"
                                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                                                </div>
                                            </div>

                                            <div class="flex justify-end gap-2 mt-2">
                                                <button type="submit"
                                                    class="px-4 py-2 bg-indigo-600 text-white text-sm rounded hover:bg-indigo-700 w-full">
                                                    Terapkan
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Search -->
                            <form id="searchForm" method="GET" action="{{ route('mitra.index') }}"
                                class="flex items-center gap-2 w-64">
                                <input type="text" name="search" value="{{ $search ?? '' }}"
                                    placeholder="Cari nama atau Sobat ID"
                                    class="border border-gray-300 rounded px-3 py-2 w-full text-sm">
                                <button type="submit"
                                    class="px-4 py-2 bg-blue-600 text-white text-sm rounded hover:bg-blue-700">
                                    Cari
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Table -->
                    <div id="mitraTable">
                        @include('mitra.partials.table', ['mitras' => $mitras])
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus Mitra -->
    <div id="modalHapusMitra"
        class="hidden fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-50">
        <div class="bg-white dark:bg-gray-800 p-6 rounded-md w-96">
            <h2 class="text-lg font-bold mb-4">Konfirmasi Hapus Mitra</h2>
            <p class="mb-4">Apakah Anda yakin ingin menghapus mitra <span id="namaMitraHapus"
                    class="font-semibold"></span>?</p>
            <form id="formHapusMitra" method="POST" action="">
                @csrf
                @method('DELETE')
                <div class="flex justify-end space-x-2">
                    <button type="button" id="btnBatalHapusMitra"
                        class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">Ya,
                        Hapus</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Semua Script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {

            const tableContainer = document.getElementById('mitraTable');
            const searchForm = document.getElementById('searchForm');
            const filterForm = document.getElementById('filterForm');
            const resetButton = document.getElementById('resetButton');
            const filterButton = document.getElementById('filterButton');
            const filterDropdown = document.getElementById('filterDropdown');

            // Filter dropdown toggle
            filterButton.addEventListener('click', (e) => {
                e.stopPropagation();
                filterDropdown.classList.toggle('hidden');
                const rect = filterButton.getBoundingClientRect();
                filterDropdown.style.top = rect.bottom + 'px';
                filterDropdown.style.left = rect.left + 'px';
            });

            document.addEventListener('click', (e) => {
                if (!filterButton.contains(e.target) && !filterDropdown.contains(e.target)) {
                    filterDropdown.classList.add('hidden');
                }
            });

            // AJAX function
            const fetchData = (url, formData = null) => {
                if (formData) url += '?' + new URLSearchParams(formData);
                fetch(url, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(res => res.text())
                    .then(html => tableContainer.innerHTML = html)
                    .then(() => {
                        // Re-attach delete button event listeners after AJAX content load
                        attachDeleteButtonListeners();
                    });
            };

            // Search AJAX
            searchForm.addEventListener('submit', function(e) {
                e.preventDefault();
                fetchData(this.action, new FormData(this));
            });

            // Filter AJAX
            filterForm.addEventListener('submit', function(e) {
                e.preventDefault();
                fetchData(this.action, new FormData(this));
                filterDropdown.classList.add('hidden');
            });

            // Reset AJAX
            resetButton.addEventListener('click', function() {
                searchForm.reset();
                filterForm.reset();
                fetchData("{{ route('mitra.index') }}");
            });

            // Pagination AJAX
            document.addEventListener('click', function(e) {
                if (e.target.matches('#mitraTable .pagination a')) {
                    e.preventDefault();
                    fetchData(e.target.href);
                }
            });

            // Function to attach delete button listeners
            function attachDeleteButtonListeners() {
                document.querySelectorAll('.btnHapusMitra').forEach(button => {
                    button.addEventListener('click', function(e) {
                        e.preventDefault();
                        const mitraId = this.getAttribute('data-mitra-id');
                        const mitraNama = this.getAttribute('data-mitra-nama');

                        // Set the form action
                        const form = document.getElementById('formHapusMitra');
                        form.action = "{{ route('mitra.destroy', 'mitra_id') }}".replace(
                            'mitra_id', mitraId);

                        // Set the mitra name in the modal
                        document.getElementById('namaMitraHapus').textContent = mitraNama;

                        // Show the modal
                        showModal('modalHapusMitra');
                    });
                });
            }

            // Function to show modal
            function showModal(modalId) {
                document.getElementById(modalId).classList.remove('hidden');
            }

            // Function to hide modal
            function hideModal(modalId) {
                document.getElementById(modalId).classList.add('hidden');
            }

            // Close Hapus Modal
            document.getElementById('btnBatalHapusMitra')?.addEventListener('click', function() {
                hideModal('modalHapusMitra');
            });

            // Close modals when clicking outside
            document.getElementById('modalHapusMitra')?.addEventListener('click', function(e) {
                if (e.target === this) {
                    hideModal('modalHapusMitra');
                }
            });

            // Initial attachment of delete button listeners
            attachDeleteButtonListeners();

        });
    </script>

</x-app-layout>
