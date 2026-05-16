<?php

// Konfigurasi dibawah adalah untuk mendefinisikan namespace untuk controller Guru
namespace App\Controllers;

// Konfigurasi dibawah adalah untuk memanggil class dasar CodeIgniter
use App\Controllers\BaseController;

// Konfigurasi dibawah adalah untuk membuat Class Guru yang akan mengurus menu Data Guru
class Guru extends BaseController
{
    // Konfigurasi dibawah adalah untuk memuat halaman daftar data guru
    public function index()
    {
        $db = \Config\Database::connect();
        
        $data['title'] = 'Data Guru';
        
        try {
            $data['guru'] = $db->table('guru')->orderBy('nama_guru', 'ASC')->get()->getResultArray();
        } catch (\Exception $e) {
            $data['guru'] = [];
        }

        return view('guru/index', $data);
    }

    // Konfigurasi dibawah adalah untuk memproses input data tambah guru ke database
    public function store()
    {
        $db = \Config\Database::connect();
        
        $rules = [
            'nama_guru'   => 'required',
            'jenis_tugas' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', 'Validasi gagal. Pastikan form diisi dengan benar.');
        }

        $data = [
            'nama_guru'   => $this->request->getPost('nama_guru'),
            'nip'         => $this->request->getPost('nip'),
            'no_hp'       => $this->request->getPost('no_hp'),
            'jenis_tugas' => $this->request->getPost('jenis_tugas'),
            'created_at'  => date('Y-m-d H:i:s'),
            'updated_at'  => date('Y-m-d H:i:s'),
        ];

        $db->table('guru')->insert($data);
        return redirect()->to('/admin/guru')->with('success', 'Data guru berhasil ditambahkan!');
    }

    // Konfigurasi dibawah adalah untuk memanggil data guru berdasarkan ID untuk diedit
    public function edit($id)
    {
        $db = \Config\Database::connect();
        
        $guru = $db->table('guru')->where('id', $id)->get()->getRowArray();
        if (!$guru) {
            return redirect()->to('/admin/guru')->with('error', 'Data guru tidak ditemukan.');
        }

        $data = [
            'title'     => 'Data Guru',
            'edit_guru' => $guru,
            'guru'      => $db->table('guru')->orderBy('nama_guru', 'ASC')->get()->getResultArray()
        ];
        
        return view('guru/index', $data);
    }

    // Konfigurasi dibawah adalah untuk menyimpan perubahan update data guru
    public function update($id)
    {
        $db = \Config\Database::connect();
        
        $guru = $db->table('guru')->where('id', $id)->get()->getRowArray();
        if (!$guru) {
            return redirect()->to('/admin/guru')->with('error', 'Data guru tidak ditemukan.');
        }

        $rules = [
            'nama_guru'   => 'required',
            'jenis_tugas' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', 'Validasi gagal. Pastikan form diisi dengan benar.');
        }

        $data = [
            'nama_guru'   => $this->request->getPost('nama_guru'),
            'nip'         => $this->request->getPost('nip'),
            'no_hp'       => $this->request->getPost('no_hp'),
            'jenis_tugas' => $this->request->getPost('jenis_tugas'),
            'updated_at'  => date('Y-m-d H:i:s'),
        ];

        $db->table('guru')->where('id', $id)->update($data);
        return redirect()->to('/admin/guru')->with('success', 'Data guru berhasil diperbarui!');
    }

    // Konfigurasi dibawah adalah untuk menghapus data guru beserta detailnya
    public function delete($id)
    {
        $db = \Config\Database::connect();
        $db->table('guru')->delete(['id' => $id]);
        return redirect()->to('/admin/guru')->with('success', 'Data guru berhasil dihapus.');
    }
}
