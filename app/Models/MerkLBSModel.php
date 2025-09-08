<?php

namespace App\Models;

use CodeIgniter\Model;

class MerkLBSModel extends Model
{
    // protected $DBGroup          = 'default';
    protected $table            = 'tb_merklbs';
    protected $primaryKey       = 'id_merkrtu';
    protected $useAutoIncrement = true;
    // protected $insertID         = 0;
    protected $returnType       = 'object';
    // protected $useSoftDeletes   = false;
    // protected $protectFields    = true;
    protected $allowedFields    = ['nama_merklbs'];

    // Dates
    // protected $useTimestamps = false;
    // protected $dateFormat    = 'datetime';
    // protected $createdField  = 'created_at';
    // protected $updatedField  = 'updated_at';
    // protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        'nama_merklbs'     => 'required|is_unique[tb_merklbs.nama_merklbs]',
    ];
    protected $validationMessages   = [
        'nama_merklbs' => [
            'required' => 'Nama Merk RTU tidak boleh kosong !',
            'is_unique' => 'Nama Merk RTU sudah ada !',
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
