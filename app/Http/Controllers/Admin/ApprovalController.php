<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;

class ApprovalController extends Controller
{
    public function index(Request $request) {
        $status = $request->input('status', 'menunggu');

        $incomingBookings = Booking::with(['user', 'room'])
            ->when($status !== 'all', function ($query) use ($status) {
                return $query->where('status', $status);
            })
            ->latest()
            ->get();

        return view('staf.approval_booking', compact('incomingBookings'));
    }

    public function updateStatus(Booking $booking, $status){
        // Validasi parameter status pengubahan data demi keamanan
        if (in_array($status, ['selesai', 'batal'])) {
            $booking->update([
                'status' => $status
            ]);
        }

        return redirect()->back()->with('success', 'Status pengajuan berhasil diperbarui.');
    }

    public function allBookings(Request $request) {
        $search = $request->input('search');
        $status = $request->input('status');
        $type = $request->input('type');

        $allBookings = Booking::with(['user', 'room'])
            // Filter Pencarian kata kunci (Nama Pemohon atau Nama Ruangan)
            ->when($search, function ($query, $search) {
                return $query->whereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%');
                })->orWhereHas('room', function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%');
                });
            })
            // Filter Berdasarkan Status Dokumen
            ->when($status, function ($query, $status) {
                return $query->where('status', $status);
            })
            // Filter Berdasarkan Jenis Tipe Ruangan
            ->when($type, function ($query, $type) {
                return $query->whereHas('room', function ($q) use ($type) {
                    $q->where('type', $type);
                });
            })
            ->latest()
            ->get();

        return view('staf.data_reservasi', compact('allBookings'));
    }

    public function dataRuangan() {
        // Mengambil semua data ruangan terupdate dari database
        $rooms = Room::latest()->get();

        return view('data_ruangan', compact('rooms'));
    }

    public function approve($id) {
        $booking = Booking::findOrFail($id);
        
        // Ubah status menjadi 'selesai' (atau sesuaikan dengan string sukses di sistem Anda)
        $booking->status = 'selesai'; 
        $booking->save();

        return redirect()->back()->with('success', 'Permohonan peminjaman ruangan berhasil disetujui!');
    }

    public function reject($id) {
        $booking = Booking::findOrFail($id);
        
        // Ubah status menjadi 'ditolak'
        $booking->status = 'batal'; 
        $booking->save();

        return redirect()->back()->with('success', 'Permohonan peminjaman ruangan telah ditolak.');
    }

}

