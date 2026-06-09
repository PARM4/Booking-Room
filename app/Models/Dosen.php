<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang terhubung dengan model ini di database.
     *
     * @var string
     */
    protected $table = 'dosens';

    /**
     * Field atau kolom yang diizinkan untuk diisi secara massal (Mass Assignment).
     * Sesuai dengan rancangan: id, nomor_induk, jenis_induk, nama_dosen, spesialisasi, no_hp.
     *
     * @var array
     */
    protected $fillable = [
        'nomor_induk',
        'jenis_induk',
        'nama_dosen',
    ];

    /**
     * Opsional / Investasi Masa Depan:
     * Hubungan relasi jika satu Dosen bisa memiliki banyak Mata Kuliah (One to Many).
     * Ini akan sangat berguna agar Anda tidak pusing saat membuat query plotting jadwal.
     */
    public function mataKuliahs()
    {
        // Asumsi di tabel mata_kuliahs nanti ada kolom dosen_id
        return $this->hasMany(MataKuliah::class, 'dosen_id');
    }

    /**
     * Opsional / Investasi Masa Depan:
     * Hubungan relasi jika satu Dosen memiliki banyak Jadwal Tetap perkuliahan.
     */
    public function jadwals()
    {
        // Asumsi di tabel jadwals nanti ada kolom dosen_id
        return $this->hasMany(JadwalTetap::class, 'dosen_id');
    }
    public function bookings()
    {
        // Asumsi di tabel bookings nanti ada kolom dosen_id
        return $this->hasMany(Booking::class, 'dosen_id');
    }
}
