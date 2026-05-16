<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class JadwalSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('jadwal')->truncate();
        $data = [
            [
                'id' => '1',
                'hari' => 'senin',
                'jam_masuk' => '08:00:00',
                'batas_terlambat' => '08:15:00',
                'jam_pulang' => '15:00:00',
                'status' => 'aktif',
                'created_at' => '2026-03-02 18:44:29',
                'updated_at' => '2026-03-03 05:31:16',
            ],
            [
                'id' => '2',
                'hari' => 'selasa',
                'jam_masuk' => '08:00:00',
                'batas_terlambat' => '08:15:00',
                'jam_pulang' => '15:00:00',
                'status' => 'aktif',
                'created_at' => '2026-03-02 18:44:29',
                'updated_at' => '2026-03-03 05:31:34',
            ],
            [
                'id' => '3',
                'hari' => 'rabu',
                'jam_masuk' => '08:00:00',
                'batas_terlambat' => '08:15:00',
                'jam_pulang' => '15:00:00',
                'status' => 'aktif',
                'created_at' => '2026-03-02 18:44:29',
                'updated_at' => '2026-03-03 05:31:47',
            ],
            [
                'id' => '4',
                'hari' => 'kamis',
                'jam_masuk' => '08:00:00',
                'batas_terlambat' => '08:15:00',
                'jam_pulang' => '15:00:00',
                'status' => 'aktif',
                'created_at' => '2026-03-02 18:44:29',
                'updated_at' => '2026-03-03 05:31:59',
            ],
            [
                'id' => '5',
                'hari' => 'jumat',
                'jam_masuk' => '08:00:00',
                'batas_terlambat' => '08:15:00',
                'jam_pulang' => '15:00:00',
                'status' => 'aktif',
                'created_at' => '2026-03-02 18:44:29',
                'updated_at' => '2026-03-03 05:32:11',
            ],
            [
                'id' => '6',
                'hari' => 'sabtu',
                'jam_masuk' => '07:00:00',
                'batas_terlambat' => '07:15:00',
                'jam_pulang' => '14:00:00',
                'status' => 'libur',
                'created_at' => '2026-03-02 18:44:29',
                'updated_at' => '2026-03-03 02:57:37',
            ],
            [
                'id' => '7',
                'hari' => 'minggu',
                'jam_masuk' => '07:00:00',
                'batas_terlambat' => '07:15:00',
                'jam_pulang' => '14:00:00',
                'status' => 'libur',
                'created_at' => '2026-03-02 18:44:29',
                'updated_at' => '2026-03-02 18:44:29',
            ],
        ];

        $this->db->table('jadwal')->insertBatch($data);
    }
}
