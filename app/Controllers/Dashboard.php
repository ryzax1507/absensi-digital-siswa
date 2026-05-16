<?php

// Konfigurasi dibawah adalah untuk namespace controller Dashboard
namespace App\Controllers;

// Konfigurasi dibawah adalah untuk memanggil base controller dari ci4 
use App\Controllers\BaseController;

// Konfigurasi dibawah adalah untuk membuat Class Dashboard untuk memuat halaman awal (beranda) aplikasi administrator
class Dashboard extends BaseController
{
    // Konfigurasi dibawah adalah untuk menampilkan statistik jumlah data dan aktivitas sistem
    public function index()
    {
        $db = \Config\Database::connect();
        
        $data['title'] = 'Dashboard Statistik';
        
        // Error handling fallback for metrics when DB is not ready
        try {
            $data['total_siswa'] = $db->table('siswa')->where('status', 'aktif')->countAllResults();
            $data['total_kelas'] = $db->table('kelas')->countAllResults();
            
            $tanggal_hari_ini = date('Y-m-d');
            $data['hadir_hari_ini'] = $db->table('absensi')->where('tanggal', $tanggal_hari_ini)->where('status_masuk', 'hadir')->countAllResults();
            $data['terlambat_hari_ini'] = $db->table('absensi')->where('tanggal', $tanggal_hari_ini)->where('status_masuk', 'terlambat')->countAllResults();
            
            // Konfigurasi dibawah adalah untuk menarik riwayat Aktivitas scan terbaru (Maksimal 5)
            $data['aktivitas'] = $db->table('absensi')
                                ->select('absensi.*, siswa.nama_siswa, siswa.kelas_id, siswa.foto, kelas.nama_kelas')
                                ->join('siswa', 'siswa.id = absensi.siswa_id')
                                ->join('kelas', 'kelas.id = siswa.kelas_id', 'left')
                                ->orderBy('absensi.id', 'DESC')
                                ->limit(5)
                                ->get()
                                ->getResultArray();

            $data['sakit_hari_ini'] = $db->table('absensi')->where('tanggal', $tanggal_hari_ini)->where('status_masuk', 'sakit')->countAllResults();
            $data['izin_hari_ini'] = $db->table('absensi')->where('tanggal', $tanggal_hari_ini)->where('status_masuk', 'izin')->countAllResults();
            $data['alfa_hari_ini'] = $db->table('absensi')->where('tanggal', $tanggal_hari_ini)->where('status_masuk', 'alfa')->countAllResults();

        } catch (\Exception $e) {
            $data['total_siswa'] = 0;
            $data['total_kelas'] = 0;
            $data['hadir_hari_ini'] = 0;
            $data['terlambat_hari_ini'] = 0;
            $data['aktivitas'] = [];
            
            $data['sakit_hari_ini'] = 0;
            $data['izin_hari_ini'] = 0;
            $data['alfa_hari_ini'] = 0;
        }

        // Mock data for 7-day chart
        $data['dateRange'] = [];
        $data['grafikKehadiranSiswa'] = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = date('d M', strtotime("-$i days"));
            $data['dateRange'][] = $date;
            // Generate some random mockup data for the chart, ending with current actual count
            $data['grafikKehadiranSiswa'][] = ($i == 0) ? ($data['hadir_hari_ini'] + $data['terlambat_hari_ini']) : rand(10, 30);
        }

        return view('dashboard/index', $data);
    }
}
