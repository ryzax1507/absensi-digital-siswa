<?php

// Konfigurasi dibawah adalah untuk namespace controller Jadwal
namespace App\Controllers;

// Konfigurasi dibawah adalah untuk menggunakan BaseController bawaan CI4
use App\Controllers\BaseController;

// Konfigurasi dibawah adalah untuk mendefinisikan Class Jadwal untuk mengatur jam kerja absen
class Jadwal extends BaseController
{
    // Konfigurasi dibawah adalah untuk memuat halaman pengaturan jadwal presensi per hari
    public function index()
    {
        $db = \Config\Database::connect();
        
        $data['title'] = 'Pengaturan Jadwal Sekolah';
        
        try {
            $data['jadwal'] = $db->table('jadwal')->get()->getResultArray();
            
            // Initiate default days if empty
            if(empty($data['jadwal'])) {
                $days = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu'];
                foreach($days as $day) {
                    $db->table('jadwal')->insert([
                        'hari' => $day,
                        'jam_masuk' => '07:00:00',
                        'batas_terlambat' => '07:15:00',
                        'jam_pulang' => '14:00:00',
                        'status' => ($day == 'minggu') ? 'libur' : 'aktif',
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s'),
                    ]);
                }
                $data['jadwal'] = $db->table('jadwal')->get()->getResultArray();
            }
        } catch (\Exception $e) {
            $data['jadwal'] = [];
        }

        return view('jadwal/index', $data);
    }

    // Konfigurasi dibawah adalah untuk menyimpan pengaturan dan perubahan jam absen
    public function update()
    {
        $db = \Config\Database::connect();
        $id = $this->request->getPost('id');
        
        $data = [
            'jam_masuk' => $this->request->getPost('jam_masuk'),
            'batas_terlambat' => $this->request->getPost('batas_terlambat'),
            'jam_pulang' => $this->request->getPost('jam_pulang'),
            'status' => $this->request->getPost('status'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $db->table('jadwal')->where('id', $id)->update($data);
        return redirect()->to('/admin/jadwal')->with('success', 'Jadwal hari tersebut berhasil diperbarui!');
    }
}
