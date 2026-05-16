<?php

namespace App\Models;

use CodeIgniter\Model;

class SiswaModel extends Model
{
    // Konfigurasi dibawah adalah untuk menentukan tabel database yang digunakan oleh model
    protected $table            = 'siswas';
    // Konfigurasi dibawah adalah untuk menentukan primary key dari tabel
    protected $primaryKey       = 'id';
    // Konfigurasi dibawah adalah untuk mengaktifkan auto increment
    protected $useAutoIncrement = true;
    // Konfigurasi dibawah adalah untuk tipe kembalian data query sebagai array
    protected $returnType       = 'array';
    // Konfigurasi dibawah adalah untuk opsi hapus sementara (soft delete)
    protected $useSoftDeletes   = false;
    // Konfigurasi dibawah adalah untuk mengamankan atribut agar tidak dimanipulasi
    protected $protectFields    = true;
    // Konfigurasi dibawah adalah untuk kolom mana saja yang diizinkan untuk diisi
    protected $allowedFields    = [];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    // Konfigurasi dibawah adalah untuk fitur penambahan cap waktu otomatis
    protected $useTimestamps = false;
    // Konfigurasi dibawah adalah format penyimpanan tanggal di tabel
    protected $dateFormat    = 'datetime';
    // Konfigurasi dibawah adalah daftar nama kolom pencatatan waktu create, update, dan delete
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    // Konfigurasi dibawah adalah antarmuka event/callback model (sebelum atau sesudah insert, update, dll)
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];
}
