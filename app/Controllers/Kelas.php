<?php

// Konfigurasi dibawah adalah untuk mendefinisikan namespace bagi file Controller Kelas ini
namespace App\Controllers;

// Konfigurasi dibawah adalah untuk memanggil class bawaan CodeIgniter
use App\Controllers\BaseController;

// Konfigurasi dibawah adalah untuk membuat Class Kelas yang menangani pengaturan Kelas & Jurusan
class Kelas extends BaseController
{
    // Konfigurasi dibawah adalah untuk menampilkan halaman daftar Kelas beserta guru walinya
    public function index()
    {
        $db = \Config\Database::connect();
        
        $data['title'] = 'Data Kelas & Jurusan';
        
        try {
            $data['kelas']   = $db->table('kelas')
                                  ->select('kelas.*, guru.nama_guru as wali_kelas')
                                  ->join('guru', 'guru.id = kelas.wali_kelas_id', 'left')
                                  ->orderBy('kelas.nama_kelas', 'ASC')
                                  ->get()->getResultArray();
            $data['jurusan'] = $db->table('jurusan')->orderBy('nama_jurusan', 'ASC')->get()->getResultArray();
            $data['walikelas'] = $db->table('guru')
                                    ->whereIn('jenis_tugas', ['Wali Kelas', 'Guru Mapel & Wali Kelas'])
                                    ->orderBy('nama_guru', 'ASC')
                                    ->get()->getResultArray();
        } catch (\Exception $e) {
            $data['kelas']   = [];
            $data['jurusan'] = [];
        }

        return view('kelas/index', $data);
    }

    // Konfigurasi dibawah adalah untuk menyimpan data tambah Kelas baru ke database
    public function store()
    {
        $db = \Config\Database::connect();
        
        $rules = [
            'tingkat' => 'required',
            'jurusan' => 'required',
            'nomor'   => 'required|numeric'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', 'Validasi gagal. Pastikan tingkat, jurusan, dan nomor kelas diisi dengan benar.');
        }

        $tingkat = $this->request->getPost('tingkat');
        $jurusan = $this->request->getPost('jurusan');
        $nomor   = $this->request->getPost('nomor');

        // Gabungkan untuk nama final kelas, cth: XII TKJ 2
        $nama_kelas = $tingkat . ' ' . $jurusan . ' ' . $nomor;

        // Cek apakah kelas sudah ada
        $exists = $db->table('kelas')->where('nama_kelas', $nama_kelas)->countAllResults();
        if ($exists > 0) {
            return redirect()->back()->with('error', "Kelas $nama_kelas sudah ada.");
        }

        $data = [
            'nama_kelas'    => $nama_kelas,
            'wali_kelas_id' => $this->request->getPost('wali_kelas_id') ?: null,
            'created_at'    => date('Y-m-d H:i:s'),
            'updated_at'    => date('Y-m-d H:i:s'),
        ];

        $db->table('kelas')->insert($data);
        return redirect()->to('/admin/kelas')->with('success', "Kelas $nama_kelas berhasil ditambahkan!");
    }

    // Konfigurasi dibawah adalah untuk memanggil data detail suatu kelas yang akan diubah (edit)
    public function edit($id)
    {
        $db = \Config\Database::connect();
        
        $kelas = $db->table('kelas')->where('id', $id)->get()->getRowArray();
        if (!$kelas) {
            return redirect()->to('/admin/kelas')->with('error', 'Data kelas tidak ditemukan.');
        }

        // Parse nama_kelas misal "XII TKJ 2" -> tingkat: XII, jurusan: TKJ, nomor: 2
        $parts = explode(' ', $kelas['nama_kelas']);
        $kelas['tingkat'] = $parts[0] ?? '';
        $kelas['nomor'] = end($parts) ?: '';
        $jurusan_parts = array_slice($parts, 1, -1);
        $kelas['jurusan'] = implode(' ', $jurusan_parts);

        $data = [
            'title'      => 'Data Kelas & Jurusan',
            'edit_kelas' => $kelas,
            'kelas'      => $db->table('kelas')
                                  ->select('kelas.*, guru.nama_guru as wali_kelas')
                                  ->join('guru', 'guru.id = kelas.wali_kelas_id', 'left')
                                  ->orderBy('kelas.nama_kelas', 'ASC')
                                  ->get()->getResultArray(),
            'jurusan'    => $db->table('jurusan')->orderBy('nama_jurusan', 'ASC')->get()->getResultArray(),
            'walikelas'  => $db->table('guru')
                                  ->whereIn('jenis_tugas', ['Wali Kelas', 'Guru Mapel & Wali Kelas'])
                                  ->orderBy('nama_guru', 'ASC')
                                  ->get()->getResultArray()
        ];
        
        return view('kelas/index', $data);
    }

