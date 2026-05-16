<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Auth::login');

// Auth
$routes->get('/auth', 'Auth::login');
$routes->post('/auth/process_login', 'Auth::process_login');
$routes->get('/auth/logout', 'Auth::logout');

// Absensi Scanner (Public/Operator)
$routes->get('/absensi/scan', 'Absensi::scan');
$routes->post('/absensi/process_qr', 'Absensi::process_qr');
$routes->get('/absensi/getStats', 'Absensi::getStats');
$routes->get('/absensi/riwayat', 'Absensi::riwayat'); // Nanti dilindungi filter admin dll

// Admin Dashboard & Master Data (Nanti dilindungi dengan middleware/filter)
$routes->get('/public/rekapitulasi', 'PublicFeatures::rekapitulasi');

$routes->group('admin', ['filter' => 'auth'], function($routes) {
    $routes->get('dashboard', 'Dashboard::index');
    
    // Kelas & Jurusan
    $routes->get('kelas', 'Kelas::index');
    $routes->post('kelas/store', 'Kelas::store');
    $routes->get('kelas/edit/(:num)', 'Kelas::edit/$1');
    $routes->post('kelas/update/(:num)', 'Kelas::update/$1');
    $routes->get('kelas/delete/(:num)', 'Kelas::delete/$1');
    $routes->post('kelas/storeJurusan', 'Kelas::storeJurusan');
    $routes->get('kelas/deleteJurusan/(:num)', 'Kelas::deleteJurusan/$1');

    // Guru
    $routes->get('guru', 'Guru::index');
    $routes->post('guru/store', 'Guru::store');
    $routes->get('guru/edit/(:num)', 'Guru::edit/$1');
    $routes->post('guru/update/(:num)', 'Guru::update/$1');
    $routes->get('guru/delete/(:num)', 'Guru::delete/$1');
    
    // Siswa
    $routes->get('siswa', 'Siswa::index');
    $routes->get('siswa/create', 'Siswa::create');
    $routes->post('siswa/store', 'Siswa::store');
    $routes->get('siswa/edit/(:num)', 'Siswa::edit/$1');
    $routes->post('siswa/update/(:num)', 'Siswa::update/$1');
    $routes->get('siswa/delete/(:num)', 'Siswa::delete/$1');
    $routes->get('siswa/idcard/(:num)', 'Siswa::idcard/$1');
    $routes->get('siswa/import', 'Siswa::import');
    $routes->post('siswa/generateCSVObjectPost', 'Siswa::generateCSVObjectPost');
    $routes->post('siswa/importCSVItemPost', 'Siswa::importCSVItemPost');
    $routes->post('siswa/downloadCSVFilePost', 'Siswa::downloadCSVFilePost');
    $routes->post('siswa/bulkDelete', 'Siswa::bulkDelete');

    // Jadwal
    $routes->get('jadwal', 'Jadwal::index');
    $routes->post('jadwal/update', 'Jadwal::update');

    // Riwayat
    $routes->get('riwayat', 'Riwayat::index');
    $routes->post('riwayat/filter', 'Riwayat::filter');

    // Pengaturan
    $routes->get('pengaturan', 'Pengaturan::index');
    $routes->post('pengaturan/update', 'Pengaturan::update');

    // Fitur Tambahan dari Referensi (Admin & Teacher Dasbor)
    // Petugas (Manajemen Pengguna Aplikasi)
    $routes->get('petugas', 'Petugas::index');
    $routes->post('petugas/store', 'Petugas::store');
    $routes->get('petugas/edit/(:num)', 'Petugas::edit/$1');
    $routes->post('petugas/update/(:num)', 'Petugas::update/$1');
    $routes->get('petugas/delete/(:num)', 'Petugas::delete/$1');
    $routes->get('absen-siswa', 'ExtraFeatures::absenSiswa');
    $routes->post('absen-siswa/store', 'ExtraFeatures::storeAbsenManual');
    $routes->get('kehadiran', 'ExtraFeatures::kehadiran');
    $routes->get('rekapitulasi', 'ExtraFeatures::rekapitulasi');
    $routes->post('rekapitulasi/toggle_public', 'ExtraFeatures::toggleRekapPublik');
    $routes->get('laporan', 'ExtraFeatures::laporan');
    $routes->get('laporan-kelas', 'ExtraFeatures::laporanKelas');
    $routes->get('generate', 'ExtraFeatures::generateQr');
    $routes->post('generate/process', 'ExtraFeatures::processGenerate');
    $routes->get('qr-siswa', 'ExtraFeatures::qrSiswa');
    $routes->get('qr-siswa/download-zip', 'ExtraFeatures::downloadQrZip');
});
