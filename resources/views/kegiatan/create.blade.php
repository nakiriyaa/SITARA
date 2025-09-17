<x-app-layout>
    <x-slot name="title">Tambah Kegiatan</x-slot>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Tambah Kegiatan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <form action="{{ route('kegiatan.store') }}" method="POST">
                        @csrf

                        <!-- Nama -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium">Nama Kegiatan</label>
                            <input type="text" name="nama" value="{{ old('nama') }}"
                                class="w-full mt-1 p-2 border rounded" required>
                            @error('nama')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Tanggal Mulai -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium">Tanggal Mulai</label>
                            <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}"
                                class="w-full mt-1 p-2 border rounded" required>
                            @error('tanggal_mulai')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Tanggal Selesai -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium">Tanggal Selesai</label>
                            <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}"
                                class="w-full mt-1 p-2 border rounded" required>
                            @error('tanggal_selesai')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Tombol -->
                        <div class="flex justify-end space-x-2 mt-4">
                            <a style="80px" href="{{ route('kegiatan.index') }}"
                                class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                                Batal
                            </a>
                            <button style="80px" type="submit" class="bg-blue-500 hover:bg-blue-700 text-white px-4 py-2 rounded">
                                Simpan
                            </button>
                        </div>
                </div>



                </form>

            </div>
        </div>
    </div>
    </div>

    <script>
        function mitraSelector(mitras) {
            return {
                mitras: mitras,
                search: '',
                selectedMitras: [],
                get filteredMitras() {
                    return this.mitras.filter(m => !this.selectedMitras.includes(m) &&
                        (m.nama.toLowerCase().includes(this.search.toLowerCase()) ||
                            m.sobat_id.toLowerCase().includes(this.search.toLowerCase()))
                    );
                },
                addMitra(mitra) {
                    this.selectedMitras.push(mitra);
                    this.search = '';
                },
                removeMitra(mitra) {
                    this.selectedMitras = this.selectedMitras.filter(m => m.id !== mitra.id);
                },
                clearAll() {
                    this.selectedMitras = [];
                }
            }
        }
    </script>
</x-app-layout>
