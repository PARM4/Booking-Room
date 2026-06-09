<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Dosen;
use App\Models\JadwalTetap;
use App\Models\MataKuliah;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function create(Request $request) {
        $selectedRoomId = $request->query('name_room'); 
        $tanggal = $request->query('date');
        
        $rooms = Room::all(); 
        $matakuliahs = MataKuliah::all(); 

        // Pastikan relasi dosen1 dan dosen2 ikut ter-load ke dalam array
        $jadwalRutin = JadwalTetap::with(['dosen1', 'dosen2'])->get(); 

        return view('bookings.create', [
            'rooms'          => $rooms,
            'matakuliahs'    => $matakuliahs, 
            'jadwalRutin'    => $jadwalRutin, // Ini akan dibaca JavaScript
            'selectedRoomId' => $selectedRoomId,
            'date'           => $tanggal
        ]);
    }

    public function createBooking(Request $request) {
        $selectedRoomId = $request->query('name_room'); 
        $tanggal = $request->query('date');
        
        $rooms = Room::all(); 
        $matakuliahs = MataKuliah::all(); 
        $jadwalRutin = JadwalTetap::with(['dosen1', 'dosen2'])->get(); 

        return view('bookings.create', [
            'rooms'          => $rooms,
            'matakuliahs'    => $matakuliahs, 
            'jadwalRutin'    => $jadwalRutin, 
            'selectedRoomId' => $selectedRoomId,
            'date'           => $tanggal
        ]);
    }

    public function store(Request $request) {
    // Mengatur timezone ke WITA agar sinkron dengan komputer kamu
    date_default_timezone_set('Asia/Makassar');

    // 1. Validasi Input Form
    $validated = $request->validate([
        'name_room'   => 'required|exists:rooms,name_room',
        'date'        => 'required|date', 
        'start_time'  => 'required',
        'end_time'    => 'required',
        'kode_matkul' => 'required|exists:mata_kuliahs,kode_matkul',
        'dosen_id'    => 'required|exists:dosens,id',
    ]);

    $tanggalInput = $validated['date']; 
    $startBooking = \Carbon\Carbon::parse($tanggalInput . ' ' . $validated['start_time']);
    $endBooking   = \Carbon\Carbon::parse($tanggalInput . ' ' . $validated['end_time']);
    
    // Proteksi manual dari bentrok jam menit hari ini atau masa lalu
    if ($startBooking->isPast() && !$startBooking->isToday()) {
        return redirect()->back()->withInput()->with('error', 'Waktu peminjaman tidak boleh di masa lalu.');
    }
    
    // Deteksi Hari untuk Jadwal Tetap
    $hariInggris = \Carbon\Carbon::parse($tanggalInput)->format('l');
    $daftarHari  = [
        'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa', 
        'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'
    ];
    $hariInput = $daftarHari[$hariInggris];

    // =========================================================================
    // VALIDASI 1: CEK JADWAL KULIAH TETAP (KULIAH RUTIN)
    // =========================================================================
    // Dipastikan menggunakan 'matakuliah' sesuai nama relasi di Model JadwalTetap
    $jadwalTetapBentrok = JadwalTetap::with('matakuliah')
        ->where('name_room', $validated['name_room'])
        ->where('hari', $hariInput)
        ->get();

    foreach ($jadwalTetapBentrok as $jadwal) {
        $startJadwal = \Carbon\Carbon::parse($tanggalInput . ' ' . $jadwal->start_time);
        $endJadwal   = \Carbon\Carbon::parse($tanggalInput . ' ' . $jadwal->end_time);

        // Cek irisan waktu (Overlap)
        if ($startBooking->lt($endJadwal) && $endBooking->gt($startJadwal)) {
            // PERBAIKAN TYPO: diubah dari mata_kuliahs menjadi matakuliah
            $namaMatkul = $jadwal->matakuliah->nama_matkul ?? 'Mata Kuliah';
            $jamMulai   = \Carbon\Carbon::parse($jadwal->start_time)->format('H:i');
            $jamSelesai = \Carbon\Carbon::parse($jadwal->end_time)->format('H:i');

            return redirect()->back()->withInput()->with('error', 
                "Ruangan ini telah digunakan untuk kuliah <strong>{$namaMatkul}</strong> di jam {$jamMulai} - {$jamSelesai} WITA."
            );
        }
    }

    // =========================================================================
    // VALIDASI 2: CEK PEMINJAMAN USER LAIN
    // =========================================================================
    $bookingUserBentrok = Booking::with('user')
        ->where('name_room', $validated['name_room'])
        ->where('date', $tanggalInput) 
        ->whereIn('status', ['menunggu', 'disetujui'])
        ->get();

    foreach ($bookingUserBentrok as $booking) {
        $startExisting = \Carbon\Carbon::parse($booking->start_time);
        $endExisting   = \Carbon\Carbon::parse($booking->end_time);

        // Cek irisan waktu (Overlap)
        if ($startBooking->lt($endExisting) && $endBooking->gt($startExisting)) {
            $namaPeminjam = $booking->user->name ?? 'User Lain';
            $jamMulai     = \Carbon\Carbon::parse($booking->start_time)->format('H:i');
            $jamSelesai   = \Carbon\Carbon::parse($booking->end_time)->format('H:i');
            $namaLab      = $validated['name_room'];

            return redirect()->back()->withInput()->with('error', 
                "Ruangan <strong>{$namaLab}</strong> telah digunakan oleh <strong>{$namaPeminjam}</strong> di jam {$jamMulai} - {$jamSelesai} WITA."
            );
        }
    }

    // =========================================================================
    // PROSES SIMPAN
    // =========================================================================
    try {
        Booking::create([
            'user_id'     => auth()->id(), 
            'name_room'   => $validated['name_room'],
            'date'        => $tanggalInput, 
            'start_time'  => $startBooking->format('Y-m-d H:i:s'),
            'end_time'    => $endBooking->format('Y-m-d H:i:s'),
            'kode_matkul' => $validated['kode_matkul'],
            'dosen_id'    => $validated['dosen_id'], 
            'status'      => 'menunggu',
        ]);
            DashboardController::storeLog(
                auth()->id(),
                'Ajukan Booking Ruangan',
                'User mengajukan booking ruangan ' . $validated['name_room'] . ' pada tanggal ' . $tanggalInput
            );

        return redirect()->route('dashboard')->with('success', 'Permohonan booking ruangan berhasil diajukan!');

    } catch (\Exception $e) {
        return redirect()->back()->withInput()->with('error', 'Gagal menyimpan: ' . $e->getMessage());
    }
}

    public function showAvailableTime(Request $request, $id) {
        // 1. Ambil data ruangan berdasarkan ID dari URL
        $ruangan = Room::findOrFail($id);
        
        // 2. Ambil tanggal dari parameter URL (?tanggal=YYYY-MM-DD). 
        //    Jika baru pertama masuk (kosong), otomatis isi dengan tanggal hari ini.
        $tanggalInput = $request->input('date', date('Y-m-d'));
        
        // 3. Deteksi nama hari berdasarkan tanggal untuk mencari Jadwal Kuliah Rutin
        $hariInggris = Carbon::parse($tanggalInput)->format('l');
        $daftarHari = [
            'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa', 
            'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'
        ];
        $hariInput = $daftarHari[$hariInggris];

        // 4. Query ambil jadwal kuliah tetap (Rutin) di ruangan tersebut pada hari terdeteksi
        $jadwalRutin = JadwalTetap::with(['matakuliah', 'dosen1', 'dosen2'])
        ->where('name_room', $id)
        ->where('hari', $hariInput)
        ->get();

        // 5. Query ambil peminjaman dari user lain (Insidental) yang aktif pada tanggal tersebut
        $bookingUser = Booking::where('name_room', $id)
            ->where('date', $tanggalInput)
            ->whereIn('status', ['menunggu', 'disetujui'])
            ->orderBy('start_time', 'asc')
            ->get();

        // 6. Lempar semua data ke halaman cek jadwal (select_time.blade.php)
        return view('bookings.booking', [
            'ruangan' => $ruangan,
            'jadwalRutin' => $jadwalRutin,
            'bookingUser' => $bookingUser,
            'date' => $tanggalInput,
            'hari' => $hariInput
        ]);
    }

    
}
