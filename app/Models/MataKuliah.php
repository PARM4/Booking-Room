<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MataKuliah extends Model
{
    protected $primaryKey = 'kode_matkul';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'kode_matkul',
        'nama_matkul',
        'sks'
    ];

    public function bookings() {
        return $this->hasMany(Booking::class);
    }
    public function jadwalTetaps() {
        return $this->hasMany(JadwalTetap::class, 'kode_matkul', 'kode_matkul');
    }
    // Tambahkan di dalam class MataKuliah

}
