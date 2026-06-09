<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Atribut yang boleh diisi (Mass Assignment).
     */
    protected $fillable = [
        'name',
        'email',
        'photo_profile',
        'email_verified_at',
        'role',
        'password',
    ];

    /**
     * Atribut yang disembunyikan saat serialisasi.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Relasi: User melakukan banyak Bookings
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'user_id', 'id_user');
    }
    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class, 'user_id', 'id_user');
    }
    
    /**
     * Tipe data yang dikonversi secara otomatis.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
