<?php

namespace App\Models;

use CodeIgniter\Model;

class AbsensiModel extends Model
{
    // Konfigurasi dibawah adalah untuk menentukan tabel database yang digunakan oleh model ini
    protected $table            = 'absensis';
    // Konfigurasi dibawah adalah untuk menentukan primary key dari tabel
    protected $primaryKey       = 'id';
    // Konfigurasi dibawah adalah untuk mengaktifkan auto increment pada primary key
    protected $useAutoIncrement = true;
    // Konfigurasi dibawah adalah untuk tipe data hasil query yang dikembalikan (array)
    protected $returnType       = 'array';
    // Konfigurasi dibawah adalah untuk pengaturan hapus data sementara (soft delete)
    protected $useSoftDeletes   = false;
    // Konfigurasi dibawah adalah untuk melindungi field tertentu agar tidak bisa diubah sembarangan
    protected $protectFields    = true;
    // Konfigurasi dibawah adalah untuk mendaftarkan field mana saja yang boleh dimasukkan data
    protected $allowedFields    = [];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    // Konfigurasi dibawah adalah untuk mengaktifkan pencatatan waktu otomatis untuk insert/update
    protected $useTimestamps = false;
    // Konfigurasi dibawah adalah untuk format tanggal/waktu yang disimpan di database
    protected $dateFormat    = 'datetime';
    // Konfigurasi dibawah adalah untuk mendefinisikan nama field tanggal pembuatan
    protected $createdField  = 'created_at';
    // Konfigurasi dibawah adalah untuk mendefinisikan nama field tanggal pembaruan
    protected $updatedField  = 'updated_at';
    // Konfigurasi dibawah adalah untuk mendefinisikan nama field tanggal penghapusan (soft delete)
    protected $deletedField  = 'deleted_at';

    // Validation
    // Konfigurasi dibawah adalah untuk menentukan aturan validasi data
    protected $validationRules      = [];
    // Konfigurasi dibawah adalah untuk pesan kesalahan validasi tiap aturan
    protected $validationMessages   = [];
    // Konfigurasi dibawah adalah untuk melewatkan validasi (skip)
    protected $skipValidation       = false;
    // Konfigurasi dibawah adalah untuk membersihkan aturan validasi
    protected $cleanValidationRules = true;

    // Callbacks
    // Konfigurasi dibawah adalah untuk penggunaan Callbacks Model
    protected $allowCallbacks = true;
    // Konfigurasi dibawah adalah fungsi callback yang dijalankan sebelum insert data
    protected $beforeInsert   = [];
    // Konfigurasi dibawah adalah fungsi callback yang dijalankan sesudah insert data
    protected $afterInsert    = [];
    // Konfigurasi dibawah adalah fungsi callback yang dijalankan sebelum update data
    protected $beforeUpdate   = [];
    // Konfigurasi dibawah adalah fungsi callback yang dijalankan sesudah update data
    protected $afterUpdate    = [];
    // Konfigurasi dibawah adalah fungsi callback yang dijalankan sebelum mencari data
    protected $beforeFind     = [];
    // Konfigurasi dibawah adalah fungsi callback yang dijalankan sesudah mencari data
    protected $afterFind      = [];
    // Konfigurasi dibawah adalah fungsi callback yang dijalankan sebelum menghapus data
    protected $beforeDelete   = [];
    // Konfigurasi dibawah adalah fungsi callback yang dijalankan sesudah menghapus data
    protected $afterDelete    = [];
}
