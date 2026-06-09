<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    // Pastikan semua kolom ini terdaftar
    protected $fillable = [
        'user_id', 
        'name_room', 
        'date',
        'start_time', 
        'end_time', 
        'kode_matkul',
        'dosen_id',
        'status',
    ];

    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function room() {
        return $this->belongsTo(Room::class, 'name_room', 'name_room');
    }
    public function matakuliah(){
        return $this->belongsTo(MataKuliah::class, 'kode_matkul', 'kode_matkul');
    }
    public function dosen(){
        return $this->belongsTo(Dosen::class, 'dosen_id', 'id');
    }
}
