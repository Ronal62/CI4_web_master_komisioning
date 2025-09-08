<?php

namespace App\Models;

use CodeIgniter\Model;

class SectoralModel extends Model
{
    // protected $DBGroup          = 'default';
    protected $table            = 'tb_sectoral';
    protected $primaryKey       = 'id_sec';
    protected $useAutoIncrement = true;
    // protected $insertID         = 0;
    protected $returnType       = 'object';
    // protected $useSoftDeletes   = false;
    // protected $protectFields    = true;
    protected $allowedFields    = ['nama_sec'];

    // Dates
    // protected $useTimestamps = false;
    // protected $dateFormat    = 'datetime';
    // protected $createdField  = 'created_at';
    // protected $updatedField  = 'updated_at';
    // protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        'nama_sec'     => 'required|is_unique[tb_sectoral.nama_sec]',
    ];
    protected $validationMessages   = [
        'nama_sec' => [
            'required' => 'Nama sectoral tidak boleh kosong !',
            'is_unique' => 'Nama sectoral sudah ada !',
        ],
    ];
    // protected $skipValidation       = false;
    // protected $cleanValidationRules = true;

    // Callbacks
    // protected $allowCallbacks = true;
    // protected $beforeInsert   = [];
    // protected $afterInsert    = [];
    // protected $beforeUpdate   = [];
    // protected $afterUpdate    = [];
    // protected $beforeFind     = [];
    // protected $afterFind      = [];
    // protected $beforeDelete   = [];
    // protected $afterDelete    = [];
}
