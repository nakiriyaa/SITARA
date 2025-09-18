<x-app-layout>
    <x-slot name="title">Edit Mitra</x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Grid 2 kolom: kiri form edit, kanan tabel kegiatan --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                {{-- Card kiri: Form Edit Mitra --}}
                <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                    <div class="p-6">

                        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">
                            Edit Data Mitra
                        </h3>

                        {{-- ... isi form edit yang kamu sudah buat tetap di sini ... --}}
                        <form method="POST" action="{{ route('mitra.update', $mitra->id) }}">
                            @csrf
                            @method('PUT')

                            {{-- Sobat ID (readonly) --}}
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Sobat
                                    ID</label>
                                <input type="text" value="{{ $mitra->sobat_id }}" readonly
                                    class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700
                                shadow-sm bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300" />
                            </div>

                            {{-- Nama --}}
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama</label>
                                <input type="text" name="nama" value="{{ old('nama', $mitra->nama) }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700
                                shadow-sm focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-900 dark:text-gray-100" />
                            </div>

                            {{-- Email (readonly) --}}
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Email</label>
                                <input type="email" value="{{ $mitra->email }}" readonly
                                    class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700
                                shadow-sm bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300" />
                            </div>

                            {{-- Posisi --}}
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Posisi</label>
                                <select name="posisi_id"
                                    class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 shadow-sm
                            focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-900 dark:text-gray-100">
                                    @foreach ($posisis as $pos)
                                        <option value="{{ $pos->id }}" @selected(old('posisi_id', $mitra->posisi_id) == $pos->id)>
                                            {{ $pos->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('posisi_id')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Kecamatan --}}
                            <div class="mb-4">
                                <label
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300">Kecamatan</label>
                                <select name="kecamatan_id"
                                    class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 shadow-sm
                            focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-900 dark:text-gray-100">
                                    @foreach ($kecamatans as $kec)
                                        <option value="{{ $kec->id }}" @selected(old('kecamatan_id', $mitra->kecamatan_id) == $kec->id)>
                                            {{ $kec->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('kecamatan_id')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>


                            {{-- Alamat --}}
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Alamat</label>
                                <textarea name="alamat" rows="3"
                                    class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700
                                shadow-sm focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-900 dark:text-gray-100">{{ old('alamat', $mitra->alamat) }}</textarea>
                            </div>

                            {{-- Tanggal Lahir --}}
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal
                                    Lahir</label>
                                <input type="date" name="tanggal_lahir"
                                    value="{{ old('tanggal_lahir', $mitra->tanggal_lahir) }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700
                                shadow-sm focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-900 dark:text-gray-100" />
                            </div>

                            {{-- Hamil (select string) --}}
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Hamil</label>
                                <select name="hamil"
                                    class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700
                                shadow-sm focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-900 dark:text-gray-100">
                                    <option value="Ya" @selected(old('hamil', $mitra->hamil) == 'Ya')>Ya</option>
                                    <option value="Tidak" @selected(old('hamil', $mitra->hamil) == 'Tidak')>Tidak</option>
                                </select>
                            </div>

                            {{-- Tombol --}}
                            <div class="flex justify-end">
                                <a href="{{ route('mitra.index') }}"
                                    class="px-4 py-2 rounded-md text-sm font-medium
                                bg-gray-200 dark:bg-gray-700
                                text-gray-800 dark:text-gray-200
                                hover:bg-gray-300 dark:hover:bg-gray-600 me-2">
                                    Batal
                                </a>
                                <button type="submit"
                                    class="px-4 py-2 rounded-md text-sm font-medium
                                bg-blue-600 text-white hover:bg-blue-700">
                                    Simpan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Card kanan: Tabel kegiatan mitra --}}
                <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">
                            Daftar Kegiatan Mitra
                        </h3>

                        {{-- Tambah Kegiatan ke Mitra --}}
                        <div class="mb-4">
                            <form id="tambahKegiatanForm" method="POST"
                                action="{{ route('mitra.kegiatan.store', $mitra->id) }}" class="flex gap-2 w-full">
                                @csrf
                                <select style="height: 200px" id="select-kegiatan" name="kegiatan_id"
                                    class="w-full border rounded px-3 py-2 text-sm">
                                    <option value="">-- Pilih Kegiatan --</option>
                                    @foreach ($availableKegiatans as $kg)
                                        <option value="{{ $kg->id }}">
                                            {{ $kg->nama }}
                                            ({{ \Carbon\Carbon::parse($kg->tanggal_mulai)->format('d-m-Y') }})
                                        </option>
                                    @endforeach
                                </select>
                                <button type="button" id="btnTambahKegiatan"
                                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded text-sm">
                                    Tambah
                                </button>
                            </form>
                        </div>

                        {{-- Select2 --}}
                        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css"
                            rel="stylesheet" />
                        <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.0/dist/jquery.min.js"></script>
                        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
                        <script>
                            $(document).ready(function() {
                                $('#select-kegiatan').select2({
                                    placeholder: "Cari kegiatan...",
                                    allowClear: true,
                                    width: '100%' // biar select2 penuh lebarnya
                                });
                            });
                        </script>

                        <!-- Tabel -->
                        <table class="min-w-full border border-gray-200 dark:border-gray-700 text-sm">
                            <thead class="bg-gray-100 dark:bg-gray-700">
                                <tr>
                                    <th class="px-4 py-2 border text-center">No</th>
                                    <th class="px-4 py-2 border">Nama Kegiatan</th>
                                    <th class="px-4 py-2 border">Tanggal Mulai</th>
                                    <th class="px-4 py-2 border">Tanggal Selesai</th>
                                    <th class="px-4 py-2 border text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($kegiatans as $index => $kegiatan)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800">
                                        <td class="px-4 py-2 border text-center">{{ $index + 1 }}</td>
                                        <td class="px-4 py-2 border">{{ $kegiatan->nama }}</td>
                                        <td class="px-4 py-2 border">
                                            {{ \Carbon\Carbon::parse($kegiatan->tanggal_mulai)->format('d-m-Y') }}
                                        </td>
                                        <td class="px-4 py-2 border">
                                            {{ \Carbon\Carbon::parse($kegiatan->tanggal_selesai)->format('d-m-Y') }}
                                        </td>
                                        <td class="px-4 py-2 border text-center">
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
                                            Belum ada kegiatan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        {{-- pagination --}}
                        <div class="mt-3">{{ $kegiatans->links() }}</div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Modal No Selection for Tambah -->
    <div id="modalNoSelectionTambah"
        class="hidden fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-50">
        <div class="bg-white dark:bg-gray-800 p-6 rounded-md w-96">
            <h2 class="text-lg font-bold mb-4">Peringatan</h2>
            <p class="mb-4">Anda belum memilih kegiatan untuk ditambahkan.</p>
            <div class="flex justify-end">
                <button id="btnCloseNoSelectionTambah"
                    class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Tutup</button>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus Kegiatan -->
    <div id="modalHapusKegiatan"
        class="hidden fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-50">
        <div class="bg-white dark:bg-gray-800 p-6 rounded-md w-96">
            <h2 class="text-lg font-bold mb-4">Konfirmasi Hapus Kegiatan</h2>
            <p class="mb-4">Apakah Anda yakin ingin menghapus kegiatan <span id="namaKegiatanHapus"
                    class="font-semibold"></span> dari mitra ini?</p>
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
        // Function to show modal
        function showModal(modalId) {
            document.getElementById(modalId).classList.remove('hidden');
        }

        // Function to hide modal
        function hideModal(modalId) {
            document.getElementById(modalId).classList.add('hidden');
        }

        // Tambah Kegiatan functionality
        document.getElementById('btnTambahKegiatan')?.addEventListener('click', function() {
            const selectedKegiatan = document.getElementById('select-kegiatan').value;

            if (!selectedKegiatan) {
                showModal('modalNoSelectionTambah');
                return;
            }

            // If a kegiatan is selected, submit the form
            document.getElementById('tambahKegiatanForm').submit();
        });

        // Close No Selection Modal
        document.getElementById('btnCloseNoSelectionTambah')?.addEventListener('click', function() {
            hideModal('modalNoSelectionTambah');
        });

        // Hapus Kegiatan functionality
        document.querySelectorAll('.btnHapusKegiatan').forEach(button => {
            button.addEventListener('click', function() {
                const kegiatanId = this.getAttribute('data-kegiatan-id');
                const kegiatanNama = this.getAttribute('data-kegiatan-nama');

                // Set the form action
                const form = document.getElementById('formHapusKegiatan');
                form.action = "{{ route('mitra.kegiatan.destroy', [$mitra->id, 'kegiatan_id']) }}".replace(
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

        // Close modals when clicking outside
        document.querySelectorAll('.fixed').forEach(modal => {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    hideModal(this.id);
                }
            });
        });
    </script>
</x-app-layout>
