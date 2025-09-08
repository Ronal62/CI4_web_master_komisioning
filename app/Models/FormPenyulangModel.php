<?php

namespace App\Models;

use CodeIgniter\Model;

class FormPenyulangModel extends Model
{
    // protected $DBGroup          = 'default';
    protected $table            = 'tb_formpeny';
    protected $primaryKey       = 'id_peny';
    protected $useAutoIncrement = true;
    // protected $insertID         = 0;
    protected $returnType       = 'object';
    // protected $useSoftDeletes   = false;
    // protected $protectFields    = true;
    protected $allowedFields    = ['tgl_kom', 'nama_peny', 'id_gi', 'id_rtugi', 'rtu_addrs', 'id_medkom', 's_cb', 's_lr', 's_ocr', 's_ocri', 's_dgr', 's_cbtr', 's_ar', 's_aru', 's_tc', 'c_cb', 'c_aru', 'c_rst', 'c_tc', 'ir_rtu', 'is_rtu', 'it_rtu', 'ir_ms', 'is_ms', 'it_ms', 'ir_scale', 'is_scale', 'it_scale', 'fir_rtu', 'fis_rtu', 'fit_rtu', 'fin_rtu', 'fir_ms', 'fis_ms', 'fit_ms', 'fin_ms', 'fir_scale', 'fis_scale', 'fit_scale', 'fin_scale', 'p_rtu', 'p_ms', 'p_scale', 'v_rtu', 'v_ms', 'v_scale', 'f_rtu', 'f_ms', 'f_scale', 'id_kompeny', 'nama_user', 'id_pelms', 'pelrtu', 'ketpeny'];

