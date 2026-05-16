<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AbsensiSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('absensi')->truncate();
        $data = [
            [
                'id' => '3',
                'siswa_id' => '79',
                'tanggal' => '2026-03-03',
                'waktu_masuk' => '18:10:41',
                'waktu_pulang' => '18:10:46',
                'status_masuk' => 'terlambat',
                'status_pulang' => 'pulang',
                'created_at' => null,
                'updated_at' => null,
            ],
        ];

        $this->db->table('absensi')->insertBatch($data);
    }
}
