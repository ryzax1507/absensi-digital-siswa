<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UsersSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('users')->truncate();
        $data = [
            [
                'id' => '1',
                'username' => 'superadmin',
                'email' => null,
                'password' => '$2y$10$m12bgMqxTptANbOBywEvHulvgq8pyrnrjvxcFbQeNbUkI4YyrFmiG',
                'role' => 'superadmin',
                'id_guru' => null,
                'active' => '1',
                'created_at' => '2026-03-02 18:43:06',
                'updated_at' => '2026-03-02 18:43:06',
            ],
            [
                'id' => '2',
                'username' => 'guru123',
                'email' => null,
                'password' => '$2y$10$CsOvEfrguiCwi7IW/fRYOeicgCsecsIeaZlGDS7FZdGGETm8zBViS',
                'role' => 'guru',
                'id_guru' => '1',
                'active' => '1',
                'created_at' => '2026-03-03 04:35:19',
                'updated_at' => '2026-03-03 04:35:19',
            ],
            [
                'id' => '3',
                'username' => 'kepsek',
                'email' => 'ryzax1507@gmail.com',
                'password' => '$2y$10$sLNwtWlOV80N.U9J2pT4meN2jNkrmf5820GiYN5.QD3stOm7EeW3q',
                'role' => 'superadmin',
                'id_guru' => null,
                'active' => '1',
                'created_at' => '2026-03-03 04:35:50',
                'updated_at' => '2026-03-03 04:35:50',
            ],
            [
                'id' => '4',
                'username' => 'operator',
                'email' => 'ryzax1507@gmail.com',
                'password' => '$2y$10$tT7d.FsMx1Ge1Kt.JA2.x.7BpQ25cL0whAK/pgDmWk6Bs1FpIVKM.',
                'role' => 'operator',
                'id_guru' => null,
                'active' => '1',
                'created_at' => '2026-03-03 17:01:02',
                'updated_at' => '2026-03-03 17:01:02',
            ],
        ];

        $this->db->table('users')->insertBatch($data);
    }
}
