<div id="editJadwalModal"
    class="fixed inset-0 z-50 hidden bg-gray-900/60 backdrop-blur-xs flex items-center justify-center p-4 transition-all duration-300">

    <div
        class="relative bg-white w-full max-w-md rounded-2xl shadow-xl border border-gray-100 transform scale-95 opacity-0 transition-all duration-300 dynamic-edit-jadwal-content p-6">

        <div class="flex justify-between items-center pb-4 border-b border-gray-100 mb-4">
            <h3 class="text-sm font-black text-gray-800 uppercase tracking-wider">Ubah Jadwal Tetap</h3>
            <button type="button" onclick="closeEditJadwalModal()"
                class="text-gray-400 hover:text-gray-600 transition">✕</button>
        </div>


        <form id="editJadwalForm" action="" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            {{-- Mata Kuliah --}}
            <div>
                <label class="block mb-2 text-xs font-bold text-gray-600 uppercase">
                    Mata Kuliah
                </label>

                <select name="kode_matkul" id="edit_kode_matkul" required
                    class="w-full px-4 py-3 border rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">

                    <option value="">Pilih Mata Kuliah</option>

                    @foreach ($mata_kuliahs as $mk)
                        <option value="{{ $mk->kode_matkul }}">
                            {{ $mk->kode_matkul }} - {{ $mk->nama_matkul }}
                        </option>
                    @endforeach

                </select>
            </div>

            {{-- Ruangan --}}
            <div>
                <label class="block mb-2 text-xs font-bold text-gray-600 uppercase">
                    Ruangan
                </label>

                <select name="name_room" id="edit_name_room" required
                    class="w-full px-4 py-3 border rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">

                    <option value="">Pilih Ruangan</option>

                    @foreach ($rooms as $room)
                        <option value="{{ $room->name_room }}">
                            {{ $room->name_room }}
                        </option>
                    @endforeach

                </select>
            </div>

            {{-- Kelas --}}
            <div>
                <label class="block mb-2 text-xs font-bold text-gray-600 uppercase">
                    Kelas
                </label>

                <input type="text" name="kelas" id="edit_kelas" required
                    class="w-full px-4 py-3 border rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            {{-- Hari --}}
            <div>
                <label class="block mb-2 text-xs font-bold text-gray-600 uppercase">
                    Hari
                </label>

                <select name="hari" id="edit_hari" required
                    class="w-full px-4 py-3 border rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">

                    <option value="">Pilih Hari</option>
                    <option value="Senin">Senin</option>
                    <option value="Selasa">Selasa</option>
                    <option value="Rabu">Rabu</option>
                    <option value="Kamis">Kamis</option>
                    <option value="Jumat">Jumat</option>
                    <option value="Sabtu">Sabtu</option>
                </select>
            </div>

            {{-- Jam --}}
            <div class="grid grid-cols-2 gap-4">

                <div>
                    <label class="block mb-2 text-xs font-bold text-gray-600 uppercase">
                        Jam Mulai
                    </label>

                    <input type="time" name="start_time" id="edit_start_time" required
                        class="w-full px-4 py-3 border rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <div>
                    <label class="block mb-2 text-xs font-bold text-gray-600 uppercase">
                        Jam Selesai
                    </label>

                    <input type="time" name="end_time" id="edit_end_time" required
                        class="w-full px-4 py-3 border rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>

            </div>

            {{-- Dosen 1 --}}
            <div>
                <label class="block mb-2 text-xs font-bold text-gray-600 uppercase">
                    Dosen Pengampu 1
                </label>

                <select name="dosen1_id" id="edit_dosen1" required>
                    @foreach ($dosens as $dosen)
                        <option value="{{ $dosen->id }}">
                            {{ $dosen->nama_dosen }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Dosen 2 --}}
            <div>
                <label class="block mb-2 text-xs font-bold text-gray-600 uppercase">
                    Dosen Pengampu 2
                </label>

                <select name="dosen2_id" id="edit_dosen2" required>
                    @foreach ($dosens as $dosen)
                        <option value="{{ $dosen->id }}">
                            {{ $dosen->nama_dosen }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Tombol --}}
            <div class="flex justify-end gap-3 pt-4 border-t">

                <button type="button" onclick="closeEditJadwalModal()"
                    class="px-5 py-3 bg-gray-200 hover:bg-gray-300 rounded-xl font-semibold">

                    Batal

                </button>

                <button type="submit"
                    class="px-5 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-semibold">

                    Simpan Perubahan

                </button>

            </div>
        </form>


    </div>
</div>

