<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    // Pastikan semua kolom ini terdaftar
    protected $fillable = [
        'user_id', 
        'room_id', 
        'start_time', 
        'end_time', 
        'status'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function room() {
        return $this->belongsTo(Room::class);
    }
}
