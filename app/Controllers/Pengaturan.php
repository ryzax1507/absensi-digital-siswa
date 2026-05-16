<?php

// Konfigurasi dibawah adalah untuk namespace controller Pengaturan
namespace App\Controllers;

// Konfigurasi dibawah adalah untuk memanggil class dasar CodeIgniter
use App\Controllers\BaseController;

// Konfigurasi dibawah adalah untuk mendefinisikan Class Pengaturan Sistem (WhatsApp, Logo, TTD)
class Pengaturan extends BaseController
{
    // Konfigurasi dibawah adalah untuk menampilkan form menu Setting Aplikasi
    public function index()
    {
        $db = \Config\Database::connect();
        
        $data['title'] = 'Pengaturan Umum';
        
        try {
            $data['settings'] = $db->table('pengaturan')->get()->getResultArray();
            $mapped_settings = [];
            foreach($data['settings'] as $s) {
                $mapped_settings[$s['kunci']] = $s['nilai'];
            }
            $data['mapped'] = $mapped_settings;
        } catch (\Exception $e) {
            $data['mapped'] = [];
        }

        return view('pengaturan/index', $data);
    }

    // Konfigurasi dibawah adalah untuk memproses pembaruan dari form setting
    public function update()
    {
        $db = \Config\Database::connect();
        
        // 1. WhatsApp Settings
        if ($this->request->getPost('wa_token') !== null) {
            $this->saveSetting('WA_TOKEN', $this->request->getPost('wa_token'));
            $this->saveSetting('WA_GATEWAY', $this->request->getPost('wa_gateway'));
        }

        // 2. Identitas Sekolah
        $identitas = ['nama_sekolah', 'dinas_terkait', 'alamat_sekolah', 'kepala_sekolah', 'nip_kepala_sekolah'];
        foreach ($identitas as $id) {
            if ($this->request->getPost($id) !== null) {
                $this->saveSetting(strtoupper($id), $this->request->getPost($id));
            }
        }

        // 3. Personalisasi (Tema)
        if ($this->request->getPost('tema_warna') !== null) {
            $this->saveSetting('TEMA_WARNA', $this->request->getPost('tema_warna'));
        }

        // 4. Logo Upload
        $logo = $this->request->getFile('logo_aplikasi');
        if ($logo && $logo->isValid() && !$logo->hasMoved()) {
            $publicPath = FCPATH . 'assets/img/logo/';
            if (!is_dir($publicPath)) {
                mkdir($publicPath, 0755, true);
            }
            
            // Delete old logo if exists
            $oldLogo = $db->table('pengaturan')->where('kunci', 'LOGO_APLIKASI')->get()->getRowArray();
            if ($oldLogo && !empty($oldLogo['nilai']) && file_exists($publicPath . $oldLogo['nilai'])) {
                @unlink($publicPath . $oldLogo['nilai']);
            }

            $newName = 'logo_' . time() . '.' . $logo->getExtension();
            $logo->move($publicPath, $newName);
            $this->saveSetting('LOGO_APLIKASI', $newName);
        }

        // 5. Tanda Tangan Upload
        $ttd = $this->request->getFile('tanda_tangan');
        if ($ttd && $ttd->isValid() && !$ttd->hasMoved()) {
            $publicPath = FCPATH . 'assets/img/ttd/';
            if (!is_dir($publicPath)) {
                mkdir($publicPath, 0755, true);
            }
            
            // Delete old ttd if exists
            $oldTtd = $db->table('pengaturan')->where('kunci', 'TANDA_TANGAN')->get()->getRowArray();
            if ($oldTtd && !empty($oldTtd['nilai']) && file_exists($publicPath . $oldTtd['nilai'])) {
                @unlink($publicPath . $oldTtd['nilai']);
            }

            $newName = 'ttd_' . time() . '.' . $ttd->getExtension();
            $ttd->move($publicPath, $newName);
            $this->saveSetting('TANDA_TANGAN', $newName);
        }
        
        return redirect()->to('/admin/pengaturan')->with('success', 'Seluruh pengaturan berhasil diperbarui!');
    }

    // Konfigurasi dibawah adalah helper/fungsi untuk menyimpan setiap key pengaturan secara dinamis ke DB
    private function saveSetting($key, $value)
    {
        $db = \Config\Database::connect();
        
        // Delete any existing entries for this key to prevent duplicates
        $db->table('pengaturan')->where('kunci', $key)->delete();
        
        // Insert clean record
        $db->table('pengaturan')->insert([
            'kunci' => $key,
            'nilai' => $value,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }
}
