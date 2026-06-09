<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Tambah Jadwal Tetap') }}
                </h2>
                <p class="text-xs text-gray-400 mt-1">Sistem Alokasi Plotting Ruang dan Waktu Perkuliahan Semen Tonasa
                    Medical Center</p>
            </div>
            <a href="{{ route('staf.jadwal.index') }}"
                class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-600 text-xs font-bold rounded-xl uppercase tracking-wider transition">
                ← Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50/50 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            {{-- Alert Error jika Validasi Gagal --}}
            @if ($errors->any())
                <div
                    class="mb-6 p-4 bg-red-50 border border-red-200 text-red-600 rounded-xl text-xs font-bold shadow-xs">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white rounded-2xl border border-gray-100 p-8 shadow-xs">
                <form action="{{ route('staf.jadwal.store') }}" method="POST" class="space-y-6">
                    @csrf
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Mata Kuliah</label>
                    <select name="kode_matkul" id="add_kode_matkul" onchange="filterDosen()"
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                        <option value="">-- Pilih Mata Kuliah --</option>
                        @foreach ($daftar_pengampu as $item)
                            <option value="{{ $item->kode_matkul }}" data-dosen1="{{ $item->dosen1->nama_dosen ?? '' }}"
                                data-dosen2="{{ $item->dosen2->nama_dosen ?? '' }}">
                                {{ $item->matakuliah->nama_matkul }}
                            </option>
                        @endforeach
                    </select>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Dosen Pengampu</label>

                    <select name="dosen1_id" id="dosen1_id"
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                        <option value="">-- Pilih Dosen --</option>
                        @foreach ($dosens as $dosen)
                            <option value="{{ $dosen->id }}">{{ $dosen->nama_dosen }}</option>
                        @endforeach
                    </select>
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Kelas</label>
                        <input type="text" name="kelas" placeholder="Contoh: 2023 A"
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl" required>
                    </div>


                    {{-- Informasi Dosen Pengampu Terplot --}}


                    {{-- Pilihan Ruangan Kelas --}}
                    <div class="space-y-2">
                        <label for="add_name_room"
                            class="text-xs font-black text-gray-500 uppercase tracking-wider block">Pilih
                            Ruangan</label>
                        <select name="name_room" id="add_name_room" required
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-200 focus:border-indigo-500 focus:bg-white text-sm font-semibold rounded-xl text-gray-700 transition outline-none shadow-2xs cursor-pointer">
                            <option value="">-- Pilih Ruangan Kelas --</option>
                            @foreach ($rooms as $room)
                                <option value="{{ $room->name_room }}"
                                    {{ old('name_room') == $room->name_room ? 'selected' : '' }}>
                                    {{ $room->name_room }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Hari Pemakaian --}}
                    <div class="space-y-2">
                        <label for="add_hari"
                            class="text-xs font-black text-gray-500 uppercase tracking-wider block">Hari
                            Pelaksanaan</label>
                        <select name="hari" id="add_hari" required
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-200 focus:border-indigo-500 focus:bg-white text-sm font-semibold rounded-xl text-gray-700 transition outline-none shadow-2xs cursor-pointer">
                            <option value="">-- Pilih Hari --</option>
                            @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $h)
                                <option value="{{ $h }}" {{ old('hari') == $h ? 'selected' : '' }}>
                                    {{ $h }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Waktu Mulai & Selesai --}}
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label for="add_start_time"
                                class="text-xs font-black text-gray-500 uppercase tracking-wider block">Jam
                                Mulai</label>
                            <input type="time" name="start_time" id="add_start_time" required
                                value="{{ old('start_time') }}"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 text-sm font-semibold rounded-xl text-gray-700 focus:bg-white focus:border-indigo-500 outline-none transition">
                        </div>
                        <div class="space-y-2">
                            <label for="add_end_time"
                                class="text-xs font-black text-gray-500 uppercase tracking-wider block">Jam
                                Selesai</label>
                            <input type="time" name="end_time" id="add_end_time" required
                                value="{{ old('end_time') }}"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 text-sm font-semibold rounded-xl text-gray-700 focus:bg-white focus:border-indigo-500 outline-none transition">
                        </div>
                    </div>

                    {{-- Button Actions --}}
                    <div class="pt-6 border-t border-gray-100 flex justify-end gap-4">
                        <a href="{{ route('staf.jadwal.index') }}"
                            class="px-5 py-3 bg-gray-100 hover:bg-gray-200 text-gray-600 text-xs font-bold rounded-xl uppercase tracking-wider transition">
                            Batal
                        </a>
                        <button type="submit"
                            class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl uppercase tracking-wider transition shadow-md shadow-indigo-100">
                            Simpan Jadwal Baru
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>

    {{-- Script Otomatis Pendeteksi Dosen Khusus Halaman Tambah --}}
    <script>
        function filterDosen() {
            const select = document.getElementById('add_kode_matkul');
            const wrapper = document.getElementById('info_dosen_wrapper');
            const display = document.getElementById('nama_dosen_terpilih');

            // Ambil opsi yang terpilih
            const selected = select.options[select.selectedIndex];
            const d1 = selected.getAttribute('data-dosen1');
            const d2 = selected.getAttribute('data-dosen2');

            // Logika: Jika ada nilai (matkul terpilih), tampilkan kotak
            if (select.value !== "") {
                wrapper.classList.remove('hidden'); // Munculkan kotak
                let text = d1 || 'Dosen tidak tersedia';
                if (d2) text += " / " + d2;
                display.innerText = text;
            } else {
                wrapper.classList.add('hidden'); // Sembunyikan kotak
            }
        }
    </script>
</x-app-layout>
