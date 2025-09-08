<?php

namespace App\Models;

use CodeIgniter\Model;

class GarduIndukModel extends Model
{
    // protected $DBGroup          = 'default';
    protected $table            = 'tb_garduinduk';
    protected $primaryKey       = 'id_gi';
    protected $useAutoIncrement = true;
    // protected $insertID         = 0;
    protected $returnType       = 'object';
    // protected $useSoftDeletes   = false;
    // protected $protectFields    = true;
    protected $allowedFields    = ['nama_gi', 'nama_dcc', 'alamat_gi', 'ip_gi', 'no_hp'];

    // Dates
    // protected $useTimestamps = false;
    // protected $dateFormat    = 'datetime';
    // protected $createdField  = 'created_at';
    // protected $updatedField  = 'updated_at';
    // protected $deletedField  = 'deleted_at';

    // Validation
    // protected $validationRules      = [
    //     'nama_gi'     => 'required|is_unique[tb_garduinduk.nama_gi]',
    // ];
    // protected $validationMessages   = [
    //     'nama_gi' => [
    //         'required' => 'Anda belum memberi nama gardu induk !',
    //         'is_unique' => 'Nama gardu induk sudah ada!',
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
