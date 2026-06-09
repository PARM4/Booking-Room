<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
            'photo_profile' => null,
            'email_verified_at' => now(),
        ]);
        User::create([
            'name' => 'Staf',
            'email' => 'staf@gmail.com',
            'password' => bcrypt('password123'),
            'role' => 'staf',
            'photo_profile' => null,
            'email_verified_at' => now(),
        ]);
        User::create([
            'name' => 'Parma',
            'email' => 'parma@gmail.com',
            'password' => bcrypt('password123'),
            'role' => 'user',
            'photo_profile' => null,
            'email_verified_at' => now(),
        ]);        
    }
}