    // Konfigurasi dibawah adalah untuk memperbarui (update) data nama kelas dan walinya di database
    public function update($id)
    {
        $db = \Config\Database::connect();
        $kelas = $db->table('kelas')->where('id', $id)->get()->getRowArray();

        if (!$kelas) {
            return redirect()->to('/admin/kelas')->with('error', 'Data kelas tidak ditemukan.');
        }

        $rules = [
            'tingkat' => 'required',
            'jurusan' => 'required',
            'nomor'   => 'required|numeric'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', 'Validasi gagal. Pastikan tingkat, jurusan, dan nomor kelas diisi dengan benar.');
        }

        $tingkat = $this->request->getPost('tingkat');
        $jurusan = $this->request->getPost('jurusan');
        $nomor   = $this->request->getPost('nomor');

        $nama_kelas = $tingkat . ' ' . $jurusan . ' ' . $nomor;

        // Cek duplicate selain kelas ini sendiri
        $exists = $db->table('kelas')->where('nama_kelas', $nama_kelas)->where('id !=', $id)->countAllResults();
        if ($exists > 0) {
            return redirect()->back()->with('error', "Kelas $nama_kelas sudah ada.");
        }

        $data = [
            'nama_kelas'    => $nama_kelas,
            'wali_kelas_id' => $this->request->getPost('wali_kelas_id') ?: null,
            'updated_at'    => date('Y-m-d H:i:s'),
        ];

        $db->table('kelas')->where('id', $id)->update($data);
        return redirect()->to('/admin/kelas')->with('success', 'Data kelas berhasil diperbarui!');
    }

    // Konfigurasi dibawah adalah untuk menyingkirkan/menghapus data kelas yang dipilih
    public function delete($id)
    {
        $db = \Config\Database::connect();
        $db->table('kelas')->delete(['id' => $id]);
        return redirect()->to('/admin/kelas')->with('success', 'Data kelas berhasil dihapus.');
    }

    // --- Manajemen Jurusan ---

    // Konfigurasi dibawah adalah untuk menambahkan data jurusan/program keahlian yang baru
    public function storeJurusan()
    {
        $db = \Config\Database::connect();
        
        $rules = [
            'nama_jurusan' => 'required',
            'singkatan'    => 'required|alpha_numeric_space'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', 'Validasi gagal. Nama jurusan dan singkatan harus diisi dengan benar.');
        }

        $data = [
            'nama_jurusan' => $this->request->getPost('nama_jurusan'),
            'singkatan'    => strtoupper($this->request->getPost('singkatan')),
            'created_at'   => date('Y-m-d H:i:s'),
            'updated_at'   => date('Y-m-d H:i:s'),
        ];

        $db->table('jurusan')->insert($data);
        return redirect()->to('/admin/kelas')->with('success', 'Data jurusan berhasil ditambahkan!');
    }

    // Konfigurasi dibawah adalah untuk menghapus data jurusan dari database
    public function deleteJurusan($id)
    {
        $db = \Config\Database::connect();
        $db->table('jurusan')->delete(['id' => $id]);
        return redirect()->to('/admin/kelas')->with('success', 'Data jurusan berhasil dihapus.');
    }
}
