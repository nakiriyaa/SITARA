<div class="mb-6" x-data="mitraSelectTable()">
    <form action="{{ route('kegiatan.mitra.store', $kegiatan->id) }}" method="POST" id="formTambahMitraTable">
        @csrf

        <label class="block text-sm font-medium mb-1">Tambah Mitra ke Kegiatan</label>

        <!-- Search Box -->
        <input type="text" placeholder="Cari nama atau Sobat ID..." x-model="search"
            class="w-full mt-1 p-2 border rounded mb-2">

        <!-- Scrollable Table -->
        <div class="border rounded max-h-64 overflow-y-auto overflow-x-auto bg-white dark:bg-gray-800">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-100 dark:bg-gray-700 sticky top-0">
                    <tr>
                        <th class="px-4 py-2 border text-center">Sobat ID</th>
                        <th class="px-4 py-2 border text-center">Nama</th>
                        <th class="px-4 py-2 border text-center">Posisi</th>
                        <th class="px-4 py-2 border text-center">Kecamatan</th>
                        <th class="px-4 py-2 border text-center">Hamil</th>
                        <th class="px-4 py-2 border text-center">
                            <input type="checkbox" :checked="allSelected" @change="toggleAll($event)">
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="mitra in filteredMitras()" :key="mitra.id">
                        <tr class="hover:bg-gray-100 dark:hover:bg-gray-700 cursor-pointer"
                            @click="toggleMitra(mitra.id)">
                            <td class="px-4 py-2 border" x-text="mitra.sobat_id"></td>
                            <td class="px-4 py-2 border" x-text="mitra.nama"></td>
                            <td class="px-4 py-2 border" x-text="mitra.posisi || '-'"></td>
                            <td class="px-4 py-2 border" x-text="mitra.kecamatan || '-'"></td>
                            <td class="px-4 py-2 border text-center" x-text="mitra.hamil"></td>
                            <td class="px-4 py-2 border text-center">
                                <input type="checkbox" :value="mitra.id" x-model="selectedMitra"
                                    class="pointer-events-none h-4 w-4">
                            </td>
                        </tr>
                    </template>
                    <template x-if="filteredMitras().length === 0">
                        <tr>
                            <td colspan="6" class="text-center px-4 py-2 text-gray-500">
                                Semua mitra sudah ikut kegiatan
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>


        <!-- Pilih Semua + Button Simpan -->
        <div class="flex justify-between items-center mt-2">
            <div></div>
            <div class="space-x-2">
                <a style="80px" href="{{ route('kegiatan.index') }}"
                    class="bg-gray-500 hover:bg-gray-600 text-white px-14 py-2.5 rounded">
                    Batal
                </a>
                <button type="submit" id="btnTambahMitra" style="width: 170px"
                    class="bg-green-500 hover:bg-green-700 text-white px-4 py-2 rounded">
                    Tambah Mitra
                </button>
            </div>
        </div>

        <!-- Hidden input untuk submit -->
        <template x-for="id in selectedMitra" :key="id">
            <input type="hidden" name="mitra_ids[]" :value="id">
        </template>
    </form>
</div>

<!-- Modal: tidak ada mitra dipilih -->
<div id="noMitraModal" class="fixed inset-0 hidden z-50 flex items-center justify-center bg-black bg-opacity-40">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg w-full max-w-md p-6">
        <h3 class="text-lg font-semibold mb-2 text-gray-900 dark:text-gray-100">Tidak ada mitra terpilih</h3>
        <p class="text-sm text-gray-700 dark:text-gray-300 mb-4">
            Silakan pilih minimal satu mitra sebelum menambahkan.
        </p>
        <div class="text-right">
            <button id="closeNoMitraModal" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
    function mitraSelectTable() {
        return {
            search: '',
            selectedMitra: [],
            mitras: @json($allMitras),
            kegiatanMitraIds: @json($kegiatan->mitras->pluck('id')),
            get allSelected() {
                const ids = this.filteredMitras().map(m => m.id);
                return ids.length > 0 && ids.every(id => this.selectedMitra.includes(id));
            },
            filteredMitras() {
                return this.mitras
                    .filter(m => !this.kegiatanMitraIds.includes(m.id))
                    .filter(m =>
                        m.nama.toLowerCase().includes(this.search.toLowerCase()) ||
                        m.sobat_id.toLowerCase().includes(this.search.toLowerCase())
                    );
            },
            toggleMitra(id) {
                if (this.selectedMitra.includes(id)) {
                    this.selectedMitra = this.selectedMitra.filter(i => i !== id);
                } else {
                    this.selectedMitra.push(id);
                }
            },
            toggleAll(event) {
                const checked = event.target.checked;
                const ids = this.filteredMitras().map(m => m.id);
                if (checked) {
                    this.selectedMitra = Array.from(new Set([...this.selectedMitra, ...ids]));
                } else {
                    this.selectedMitra = this.selectedMitra.filter(id => !ids.includes(id));
                }
            }
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('formTambahMitraTable');
        const modal = document.getElementById('noMitraModal');
        const closeBtn = document.getElementById('closeNoMitraModal');

        form.addEventListener('submit', function(e) {
            const selected = form.querySelectorAll('input[name="mitra_ids[]"]');
            if (selected.length === 0) {
                e.preventDefault();
                modal.classList.remove('hidden');
            }
        });

        closeBtn.addEventListener('click', () => {
            modal.classList.add('hidden');
        });
    });
</script>
