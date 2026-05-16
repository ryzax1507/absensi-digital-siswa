<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PengaturanSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('pengaturan')->truncate();
        $data = [
            [
                'id' => '7',
                'kunci' => 'WA_TOKEN',
                'nilai' => 'aVv34sUn8PsJHsT6rR7F',
                'created_at' => '2026-03-03 18:20:46',
                'updated_at' => '2026-03-03 18:20:46',
            ],
            [
                'id' => '8',
                'kunci' => 'WA_GATEWAY',
                'nilai' => 'fonnte',
                'created_at' => '2026-03-03 18:20:46',
                'updated_at' => '2026-03-03 18:20:46',
            ],
            [
                'id' => '9',
                'kunci' => 'REKAP_PUBLIK',
                'nilai' => '1',
                'created_at' => '2026-03-03 20:13:14',
                'updated_at' => '2026-03-03 20:13:14',
            ],
            [
                'id' => '18',
                'kunci' => 'NAMA_SEKOLAH',
                'nilai' => 'SMKN 4 TAKALAR',
                'created_at' => '2026-03-06 20:46:24',
                'updated_at' => '2026-03-06 20:46:24',
            ],
            [
                'id' => '19',
                'kunci' => 'TEMA_WARNA',
                'nilai' => 'light',
                'created_at' => '2026-03-06 20:46:24',
                'updated_at' => '2026-03-06 20:46:24',
            ],
        ];

        $this->db->table('pengaturan')->insertBatch($data);
    }
}
