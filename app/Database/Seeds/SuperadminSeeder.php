<?php

namespace App\Database\Seeds;
use CodeIgniter\Database\Seeder;

class SuperadminSeeder extends Seeder
{
    public function run()
    {
        $data = [
            'username'   => 'superadmin',
            'password'   => password_hash('admin123', PASSWORD_BCRYPT),
            'role'       => 'superadmin',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        $this->db->table('users')->insert($data);
    }
}
