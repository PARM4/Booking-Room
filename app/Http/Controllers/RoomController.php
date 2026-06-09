<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function store(Request $request) 
    {
        // 1. Validasi input form sesuai struktur kolom database (ditambahkan kapasitas)
        $request->validate([
            'name_room' => 'required|unique:rooms,name_room',
            'type'      => 'required|in:Kelas,Lab',
            'kapasitas' => 'required|integer|min:1', // 🌟 PERBAIKAN: Validasi kapasitas baru
            'status'    => 'required|in:Tersedia,Perbaikan',
        ]);

        // 2. Simpan data baru ke dalam database
        Room::create([
            'name_room' => $request->name_room,
            'type'      => $request->type,
            'kapasitas' => $request->kapasitas, // 🌟 PERBAIKAN: Menyimpan kapasitas baru
            'status'    => $request->status,
        ]);
            DashboardController::storeLog(
                auth()->id(),
                'Tambah Ruangan',
                'User menambahkan ruangan baru dengan nama: ' . $request->name_room
            );

        return redirect()->route('admin.data.ruangan')->with('success', 'Fasilitas ruangan baru berhasil didaftarkan!');
    }
    public function create()
{
    // Hanya menampilkan file view form tambah data
    return view('staf.ruangan.tambah_ruangan'); 
}

    // Parameter menerima string $name_room dari URL
    public function update(Request $request, $name_room)
{
    $room = Room::where('name_room', $name_room)->firstOrFail();

    $request->validate([
        'type'      => 'required|in:Kelas,Lab',
        'kapasitas' => 'required|integer|min:1',
        'status'    => 'required|in:Tersedia,Perbaikan',
    ]);

    // Hapus baris 'name_room' => $request->name_room dari sini
    $room->update([
        'type'      => $request->type,
        'kapasitas' => $request->kapasitas,
        'status'    => $request->status,
    ]);
    DashboardController::storeLog(
        auth()->id(),
        'Update Ruangan',
        'User memperbarui data ruangan ' . $name_room
    );

    return redirect()->back()->with('success', 'Data fasilitas ruangan berhasil diperbarui!');
}

    /**
     * Menghapus fasilitas ruangan dari sistem
     */
    public function destroy($name_room)
    {
        // 1. Cari data ruangan berdasarkan primary key string 'name_room'
        $room = Room::where('name_room', $name_room)->firstOrFail();

        // 2. Eksekusi perintah hapus
        $room->delete();

        DashboardController::storeLog(
            auth()->id(),
            'Hapus Ruangan',
            'User menghapus ruangan dengan nama: ' . $name_room
        );

        // 3. Kembali ke halaman sebelumnya dengan pesan sukses
        return redirect()->back()->with('success', 'Fasilitas ruangan ' . $name_room . ' berhasil dihapus dari sistem!');
    }
}