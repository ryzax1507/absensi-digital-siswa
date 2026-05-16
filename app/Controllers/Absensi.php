<?php

// Konfigurasi dibawah adalah untuk mendefinisikan namespace untuk controller Absensi
namespace App\Controllers;

// Konfigurasi dibawah adalah untuk menggunakan BaseController bawaan CI4
use App\Controllers\BaseController;

// Konfigurasi dibawah adalah untuk membuat Class Absensi yang mengurus logika absensi siswa
class Absensi extends BaseController
{
    // Konfigurasi dibawah adalah untuk memuat tampilan halaman scan QR Code atau RFID
    public function scan()
    {
        return view('absensi/scan');
    }

    // Konfigurasi dibawah adalah untuk memproses data dari scanner (QR Code/RFID)
    public function process_qr()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid Request']);
        }

        $qr_token = $this->request->getPost('qr_token');
        
        $db = \Config\Database::connect();
        $siswa = $db->table('siswa')
                    ->groupStart()
                        ->where('qr_code', $qr_token)
                        ->orWhere('rfid', $qr_token)
                    ->groupEnd()
                    ->get()->getRowArray();

        if (!$siswa) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'QR Code Tidak Dikenali!']);
        }

        if ($siswa['status'] !== 'aktif') {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Status siswa nonaktif!']);
        }

        if (!empty($siswa['skorsing_until']) && strtotime($siswa['skorsing_until']) >= strtotime(date('Y-m-d'))) {
            $formattedDate = date('d M Y', strtotime($siswa['skorsing_until']));
            return $this->response->setJSON(['status' => 'error', 'message' => "Siswa dalam masa skorsing hingga $formattedDate!"]);
        }

        $tanggal_hari_ini = date('Y-m-d');
        $waktu_sekarang = date('H:i:s');
        
        $cekAbsen = $db->table('absensi')->where(['siswa_id' => $siswa['id'], 'tanggal' => $tanggal_hari_ini])->get()->getRowArray();

        // Ambil jadwal hari ini 
        $dayNum = date('N'); // 1 = Monday, 7 = Sunday
        $days = [1 => 'senin', 2 => 'selasa', 3 => 'rabu', 4 => 'kamis', 5 => 'jumat', 6 => 'sabtu', 7 => 'minggu'];
        $nama_hari = $days[$dayNum]; 
        
        $jadwal = $db->table('jadwal')->where('hari', $nama_hari)->get()->getRowArray();

        // Jika tidak ada jadwal (misal database kosong/belum disetup) -> default ke hadir saja agar tdk error
        $status_jam = 'hadir';
        if ($jadwal) {
            $status_jam = ($waktu_sekarang > $jadwal['batas_terlambat']) ? 'terlambat' : 'hadir';
        }

        if (!$cekAbsen) {
            // PROSES ABSEN MASUK
            $db->table('absensi')->insert([
                'siswa_id' => $siswa['id'],
                'tanggal' => $tanggal_hari_ini,
                'waktu_masuk' => $waktu_sekarang,
                'status_masuk' => $status_jam
            ]);

            // WA Notification
            $this->kirimWA($siswa['no_wa_ortu'], $siswa['nama_siswa'], 'Masuk', $waktu_sekarang);

            return $this->response->setJSON([
                'status' => 'success', 
                'message' => 'Berhasil Absen Masuk!',
                'data' => $siswa,
                'absen' => [
                    'waktu_masuk' => $waktu_sekarang,
                    'waktu_pulang' => '-',
                    'status_teks' => ($status_jam == 'hadir') ? 'Tepat Waktu' : 'Terlambat'
                ]
            ]);
        } else {
            // PROSES ABSEN PULANG
            if ($cekAbsen['waktu_pulang'] != null) {
                return $this->response->setJSON(['status' => 'warning', 'message' => 'Telah absen masuk & pulang hari ini.']);
            }
            
            $db->table('absensi')->where('id', $cekAbsen['id'])->update([
                'waktu_pulang' => $waktu_sekarang,
                'status_pulang' => 'pulang'
            ]);

            $this->kirimWA($siswa['no_wa_ortu'], $siswa['nama_siswa'], 'Pulang', $waktu_sekarang);

            return $this->response->setJSON([
                'status' => 'success', 
                'message' => 'Berhasil Absen Pulang!',
                'data' => $siswa,
                'absen' => [
                    'waktu_masuk' => $cekAbsen['waktu_masuk'],
                    'waktu_pulang' => $waktu_sekarang,
                    'status_teks' => ($cekAbsen['status_masuk'] == 'hadir') ? 'Tepat Waktu' : 'Terlambat'
                ]
            ]);
        }
    }

    // Konfigurasi dibawah adalah untuk mengirimkan notifikasi WhatsApp ke orang tua
    private function kirimWA($no_wa, $nama, $tipe, $waktu)
    {
        if(!$no_wa) return;
        
        helper('settings');
        $token = get_setting('WA_TOKEN');
        $gateway = get_setting('WA_GATEWAY');
        $nama_sekolah = get_setting('NAMA_SEKOLAH', 'SMKN 4 TAKALAR');
        
        if (empty($token)) return;

        $pesan = "Pemberitahuan $nama_sekolah:\nAnak Anda *{$nama}* telah melakukan absensi *{$tipe}* pada jam {$waktu}.\n\nSalam,\nE-Absensi $nama_sekolah.";
        
        if ($gateway == 'fonnte') {
            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://api.fonnte.com/send',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 5,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => array(
                    'target' => $no_wa,
                    'message' => $pesan, 
                    'countryCode' => '62',
                ),
                CURLOPT_HTTPHEADER => array(
                    "Authorization: $token"
                ),
            ));
            
            // Execute as background processing if needed, but for now blocking timeout is 5s
            curl_exec($curl);
            curl_close($curl);
        }
    }

    // Konfigurasi dibawah adalah untuk mengambil data statistik absensi hari ini (Ajax API)
    public function getStats()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid Request']);
        }

        $db = \Config\Database::connect();
        $tanggal_hari_ini = date('Y-m-d');
        
        $total = $db->table('absensi')->where('tanggal', $tanggal_hari_ini)->countAllResults();
        $tepat_waktu = $db->table('absensi')->where('tanggal', $tanggal_hari_ini)->where('status_masuk', 'hadir')->countAllResults();
        $terlambat = $db->table('absensi')->where('tanggal', $tanggal_hari_ini)->where('status_masuk', 'terlambat')->countAllResults();
        $sudah_pulang = $db->table('absensi')->where('tanggal', $tanggal_hari_ini)->where('waktu_pulang !=', null)->countAllResults();

        return $this->response->setJSON([
            'total' => $total,
            'tepat_waktu' => $tepat_waktu,
            'terlambat' => $terlambat,
            'sudah_pulang' => $sudah_pulang
        ]);
    }
}
