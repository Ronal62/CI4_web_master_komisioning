<?php

namespace App\Models;

use CodeIgniter\Model;

class AbsensiModel extends Model
{
    // protected $DBGroup          = 'default';
    protected $table            = 'tb_absensi';
    protected $primaryKey       = 'id_absens';
    protected $useAutoIncrement = true;
    // protected $insertID         = 0;
    protected $returnType       = 'object';
    // protected $useSoftDeletes   = false;
    // protected $protectFields    = true;
    protected $allowedFields    = ['nama_absen', 'tgl_absen', 'id_absen', 'ket_absen'];

    // Dates
    // protected $useTimestamps = true;
    // protected $dateFormat    = 'datetime';
    // protected $createdField  = 'lastupdate';
    // protected $updatedField  = 'updated_at';
    // protected $deletedField  = 'deleted_at';

    // Validation
    // protected $validationRules      = [];
    // protected $validationMessages   = [];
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

    function getAll() {
        $builder = $this->db->table('tb_absensi');
        $builder->join('tb_masuk', 'tb_masuk.id_masuk = tb_absensi.id_absen');
        $query = $builder->get();
        return $query->getResult();
    }


    function getPaginated($num, $keyword = null, $startDate = null, $endDate = null) {
        $builder = $this->builder();
        $builder->join('tb_masuk', 'tb_masuk.id_masuk = tb_absensi.id_absen', 'left');
	//sort absen terupdate
		$builder->orderBy('tgl_absen', 'DESC');
        
        if ($keyword != '' && $startDate != '' && $endDate != '') {
            $builder->groupStart()
                    ->like('nama_absen', $keyword)
                    ->orLike('jenis_masuk', $keyword)
                    ->groupEnd()
                    ->groupStart()
                    ->where('tgl_absen >=', $startDate)
                    ->where('tgl_absen <=', $endDate)
                    ->groupEnd();

        }

        if ($keyword == '' && $startDate != '' && $endDate != '') {
            $builder->groupStart()
                    ->where('tgl_absen >=', $startDate)
                    ->where('tgl_absen <=', $endDate)
                    ->groupEnd();
        }
        
        if ($keyword != '' && $startDate == '' && $endDate == '') {
            $builder->groupStart()
                    ->like('nama_absen', $keyword)
                    ->orLike('jenis_masuk', $keyword)
                    ->groupEnd();
        }

        return [
            'absensi' => $this->paginate($num),
            'pager' => $this->pager,
        ];
    }
}
