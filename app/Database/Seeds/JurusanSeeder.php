<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class JurusanSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('jurusan')->truncate();
        $data = [
            [
                'id' => '1',
                'nama_jurusan' => 'Teknik Komputer dan Jaringan',
                'singkatan' => 'TKJ',
                'created_at' => '2026-03-03 03:57:09',
                'updated_at' => '2026-03-03 03:57:09',
            ],
        ];

        $this->db->table('jurusan')->insertBatch($data);
    }
}
