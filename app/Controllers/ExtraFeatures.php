<?php

// Konfigurasi dibawah adalah untuk mendefinisikan namespace
namespace App\Controllers;

// Konfigurasi dibawah adalah untuk memanggil class dasar CodeIgniter
use App\Controllers\BaseController;

// Konfigurasi dibawah adalah untuk Class ExtraFeatures yang menangani fitur tambahan seperti rekap, laporan, dan absensi manual
class ExtraFeatures extends BaseController
{
    // Konfigurasi dibawah adalah untuk mengambil daftar kelas secara dinamis berdasarkan role user (khususnya untuk wali kelas)
    public function getDynamicKelas($db)
    {
        $query = $db->table('kelas')->orderBy('nama_kelas', 'ASC');
        if (session()->get('role') === 'guru' && session()->get('id_guru')) {
            $query->where('wali_kelas_id', session()->get('id_guru'));
        }
        return $query->get()->getResultArray();
    }

    // Konfigurasi dibawah adalah untuk memuat halaman data petugas
    public function petugas()
    {
        $data = ['title' => 'Data Petugas'];
        return view('features/petugas', $data);
    }

    // Konfigurasi dibawah adalah untuk memuat halaman form absensi siswa secara manual oleh guru/admin
    public function absenSiswa()
    {
        $db = \Config\Database::connect();
        $kelas_id = $this->request->getGet('kelas_id');
        $tanggal  = $this->request->getGet('tanggal') ?? date('Y-m-d');
        
        $data = [
            'title'      => 'Absensi Siswa (Manual)',
            'kelas'      => $this->getDynamicKelas($db),
            'kelas_id'   => $kelas_id,
            'tanggal'    => $tanggal,
            'siswa_list' => []
        ];

        if ($kelas_id) {
            $data['siswa_list'] = $db->table('siswa')
                ->select('siswa.id, siswa.nama_siswa, siswa.nis, absensi.status_masuk as status, absensi.id as absen_id')
                ->join('absensi', "absensi.siswa_id = siswa.id AND absensi.tanggal = '$tanggal'", 'left')
                ->where('siswa.kelas_id', $kelas_id)
                ->orderBy('siswa.nama_siswa', 'ASC')
                ->get()->getResultArray();
        }

        return view('features/absen_siswa', $data);
    }

    // Konfigurasi dibawah adalah untuk memproses dan menyimpan rekap absensi manual ke database
    public function storeAbsenManual()
    {
        $db = \Config\Database::connect();
        $absensi = $this->request->getPost('absen'); // [siswa_id => status]
        $tanggal = $this->request->getPost('tanggal');

        if ($absensi && is_array($absensi)) {
            foreach ($absensi as $siswa_id => $status) {
                // Cek apakah sudah ada datanya
                $exists = $db->table('absensi')->where(['siswa_id' => $siswa_id, 'tanggal' => $tanggal])->get()->getRow();
                
                if ($exists) {
                    $db->table('absensi')->where('id', $exists->id)->update(['status_masuk' => $status]);
                } else {
                    $db->table('absensi')->insert([
                        'siswa_id'     => $siswa_id,
                        'tanggal'      => $tanggal,
                        'status_masuk' => $status,
                        'waktu_masuk'  => date('H:i:s') 
                    ]);
                }
            }
        }

        return redirect()->back()->with('success', 'Absensi berhasil disimpan!');
    }

    // Konfigurasi dibawah adalah untuk menampilkan layar monitor kehadiran real-time
    public function kehadiran()
    {
        $db = \Config\Database::connect();
        $tanggal = date('Y-m-d');
        
        $data = [
            'title'   => 'Manajemen Kehadiran Real-time',
            'stats'   => [
                'total_siswa' => $db->table('siswa')->countAllResults(),
                'hadir'       => $db->table('absensi')->where('tanggal', $tanggal)->where('status_masuk', 'hadir')->countAllResults(),
                'telat'       => $db->table('absensi')->where('tanggal', $tanggal)->where('status_masuk', 'terlambat')->countAllResults(),
                'sakit'       => $db->table('absensi')->where('tanggal', $tanggal)->where('status_masuk', 'sakit')->countAllResults(),
                'izin'        => $db->table('absensi')->where('tanggal', $tanggal)->where('status_masuk', 'izin')->countAllResults(),
                'alpa'        => $db->table('absensi')->where('tanggal', $tanggal)->where('status_masuk', 'alpa')->countAllResults(),
            ],
            'recent'  => $db->table('absensi')
                            ->select('absensi.*, siswa.nama_siswa, siswa.foto, kelas.nama_kelas')
                            ->join('siswa', 'siswa.id = absensi.siswa_id')
                            ->join('kelas', 'kelas.id = siswa.kelas_id', 'left')
                            ->where('absensi.tanggal', $tanggal)
                            ->orderBy('absensi.waktu_masuk', 'DESC')
                            ->limit(10)
                            ->get()->getResultArray()
        ];
        
        return view('features/kehadiran', $data);
    }

