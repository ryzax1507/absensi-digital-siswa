<?php

// Konfigurasi dibawah adalah untuk namespace controller Petugas
namespace App\Controllers;

// Konfigurasi dibawah adalah untuk menggunakan BaseController
use App\Controllers\BaseController;

// Konfigurasi dibawah adalah untuk Class Petugas yang mengatur user/admin sistem
class Petugas extends BaseController
{
    // Konfigurasi dibawah adalah untuk menampilkan daftar petugas sistem
    public function index()
    {
        $db = \Config\Database::connect();
        
        $data['title'] = 'Data Petugas';
        
        try {
            $data['petugas'] = $db->table('users')
                                  ->select('users.*, guru.nama_guru, guru.nip as guru_nip')
                                  ->join('guru', 'guru.id = users.id_guru', 'left')
                                  ->orderBy('users.username', 'ASC')
                                  ->get()->getResultArray();
                                  
            $data['guru_list'] = $db->table('guru')->orderBy('nama_guru', 'ASC')->get()->getResultArray();
        } catch (\Exception $e) {
            $data['petugas'] = [];
            $data['guru_list'] = [];
        }

        return view('petugas/index', $data);
    }

    // Konfigurasi dibawah adalah untuk menambahkan data petugas/akun admin baru
    public function store()
    {
        $db = \Config\Database::connect();
        
        $rules = [
            'username' => 'required|min_length[4]|is_unique[users.username]',
            'password' => 'required|min_length[5]',
            'role'     => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal. Pastikan form diisi dengan benar dan username unik (belum dipakai).');
        }

        // Simpan
        $data = [
            'username'   => $this->request->getPost('username'),
            'email'      => $this->request->getPost('email') ?: null,
            'password'   => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'       => $this->request->getPost('role'),
            'id_guru'    => $this->request->getPost('id_guru') ?: null,
            'active'     => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $db->table('users')->insert($data);
        return redirect()->to('/admin/petugas')->with('success', 'Akun petugas berhasil dibuat!');
    }

    // Konfigurasi dibawah adalah untuk memanggil halaman form edit akun petugas
    public function edit($id)
    {
        $db = \Config\Database::connect();
        
        $petugas = $db->table('users')->where('id', $id)->get()->getRowArray();
        if (!$petugas) {
            return redirect()->to('/admin/petugas')->with('error', 'Data petugas tidak ditemukan.');
        }

        $data = [
            'title'        => 'Data Petugas',
            'edit_petugas' => $petugas,
            'petugas'      => $db->table('users')
                                 ->select('users.*, guru.nama_guru, guru.nip as guru_nip')
                                 ->join('guru', 'guru.id = users.id_guru', 'left')
                                 ->orderBy('users.username', 'ASC')
                                 ->get()->getResultArray(),
            'guru_list'    => $db->table('guru')->orderBy('nama_guru', 'ASC')->get()->getResultArray()
        ];
        
        return view('petugas/index', $data);
    }

    // Konfigurasi dibawah adalah untuk memproses edit pembaruan password atau profil petugas
    public function update($id)
    {
        $db = \Config\Database::connect();
        
        $petugas = $db->table('users')->where('id', $id)->get()->getRowArray();
        if (!$petugas) {
            return redirect()->to('/admin/petugas')->with('error', 'Data petugas tidak ditemukan.');
        }

        $rules = [
            'username' => 'required|min_length[4]',
            'role'     => 'required'
        ];

        // Unique rule handle
        if ($petugas['username'] !== $this->request->getPost('username')) {
            $rules['username'] .= '|is_unique[users.username]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal. Username sudah terpakai atau kurang panjang.');
        }

        $data = [
            'username'   => $this->request->getPost('username'),
            'email'      => $this->request->getPost('email') ?: null,
            'role'       => $this->request->getPost('role'),
            'id_guru'    => $this->request->getPost('id_guru') ?: null,
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        // Cek update password options
        $pass = $this->request->getPost('password');
        if (!empty($pass)) {
            $data['password'] = password_hash($pass, PASSWORD_DEFAULT);
        }

        $db->table('users')->where('id', $id)->update($data);
        return redirect()->to('/admin/petugas')->with('success', 'Data akun petugas berhasil diperbarui!');
    }

    // Konfigurasi dibawah adalah untuk menghapus akun petugas
    public function delete($id)
    {
        $db = \Config\Database::connect();
        
        // Prevent deleting yourself (if currently logged in)
        if (session()->get('id') == $id) {
            return redirect()->to('/admin/petugas')->with('error', 'Anda tidak bisa menghapus akun Anda sendiri saat sedang aktif.');
        }

        $db->table('users')->delete(['id' => $id]);
        return redirect()->to('/admin/petugas')->with('success', 'Akun petugas berhasil dihapus.');
    }
}
