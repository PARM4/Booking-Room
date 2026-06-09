<?php

namespace Database\Seeders;

use App\Models\MataKuliah;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MataKuliahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        MataKuliah::create([
            'kode_matkul' => 'INF224223',
            'nama_matkul' => 'Analisis Algoritma',
            'sks' => 3,
        ]);

        MataKuliah::create([
            'kode_matkul' => 'INF376223',
            'nama_matkul' => 'Keamanan Data dan Informasi',
            'sks' => 3,
        ]);

        MataKuliah::create([
            'kode_matkul' => 'INF386323',
            'nama_matkul' => 'Manajemen Proyek Perangkat Lunak',
            'sks' => 3,
        ]);

        MataKuliah::create([
            'kode_matkul' => 'INF396223',
            'nama_matkul' => 'Internet of Things',
            'sks' => 3,
        ]);

        MataKuliah::create([
            'kode_matkul' => 'INF427223',
            'nama_matkul' => 'Keamanan Jaringan',
            'sks' => 3,
        ]);

        MataKuliah::create([
            'kode_matkul' => 'INF437323',
            'nama_matkul' => 'KPI',
            'sks' => 3,
        ]);

        MataKuliah::create([
            'kode_matkul' => 'INF447323',
            'nama_matkul' => 'Metodologi Penelitian',
            'sks' => 3,
        ]);

        MataKuliah::create([
            'kode_matkul' => 'INF646223',
            'nama_matkul' => 'Topik Khusus IoT',
            'sks' => 3,
        ]);

        MataKuliah::create([
           'kode_matkul' => 'USB1311',
            'nama_matkul' => 'KOKURIKULER',
            'sks' => 1,
        ]);

    }
}