    // Konfigurasi dibawah adalah untuk merekapitulasi data absen setiap siswa di bulan tertentu
    public function rekapitulasi()
    {
        $db = \Config\Database::connect();
        $kelas_id = $this->request->getGet('kelas_id');
        $bulan    = $this->request->getGet('bulan') ?? date('m');
        $tahun    = $this->request->getGet('tahun') ?? date('Y');

        // Hitung jumlah hari dalam bulan terpilih
        $jumlah_hari = cal_days_in_month(CAL_GREGORIAN, (int)$bulan, (int)$tahun);

        $data = [
            'title'       => 'Rekapitulasi Data Absensi',
            'kelas'       => $this->getDynamicKelas($db),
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
                            // Jika belum ada data dan bukan hari libur, asumsikan belum absen atau alpa jika sudah lewat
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

        return view('features/rekapitulasi', $data);
    }

    // Konfigurasi dibawah adalah untuk merubah akses publik hasil rekapitulasi absensi
    public function toggleRekapPublik()
    {
        if (session()->get('role') !== 'superadmin') {
            return redirect()->back()->with('error', 'Akses ditolak. Hanya superadmin yang dapat mengubah pengaturan ini.');
        }

        $db = \Config\Database::connect();
        
        // Ambil nilai saat ini
        $settings = $db->table('pengaturan')->where('kunci', 'REKAP_PUBLIK')->get()->getRowArray();
        $currentValue = $settings ? $settings['nilai'] : '0';
        
        $newValue = ($currentValue == '1') ? '0' : '1';

        // Delete dan insert baru untuk menghindari redudansi
        $db->table('pengaturan')->where('kunci', 'REKAP_PUBLIK')->delete();
        $db->table('pengaturan')->insert([
            'kunci' => 'REKAP_PUBLIK',
            'nilai' => $newValue,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        $status = ($newValue == '1') ? 'Publik' : 'Private';
        return redirect()->back()->with('success', "Status Rekapitulasi berhasil diubah menjadi $status.");
    }

    // Konfigurasi dibawah adalah untuk menampilkan halaman laporan detail kehadiran yang bisa dicetak PDF/Excel
    public function laporan()
    {
        $db = \Config\Database::connect();
        $kelas_id = $this->request->getGet('kelas_id');
        $bulan = $this->request->getGet('bulan') ?? date('m');
        $tahun = $this->request->getGet('tahun') ?? date('Y');

        $data = [
            'title'    => 'Laporan Kehadiran Bulanan',
            'kelas'    => $this->getDynamicKelas($db),
            'kelas_id' => $kelas_id,
            'bulan'    => $bulan,
            'tahun'    => $tahun,
            'jumlah_hari' => cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun),
            'rekap'    => []
        ];

        if ($kelas_id) {
            $siswa = $db->table('siswa')
                        ->where('kelas_id', $kelas_id)
                        ->orderBy('nama_siswa', 'ASC')
                        ->get()->getResultArray();
            
            foreach ($siswa as $s) {
                $detail_harian = [];
                for ($d = 1; $d <= $data['jumlah_hari']; $d++) {
                    $tanggal = $tahun . '-' . $bulan . '-' . str_pad($d, 2, '0', STR_PAD_LEFT);
                    $timestamp = strtotime($tanggal);
                    $hari_nama = strtolower(date('l', $timestamp));

                    // Cek Libur (Minggu atau status libur di tabel jadwal)
                    $is_libur = ($hari_nama == 'sunday');
                    if (!$is_libur) {
                        $jadwal = $db->table('jadwal')->where('hari', $hari_nama)->get()->getRowArray();
                        if ($jadwal && $jadwal['status'] == 'libur') $is_libur = true;
                    }

                    if ($is_libur) {
                        $detail_harian[$d] = 'L';
                    } else {
                        $absensi = $db->table('absensi')
                                     ->where('siswa_id', $s['id'])
                                     ->where('tanggal', $tanggal)
                                     ->get()->getRowArray();
                        
                        if ($absensi) {
                            $status = $absensi['status_masuk'];
                            if ($status == 'hadir') $detail_harian[$d] = 'H';
                            elseif ($status == 'terlambat') $detail_harian[$d] = 'T';
                            elseif ($status == 'sakit') $detail_harian[$d] = 'S';
                            elseif ($status == 'izin') $detail_harian[$d] = 'I';
                            elseif ($status == 'alpa') $detail_harian[$d] = 'A';
                            else $detail_harian[$d] = '-';
                        } else {
                            $today = date('Y-m-d');
                            if ($tanggal < $today) {
                                $detail_harian[$d] = 'A'; // Auto Alpa jika hari sudah lewat
                            } else {
                                $detail_harian[$d] = '-';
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

        return view('features/laporan', $data);
    }

    // Konfigurasi dibawah adalah untuk memuat hasil dari ringkasan absensi seluruh murid dalam satu kelas
    public function laporanKelas()
    {
        $db = \Config\Database::connect();
        $kelas_id = $this->request->getGet('kelas_id');
        $bulan = $this->request->getGet('bulan') ?? date('m');
        $tahun = $this->request->getGet('tahun') ?? date('Y');

        $data = [
            'title'    => 'Laporan Ringkasan Kelas',
            'kelas'    => $this->getDynamicKelas($db),
            'kelas_id' => $kelas_id,
            'bulan'    => $bulan,
            'tahun'    => $tahun,
            'stat'     => []
        ];

        if ($kelas_id) {
            $siswa = $db->table('siswa')
                        ->where('kelas_id', $kelas_id)
                        ->orderBy('nama_siswa', 'ASC')
                        ->get()->getResultArray();
            
            foreach ($siswa as $s) {
                $absensi = $db->table('absensi')
                             ->where('siswa_id', $s['id'])
                             ->where("MONTH(tanggal)", $bulan)
                             ->where("YEAR(tanggal)", $tahun)
                             ->get()->getResultArray();
                
                $h = 0; $t = 0; $i = 0; $s_count = 0; $a = 0;
                foreach($absensi as $ab) {
                    if($ab['status_masuk'] == 'hadir') $h++;
                    elseif($ab['status_masuk'] == 'terlambat') $t++;
                    elseif($ab['status_masuk'] == 'izin') $i++;
                    elseif($ab['status_masuk'] == 'sakit') $s_count++;
                    elseif($ab['status_masuk'] == 'alpa') $a++;
                }

                $data['stat'][] = [
                    'nama' => $s['nama_siswa'],
                    'nis' => $s['nis'],
                    'hadir' => $h,
                    'telat' => $t,
                    'izin' => $i,
                    'sakit' => $s_count,
                    'alpa' => $a,
                    'total' => $h + $t + $i + $s_count + $a
                ];
            }
        }

        return view('features/laporan_kelas', $data);
    }

    // Konfigurasi dibawah adalah untuk mengakses halaman Pusat Generate QR Code massal
    public function generateQr()
    {
        $db = \Config\Database::connect();
        
        $data = [
            'title'    => 'Pusat Generate QR Code',
            'no_qr'    => $db->table('siswa')->where('rfid !=', '')->countAllResults(),
            'total'    => $db->table('siswa')->countAllResults()
        ];

        return view('features/generate_qr', $data);
    }

    // Konfigurasi dibawah adalah untuk memproses pembuatan/generate ulang gambar QR Code milik semua siswa
    public function processGenerate()
    {
        $db = \Config\Database::connect();
        $siswa = $db->table('siswa')->get()->getResultArray();
        
        // Load library QRCode (pastikan sudah terinstall via composer seperti di controller Siswa)
        $options = new \chillerlan\QRCode\QROptions([
            'version'      => 5,
            'outputType'   => \chillerlan\QRCode\QRCode::OUTPUT_MARKUP_SVG, // Default awal, nanti dikonversi
            'eccLevel'     => \chillerlan\QRCode\QRCode::ECC_L,
        ]);

        $qrcode = new \chillerlan\QRCode\QRCode($options);
        
        foreach ($siswa as $s) {
            $rfid = $s['rfid'] ?: $s['nis']; // Fallback ke NIS jika RFID kosong
            if (empty($rfid)) continue;

            $path = FCPATH . 'uploads/qr/' . $rfid . '.jpg';
            
            // Generate QR Logic (Simplified similar to Siswa controller but ensures jpg)
            // Karena library kita butuh plugin GD untuk JPG, panggil library dgn opsi JPG jika ada
            $options_jpg = new \chillerlan\QRCode\QROptions([
                'version'      => 5,
                'outputType'   => \chillerlan\QRCode\QRCode::OUTPUT_IMAGE_JPG,
                'quality'      => 90,
            ]);
            
            $qr_jpg = new \chillerlan\QRCode\QRCode($options_jpg);
            $qr_jpg->render($rfid, $path);

            // Sync qr_code field in DB to match RFID
            $db->table('siswa')->where('id', $s['id'])->update(['qr_code' => $rfid]);
        }

        return redirect()->to('/admin/generate')->with('success', 'Seluruh Kode QR telah berhasil diregenerasi!');
    }

    // Konfigurasi dibawah adalah untuk menampilkan kartu QR siswa di kelas tertentu untuk diprint masal
    public function qrSiswa()
    {
        $db = \Config\Database::connect();
        $kelas_id = $this->request->getGet('kelas_id');
        
        $settings = $db->table('pengaturan')->get()->getResultArray();
        $mapped_settings = [];
        foreach($settings as $s) {
            $mapped_settings[$s['kunci']] = $s['nilai'];
        }

        $data = [
            'title'    => 'Kartu QR Siswa',
            'kelas'    => $this->getDynamicKelas($db),
            'kelas_id' => $kelas_id,
            'siswa'    => [],
            'sekolah'  => $mapped_settings
        ];

        if ($kelas_id) {
            $data['siswa'] = $db->table('siswa')
                                ->select('siswa.*, kelas.nama_kelas')
                                ->join('kelas', 'kelas.id = siswa.kelas_id', 'left')
                                ->where('siswa.kelas_id', $kelas_id)
                                ->orderBy('siswa.nama_siswa', 'ASC')
                                ->get()->getResultArray();
        }

        return view('features/qr_siswa', $data);
    }

    // Konfigurasi dibawah adalah untuk mendownload sekumpulan file QR Code dalam format file ZIP
    public function downloadQrZip()
    {
        $db = \Config\Database::connect();
        $kelas_id = $this->request->getGet('kelas_id');

        if (!$kelas_id) {
            return redirect()->back()->with('error', 'Pilih kelas terlebih dahulu.');
        }

        $kelas = $db->table('kelas')->where('id', $kelas_id)->get()->getRowArray();
        $siswa = $db->table('siswa')->where('kelas_id', $kelas_id)->get()->getResultArray();

        if (empty($siswa)) {
            return redirect()->back()->with('error', 'Tidak ada data siswa di kelas ini.');
        }

        $zip = new \ZipArchive();
        $zipName = 'QR_' . str_replace(' ', '_', $kelas['nama_kelas']) . '_' . time() . '.zip';
        $fullPath = WRITEPATH . 'uploads/' . $zipName;

        // Ensure directory exists
        if (!is_dir(WRITEPATH . 'uploads/')) {
            mkdir(WRITEPATH . 'uploads/', 0777, true);
        }

        if ($zip->open($fullPath, \ZipArchive::CREATE) !== TRUE) {
            return redirect()->back()->with('error', 'Gagal membuat file ZIP.');
        }

        $count = 0;
        foreach ($siswa as $s) {
            $rfid = $s['rfid'] ?: $s['nis'];
            $qrPath = FCPATH . 'uploads/qr/' . $rfid . '.jpg';

            if (file_exists($qrPath)) {
                // Name inside zip: NamaSiswa_RFID.jpg
                $filenameInsideZip = str_replace(' ', '_', $s['nama_siswa']) . '_' . $rfid . '.jpg';
                $zip->addFile($qrPath, $filenameInsideZip);
                $count++;
            }
        }

        $zip->close();

        if ($count === 0) {
            @unlink($fullPath);
            return redirect()->back()->with('error', 'File fisik QR Code tidak ditemukan di folder uploads/qr/. Silakan generate ulang.');
        }

        // Return the download
        return $this->response->download($fullPath, null)->setFileName($zipName);
    }
}