<script>
    // 1. Fungsi Utama Mengisi Form Secara Instan Saat Tombol Edit di Klik
    function openEditJadwalModal(
        id,
        room,
        kelas,
        hari,
        start,
        end,
        matkul,
        dosen1,
        dosen2
    ) {
        const form = document.getElementById('editJadwalForm');
        if (form) {
            // Gunakan path absolut yang jelas menuju route update Laravel Anda
            form.action = '/staf/jadwal/' + id + '/update';

console.log(form.action);
        }

        // Ambil Elemen Form Inputan
        const inputMatkul = document.getElementById('edit_kode_matkul');
        const inputRoom = document.getElementById('edit_name_room');
        const inputHari = document.getElementById('edit_hari');
        const inputKelas = document.getElementById('edit_kelas');
        const inputDosen1 = document.getElementById('edit_dosen1');
        const inputDosen2 = document.getElementById('edit_dosen2');

        // Bersihkan parameter input
        matkul = matkul ? matkul.trim() : '';
        room = room ? room.trim() : '';
        hari = hari ? hari.trim() : '';

        // Suntikkan isi variabel data lama ke form select
        // isi data form
        if (inputMatkul) inputMatkul.value = matkul;
        if (inputRoom) inputRoom.value = room;
        if (inputHari) inputHari.value = hari;

        if (inputKelas) {
            inputKelas.value = kelas;
        }

        if (inputDosen1) {
            inputDosen1.value = dosen1;
        }

        if (inputDosen2) {
            inputDosen2.value = dosen2;
        }

        // SINKRONISASI EVALUASI (Jika value biasa gagal set, kita paksa cari lewat loop option)
        if (inputMatkul && inputMatkul.value === "") {
            for (let option of inputMatkul.options) {
                if (option.value.trim() === matkul) {
                    inputMatkul.value = option.value;
                    break;
                }
            }
        }
        if (inputRoom && inputRoom.value === "") {
            for (let option of inputRoom.options) {
                if (option.value.trim() === room) {
                    inputRoom.value = option.value;
                    break;
                }
            }
        }
        if (inputHari && inputHari.value === "") {
            for (let option of inputHari.options) {
                if (option.value.trim() === hari) {
                    inputHari.value = option.value;
                    break;
                }
            }
        }

        // Set Waktu Mulai & Selesai
        const inputStart = document.getElementById('edit_start_time');
        const inputEnd = document.getElementById('edit_end_time');

        if (inputStart && start) inputStart.value = start.substring(0, 5);
        if (inputEnd && end) inputEnd.value = end.substring(0, 5);

        // Jalankan otomatisasi update box info dosen pengampu sesuai matkul yang terpilih
        tampilkanDosenOtomatis();

        // Trigger Animasi Kemunculan Modal
        const modal = document.getElementById('editJadwalModal');
        const content = modal.querySelector('.dynamic-edit-jadwal-content');

        modal.classList.remove('hidden');
        modal.classList.add('flex');

        setTimeout(() => {
            content.classList.remove('scale-95', 'opacity-0');
            content.classList.add('scale-100', 'opacity-100');
        }, 10);
    }

    // 2. Fitur Otomatisasi Mengubah Informasi Dosen secara Real-time saat Select Matkul Berganti
    function tampilkanDosenOtomatis() {
        const selectMatkul = document.getElementById('edit_kode_matkul');
        if (!selectMatkul || selectMatkul.selectedIndex === -1) return;

        const selectedOption = selectMatkul.options[selectMatkul.selectedIndex];

        const textDosen1 = document.getElementById('text_info_dosen1');
        const textDosen2 = document.getElementById('text_info_dosen2');
        const boxDosen2 = document.getElementById('box_info_dosen2');
        const wrapperInfo = document.getElementById('wrapper_info_dosen');

        if (selectMatkul.value !== "") {
            let d1 = selectedOption.getAttribute('data-dosen1');
            let d2 = selectedOption.getAttribute('data-dosen2');

            if (wrapperInfo) {
                wrapperInfo.classList.remove('hidden');
                wrapperInfo.classList.add('grid');
            }

            if (textDosen1) {
                textDosen1.innerText = (d1 && d1 !== "null" && d1.trim() !== "") ? d1 : 'Belum Diplot';
            }

            if (d2 && d2 !== "null" && d2.trim() !== "") {
                if (boxDosen2) boxDosen2.classList.remove('hidden');
                if (textDosen2) textDosen2.innerText = d2;
            } else {
                if (boxDosen2) boxDosen2.classList.add('hidden');
                if (textDosen2) textDosen2.innerText = "";
            }
        } else {
            if (wrapperInfo) {
                wrapperInfo.classList.remove('grid');
                wrapperInfo.classList.add('hidden');
            }
        }
    }

    // 3. Menutup Modal dengan Efek Animasi Transisi Halus Keluar
    function closeEditJadwalModal() {
        const modal = document.getElementById('editJadwalModal');
        const content = modal.querySelector('.dynamic-edit-jadwal-content');

        if (content) {
            content.classList.remove('scale-100', 'opacity-100');
            content.classList.add('scale-95', 'opacity-0');
        }

        setTimeout(() => {
            modal.classList.remove('flex');
            modal.classList.add('hidden');
        }, 150);
    }
</script>
