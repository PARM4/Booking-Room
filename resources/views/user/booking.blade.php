<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Peminjaman Ruangan</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js CDN (Wajib untuk interaksi drop-down Dosen) -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-50 font-sans antialiased min-h-screen flex items-center justify-center p-4">

    <!-- Wrapper Utama dengan State Alpine.js -->
    <div x-data="{ dosen1: '', dosen2: '' }" class="w-full max-w-lg bg-white rounded-2xl shadow-xl border border-gray-100 p-6 md:p-8">
        
        <!-- Header Form -->
        <div class="mb-8 text-center">
            <h2 class="text-2xl font-bold text-gray-800 tracking-tight">Peminjaman Ruangan</h2>
            <p class="text-sm text-gray-500 mt-1">Silakan isi formulir di bawah untuk jadwal perkuliahan</p>
        </div>

        <!-- Alert Error/Sukses (Jika ada) -->
        @if(session('error'))
            <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-r-xl text-xs font-semibold text-red-700">
                {{ session('error') }}
            </div>
        @endif

        @if(session('block_error'))
            <div class="mb-6 p-4 bg-orange-50 border-l-4 border-orange-500 rounded-r-xl text-xs font-semibold text-orange-700">
                {{ session('block_error.message') }}
            </div>
        @endif

        <!-- Form Pengajuan -->
        <form action="/booking-room" method="POST" class="space-y-5">
            @csrf

            <!-- 1. PILIHAN RUANGAN -->
            <div>
                <label class="block text-[11px] font-black uppercase text-gray-500 tracking-wider mb-2">Pilih Ruangan</label>
                <select name="room_id" required 
                        class="w-full text-sm font-medium text-gray-700 bg-gray-50 border border-gray-200 rounded-xl p-3 focus:outline-none focus:border-blue-500 focus:bg-white transition-all">
                    <option value="">-- Pilih Ruangan / Lab --</option>
                    @foreach($rooms as $room)
                        <option value="{{ $room->nama_room }}" {{ old('nama_room') == $room->nama_room ? 'selected' : '' }}>
                            {{ $room->name_room }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- 2. PILIHAN TANGGAL -->
            <div>
                <label class="block text-[11px] font-black uppercase text-gray-500 tracking-wider mb-2">Tanggal Peminjaman</label>
                <input type="date" name="date" required value="{{ old('date') }}"
                       class="w-full text-sm font-medium text-gray-700 bg-gray-50 border border-gray-200 rounded-xl p-3 focus:outline-none focus:border-blue-500 focus:bg-white transition-all">
            </div>

            <!-- 3. PILIHAN WAKTU (GRID 2 KOLOM) -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-[11px] font-black uppercase text-gray-500 tracking-wider mb-2">Jam Mulai</label>
                    <input type="time" name="start_time" required value="{{ old('start_time') }}"
                           class="w-full text-sm font-medium text-gray-700 bg-gray-50 border border-gray-200 rounded-xl p-3 focus:outline-none focus:border-blue-500 focus:bg-white transition-all">
                </div>
                <div>
                    <label class="block text-[11px] font-black uppercase text-gray-500 tracking-wider mb-2">Jam Selesai</label>
                    <input type="time" name="end_time" required value="{{ old('end_time') }}"
                           class="w-full text-sm font-medium text-gray-700 bg-gray-50 border border-gray-200 rounded-xl p-3 focus:outline-none focus:border-blue-500 focus:bg-white transition-all">
                </div>
            </div>

            <!-- 4. DROP-DOWN MATA KULIAH -->
            <div>
                <label class="block text-[11px] font-black uppercase text-gray-500 tracking-wider mb-2">Mata Kuliah</label>
                <select name="kode_matkul" required 
                        class="w-full text-sm font-medium text-gray-700 bg-gray-50 border border-gray-200 rounded-xl p-3 focus:outline-none focus:border-blue-500 focus:bg-white transition-all"
                        @change="
                            dosen1 = $event.target.options[$event.target.selectedIndex].getAttribute('data-dosen1') || '';
                            dosen2 = $event.target.options[$event.target.selectedIndex].getAttribute('data-dosen2') || '';
                        ">
                    <option value="">-- Pilih Mata Kuliah --</option>
                    @foreach($matakuliahs as $matkul)
                        <option value="{{ $matkul->kode_matkul }}" 
                                data-dosen1="{{ $matkul->dosen1 }}"
                                data-dosen2="{{ $matkul->dosen2 }}"
                                {{ old('kode_matkul') == $matkul->kode_matkul ? 'selected' : '' }}>
                            {{ $matkul->kode_matkul }} - {{ $matkul->nama_matkul }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- 5. TAMPILAN TIM DOSEN (OTOMATIS BERUBAH) -->
            <div class="bg-blue-50/50 border border-blue-100 rounded-2xl p-4 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-black uppercase text-blue-600 tracking-wider">Dosen Pengampu Resmi</span>
                    <span class="text-[10px] bg-blue-100 text-blue-700 font-bold px-2 py-0.5 rounded-full">Team Teaching</span>
                </div>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs text-gray-700">
                    <!-- Slot Dosen 1 -->
                    <div class="p-3 bg-white rounded-xl border border-gray-100 shadow-2xs">
                        <p class="text-[10px] text-gray-400 font-semibold mb-0.5">Pertemuan 1 - 8</p>
                        <p class="font-bold text-gray-800" x-text="dosen1 ? dosen1 : '—'"></p>
                    </div>

                    <!-- Slot Dosen 2 -->
                    <div class="p-3 bg-white rounded-xl border border-gray-100 shadow-2xs">
                        <p class="text-[10px] text-gray-400 font-semibold mb-0.5">Pertemuan 9 - UAS</p>
                        <p class="font-bold text-gray-800" x-text="dosen2 ? dosen2 : '—'"></p>
                    </div>
                </div>
            </div>

            <!-- BUTTON SUBMIT -->
            <div class="pt-2">
                <button type="submit" 
                        class="w-full py-3.5 px-4 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold uppercase tracking-wider rounded-xl shadow-md hover:shadow-lg transition-all transform active:scale-[0.98]">
                    Ajukan Peminjaman Ruangan
                </button>
            </div>
        </form>
    </div>

</body>
</html>