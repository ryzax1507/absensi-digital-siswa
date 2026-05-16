<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Absensi extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'siswa_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'tanggal' => [
                'type' => 'DATE',
            ],
            'waktu_masuk' => [
                'type' => 'TIME',
                'null' => true,
            ],
            'waktu_pulang' => [
                'type' => 'TIME',
                'null' => true,
            ],
            'status_masuk' => [
                'type'       => 'ENUM',
                'constraint' => ['hadir', 'terlambat', 'alpa', 'izin', 'sakit'],
                'default'    => 'alpa',
            ],
            'status_pulang' => [
                'type'       => 'ENUM',
                'constraint' => ['pulang', 'belum'],
                'default'    => 'belum',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('siswa_id', 'siswa', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('absensi');
    }

    public function down()
    {
        $this->forge->dropTable('absensi');
    }
}
