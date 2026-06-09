<?php

namespace App\Http\Controllers\Staf;

use App\Http\Controllers\Controller;
use App\Http\Controllers\DashboardController;
use App\Models\Dosen;
use App\Models\JadwalTetap;
use App\Models\MataKuliah;
use App\Models\Room;
use Illuminate\Http\Request;

class JadwalTetapController extends Controller
{
    // app/Http/Controllers/Staf/JadwalTetapController.php

    public function index() {
            // Gunakan 'with' untuk memanggil relasi dosen agar efisien
        $jadwalsByHari = JadwalTetap::with(['matakuliah', 'dosen1', 'dosen2'])->get()->groupBy('hari');
        $rooms = Room::all();
        $mata_kuliahs = MataKuliah::all();
        $urutanHari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $dosens = Dosen::all();
       

        return view('staf.jadwal_tetap', compact('jadwalsByHari', 'rooms', 'mata_kuliahs','dosens', 'urutanHari'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_matkul' => 'required|exists:mata_kuliahs,kode_matkul',
            'name_room'   => 'required|exists:rooms,name_room',
            'hari'        => 'required',
            'start_time'  => 'required',
            'end_time'    => 'required',
            'dosen1_id'  => 'required|exists:dosens,id',
            'dosen2_id'  => 'nullable|exists:dosens,id',
        ]);
        DashboardController::storeLog(
        auth()->id(),
    'Tambah Jadwal Tetap',
    'User menambahkan jadwal tetap baru'
);
        JadwalTetap::create($request->all());

        return redirect()->route('staf.jadwal.index')->with('success', 'Jadwal tetap berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        
        $request->validate([
            'kode_matkul' => 'required|exists:mata_kuliahs,kode_matkul',
            'name_room'   => 'required|exists:rooms,name_room',
            'hari'        => 'required',
            'start_time'  => 'required',
            'end_time'    => 'required',
            'dosen1_id'  => 'required|exists:dosens,id',
            'dosen2_id'  => 'nullable|exists:dosens,id',
            'kelas'      => 'required',
        ]);

        $jadwal = JadwalTetap::findOrFail($id);
        $jadwal->update($request->only([
        'kode_matkul', 'name_room', 'hari', 'start_time', 
        'end_time', 'dosen1_id', 'dosen2_id', 'kelas'
    ]));

        DashboardController::storeLog(
            auth()->id(),
            'Update Jadwal Tetap',
            'User memperbarui jadwal tetap dengan ID: ' . $id
        );

        return redirect()->route('staf.jadwal.index')->with('success', 'Jadwal tetap berhasil diperbarui!');
    }
    public function create() 
{
    // Ambil data unik mata kuliah beserta dosen pengampunya dari tabel JadwalTetap
    $daftar_pengampu = JadwalTetap::select('kode_matkul', 'dosen1_id', 'dosen2_id')
        ->with(['dosen1', 'dosen2', 'matakuliah'])
        ->get()
        ->unique('kode_matkul');
        
    $rooms = Room::all();
    $dosens = Dosen::all();

    return view('staf.tambah_jadwal', compact('daftar_pengampu', 'rooms', 'dosens'));
}

    public function destroy($id)
    {
        $jadwal = JadwalTetap::findOrFail($id);
        $jadwal->delete();
        DashboardController::storeLog(
            auth()->id(),
            'Hapus Jadwal Tetap',
            'User menghapus jadwal tetap dengan ID: ' . $id
        );

        return redirect()->route('staf.jadwal.index')->with('success', 'Jadwal tetap berhasil dihapus!');
    }
}