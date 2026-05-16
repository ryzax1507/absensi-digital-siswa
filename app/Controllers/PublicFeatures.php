<?php

// Konfigurasi dibawah adalah untuk namespace PublicFeatures
namespace App\Controllers;

// Konfigurasi dibawah adalah untuk memanggil base controller
use App\Controllers\BaseController;

// Konfigurasi dibawah adalah untuk logic halaman publik atau fitur yang dapat diakses tamu / wali murid tanpa login
class PublicFeatures extends BaseController
{
    // Konfigurasi dibawah adalah untuk halaman dimana user publik bisa melihat rekapitulasi kehadiran berdasarkan kelas
    public function rekapitulasi()
    {
        $db = \Config\Database::connect();
        helper('settings');
        
        // Cek status Publik dari Pengaturan
        $status_publik = get_setting('REKAP_PUBLIK', '0');
        if($status_publik != '1') {
            return view('features/public_rekapitulasi_closed');
        }

        $kelas_id = $this->request->getGet('kelas_id');
        $bulan    = $this->request->getGet('bulan') ?? date('m');
        $tahun    = $this->request->getGet('tahun') ?? date('Y');

        $jumlah_hari = cal_days_in_month(CAL_GREGORIAN, (int)$bulan, (int)$tahun);

        $data = [
            'title'       => 'Rekapitulasi Data Absensi',
            'kelas'       => $db->table('kelas')->orderBy('nama_kelas', 'ASC')->get()->getResultArray(),
            'kelas_id'    => $kelas_id,
            'bulan'       => $bulan,
            'tahun'       => $tahun,
            'jumlah_hari' => $jumlah_hari,
            'rekap'       => []
        ];

        if ($kelas_id) {
            $siswa = $db->table('siswa')
                       ->where('kelas_id', $kelas_id)
                       ->orderBy('nama_siswa', 'ASC')
                       ->get()->getResultArray();

            foreach ($siswa as $s) {
                // Ambil data absensi siswa di bulan dan tahun tersebut
                $absensi_raw = $db->table('absensi')
                                  ->where('siswa_id', $s['id'])
                                  ->where("MONTH(tanggal) = $bulan")
                                  ->where("YEAR(tanggal) = $tahun")
                                  ->get()->getResultArray();
                
                // Mapping absensi per tanggal: tanggal => status_masuk
                $absensi_map = [];
                foreach ($absensi_raw as $ab) {
                    $tgl = (int)date('d', strtotime($ab['tanggal']));
                    $absensi_map[$tgl] = $ab['status_masuk'];
                }

                $detail_harian = [];
                for ($d = 1; $d <= $jumlah_hari; $d++) {
                    $timestamp = strtotime("$tahun-$bulan-$d");
                    $hari_nama = date('l', $timestamp);
                    
                    // Cek Libur (Minggu & Sabtu)
                    if ($hari_nama == 'Sunday' || $hari_nama == 'Saturday') {
                        $detail_harian[$d] = 'L'; // Libur
                    } else {
                        // Jika ada data absensi
                        if (isset($absensi_map[$d])) {
                            $status = $absensi_map[$d];
                            if ($status == 'hadir') $detail_harian[$d] = 'H';
                            elseif ($status == 'terlambat') $detail_harian[$d] = 'T';
                            elseif ($status == 'sakit') $detail_harian[$d] = 'S';
                            elseif ($status == 'izin') $detail_harian[$d] = 'I';
                            elseif ($status == 'alpa') $detail_harian[$d] = 'A';
                            else $detail_harian[$d] = '-';
                        } else {
                            $today = date('Y-m-d');
                            $check_date = date('Y-m-d', $timestamp);
                            if ($check_date < $today) {
                                $detail_harian[$d] = 'A'; // Auto Alpa jika hari sudah lewat
                            } else {
                                $detail_harian[$d] = '-'; // Mendatang
                            }
                        }
                    }
                }

                $data['rekap'][] = [
                    'nama'   => $s['nama_siswa'],
                    'nis'    => $s['nis'],
                    'harian' => $detail_harian
                ];
            }
        }

        return view('features/public_rekapitulasi', $data);
    }
}
