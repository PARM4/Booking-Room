<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;

class BookingController extends Controller
{
    // Menampilkan daftar reservasi milik user yang login
    public function index()
    {
        $bookings = Booking::where('user_id', auth()->id())
            ->with('room')
            ->latest()
            ->get();

        return view('bookings.index', compact('bookings'));
    }

    // Menyimpan data reservasi baru
    public function store(Request $request)
    {
        $request->validate([
            'room_id' => 'required',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
        ]);

        $isBooked = Booking::where('room_id', $request->room_id)
            ->where(function ($query) use ($request) {
                $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                      ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                      ->orWhere(function ($q) use ($request) {
                          $q->where('start_time', '<=', $request->start_time)
                            ->where('end_time', '>=', $request->end_time);
                      });
            })->exists();

        if ($isBooked) {
            return back()->with('error', 'Maaf, ruangan sudah dipesan pada jam tersebut.');
        }

        Booking::create([
            'user_id' => auth()->id(),
            'room_id' => $request->room_id,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Reservasi berhasil dikirim!');
    }

    // Menampilkan form edit reservasi
    public function edit(Booking $booking)
    {
        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        return view('bookings.edit', compact('booking'));
    }

    // Memperbarui data reservasi
    public function update(Request $request, Booking $booking)
    {
        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
        ]);

        $booking->update([
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
        ]);

        return redirect()->route('bookings.index')->with('success', 'Reservasi berhasil diperbarui.');
    }

    public function approve(Booking $booking)
    {
        // Mengubah status secara langsung
        $booking->update([
            'status' => 'confirmed' 
        ]);

    return back()->with('success', 'Status reservasi berhasil disetujui!');
    }


    // Menghapus data reservasi
    public function destroy(Booking $booking)
    {
        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        $booking->delete();

        return back()->with('success', 'Reservasi berhasil dihapus.');
    }
}
