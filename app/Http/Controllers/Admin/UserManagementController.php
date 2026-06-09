<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\DashboardController;
use App\Models\User;
use Illuminate\Http\Request;

class UserManagementController extends Controller
{
    public function index(Request $request)
    {
        // Ambil data user dengan query dinamis
        $users = User::query()
            // 1. Logika Pencarian Nama atau Email (jika input 'search' terisi)
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                      ->orWhere('email', 'like', '%' . $search . '%');
                });
            })
            // 2. Logika Filter Peran/Role (jika dropdown 'role' dipilih)
            ->when($request->filled('role'), function ($query) use ($request) {
                $query->where('role', $request->role);
            })
            ->orderBy('role', 'asc')
            ->get();

        return view('admin.manajemen_user', compact('users'));
    }

    /**
     * Menghapus akun pengguna dari database
     */
    public function updateRole(Request $request, User $user)
    {
        // Proteksi agar pengguna tidak bisa mengubah peran akunnya sendiri
        if (auth()->id() === $user->id) {
            return redirect()->back()->with('error', 'Anda tidak dapat mengubah peran akun Anda sendiri.');
        }

        // Validasi parameter data input yang diizinkan masuk database
        $request->validate([
            'role' => 'required|in:admin,staf,user'
        ]);

        // Perbarui data role user
        $user->update([
            'role' => $request->role
        ]);
        DashboardController::storeLog(
            auth()->id(),
            'Update Peran Pengguna',
            'User memperbarui peran pengguna dengan email: ' . $user->email . ' menjadi: ' . $request->role
        );

        return redirect()->back()->with('success', "Peran pengguna {$user->name} berhasil diperbarui.");
    }

    public function destroy(User $user)
    {
        DashboardController::storeLog(
            auth()->id(),
            'Hapus Pengguna',
            'User menghapus pengguna dengan email: ' . $user->email
        );

        if (auth()->id() === $user->id) {
            return redirect()->back()->with('error', 'Aksi penolakan menghapus akun sendiri.');
        }
        
        $user->delete();
        return redirect()->back()->with('success', 'Akun pengguna berhasil dihapus dari sistem.');
    }
    public function update(Request $request, User $user)
    {
        // 1. Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        // 2. Simpan data lama untuk keperluan log (opsional)
        $oldEmail = $user->email;

        // 3. Update data user
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        // 4. Catat ke log sistem
        DashboardController::storeLog(
            auth()->id(),
            'Update Informasi Pengguna',
            "User memperbarui profil: {$user->name} ({$oldEmail} -> {$request->email})"
        );

        return redirect()->back()->with('success', "Informasi pengguna {$user->name} berhasil diperbarui.");
    }
    public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'role' => 'required|in:admin,staf,user',
        'password' => 'required|min:6',
        'photo_profile' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    $data = [
        'name' => $request->name,
        'email' => $request->email,
        'role' => $request->role,
        'password' => bcrypt($request->password),
    ];

    // Proses upload foto jika ada
    if ($request->hasFile('photo_profile')) {
        $path = $request->file('photo_profile')->store('profiles', 'public');
        $data['photo_profile'] = $path;
    }

    \App\Models\User::create($data);

    return redirect()->route('admin.management.users.index')->with('success', 'Pengguna baru berhasil ditambahkan!');
}
public function createUser()
{
    return view('admin.tambah_user');
}
}
