<?php

// Konfigurasi dibawah adalah untuk namespace controller Auth
namespace App\Controllers;

// Konfigurasi dibawah adalah untuk class bawaan BaseController
use App\Controllers\BaseController;

// Konfigurasi dibawah adalah untuk Class Auth yang menangani proses masuk dan keluar (login/logout)
class Auth extends BaseController
{
    // Konfigurasi dibawah adalah untuk menampilkan halaman login jika pengguna belum terautentikasi
    public function login()
    {
        // Konfigurasi dibawah adalah untuk mengecek status session, lalu memindahkan user ke halaman yang sesuai rolenya
        if (session()->get('user_id')) {
            $role = session()->get('role');
            if ($role === 'guru') {
                return redirect()->to('/admin/dashboard');
            } elseif ($role === 'operator' || $role === 'petugas') {
                return redirect()->to('/absensi/scan');
            }
            return redirect()->to('/admin/dashboard');
        }

        return view('auth/login');
    }

    // Konfigurasi dibawah adalah untuk memproses pencocokan username dan password ke table users di database
    public function process_login()
    {
        $db = \Config\Database::connect();
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $db->table('users')->where('username', $username)->get()->getRowArray();

        if ($user) {
            if (password_verify($password, $user['password'])) {
                $session = session();
                $session->set([
                    'user_id'  => $user['id'],
                    'username' => $user['username'],
                    'role'     => $user['role'],
                    'id_guru'  => $user['id_guru'] ?? null,
                    'logged_in'=> TRUE
                ]);

                // Redirect based on role
                $role = $user['role'];
                if ($role === 'guru') {
                    return redirect()->to('/admin/dashboard')->with('success', 'Berhasil login sebagai Guru!');
                } elseif ($role === 'operator' || $role === 'petugas') {
                    return redirect()->to('/absensi/scan')->with('success', 'Berhasil login sebagai Operator!');
                }
                
                return redirect()->to('/admin/dashboard')->with('success', 'Berhasil login!');
            } else {
                return redirect()->back()->with('error', 'Password salah.');
            }
        } else {
            return redirect()->back()->with('error', 'Username tidak ditemukan.');
        }
    }

    // Konfigurasi dibawah adalah untuk proses keluar aplikasi (destroy session logout)
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/auth');
    }
}
