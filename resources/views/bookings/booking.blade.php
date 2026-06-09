<x-app-layout>
<div class="w-full px-6 py-6 bg-gray-50 min-h-screen">
    
    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Status Penggunaan {{ $ruangan->name_room }}</h2>
            <p class="text-sm text-gray-500 mt-1">Silakan cek ketersediaan jam pada tanggal yang Anda inginkan.</p>
        </div>
        <a href="/dashboard" class="inline-flex items-center justify-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-semibold text-gray-700 bg-white hover:bg-gray-50 transition shadow-sm">
            Kembali
        </a>
    </div>

    <!-- ========================================================================= -->
    <!-- FORM 1: KHUSUS REFRESH JADWAL (Diberi id="formFilterTanggal")              -->
    <!-- ========================================================================= -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        
        <form id="formFilterTanggal" action="{{ route('booking.ruangan', $ruangan->name_room) }}" method="GET" class="flex items-center gap-3 m-0">
            <label for="date" class="text-sm font-semibold text-gray-700">Cek Tanggal Peminjaman:</label>
            
            <!-- JavaScript diubah menjadi document.getElementById(...).submit() agar spesifik -->
            <input type="date" id="date" name="date" 
                   class="rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" 
                   value="{{ $date }}" 
                   onchange="document.getElementById('formFilterTanggal').submit()">
        </form>
        
        <div class="text-sm font-medium text-gray-600 bg-blue-50 px-4 py-2 rounded-lg border border-blue-100 flex items-center gap-1.5">
            <span>📅 Hari terdeteksi:</span>
            <span class="font-bold text-blue-700">{{ $hari }}</span>
        </div>

    </div>
    <!-- ========================================================================= -->


    <!-- TEMPAT MENAMPILKAN JAM SIBUK -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
        <h3 class="text-base font-bold text-gray-700 mb-4 flex items-center gap-2">
            <span class="w-2 h-4 bg-red-500 rounded-full"></span> Daftar Jam Terpakai Pada Hari {{ $hari }}
        </h3>

        @if($jadwalRutin->isEmpty() && $bookingUser->isEmpty())
            <div class="text-center py-10 border-2 border-dashed border-gray-200 rounded-xl bg-gray-50/50">
                <p class="text-gray-500 text-sm font-medium">🎉 Ruangan ini kosong sepanjang hari {{ $hari }}!</p>
                <p class="text-gray-400 text-xs mt-1">Tidak ada jadwal kuliah tetap maupun peminjaman lain.</p>
            </div>
        @else
            <div class="grid grid-cols-1 gap-3">
                {{-- Loop Jadwal Kuliah Rutin --}}
                @foreach($jadwalRutin as $jt)
                    <div class="flex items-center justify-between p-4 bg-amber-50 rounded-xl border border-amber-100 shadow-sm">
                        <span class="text-sm font-bold text-amber-950">
                            ⏳ {{ date('H:i', strtotime($jt->start_time)) }} - {{ date('H:i', strtotime($jt->end_time)) }} &nbsp;&bull;&nbsp; Matakuliah Rutin: <span class="font-extrabold">{{ $jt->matakuliah->nama_matkul ?? $jt->kode_matkul }}</span>
                        </span>
                    </div>
                @endforeach

                {{-- Loop Booking User Lain --}}
                @foreach($bookingUser as $b)
                    <div class="flex items-center justify-between p-4 bg-blue-50 rounded-xl border border-red-100 shadow-sm">
                        <span class="text-sm font-bold text-red-950">
                            🕒 {{ date('H:i', strtotime($b->start_time)) }} - {{ date('H:i', strtotime($b->end_time)) }} &nbsp;&bull;&nbsp; Sudah Dibooking User Lain
                        </span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>


    <!-- ========================================================================= -->
    <!-- FORM 2: KHUSUS TOMBOL LANJUT KE FORMULIR (Diberi id="formLanjutBooking")   -->
    <!-- ========================================================================= -->
    <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-xl p-6 flex flex-col sm:flex-row items-center justify-between gap-4 shadow-md text-white">
        <div>
            <h4 class="text-lg font-bold">Siap melakukan peminjaman ruangan?</h4>
            <p class="text-sm text-blue-100 mt-0.5">Silakan klik tombol di samping untuk mengisi detail jam peminjaman Anda.</p>
        </div>
        
        <form id="formLanjutBooking" action="{{ route('booking.form') }}" method="GET" class="w-full sm:w-auto m-0">
            <input type="hidden" name="name_room" value="{{ $ruangan->name_room }}">
            <input type="hidden" name="date" value="{{ $date }}">
            <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center bg-white hover:bg-gray-100 text-blue-700 font-bold py-3 px-6 rounded-lg transition shadow text-sm">
                Lanjut ke Pengisian Booking ➔
            </button>
        </form>
    </div>
    <!-- ========================================================================= -->

</div>
</x-app-layout>