<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalTetap extends Model
{
    protected $table = 'jadwal_tetaps';
    protected $fillable = [
        'name_room',
        'hari',
        'kelas',
        'start_time',
        'end_time',
        'kode_matkul',
        'dosen1_id',
        'dosen2_id',
    ];

    // Relasi: Jadwal Tetap milik satu ruangan
    public function room()
    {
        return $this->belongsTo(Room::class, 'name_room', 'name_room');
    }
    public function matakuliah()
    {
        return $this->belongsTo(MataKuliah::class, 'kode_matkul', 'kode_matkul');
    }
    public function dosen1()
    {
        return $this->belongsTo(Dosen::class, 'dosen1_id', 'id');
    }
    public function dosen2()
    {
        return $this->belongsTo(Dosen::class, 'dosen2_id', 'id');
    }
}
