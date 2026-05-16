<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddWaliKelasToKelas extends Migration
{
    public function up()
    {
        $this->forge->addColumn('kelas', [
            'wali_kelas_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
            ],
        ]);
        
        // Optionally add foreign key (requires forge->addForeignKey and updating the db constraint, 
        // but simple column is okay for CodeIgniter models too)
    }

    public function down()
    {
        $this->forge->dropColumn('kelas', 'wali_kelas_id');
    }
}
