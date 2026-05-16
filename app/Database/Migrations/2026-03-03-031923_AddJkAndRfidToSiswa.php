<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddJkAndRfidToSiswa extends Migration
{
    public function up()
    {
        $this->forge->addColumn('siswa', [
            'jk' => [ // Jenis Kelamin: 1 (Laki-laki), 2 (Perempuan)
                'type' => 'ENUM',
                'constraint' => ['1', '2'],
                'null' => true,
                'after' => 'kelas_id'
            ],
            'rfid' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
                'unique' => true,
                'null' => true,
                'after' => 'qr_code'
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('siswa', 'jk');
        $this->forge->dropColumn('siswa', 'rfid');
    }
}
