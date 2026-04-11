<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\Room::create([
        'name' => 'Lab ICT 1',
        'capacity' => 36,
        'description' => 'Laboratorium Komputer ICT dengan kapasitas 36 orang dan 18 Computer, proyektor, AC dan LAN.'
    ]);

    \App\Models\Room::create([
        'name' => 'Lab ICT 2',
        'capacity' => 36,
        'description' => 'Laboratorium Komputer ICT dengan kapasitas 36 orang dan 18 Computer, proyektor, AC dan LAN.'
    ]);

    \App\Models\Room::create([
        'name' => 'Lab ICT 3',
        'capacity' => 36,
        'description' => 'Laboratorium Komputer ICT dengan kapasitas 36 orang dan 18 Computer, proyektor, AC dan LAN.'
    ]);

    \App\Models\Room::create([
        'name' => 'Lab ICT 4',
        'capacity' => 36,
        'description' => 'Laboratorium Komputer ICT dengan kapasitas 36 orang dan 18 Computer, proyektor, AC dan LAN.'
    ]);

    \App\Models\Room::create([
        'name' => 'Lab UTBK 1',
        'capacity' => 30,
        'description' => 'Ruangan UTBK di LAB Terpadu dengan kapasitas 30 orang dan 30 Computer, proyektor, AC.'
    ]);

    \App\Models\Room::create([
        'name' => 'Lab UTBK 2',
        'capacity' => 30,
        'description' => 'Ruangan UTBK di LAB Terpadu dengan kapasitas 30 orang dan30 Computer, proyektor, AC.'
    ]);

    \App\Models\Room::create([
        'name' => 'Lab UTBK 3',
        'capacity' => 30,
        'description' => 'Ruangan UTBK di LAB Terpadu dengan kapasitas 30 orang dan30 Computer, proyektor, AC.'
    ]);

    \App\Models\Room::create([
        'name' => 'Lab UTBK 4',
        'capacity' => 30,
        'description' => 'Ruangan UTBK di LAB Terpadu dengan kapasitas 30 orang dan30 Computer, proyektor, AC.'
    ]);
    }
}
