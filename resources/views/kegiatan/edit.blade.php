<x-app-layout>
    <x-slot name="title">Edit Kegiatan</x-slot>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Kegiatan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 flex flex-col lg:flex-row gap-6">

            <!-- Card kiri: Form edit kegiatan -->
            <div class="flex-1 bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-10">
                <form action="{{ route('kegiatan.update', $kegiatan->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Nama Kegiatan -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium">Nama Kegiatan</label>
                        <input type="text" name="nama" value="{{ old('nama', $kegiatan->nama) }}"
                            class="w-full mt-1 p-2 border rounded" required>
                    </div>

                    <!-- Tanggal Mulai -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium">Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai"
                            value="{{ old('tanggal_mulai', $kegiatan->tanggal_mulai) }}"
                            class="w-full mt-1 p-2 border rounded" required>
                    </div>

                    <!-- Tanggal Selesai -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium">Tanggal Selesai</label>
                        <input type="date" name="tanggal_selesai"
                            value="{{ old('tanggal_selesai', $kegiatan->tanggal_selesai) }}"
                            class="w-full mt-1 p-2 border rounded" required>
                    </div>

                    <!-- Tombol Submit -->
                    <div class="flex justify-end space-x-2">
                        <a style="80px" href="{{ route('kegiatan.index') }}"
                            class="bg-gray-500 hover:bg-gray-600 text-white px-12 py-2 rounded">
                            Batal
                        </a>
                        <button style="width: 170px" type="submit"
                            class="bg-blue-500 hover:bg-blue-700 text-white px-4 py-2 rounded">
                            Simpan Perubahan
                        </button>
                    </div>

                </form>


                {{-- Manajemen Mitra per Kegiatan --}}

                {{-- <h3 class="text-lg font-semibold mt-2">Manajemen Mitra</h3> --}}

                <!-- Subkomponen untuk tambah mitra -->
                {{-- @include('kegiatan.partials.add-mitra', [
                    'allMitras' => $allMitras,
                    'kegiatan' => $kegiatan,
                ]) --}}

                <!-- Subkomponen untuk tabel daftar mitra -->
                {{-- @include('kegiatan.partials.list-mitra', [
                    'kegiatan' => $kegiatan,
                ]) --}}
            </div>

        </div>
    </div>
</x-app-layout>
