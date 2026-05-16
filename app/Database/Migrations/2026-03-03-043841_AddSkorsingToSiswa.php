<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSkorsingToSiswa extends Migration
{
    public function up()
    {
        $this->forge->addColumn('siswa', [
            'skorsing_until' => [
                'type' => 'DATE',
                'null' => true,
                'after' => 'status'
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('siswa', 'skorsing_until');
    }
}
