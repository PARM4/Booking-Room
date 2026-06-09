<?php

namespace App\Http\Controllers\Staf;

use App\Http\Controllers\Controller;
use App\Http\Controllers\DashboardController;
use App\Models\Dosen;
use App\Models\MataKuliah;
use Illuminate\Http\Request;

class MataKuliahController extends Controller
{
    public function index()
    {
        $mata_kuliahs = MataKuliah::orderBy('kode_matkul', 'asc')->get();
        return view('staf.mata_kuliah.index', compact('mata_kuliahs'));
    }

    // 2. Menampilkan Halaman Form Tambah Matkul
    public function create() {
    $dosens = Dosen::all(); 
    $mata_kuliahs = MataKuliah::all();
    // Mengambil semua data dari tabel dosen
    return view('staf.mata_kuliah.tambah', compact('dosens', 'mata_kuliahs'));
}

    // 3. Menyimpan Data Matkul Baru ke Database
    // Di MataKuliahController.php
    public function store(Request $request)
{
    $request->validate([
        'kode_matkul' => 'required|unique:mata_kuliahs,kode_matkul',
        'nama_matkul' => 'required',
        'sks' => 'required|numeric',
    ]);

    // dd($request->all());

    $matkul = new MataKuliah();
    $matkul->kode_matkul = $request->kode_matkul;
    $matkul->nama_matkul = $request->nama_matkul;
    $matkul->sks = $request->sks;
    $matkul->save();

    return redirect()->route('matkul.index');
}

    // 4. Menampilkan Halaman Form Edit Matkul
    public function edit($kode_matkul)
    {
        $matkul = MataKuliah::where('kode_matkul', $kode_matkul)->firstOrFail();
        
        return view('staf.mata_kuliah.edit', compact('matkul'));
    }

    // 5. Memperbarui Data Matkul di Database
    public function update(Request $request, $kode_matkul)
{
    $mata_kuliahs = MataKuliah::where('kode_matkul', $kode_matkul)->firstOrFail();

    $request->validate([
        'nama_matkul' => 'required|string|max:255',
        'sks' => 'required|integer|min:1|max:6',
    ]);

    $mata_kuliahs->update([
        'nama_matkul' => $request->nama_matkul,
        'sks' => $request->sks,
    ]);
    DashboardController::storeLog(
        auth()->id(),
        'Update Mata Kuliah',
        'User memperbarui mata kuliah dengan kode: ' . $kode_matkul
    );

    return redirect()
        ->route('matkul.index')
        ->with('success', 'Mata kuliah berhasil diperbarui!');
}

    // 6. Menghapus Data Mata Kuliah
    public function destroy($kode_matkul)
    {
        $matkul = MataKuliah::where('kode_matkul', $kode_matkul)->firstOrFail();
        $matkul->delete();
        DashboardController::storeLog(
            auth()->id(),
            'Hapus Mata Kuliah',
            'User menghapus mata kuliah dengan kode: ' . $kode_matkul
        );

        return redirect()->route('matkul.index')->with('success', 'Mata kuliah berhasil dihapus!');
    }
}
