<?php

namespace Database\Seeders;

use App\Models\Dosen;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DosenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1
        Dosen::create([
            'nomor_induk' => '8948080023',
            'jenis_induk' => 'NIDK',
            'nama_dosen' => 'Wawan Firgiawan, S.T., M.Kom.',
        ]);
        // 2
        Dosen::create([
            'nomor_induk' => '99209092024061001',
            'jenis_induk' => 'NIP',
            'nama_dosen' => 'Musawwir, S.Pd., M.Pd.',
        ]);
        // 3
        Dosen::create([
            'nomor_induk' => '00270192051 ',
            'jenis_induk' => 'NIDN',
            'nama_dosen' => 'Muh. Imam Quraisy, S.Kom., M.Kom',
        ]);
        // 4
        Dosen::create([
            'nomor_induk' => '199503052025061007',
            'jenis_induk' => 'NIP',
            'nama_dosen' => 'Tommy Nugraha Manoppo, S.Kom., M.Kom',
        ]);
        // 5
        Dosen::create([
            'nomor_induk' => '0014119302',
            'jenis_induk' => 'NIDN',
            'nama_dosen' => 'Musyrifah, S.Pd., M.Pd',
        ]);
        // 6
        Dosen::create([
            'nomor_induk' => '198207062008042003',
            'jenis_induk' => 'NIP',
            'nama_dosen' => 'Siti Aulia Rachmini, S.T., M.T.',
        ]);
        // 7
        Dosen::create([
            'nomor_induk' => '199205022019031017',
            'jenis_induk' => 'NIP',
            'nama_dosen' => 'Fuad Mansyur, S.Kom., M.Kom.',
        ]);
        // 8
        Dosen::create([
            'nomor_induk' => '0003129105',
            'jenis_induk' => 'NIDN',
            'nama_dosen' => 'Ismaun Rusman, S.Kom., M.Kom',
        ]);
        // 9
        Dosen::create([
            'nomor_induk' => '199304252022032011',
            'jenis_induk' => 'NIP',
            'nama_dosen' => 'Nurhikma Arifin, S.Kom.,M.T',
        ]);
        // 10
        Dosen::create([
            'nomor_induk' => '199407272025062011',
            'jenis_induk' => 'NIP',
            'nama_dosen' => 'Chairi Nur Insani, S.Kom.,M.T',
        ]);
        // 11
        Dosen::create([
            'nomor_induk' => '198808182022031006',
            'jenis_induk' => 'NIP',
            'nama_dosen' => 'Muh Rafli Rasyid, S.Kom.M.T',
        ]);
        // 12
        Dosen::create([
            'nomor_induk' => '196404051990032002',
            'jenis_induk' => 'NIP',
            'nama_dosen' => 'Prof. Dr. Ir. Hafsah Nirwana, M.T.',
        ]);

    }
}
