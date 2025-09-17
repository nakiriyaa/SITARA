<div>
    <!-- ================== MITRA YANG BELUM JOIN ================== -->
    <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-6">

        <div class="flex justify-between">
            <h3 class="text-lg font-bold mt-2">Tambah Mitra ke Kegiatan</h3>

            <div class="flex items-center space-x-2 mb-2">
                <button wire:click="$refresh"
                    class="h-10 px-4 text-sm bg-gray-500 text-white rounded-md hover:bg-gray-600 flex items-center">
                    Reset
                </button>

                <!-- Filter -->
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" type="button"
                        class="h-10 px-4 text-sm bg-blue-600 text-white rounded-md hover:bg-blue-700 flex items-center">
                        Filter
                    </button>

                    <div x-show="open" @click.outside="open = false"
                        class="absolute mt-2 w-72 bg-white dark:bg-gray-800 shadow-lg rounded-md p-4 z-10">
                        <div class="space-y-3">
                            <select wire:model="addPosisi" class="border-gray-300 rounded-md shadow-sm w-full">
                                <option value="">-- Semua Posisi --</option>
                                @foreach ($posisis as $p)
                                    <option value="{{ $p->id }}">{{ $p->nama }}</option>
                                @endforeach
                            </select>

                            <select wire:model="addKecamatan" class="border-gray-300 rounded-md shadow-sm w-full">
                                <option value="">-- Semua Kecamatan --</option>
                                @foreach ($kecamatans as $k)
                                    <option value="{{ $k->id }}">{{ $k->nama }}</option>
                                @endforeach
                            </select>

                            <select wire:model="addHamil" class="border-gray-300 rounded-md shadow-sm w-full">
                                <option value="">-- Semua Status Hamil --</option>
                                <option value="1">Ya</option>
                                <option value="0">Tidak</option>
                            </select>

                            <div class="flex justify-end">
                                <button @click.prevent="open = false"
                                    class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                                    Terapkan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Search Mitra Belum Join -->
                <input type="text" wire:model.debounce.500ms="addSearch" placeholder="Cari nama / SOBAT ID"
                    class="h-10 px-3 text-sm border-gray-300 rounded-l-md shadow-sm">
            </div>
        </div>

        <!-- Form Add -->
        <form wire:submit.prevent="addSelectedMitras">
            <table class="min-w-full border border-gray-300 mt-2">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-3 py-2">SOBAT ID</th>
                        <th class="px-3 py-2">Nama</th>
                        <th class="px-3 py-2">Posisi</th>
                        <th class="px-3 py-2">Kecamatan</th>
                        <th class="px-3 py-2">Hamil</th>
                        <th class="px-3 py-2">
                            <input type="checkbox" wire:click="$emit('toggleSelectAllNotJoined')">
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($notJoinedMitras as $m)
                        <tr class="border-t">
                            <td class="px-3 py-2">{{ $m->sobat_id }}</td>
                            <td class="px-3 py-2">{{ $m->nama }}</td>
                            <td class="px-3 py-2">{{ $m->posisi->nama ?? '-' }}</td>
                            <td class="px-3 py-2">{{ $m->kecamatan->nama ?? '-' }}</td>
                            <td class="px-3 py-2">{{ $m->hamil }}</td>
                            <td class="px-3 py-2 text-center">
                                <input type="checkbox" wire:model="selectedNotJoined" value="{{ $m->id }}">
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-3">Tidak ada mitra tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-3 flex justify-end">
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                    Tambah Terpilih
                </button>
            </div>

            <div class="mt-3">{{ $notJoinedMitras->links() }}</div>
        </form>

        <hr class="mt-6">

        <!-- ================== MITRA YANG SUDAH JOIN ================== -->
        <div class="flex justify-between mt-2">
            <h3 class="text-lg font-bold mt-2">Mitra yang Sudah Join</h3>

            <div class="flex items-center space-x-2 mb-2">
                <button wire:click="$refresh"
                    class="h-10 px-4 text-sm bg-gray-500 text-white rounded-md hover:bg-gray-600 flex items-center">
                    Reset
                </button>

                <!-- Filter -->
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" type="button"
                        class="h-10 px-4 text-sm bg-blue-600 text-white rounded-md hover:bg-blue-700 flex items-center">
                        Filter
                    </button>

                    <div x-show="open" @click.outside="open = false"
                        class="absolute mt-2 w-72 bg-white dark:bg-gray-800 shadow-lg rounded-md p-4 z-10">
                        <div class="space-y-3">
                            <select wire:model="posisi" class="border-gray-300 rounded-md shadow-sm w-full">
                                <option value="">-- Semua Posisi --</option>
                                @foreach ($posisis as $p)
                                    <option value="{{ $p->id }}">{{ $p->nama }}</option>
                                @endforeach
                            </select>

                            <select wire:model="kecamatan" class="border-gray-300 rounded-md shadow-sm w-full">
                                <option value="">-- Semua Kecamatan --</option>
                                @foreach ($kecamatans as $k)
                                    <option value="{{ $k->id }}">{{ $k->nama }}</option>
                                @endforeach
                            </select>

                            <select wire:model="hamil" class="border-gray-300 rounded-md shadow-sm w-full">
                                <option value="">-- Semua Status Hamil --</option>
                                <option value="1">Ya</option>
                                <option value="0">Tidak</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Search Mitra Sudah Join -->
                <input type="text" wire:model.debounce.500ms="search" placeholder="Cari nama / SOBAT ID"
                    class="h-10 px-3 text-sm border-gray-300 rounded-l-md shadow-sm">
            </div>
        </div>

        <form wire:submit.prevent="deleteSelectedMitras">
            <table class="min-w-full border border-gray-300 mt-2">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-3 py-2">SOBAT ID</th>
                        <th class="px-3 py-2">Nama</th>
                        <th class="px-3 py-2">Posisi</th>
                        <th class="px-3 py-2">Kecamatan</th>
                        <th class="px-3 py-2">Hamil</th>
                        <th class="px-3 py-2">
                            <input type="checkbox" wire:click="$emit('toggleSelectAllJoined')">
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($mitras as $m)
                        <tr class="border-t">
                            <td class="px-3 py-2">{{ $m->sobat_id }}</td>
                            <td class="px-3 py-2">{{ $m->nama }}</td>
                            <td class="px-3 py-2">{{ $m->posisi->nama ?? '-' }}</td>
                            <td class="px-3 py-2">{{ $m->kecamatan->nama ?? '-' }}</td>
                            <td class="px-3 py-2">{{ $m->hamil }}</td>
                            <td class="px-3 py-2 text-center">
                                <input type="checkbox" wire:model="selectedJoined" value="{{ $m->id }}">
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-3">Belum ada mitra.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="my-2 flex justify-between">
                <button type="submit" wire:click="deleteAll"
                    class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                    Hapus Semua
                </button>
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                    Hapus Terpilih
                </button>
            </div>

            <div class="mt-3">{{ $mitras->links() }}</div>
        </form>
    </div>
</div>
