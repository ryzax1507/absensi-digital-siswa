<?php

// Konfigurasi dibawah adalah untuk mendefinisikan namespace untuk controller Riwayat
namespace App\Controllers;

// Konfigurasi dibawah adalah untuk menggunakan BaseController
use App\Controllers\BaseController;

// Konfigurasi dibawah adalah untuk membuat Class Riwayat yang menangani laporan riwayat absen
class Riwayat extends BaseController
{
    // Konfigurasi dibawah adalah untuk menampilkan halaman riwayat absensi secara realtime per hari ini
    public function index()
    {
        $db = \Config\Database::connect();
        
        $data['title'] = 'Riwayat Absensi';
        
        try {
            $data['kelas_list'] = $db->table('kelas')->get()->getResultArray();
            $data['tanggal_filter'] = date('Y-m-d');
            $data['kelas_filter'] = 'all';
            
            // Get today's attendance as default
            $data['riwayat'] = $db->table('absensi')
                                ->select('absensi.*, siswa.nama_siswa, kelas.nama_kelas, siswa.nis')
                                ->join('siswa', 'siswa.id = absensi.siswa_id')
                                ->join('kelas', 'kelas.id = siswa.kelas_id', 'left')
                                ->where('absensi.tanggal', $data['tanggal_filter'])
                                ->orderBy('absensi.waktu_masuk', 'DESC')
                                ->get()
                                ->getResultArray();
        } catch (\Exception $e) {
            $data['riwayat'] = [];
            $data['kelas_list'] = [];
        }

        return view('riwayat/index', $data);
    }

    // Konfigurasi dibawah adalah untuk memfilter hari/tanggal dan kelas tertentu pada log history absensi
    public function filter()
    {
        $db = \Config\Database::connect();
        $tanggal = $this->request->getPost('tanggal');
        $kelas_id = $this->request->getPost('kelas_id');
        
        $data['title'] = 'Riwayat Absensi: ' . date('d M Y', strtotime($tanggal));
        $data['tanggal_filter'] = $tanggal;
        $data['kelas_filter'] = $kelas_id;
        $data['kelas_list'] = $db->table('kelas')->get()->getResultArray();
        
        $builder = $db->table('absensi')
                      ->select('absensi.*, siswa.nama_siswa, kelas.nama_kelas, siswa.nis')
                      ->join('siswa', 'siswa.id = absensi.siswa_id')
                      ->join('kelas', 'kelas.id = siswa.kelas_id', 'left')
                      ->where('absensi.tanggal', $tanggal);
                      
        if($kelas_id != 'all' && !empty($kelas_id)) {
            $builder->where('siswa.kelas_id', $kelas_id);
        }
        
        $data['riwayat'] = $builder->orderBy('absensi.waktu_masuk', 'DESC')->get()->getResultArray();
        
        return view('riwayat/index', $data);
    }
}
