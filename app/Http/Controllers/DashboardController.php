<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Booking;
use App\Models\JadwalTetap;
use App\Models\Room;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index() {
        // 1. Inisialisasi waktu sekarang
        $now = Carbon::now();
        $today = Carbon::today();
        $hariIni = $today->translatedFormat('l');

        // 2. Ambil rentang waktu 7 hari terakhir secara dinamis untuk Chart.js
        $days = [];
        $bookingCounts = []; 

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $days[] = $date->translatedFormat('d M');
            $bookingCounts[] = \App\Models\Booking::where('date', $date->toDateString())->count();
        }
        // 3. HITUNG OKUPANSI GEDUNG TEORI
        $totalTeori = \App\Models\Room::where('type', 'Kelas')->count();
        $totalLab = \App\Models\Room::where('type', 'lab')->count();
        
        // 5. AMBIL DATA RINGKASAN STATISTIK
        $totalPengguna     = \App\Models\User::count();
        $totalRuangan      = \App\Models\Room::count(); 
        $reservasiHariIni  = \App\Models\Booking::where('date', $today->toDateString())->count();
        $butuhApproval     = \App\Models\Booking::where('status', 'menunggu')->count();
        $rooms = \App\Models\Room::all();

        // 🌟 PERBAIKAN: Urutkan berdasarkan kolom 'date' terbaru
        $bookings = \App\Models\Booking::where('user_id', auth()->id())
                            ->orderBy('date', 'desc')
                            ->orderBy('start_time', 'desc')
                            ->get();

        $logBookings = Booking::with(['user', 'room'])
            ->whereIn('status', ['menunggu', 'selesai', 'batal']) 
            ->latest()
            ->take(5) // Ambil 5 data terbaru saja untuk riwayat dashboard
            ->get();
        // 6. Return mengoper SEMUA variabel asli ke view dashboard

        return view('dashboard', compact(
            'days', 
            'bookingCounts', 
            'totalTeori', 
            'totalLab',
            'totalPengguna',
            'totalRuangan',
            'reservasiHariIni',
            'butuhApproval',
            'rooms',
            'bookings',
            'logBookings'
        ));
    }

    public function showRooms(Request $request) {
        // Ambil query pencarian dan filter
        $search = $request->input('search');
        $type = $request->input('type');

        // Query database Model Room
        $rooms = Room::query()
            ->when($search, function ($query, $search) {
                return $query->where('name', 'like', '%' . $search . '%');
            })
            ->when($type, function ($query, $type) {
                return $query->where('type', $type);
            })
            ->latest()
            ->get();
            

        // Mengarahkan ke file di dalam folder: views/user/daftar_ruangan.blade.php
        return view('user.daftar_ruangan', compact('rooms'));
    }

    public function daftarBooking(Request $request) {
        $status = $request->input('status');

        $myBookings = Booking::with(['room'])
            ->where('user_id', auth()->id()) // Memastikan hanya mengambil data milik user bersangkutan
            ->when($status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->latest()
            ->get();
            

        // Mengarahkan view ke folder: views/user/booking_saya.blade.php
        return view('user.booking_saya', compact('myBookings'));
    }

    public function dataReservasi() {
        // Mengambil data yang sudah diproses saja untuk riwayat pencatatan
        $allBookings = \App\Models\Booking::with(['user', 'matakuliah','dosen'])
            ->whereIn('status', ['selesai', 'batal'])
            ->orderBy('date', 'desc')
            ->orderBy('start_time', 'desc')
            ->paginate(15);

        return view('staf.data_reservasi', compact('allBookings'));
    }
    public function log_activity()
{
    $logs = ActivityLog::with('user')
                ->latest()
                ->paginate(20);

    return view('admin.activity_log', compact('logs'));
}
public static function storeLog($userId, $activity, $description = null)
    {
        ActivityLog::create([
            'user_id' => $userId,
            'activity' => $activity,
            'description' => $description,
        ]);
    }
}