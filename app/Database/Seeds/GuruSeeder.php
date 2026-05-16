<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class GuruSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('guru')->truncate();
        $data = [
            [
                'id' => '1',
                'nama_guru' => 'Budi Santoso S.Pd.',
                'nip' => '000000000000000',
                'no_hp' => '085825597118',
                'jenis_tugas' => 'Guru Mapel & Wali Kelas',
                'created_at' => '2026-03-03 04:06:22',
                'updated_at' => '2026-03-03 04:25:02',
            ],
        ];

        $this->db->table('guru')->insertBatch($data);
    }
}
