<x-app-layout>
    <x-slot name="title">Tambah Mitra</x-slot>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Tambah Mitra') }}
        </h2>
    </x-slot>

    <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

        {{-- Form Input Manual --}}
        <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-6">
            <h3 class="text-lg font-medium mb-4">Input Manual</h3>

            <form action="{{ route('mitra.store') }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    {{-- Sobat ID --}}
                    <div>
                        <label class="block font-medium">Sobat ID <span class="text-red-500">*</span></label>
                        <input type="text" name="sobat_id" value="{{ old('sobat_id') }}"
                            class="border rounded w-full p-2">
                        @error('sobat_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Nama --}}
                    <div>
                        <label class="block font-medium">Nama <span class="text-red-500">*</span></label>
                        <input type="text" name="nama" value="{{ old('nama') }}"
                            class="border rounded w-full p-2">
                        @error('nama')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label class="block font-medium">Email <span class="text-red-500">*</span></label>
                        <input type="email" name="email" value="{{ old('email') }}"
                            class="border rounded w-full p-2">
                        @error('email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Posisi --}}
                    <div>
                        <label class="block font-medium">Posisi <span class="text-red-500">*</span></label>
                        <select name="posisi_id" id="posisiSelect" class="border rounded w-full p-2">
                            <option value="">-- Pilih Posisi --</option>
                            @foreach ($posisis as $pos)
                                <option value="{{ $pos->id }}"
                                    {{ old('posisi_id') == $pos->id ? 'selected' : '' }}>
                                    {{ $pos->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('posisi_id')
                            <p class="text-red-500 text-sm mt-1">{{ 'Posisi wajib diisi' }}</p>
                        @enderror
                    </div>

                    {{-- Kecamatan --}}
                    <div>
                        <label class="block font-medium">Kecamatan <span class="text-red-500">*</span></label>
                        <select name="kecamatan_id" id="kecamatanSelect" class="border rounded w-full p-2">
                            <option value="">-- Pilih Kecamatan --</option>
                            @foreach ($kecamatans as $kec)
                                <option value="{{ $kec->id }}"
                                    {{ old('kecamatan_id') == $kec->id ? 'selected' : '' }}>
                                    {{ $kec->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('kecamatan_id')
                            <p class="text-red-500 text-sm mt-1">{{ 'Kecamatan wajib diisi' }}</p>
                        @enderror
                    </div>

                    {{-- Alamat --}}
                    <div>
                        <label class="block font-medium">Alamat <span class="text-red-500">*</span></label>
                        <input type="text" name="alamat" value="{{ old('alamat') }}"
                            class="border rounded w-full p-2">
                        @error('alamat')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Tanggal Lahir --}}
                    <div>
                        <label class="block font-medium">Tanggal Lahir <span class="text-red-500">*</span></label>
                        <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}"
                            class="border rounded w-full p-2">
                        @error('tanggal_lahir')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Hamil --}}
                    <div>
                        <label class="block font-medium">Hamil <span class="text-red-500">*</span></label>
                        <select name="hamil" class="border rounded w-full p-2">
                            <option value="">-- Pilih --</option>
                            <option value="Tidak" {{ old('hamil') == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                            <option value="Ya" {{ old('hamil') == 'Ya' ? 'selected' : '' }}>Ya</option>
                        </select>
                        @error('hamil')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <div class="mt-4 flex justify-end gap-2">
                    <a href="{{ route('mitra.index') }}"
                    class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">Batal</a>
                    <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Simpan</button>
                </div>
            </form>
        </div>

        {{-- Upload Excel --}}
        <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-6">
            <h3 class="text-lg font-medium mb-4">Upload Excel <span class="text-red-500">*</span></h3>

            <form action="{{ route('mitra.import') }}" method="POST" enctype="multipart/form-data" novalidate>
                @csrf
                    <div class="">
                        <input class="border w-full" type="file" name="file" accept=".xlsx,.xls,.csv" required>
                        @error('file')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mt-4 flex justify-end">
                        <button type="submit"
                            class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Upload</button>
                    </div>
            </form>
        </div>

    </div>

    {{-- Select2 --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.0/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#posisiSelect').select2({
                tags: true,
                placeholder: "-- Pilih Posisi --",
                width: '100%',
                createTag: function(params) {
                    return {
                        id: params.term,
                        text: params.term,
                        newOption: true
                    };
                },
                templateResult: function(data) {
                    return data.newOption ? data.text + " (baru)" : data.text;
                }
            });

            $('#kecamatanSelect').select2({
                tags: true,
                placeholder: "-- Pilih Kecamatan --",
                width: '100%',
                createTag: function(params) {
                    return {
                        id: params.term,
                        text: params.term,
                        newOption: true
                    };
                },
                templateResult: function(data) {
                    return data.newOption ? data.text + " (baru)" : data.text;
                }
            });
        });
    </script>
</x-app-layout>
