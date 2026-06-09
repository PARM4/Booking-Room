<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\JadwalTetap;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JadwalTetapSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $paraDosen = Dosen::all();

        // Antisipasi jika database dosen kosong saat seeding (fallback aman)
        if ($paraDosen->isEmpty()) {
            return;
        }
        // MPPL
        JadwalTetap::create([
            'name_room' => 'Lab ICT 1',
            'hari' => 'Senin',
            'start_time' => '07:30:00',
            'end_time' => '09:00:00',
            'kode_matkul' => 'INF386323',
            'kelas' => '2023 A',
            'dosen1_id' => $paraDosen[4]->id,
            'dosen2_id' => $paraDosen[5]->id,
        ]);
        JadwalTetap::create([
            'name_room' => 'Lab ICT 1',
            'hari' => 'Senin',
            'start_time' => '09:00:00',
            'end_time' => '10:30:00',
            'kode_matkul' => 'INF386323',
            'kelas' => '2023 B',
            'dosen1_id' => $paraDosen[4]->id,
            'dosen2_id' => $paraDosen[5]->id,
        ]);
        JadwalTetap::create([
            'name_room' => 'Lab ICT 1',
            'hari' => 'Senin',
            'start_time' => '10:30:00',
            'end_time' => '12:00:00',
            'kode_matkul' => 'INF386323',
            'kelas' => '2023 C',
            'dosen1_id' => $paraDosen[4]->id,
            'dosen2_id' => $paraDosen[5]->id,
        ]);
        JadwalTetap::create([
            'name_room' => 'Lab ICT 1',
            'hari' => 'Senin',
            'start_time' => '13:00:00',
            'end_time' => '14:30:00',
            'kode_matkul' => 'INF386323',
            'kelas' => '2023 D',
            'dosen1_id' => $paraDosen[4]->id,
            'dosen2_id' => $paraDosen[5]->id,
        ]);
        JadwalTetap::create([
            'name_room' => 'Lab ICT 2',
            'hari' => 'Senin',
            'start_time' => '14:30:00',
            'end_time' => '16:00:00',
            'kode_matkul' => 'INF386323',
            'kelas' => '2023 E',
            'dosen1_id' => $paraDosen[4]->id,
            'dosen2_id' => $paraDosen[5]->id,
        ]);
        // IOT
        JadwalTetap::create([
            'name_room' => 'Lab UTBK 2',
            'hari' => 'Selasa',
            'start_time' => '07:30:00',
            'end_time' => '09:00:00',
            'kode_matkul' => 'INF396223',
            'kelas' => '2023 B',
            'dosen1_id' => $paraDosen[7]->id,
            'dosen2_id' => $paraDosen[6]->id,
        ]);
        JadwalTetap::create([
            'name_room' => 'Lab UTBK 2',
            'hari' => 'Selasa',
            'start_time' => '09:00:00',
            'end_time' => '10:30:00',
            'kode_matkul' => 'INF396223',
            'kelas' => '2023 A',
            'dosen1_id' => $paraDosen[7]->id,
            'dosen2_id' => $paraDosen[6]->id,
        ]);
        JadwalTetap::create([
            'name_room' => 'Lab UTBK 2',
            'hari' => 'Selasa',
            'start_time' => '13:00:00',
            'end_time' => '14:40:00',
            'kode_matkul' => 'INF396223',
            'kelas' => '2023 C',
            'dosen1_id' => $paraDosen[7]->id,
            'dosen2_id' => $paraDosen[6]->id,
        ]);
        JadwalTetap::create([
            'name_room' => 'Lab UTBK 2',
            'hari' => 'Selasa',
            'start_time' => '13:00:00',
            'end_time' => '14:40:00',
            'kode_matkul' => 'INF396223',
            'kelas' => '2023 C',
            'dosen1_id' => $paraDosen[7]->id,
            'dosen2_id' => $paraDosen[6]->id,
        ]);
        // ANALISIS
        JadwalTetap::create([
            'name_room' => 'Lab ICT 4',
            'hari' => 'Selasa',
            'start_time' => '07:30:00',
            'end_time' => '09:00:00',
            'kode_matkul' => 'INF224223',
            'kelas' => '2023 A',
            'dosen1_id' => $paraDosen[0]->id,
            'dosen2_id' => $paraDosen[1]->id,
        ]);
        JadwalTetap::create([
            'name_room' => 'Lab ICT 4',
            'hari' => 'Selasa',
            'start_time' => '09:01:00',
            'end_time' => '11:30:00',
            'kode_matkul' => 'INF224223',
            'kelas' => '2023 B',
            'dosen1_id' => $paraDosen[0]->id,
            'dosen2_id' => $paraDosen[1]->id,
        ]);
        JadwalTetap::create([
            'name_room' => 'Lab ICT 4',
            'hari' => 'Selasa',
            'start_time' => '13:30:00',
            'end_time' => '14:40:00',
            'kode_matkul' => 'INF224223',
            'kelas' => '2023 C',
            'dosen1_id' => $paraDosen[0]->id,
            'dosen2_id' => $paraDosen[1]->id,
        ]);
        JadwalTetap::create([
            'name_room' => 'Lab ICT 4',
            'hari' => 'Selasa',
            'start_time' => '14:41:00',
            'end_time' => '16:00:00',
            'kode_matkul' => 'INF224223',
            'kelas' => '2023 D',
            'dosen1_id' => $paraDosen[0]->id,
            'dosen2_id' => $paraDosen[1]->id,
        ]);
        JadwalTetap::create([
            'name_room' => 'Lab ICT 4',
            'hari' => 'Selasa',
            'start_time' => '16:01:00',
            'end_time' => '17:40:00',
            'kode_matkul' => 'INF224223',
            'kelas' => '2023 E',
            'dosen1_id' => $paraDosen[0]->id,
            'dosen2_id' => $paraDosen[1]->id,
        ]);
        //KEAMANAN DATA
        JadwalTetap::create([
            'name_room' => 'HP 6',
            'hari' => 'Rabu',
            'start_time' => '07:30:00',
            'end_time' => '09:00:00',
            'kode_matkul' => 'INF376223',
            'kelas' => '2023 A',
            'dosen1_id' => $paraDosen[2]->id,
            'dosen2_id' => $paraDosen[3]->id,
        ]);
        JadwalTetap::create([
            'name_room' => 'HP 6',
            'hari' => 'Rabu',
            'start_time' => '09:01:00',
            'end_time' => '11:30:00',
            'kode_matkul' => 'INF376223',
            'kelas' => '2023 B',
            'dosen1_id' => $paraDosen[2]->id,
            'dosen2_id' => $paraDosen[3]->id,
        ]);
        JadwalTetap::create([
            'name_room' => 'HP 6',
            'hari' => 'Rabu',
            'start_time' => '13:00:00',
            'end_time' => '14:40:00',
            'kode_matkul' => 'INF376223',
            'kelas' => '2023 C',
            'dosen1_id' => $paraDosen[2]->id,
            'dosen2_id' => $paraDosen[3]->id,
        ]);
        JadwalTetap::create([
            'name_room' => 'HP 6',
            'hari' => 'Rabu',
            'start_time' => '14:41:00',
            'end_time' => '16:00:00',
            'kode_matkul' => 'INF376223',
            'kelas' => '2023 D',
            'dosen1_id' => $paraDosen[2]->id,
            'dosen2_id' => $paraDosen[3]->id,
        ]);
        // KOKURIKULER
        JadwalTetap::create([
            'name_room' => 'HP 2',
            'hari' => 'Kamis',
            'start_time' => '09:00:00',
            'end_time' => '10:30:00',
            'kode_matkul' => 'USB1311',
            'kelas' => '2023 A',
            'dosen1_id' => $paraDosen[10]->id,
            'dosen2_id' => null,
        ]);
        JadwalTetap::create([
            'name_room' => 'HP 2',
            'hari' => 'Kamis',
            'start_time' => '10:30:00',
            'end_time' => '12:00:00',
            'kode_matkul' => 'USB1311',
            'kelas' => '2023 B',
            'dosen1_id' => $paraDosen[10]->id,
            'dosen2_id' => null,
        ]);
        JadwalTetap::create([
            'name_room' => 'HP 2',
            'hari' => 'Kamis',
            'start_time' => '12:00:00',
            'end_time' => '13:30:00',
            'kode_matkul' => 'USB1311',
            'kelas' => '2023 C',
            'dosen1_id' => $paraDosen[10]->id,
            'dosen2_id' => null,
        ]);
        // KEAMANAN JARINGAN
        JadwalTetap::create([
            'name_room' => 'Lab ICT 3',
            'hari' => 'Rabu',
            'start_time' => '14:30:00',
            'end_time' => '16:00:00',
            'kode_matkul' => 'INF427223',
            'kelas' => '2023 A',
            'dosen1_id' => $paraDosen[0]->id,
            'dosen2_id' => $paraDosen[1]->id,
        ]);
        JadwalTetap::create([
            'name_room' => 'HP 2',
            'hari' => 'Jumat',
            'start_time' => '13:30:00',
            'end_time' => '15:00:00',
            'kode_matkul' => 'INF427223',
            'kelas' => '2023 B',
            'dosen1_id' => $paraDosen[0]->id,
            'dosen2_id' => $paraDosen[1]->id,
        ]);
        JadwalTetap::create([
            'name_room' => 'HP 6',
            'hari' => 'Selasa',
            'start_time' => '10:30:00',
            'end_time' => '12:00:00',
            'kode_matkul' => 'INF427223',
            'kelas' => '2022', 
            'dosen1_id' => $paraDosen[0]->id,
            'dosen2_id' => $paraDosen[1]->id,
        ]);
        // METOPEL
        JadwalTetap::create([
            'name_room' => 'HP 6',
            'hari' => 'Jumat',
            'start_time' => '09:00:00',
            'end_time' => '10:30:00',
            'kode_matkul' => 'INF447323',
            'kelas' => '2022 A', 
            'dosen1_id' => $paraDosen[11]->id,
            'dosen2_id' => null,
        ]);
        JadwalTetap::create([
            'name_room' => 'HP 6',
            'hari' => 'Kamis',
            'start_time' => '10:30:00',
            'end_time' => '12:00:00',
            'kode_matkul' => 'INF447323',
            'kelas' => '2022 B', 
            'dosen1_id' => $paraDosen[9]->id,
            'dosen2_id' => $paraDosen[10]->id,
        ]);
        // TOPIK KHUSUS
        JadwalTetap::create([
            'name_room' => 'Lab ICT 3',
            'hari' => 'Jumat',
            'start_time' => '13:30:00',
            'end_time' => '15:00:00',
            'kode_matkul' => 'INF646223',
            'kelas' => '2023', 
            'dosen1_id' => $paraDosen[7]->id,
            'dosen2_id' => null,
        ]);
        JadwalTetap::create([
            'name_room' => 'Lab ICT 3',
            'hari' => 'Jumat',
            'start_time' => '15:00:00',
            'end_time' => '16:30:00',
            'kode_matkul' => 'INF646223',
            'kelas' => '2023', 
            'dosen1_id' => $paraDosen[7]->id,
            'dosen2_id' => null,
        ]);
    }
}
