<?php

namespace App\Models;

use CodeIgniter\Model;

class ModemModel extends Model
{
    // protected $DBGroup          = 'default';
    protected $table            = 'tb_modem';
    protected $primaryKey       = 'id_modem';
    protected $useAutoIncrement = true;
    // protected $insertID         = 0;
    protected $returnType       = 'object';
    // protected $useSoftDeletes   = false;
    // protected $protectFields    = true;
    protected $allowedFields    = ['nama_modem', 'sinyal'];

    // Dates
    // protected $useTimestamps = false;
    // protected $dateFormat    = 'datetime';
    // protected $createdField  = 'created_at';
    // protected $updatedField  = 'updated_at';
    // protected $deletedField  = 'deleted_at';

    // Validation
    // protected $validationRules      = [
    //     'nama_modem'     => 'required|is_unique[tb_modem.nama_modem]',
    // ];
    // protected $validationMessages   = [
    //     'nama_modem' => [
    //         'required' => 'Anda belum memberi nama modem !',
    //         'is_unique' => 'Nama modem sudah ada!',
    //     ],
    // ];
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
