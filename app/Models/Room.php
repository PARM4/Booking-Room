<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;
    protected $table = 'rooms';

    protected $primaryKey = 'name_room';

    //Beritahu Laravel bahwa Primary Key-nya BUKAN angka auto-increment
    public $incrementing = false;

    //Set tipe data Primary Key menjadi String
    protected $keyType = 'string';

    protected $fillable = [
        'name_room',
        'type',
        'kapasitas',
        'status',
    ];

    public function jadwalTetaps()
    {
        return $this->hasMany(JadwalTetap::class, 'name_room', 'name_room');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'name_room', 'name_room');
    }
}