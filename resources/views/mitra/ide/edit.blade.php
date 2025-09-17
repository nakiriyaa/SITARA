<x-app-layout>
    <x-slot name="title">Edit Mitra</x-slot>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Data Mitra') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="p-6">

                    <form method="POST" action="{{ route('mitra.update', $mitra->id) }}">
                        @csrf
                        @method('PUT')

                        {{-- Sobat ID (readonly) --}}
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Sobat ID</label>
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
                            <select name="posisi" id="posisiSelect"
                                class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-900 dark:text-gray-100">
                                <option value="">-- Pilih Posisi --</option>
                                <option value="Kader" @selected(old('posisi', $mitra->posisi) == 'Kader')>Kader</option>
                                <option value="Bidan" @selected(old('posisi', $mitra->posisi) == 'Bidan')>Bidan</option>
                                <option value="Dokter" @selected(old('posisi', $mitra->posisi) == 'Dokter')>Dokter</option>
                                <option value="new">+ Tambah Baru</option>
                            </select>
                            <input type="text" name="posisi_baru" id="posisiBaru" placeholder="Masukkan posisi baru"
                                class="mt-2 block w-full rounded-md border-gray-300 dark:border-gray-700 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-900 dark:text-gray-100 hidden">
                        </div>

                        {{-- Kecamatan --}}
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Kecamatan</label>
                            <select name="kecamatan" id="kecamatanSelect"
                                class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-900 dark:text-gray-100">
                                <option value="">-- Pilih Kecamatan --</option>
                                <option value="Kecamatan A" @selected(old('kecamatan', $mitra->kecamatan) == 'Kecamatan A')>Kecamatan A</option>
                                <option value="Kecamatan B" @selected(old('kecamatan', $mitra->kecamatan) == 'Kecamatan B')>Kecamatan B</option>
                                <option value="new">+ Tambah Baru</option>
                            </select>
                            <input type="text" name="kecamatan_baru" id="kecamatanBaru"
                                placeholder="Masukkan kecamatan baru"
                                class="mt-2 block w-full rounded-md border-gray-300 dark:border-gray-700 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-900 dark:text-gray-100 hidden">
                        </div>

                        <script>
                            // Tampilkan input baru jika pilih 'new'
                            document.getElementById('posisiSelect').addEventListener('change', function() {
                                const input = document.getElementById('posisiBaru');
                                if (this.value === 'new') {
                                    input.classList.remove('hidden');
                                } else {
                                    input.classList.add('hidden');
                                    input.value = '';
                                }
                            });

                            document.getElementById('kecamatanSelect').addEventListener('change', function() {
                                const input = document.getElementById('kecamatanBaru');
                                if (this.value === 'new') {
                                    input.classList.remove('hidden');
                                } else {
                                    input.classList.add('hidden');
                                    input.value = '';
                                }
                            });
                        </script>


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
                                bg-indigo-600 text-white
                                hover:bg-indigo-700">
                                Simpan
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
