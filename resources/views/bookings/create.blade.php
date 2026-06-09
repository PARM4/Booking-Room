<x-app-layout>

    <div class="max-w-5xl mx-auto py-6 px-4">
        <div
            class="w-full bg-white rounded-3xl shadow-[0_15px_50px_-20px_rgba(0,0,0,0.06)] border border-slate-200/70 overflow-hidden">

            <div class="h-2 w-full bg-gradient-to-r from-blue-600 to-indigo-600"></div>

            <div class="p-6 md:p-10">
                <div class="mb-8 border-b border-slate-100 pb-6">
                    <h2 class="text-2xl font-black text-slate-800 tracking-tight">Formulir Peminjaman Ruangan</h2>
                    <p class="text-sm text-slate-400 mt-1">Silakan pilih ruangan, waktu, mata kuliah, serta dosen
                        pengampu yang sesuai.</p>
                </div>

                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl mb-4 text-sm">
                        <strong>Pendaftaran Gagal!</strong> Sila periksa kembali inputan Anda:
                        <ul class="list-disc pl-5 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('error'))
                    <div class="bg-amber-100 border border-amber-400 text-amber-700 px-4 py-3 rounded-xl mb-4 text-sm">
                        {!! session('error') !!}
                    </div>
                @endif

                <form action="{{ route('booking.store') }}" method="POST" class="space-y-8">
                    @csrf

                    <div class="bg-slate-50/50 p-6 rounded-2xl border border-slate-100/80 space-y-5">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-blue-600">1. Waktu & Lokasi Ruangan
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600">Pilih
                                    Ruangan</label>
                                <select name="name_room" required
                                    class="w-full text-sm font-medium text-slate-700 bg-white border border-slate-200 rounded-xl px-4 py-3.5 focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/5 transition-all">
                                    <option value="">-- Pilih Ruangan --</option>
                                    @foreach ($rooms as $room)
                                        <option value="{{ $room->name_room }}"
                                            {{ (old('name_room') ?? $selectedRoomId) == $room->name_room ? 'selected' : '' }}>
                                            {{ $room->name_room }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600">Tanggal
                                    Peminjaman</label>
                                <input type="date" name="date" required value="{{ old('date') }}"
                                    class="w-full text-sm font-medium text-slate-700 bg-white border border-slate-200 rounded-xl px-4 py-3 focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/5 transition-all">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2">
                            <div class="space-y-2">
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600">Jam
                                    Mulai</label>
                                <input type="time" name="start_time" required value="{{ old('start_time') }}"
                                    class="w-full text-sm font-medium text-slate-700 bg-white border border-slate-200 rounded-xl px-4 py-3 focus:outline-none focus:border-blue-500 transition-all">
                            </div>

                            <div class="space-y-2">
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600">Jam
                                    Selesai</label>
                                <input type="time" name="end_time" required value="{{ old('end_time') }}"
                                    class="w-full text-sm font-medium text-slate-700 bg-white border border-slate-200 rounded-xl px-4 py-3 focus:outline-none focus:border-blue-500 transition-all">
                            </div>
                        </div>
                    </div>

                    <div class="bg-slate-50/50 p-6 rounded-2xl border border-slate-100/80 space-y-6">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-indigo-600">2. Informasi Akademik
                        </h3>

                        <div class="space-y-2">
        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600">Mata Kuliah</label>
        <select name="kode_matkul" id="kode_matkul" required 
            class="w-full text-sm font-medium text-slate-700 bg-white border border-slate-200 rounded-xl px-4 py-3.5 focus:outline-none focus:border-indigo-500 transition-all">
            <option value="">-- Pilih Mata Kuliah --</option>
            @foreach ($matakuliahs as $matkul)
                <option value="{{ $matkul->kode_matkul }}">
                    {{ $matkul->kode_matkul }} - {{ $matkul->nama_matkul }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="space-y-2 mt-4">
    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600">Dosen Pengampu</label>
    <select name="dosen_id" id="dosen_id" required 
        class="w-full text-sm font-medium text-slate-700 bg-white border border-slate-200 rounded-xl px-4 py-3.5 focus:outline-none focus:border-indigo-500 transition-all">
        <option value="">-- Pilih Dosen --</option>
    </select>
</div>

                        <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-100">
                            <button type="button" onclick="window.history.back()"
                                class="py-3 px-6 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold uppercase tracking-wider rounded-xl transition-all">
                                Kembali
                            </button>
                            <button type="submit"
                                class="py-3 px-8 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-xs font-bold uppercase tracking-wider rounded-xl shadow-md transition-all">
                                Ajukan Peminjaman Ruangan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

<script>
    // Menjadikan data jadwal tetap dari Laravel menjadi array JSON di Javascript
    const daftarJadwal = @json($jadwalRutin);

    document.getElementById('kode_matkul').addEventListener('change', function() {
        const kodeMatkulTerpilih = this.value;
        const dosenSelect = document.getElementById('dosen_id'); // DISESUAIKAN KE dosen_id
        
        // Bersihkan isi dropdown dosen
        dosenSelect.innerHTML = '<option value="">-- Pilih Dosen --</option>';
        
        if (kodeMatkulTerpilih !== "") {
            // Cari data jadwal tetap yang memiliki kode_matkul yang sama
            const listJadwalCocok = daftarJadwal.filter(jadwal => jadwal.kode_matkul === kodeMatkulTerpilih);
            
            // Set untuk menyimpan nama dosen agar nama dosen tidak ikut duplikat
            let dosenDitambahkan = new Set();

            listJadwalCocok.forEach(jadwal => {
                // Cek Dosen 1
                if (jadwal.dosen1 && !dosenDitambahkan.has(jadwal.dosen1.nama_dosen)) {
                    let opt1 = document.createElement('option');
                    
                    // PERBAIKAN UTAMA: Mengisi value dengan ID angka database, bukan teks nama
                    opt1.value = jadwal.dosen1.id; 
                    opt1.textContent = jadwal.dosen1.nama_dosen;
                    dosenSelect.appendChild(opt1);
                    dosenDitambahkan.add(jadwal.dosen1.nama_dosen);
                }
                
                // Cek Dosen 2 (jika ada)
                if (jadwal.dosen2 && jadwal.dosen2.nama_dosen && !dosenDitambahkan.has(jadwal.dosen2.nama_dosen)) {
                    let opt2 = document.createElement('option');
                    
                    // PERBAIKAN UTAMA: Mengisi value dengan ID angka database, bukan teks nama
                    opt2.value = jadwal.dosen2.id; 
                    opt2.textContent = jadwal.dosen2.nama_dosen + " (Dosen Pendamping)";
                    dosenSelect.appendChild(opt2);
                    dosenDitambahkan.add(jadwal.dosen2.nama_dosen);
                }
            });

            // Jika setelah dicari ternyata mata kuliah tersebut belum diplot di jadwal tetap manapun
            if (dosenDitambahkan.size === 0) {
                let optKosong = document.createElement('option');
                optKosong.value = "";
                optKosong.textContent = "Belum ada plot dosen untuk matkul ini";
                optKosong.disabled = true;
                dosenSelect.appendChild(optKosong);
            }
        }
    });
</script>
</x-app-layout>