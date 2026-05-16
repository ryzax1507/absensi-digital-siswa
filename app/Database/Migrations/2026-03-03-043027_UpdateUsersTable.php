<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateUsersTable extends Migration
{
    public function up()
    {
        $this->forge->addColumn('users', [
            'email' => [
                'type' => 'VARCHAR',
                'constraint' => '150',
                'null' => true,
                'after' => 'username'
            ],
            'id_guru' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
                'after' => 'role'
            ],
            'active' => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'default' => 1,
                'after' => 'id_guru'
            ]
        ]);

        $this->forge->modifyColumn('users', [
            'role' => [
                'name' => 'role',
                'type' => 'ENUM',
                'constraint' => ['superadmin', 'operator', 'guru'],
                'default' => 'operator'
            ]
        ]);
        
        $this->db->query('ALTER TABLE `users` ADD CONSTRAINT `fk_users_guru` FOREIGN KEY (`id_guru`) REFERENCES `guru`(`id`) ON DELETE SET NULL ON UPDATE CASCADE');
    }

    public function down()
    {
        $this->db->query('ALTER TABLE `users` DROP FOREIGN KEY `fk_users_guru`');
        
        $this->forge->dropColumn('users', 'email');
        $this->forge->dropColumn('users', 'id_guru');
        $this->forge->dropColumn('users', 'active');
        
        $this->forge->modifyColumn('users', [
            'role' => [
                'name' => 'role',
                'type' => 'ENUM',
                'constraint' => ['superadmin', 'operator'],
                'default' => 'operator'
            ]
        ]);
    }
}
