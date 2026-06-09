<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Room::create([
        'name_room' => 'Lab ICT 1',
        'type' => 'Lab',
        'kapasitas' => 25,
        'status' => 'Tersedia',
        ]);

    Room::create([
        'name_room' => 'Lab ICT 2',
        'type' => 'Lab',
        'kapasitas' => 25,
        'status' => 'Tersedia',
        ]);

    Room::create([
        'name_room' => 'Lab ICT 3',
        'type' => 'Lab',
        'kapasitas' => 25,
        'status' => 'Tersedia',
        ]);

    Room::create([
        'name_room' => 'Lab ICT 4',
        'type' => 'Lab',
        'kapasitas' => 25,
        'status' => 'Perbaikan',
        ]);

    Room::create([
        'name_room' => 'Lab UTBK 1',
        'type' => 'Lab', 
        'kapasitas' => 25,
        'status' => 'Tersedia',
    ]);

    Room::create([
        'name_room' => 'Lab UTBK 2',
        'type' => 'Lab',
        'kapasitas' => 25,
        'status' => 'Tersedia',
    ]);

    Room::create([
        'name_room' => 'HP 1',  
        'type' => 'Kelas',
        'kapasitas' => 30,
        'status' => 'Tersedia',
    ]);

    Room::create([
        'name_room' => 'HP 2',
        'type' => 'Kelas',
        'kapasitas' => 25,
        'status' => 'Perbaikan',
    ]);
    Room::create([
        'name_room' => 'HP 3',
        'type' => 'Kelas',
        'kapasitas' => 25,
        'status' => 'Tersedia',
    ]);
    Room::create([
        'name_room' => 'HP 4',
        'type' => 'Kelas',
        'kapasitas' => 25,
        'status' => 'Perbaikan',
    ]);
    Room::create([
        'name_room' => 'HP 5',
        'type' => 'Kelas',
        'kapasitas' => 25,
        'status' => 'Perbaikan',
    ]);
    Room::create([
        'name_room' => 'HP 6',
        'type' => 'Kelas',
        'kapasitas' => 25,
        'status' => 'Tersedia',
    ]);
    }
}
