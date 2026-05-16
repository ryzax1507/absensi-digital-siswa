<?php

namespace App\Models;

use CodeIgniter\Model;

class WhatsappLogsModel extends Model
{
    // Konfigurasi dibawah adalah untuk menentukan primary key dan tabel database
    protected $table            = 'whatsapplogs';
    protected $primaryKey       = 'id';
    // Konfigurasi dibawah adalah untuk fitur auto increment dan return type
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    // Konfigurasi dibawah adalah untuk whitelist field data yang diisi
    protected $allowedFields    = [];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    // Konfigurasi dibawah adalah untuk timestamp otomatis date time
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    // Konfigurasi dibawah adalah untuk fungsi trigger callbacks pada model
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
