<?php

use App\Http\Controllers\Admin\ApprovalController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Staf\DosenController;
use App\Http\Controllers\Staf\JadwalTetapController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\Staf\MataKuliahController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth'])->name('dashboard');
// USER
    Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/daftar-ruangan', [DashboardController::class, 'showRooms'])->name('daftar-ruangan'); 
    Route::get('/booking-saya', [DashboardController::class, 'daftarBooking'])->name('booking-saya');
    
    Route::get('/booking-room', [BookingController::class, 'create'])->name('booking.create');
    Route::post('/booking-room', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/booking/ruangan/{id}', [BookingController::class, 'showAvailableTime'])->name('booking.ruangan');
    Route::get('/booking-room', [BookingController::class, 'createBooking'])->name('booking.form');

});

// ADMIN
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::patch('/booking/{booking}/{status}', [ApprovalController::class, 'updateStatus'])->name('admin.bookings.update-status');
    // Route::get('/data-reservasi', [DashboardController::class, 'dataReservasi'])->name('booking.index');
    Route::get('/manajemen-user', [UserManagementController::class, 'index'])->name('admin.management.users.index');
    Route::patch('/manajemen-user/{user}/update-role', [UserManagementController::class, 'updateRole'])->name('admin.update-role');
    Route::delete('/manajemen-user/{user}', [UserManagementController::class, 'destroy'])->name('admin.users.delete');
    Route::put('/management/users/{user}', [UserManagementController::class, 'update'])->name('admin.users.update');
    Route::get('/users/create', [UserManagementController::class, 'createUser'])
        ->name('admin.users.create');
    Route::post('/users', [UserManagementController::class, 'store'])
        ->name('admin.users.store');

    Route::get('/activity-log', [DashboardController::class, 'log_activity'])->name('activity-log.index');
    Route::post('/activity-log', [DashboardController::class, 'storeLog'])->name('activity-log.store');

});

// 4. RUTE KHUSUS STAF
Route::middleware(['auth', 'role:staf'])->prefix('staf')->group(function () {
    Route::get('/approval', [ApprovalController::class, 'index'])->name('staf.approval');
    Route::patch('/staf/booking/{id}/approve', [ApprovalController::class, 'approve'])->name('staf.booking.approve');
    
    Route::get('/staf/jadwal', [JadwalTetapController::class, 'index'])->name('staf.jadwal.index'); 
    Route::get('/staf/jadwal/tambah', [JadwalTetapController::class, 'create'])->name('staf.jadwal.tambah');
    Route::post('/staf/jadwal/store', [JadwalTetapController::class, 'store'])->name('staf.jadwal.store');
    Route::put('/jadwal/{id}/update', [JadwalTetapController::class, 'update'])->name('staf.jadwal.update');
    Route::delete('/staf/jadwal/{id}/delete', [JadwalTetapController::class, 'destroy'])->name('staf.jadwal.destroy');
    
    Route::get('/mata-kuliah', [MataKuliahController::class, 'index'])->name('matkul.index');
    Route::get('/mata-kuliah/tambah', [MataKuliahController::class, 'create'])->name('matkul.create');
    Route::post('/mata-kuliah/tambah', [MataKuliahController::class, 'store'])->name('staf.matkul.store');
    Route::get('/mata-kuliah/{kode_matkul}/edit', [MataKuliahController::class, 'edit'])->name('matkul.edit');
    Route::put('/mata-kuliah/{kode_matkul}', [MataKuliahController::class, 'update'])->name('matkul.update');
    Route::delete('/mata-kuliah/{kode_matkul}', [MataKuliahController::class, 'destroy'])->name('matkul.destroy');

    Route::patch('/staf/booking/{id}/reject', [ApprovalController::class, 'reject'])->name('staf.booking.reject');
    // Route::get('/data-reservasi', [DashboardController::class, 'dataReservasi'])->name('booking.index'); 

    Route::get('/rooms/create', [RoomController::class, 'create'])->name('rooms.create');
    Route::post('/staf/data-ruangan/store', [RoomController::class, 'store'])->name('staf.room.store');
    Route::put('/staf/data-ruangan/{name_room}/update', [RoomController::class, 'update'])->name('staf.room.update');
    Route::delete('/staf/data-ruangan/{name_room}/delete', [RoomController::class, 'destroy'])->name('staf.room.destroy');

    Route::get('/dosen', [DosenController::class, 'index'])->name('dosen.index');
    Route::get('/dosen/create', [DosenController::class, 'create'])->name('dosen.create');
    // Route::post('/dosen', [DosenController::class, 'store'])->name('dosen.store');
    // Route::get('/dosen/{dosen}/edit', [DosenController::class, 'edit'])->name('dosen.edit');
    // Route::put('/dosen/{dosen}', [DosenController::class, 'update'])->name('dosen.update');
    // Route::delete('/dosen/{dosen}', [DosenController::class, 'destroy'])->name('dosen.destroy');
   
});

// 5. RUTE AKSES BERSAMA (ADMIN & STAF)
Route::middleware(['auth', 'role:admin,staf'])->group(function () {
    Route::get('/data-ruangan', [ApprovalController::class, 'dataRuangan'])->name('admin.data.ruangan');
    Route::get('/data-reservasi', [DashboardController::class, 'dataReservasi'])->name('booking.index'); 

});

// Rute Profile bawaan Laravel Breeze
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update.photo');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';