    // Dates
    // protected $useTimestamps = false;
    // protected $dateFormat    = 'datetime';
    // protected $createdField  = 'created_at';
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
        $builder = $this->db->table('tb_formpeny');
        $builder->join('tb_garduinduk', 'tb_garduinduk.id_gi = tb_formpeny.id_gi', 'left')
            ->join('tb_medkom', 'tb_medkom.id_medkom = tb_formpeny.id_medkom', 'left')
            ->join('tb_komkp', 'tb_komkp.id_komkp = tb_formpeny.id_kompeny', 'left')
            ->join('tb_picmaster', 'tb_picmaster.id_picmaster = tb_formpeny.id_pelms', 'left')
            ->join('tb_merkrtugi', 'tb_merkrtugi.id_rtugi = tb_formpeny.id_rtugi', 'left');
        $query = $builder->get();
        return $query->getResult();
    }

    function getOne($num, $id = null) {
        $builder = $this->builder();
        $builder->join('tb_garduinduk', 'tb_garduinduk.id_gi = tb_formpeny.id_gi', 'left')
            ->join('tb_medkom', 'tb_medkom.id_medkom = tb_formpeny.id_medkom', 'left')
            ->join('tb_komkp', 'tb_komkp.id_komkp = tb_formpeny.id_kompeny', 'left')
            ->join('tb_picmaster', 'tb_picmaster.id_picmaster = tb_formpeny.id_pelms', 'left')
            ->join('tb_merkrtugi', 'tb_merkrtugi.id_rtugi = tb_formpeny.id_rtugi', 'left');
        
        if ($id != '') {
            $builder->where('id_peny', $id);
        }

        return [
            'formpeny' => $this->first(),
        ];
    }

    function getPaginated($num, $keyword = null, $startDate = null, $endDate = null) {
        $builder = $this->builder();
        $builder->join('tb_garduinduk', 'tb_garduinduk.id_gi = tb_formpeny.id_gi', 'left')
            ->join('tb_medkom', 'tb_medkom.id_medkom = tb_formpeny.id_medkom', 'left')
            ->join('tb_komkp', 'tb_komkp.id_komkp = tb_formpeny.id_kompeny', 'left')
            ->join('tb_picmaster', 'tb_picmaster.id_picmaster = tb_formpeny.id_pelms', 'left')
            ->join('tb_merkrtugi', 'tb_merkrtugi.id_rtugi = tb_formpeny.id_rtugi', 'left');
			
        $builder->orderBy('tgl_kom', 'DESC');
		
        if ($keyword != '' && $startDate != '' && $endDate != '') {
            $builder->groupStart()
                ->like('nama_gi', $keyword)
                ->orLike('nama_peny', $keyword)
                ->orLike('nama_gi', $keyword)
                ->orLike('jenis_komkp', $keyword)
                ->orLike('jenis_komkp', $keyword)
                ->orLike('nama_picmaster', $keyword)
                ->orLike('pelrtu', $keyword)
				->orLike('nama_user', $keyword)
                ->orLike('nama_dcc', $keyword)
                ->groupEnd()
                ->groupStart()
                ->where('tgl_kom >=', $startDate)
                ->where('tgl_kom <=', $endDate)
                ->groupEnd();

        }

        if ($keyword == '' && $startDate != '' && $endDate != '') {
            $builder->groupStart()
                ->where('tgl_kom >=', $startDate)
                ->where('tgl_kom <=', $endDate)
                ->groupEnd();
        }
        
        if ($keyword != '' && $startDate == '' && $endDate == '') {
            $builder->groupStart()
                ->like('nama_gi', $keyword)
                ->orLike('nama_peny', $keyword)
                ->orLike('nama_gi', $keyword)
                ->orLike('jenis_komkp', $keyword)
                ->orLike('jenis_komkp', $keyword)
                ->orLike('nama_picmaster', $keyword)
				->orLike('nama_user', $keyword)
                ->orLike('pelrtu', $keyword)
                ->groupEnd();
        }

        return [
            'formpeny' => $this->paginate($num),
            'pager' => $this->pager,
        ];
    }

    function getExport($num, $keyword = null, $page = 1, $startDate = null, $endDate = null) {
        $builder = $this->builder();
        $builder->join('tb_garduinduk', 'tb_garduinduk.id_gi = tb_formpeny.id_gi', 'left')
            ->join('tb_medkom', 'tb_medkom.id_medkom = tb_formpeny.id_medkom', 'left')
            ->join('tb_komkp', 'tb_komkp.id_komkp = tb_formpeny.id_kompeny', 'left')
            ->join('tb_picmaster', 'tb_picmaster.id_picmaster = tb_formpeny.id_pelms', 'left')
            ->join('tb_merkrtugi', 'tb_merkrtugi.id_rtugi = tb_formpeny.id_rtugi', 'left');
        
        if ($keyword != '' && $startDate != '' && $endDate != '') {
            $builder->groupStart()
                ->like('nama_gi', $keyword)
                ->orLike('nama_peny', $keyword)
                ->orLike('nama_gi', $keyword)
                ->orLike('jenis_komkp', $keyword)
                ->orLike('jenis_komkp', $keyword)
                ->orLike('nama_picmaster', $keyword)
                ->orLike('pelrtu', $keyword)
                ->orLike('nama_dcc', $keyword)
                ->groupEnd()
                ->groupStart()
                ->where('tgl_kom >=', $startDate)
                ->where('tgl_kom <=', $endDate)
                ->groupEnd();

        }

        if ($keyword == '' && $startDate != '' && $endDate != '') {
            $builder->groupStart()
                ->where('tgl_kom >=', $startDate)
                ->where('tgl_kom <=', $endDate)
                ->groupEnd();
        }
        
        if ($keyword != '' && $startDate == '' && $endDate == '') {
            $builder->groupStart()
                ->like('nama_gi', $keyword)
                ->orLike('nama_peny', $keyword)
                ->orLike('nama_gi', $keyword)
                ->orLike('jenis_komkp', $keyword)
                ->orLike('jenis_komkp', $keyword)
                ->orLike('nama_picmaster', $keyword)
                ->orLike('pelrtu', $keyword)
                ->groupEnd();
        }

        return [
            'formpeny' => $this->paginate($num, 'group1', $page),
            'pager' => $this->pager,
        ];
    }
	
	function getExportExcel($keyword = null, $startDate = null, $endDate = null) {
        $builder = $this->builder();
        $builder->join('tb_garduinduk', 'tb_garduinduk.id_gi = tb_formpeny.id_gi', 'left')
            ->join('tb_medkom', 'tb_medkom.id_medkom = tb_formpeny.id_medkom', 'left')
            ->join('tb_komkp', 'tb_komkp.id_komkp = tb_formpeny.id_kompeny', 'left')
            ->join('tb_picmaster', 'tb_picmaster.id_picmaster = tb_formpeny.id_pelms', 'left')
            ->join('tb_merkrtugi', 'tb_merkrtugi.id_rtugi = tb_formpeny.id_rtugi', 'left');
        
        if ($keyword != '' && $startDate != '' && $endDate != '') {
            $builder->groupStart()
                ->like('nama_gi', $keyword)
                ->orLike('nama_peny', $keyword)
                ->orLike('nama_gi', $keyword)
                ->orLike('jenis_komkp', $keyword)
                ->orLike('jenis_komkp', $keyword)
                ->orLike('nama_picmaster', $keyword)
                ->orLike('pelrtu', $keyword)
                ->orLike('nama_dcc', $keyword)
                ->groupEnd()
                ->groupStart()
                ->where('tgl_kom >=', $startDate)
                ->where('tgl_kom <=', $endDate)
                ->groupEnd();

        }

        if ($keyword == '' && $startDate != '' && $endDate != '') {
            $builder->groupStart()
                ->where('tgl_kom >=', $startDate)
                ->where('tgl_kom <=', $endDate)
                ->groupEnd();
        }
        
        if ($keyword != '' && $startDate == '' && $endDate == '') {
            $builder->groupStart()
                ->like('nama_gi', $keyword)
                ->orLike('nama_peny', $keyword)
                ->orLike('nama_gi', $keyword)
                ->orLike('jenis_komkp', $keyword)
                ->orLike('jenis_komkp', $keyword)
                ->orLike('nama_picmaster', $keyword)
                ->orLike('pelrtu', $keyword)
                ->groupEnd();
        }

        return [
            'formpeny' => $this->get()->getResult(),
            'pager' => $this->pager,
        ];
    }
}
