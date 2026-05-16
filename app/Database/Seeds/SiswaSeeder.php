<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SiswaSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('siswa')->truncate();
        $data = [
            [
                'id' => '79',
                'nis' => '0081711075',
                'nama_siswa' => 'Fahrisal Basri',
                'kelas_id' => '4',
                'jk' => '1',
                'no_wa_ortu' => '08807016796',
                'qr_code' => 'LK-2026-001-82',
                'rfid' => 'LK-2026-001-82',
                'status' => 'aktif',
                'skorsing_until' => null,
                'foto' => '0081711075_1772532573.jpg',
                'created_at' => '2026-03-03 18:09:33',
                'updated_at' => '2026-03-03 18:10:36',
            ],
        ];

        $this->db->table('siswa')->insertBatch($data);
    }
}
