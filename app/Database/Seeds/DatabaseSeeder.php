<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->db->disableForeignKeyChecks();

        $this->call('AbsensiSeeder');
        $this->call('GuruSeeder');
        $this->call('JadwalSeeder');
        $this->call('JurusanSeeder');
        $this->call('KelasSeeder');
        $this->call('PengaturanSeeder');
        $this->call('SiswaSeeder');
        $this->call('UsersSeeder');

        $this->db->enableForeignKeyChecks();
    }
}
