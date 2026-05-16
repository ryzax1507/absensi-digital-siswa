<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class KelasSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('kelas')->truncate();
        $data = [
            [
                'id' => '4',
                'nama_kelas' => 'XII TKJ 2',
                'created_at' => '2026-03-03 16:25:34',
                'updated_at' => '2026-03-03 16:25:34',
                'wali_kelas_id' => '1',
            ],
            [
                'id' => '5',
                'nama_kelas' => 'X TKJ 1',
                'created_at' => '2026-03-06 17:13:35',
                'updated_at' => '2026-03-06 17:13:35',
                'wali_kelas_id' => null,
            ],
        ];

        $this->db->table('kelas')->insertBatch($data);
    }
}
