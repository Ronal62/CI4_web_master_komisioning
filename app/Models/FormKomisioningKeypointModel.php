<?php

namespace App\Models;

use CodeIgniter\Model;
use PHPUnit\TextUI\XmlConfiguration\Group;

class FormKomisioningKeypointModel extends Model
{
    // protected $DBGroup          = 'default';
    protected $table            = 'tb_formkp';
    protected $primaryKey       = 'id_formkp';
    protected $useAutoIncrement = true;
    // protected $insertID         = 0;
    protected $returnType       = 'object';
    // protected $useSoftDeletes   = false;
    // protected $protectFields    = true;
    protected $allowedFields    = ['tgl_komisioning', 'nama_lbs', 'id_merkrtu', 'id_modem', 'rtu_addrs', 'id_medkom', 'ip_kp', 'id_gi', 'nama_peny', 'id_sec', 's_cb', 's_cb2', 's_lr', 's_door', 's_acf', 's_dcf', 's_dcd', 's_hlt', 's_sf6', 's_fir', 's_fis', 's_fit', 's_fin', 's_comf', 's_lruf', 'c_cb', 'c_cb2', 'c_hlt', 'c_rst', 'ir_rtu', 'ir_ms', 'ir_scale', 'is_rtu', 'is_ms', 'is_scale', 'it_rtu', 'it_ms', 'it_scale', 'vr_rtu', 'vr_ms', 'vr_scale', 'vs_rtu', 'vs_ms', 'vs_scale', 'vt_rtu', 'vt_ms', 'vt_scale', 'sign_kp', 'id_komkp', 'nama_user', 'id_picms', 'pelrtu', 'ketkp'];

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
        $builder = $this->db->table('tb_formkp');
        $builder->join('tb_komkp', 'tb_komkp.id_komkp = tb_formkp.id_komkp', 'left')
            ->join('tb_picmaster', 'tb_picmaster.id_picmaster = tb_formkp.id_picms', 'left')
            ->join('tb_merklbs', 'tb_merklbs.id_merkrtu = tb_formkp.id_merkrtu', 'left')
            ->join('tb_garduinduk', 'tb_garduinduk.id_gi = tb_formkp.id_gi', 'left')
            ->join('tb_modem', 'tb_modem.id_modem = tb_formkp.id_modem', 'left');
        
            $query = $builder->get();
        return $query->getResult();
    }

    function getOne($num, $id = null) {
        $builder = $this->builder();
        $builder->join('tb_komkp', 'tb_komkp.id_komkp = tb_formkp.id_komkp', 'left')
            ->join('tb_picmaster', 'tb_picmaster.id_picmaster = tb_formkp.id_picms', 'left')
            ->join('tb_merklbs', 'tb_merklbs.id_merkrtu = tb_formkp.id_merkrtu', 'left')
            ->join('tb_garduinduk', 'tb_garduinduk.id_gi = tb_formkp.id_gi', 'left')
            ->join('tb_modem', 'tb_modem.id_modem = tb_formkp.id_modem', 'left')
            ->join('tb_sectoral', 'tb_sectoral.id_sec = tb_formkp.id_sec', 'left');
        
        if ($id != '') {
            $builder->where('id_formkp', $id);
        }

        return [
            'formkp' => $this->first(),
        ];
    }

    function getPaginated($num, $keyword = null, $startDate = null, $endDate = null) {
        $builder = $this->builder();
        $builder->join('tb_komkp', 'tb_komkp.id_komkp = tb_formkp.id_komkp', 'left')
            ->join('tb_merklbs', 'tb_merklbs.id_merkrtu = tb_formkp.id_merkrtu', 'left')
            ->join('tb_garduinduk', 'tb_garduinduk.id_gi = tb_formkp.id_gi', 'left')
            ->join('tb_modem', 'tb_modem.id_modem = tb_formkp.id_modem', 'left')
            ->join('tb_picmaster', 'tb_picmaster.id_picmaster = tb_formkp.id_picms', 'left')
            ->join('tb_sectoral', 'tb_sectoral.id_sec = tb_formkp.id_sec', 'left');
			
		$builder->orderBy('tgl_komisioning', 'DESC');
        
        if ($keyword != '' && $startDate != '' && $endDate != '') {
            $builder->groupStart()
                ->like('nama_gi', $keyword)
                ->orLike('nama_lbs', $keyword)
                ->orLike('nama_modem', $keyword)
                ->orLike('nama_merklbs', $keyword)
                ->orLike('jenis_komkp', $keyword)
                ->orlike('nama_sec', $keyword)
                ->orLike('nama_user', $keyword)
                ->orLike('nama_dcc', $keyword)
                ->groupEnd()
                ->groupStart()
                ->where('tgl_komisioning >=', $startDate)
                ->where('tgl_komisioning <=', $endDate)
                ->groupEnd();
        }

        if ($keyword == '' && $startDate != '' &&  $endDate != '') {
            $builder->groupStart()
                ->where('tgl_komisioning >=', $startDate)
                ->where('tgl_komisioning <=', $endDate)
                ->groupEnd();
        }

        if ($keyword != '' && $startDate == '' && $endDate == '') {
            $builder->groupStart()->like('nama_gi', $keyword)
                ->orLike('nama_lbs', $keyword)
                ->orLike('nama_modem', $keyword)
                ->orLike('nama_merklbs', $keyword)
                ->orLike('jenis_komkp', $keyword)
                ->orLike('nama_user', $keyword)
                ->groupEnd();
        }

        return [
            'formkp' => $this->paginate($num),
            'pager' => $this->pager,
        ];
    }
    
    function getExport($num, $keyword = null, $page = 1, $startDate = null, $endDate = null) {
        $builder = $this->builder();
        $builder->join('tb_komkp', 'tb_komkp.id_komkp = tb_formkp.id_komkp', 'left')
            ->join('tb_merklbs', 'tb_merklbs.id_merkrtu = tb_formkp.id_merkrtu', 'left')
            ->join('tb_garduinduk', 'tb_garduinduk.id_gi = tb_formkp.id_gi', 'left')
            ->join('tb_modem', 'tb_modem.id_modem = tb_formkp.id_modem', 'left')
            ->join('tb_picmaster', 'tb_picmaster.id_picmaster = tb_formkp.id_picms', 'left')
            ->join('tb_sectoral', 'tb_sectoral.id_sec = tb_formkp.id_sec', 'left');
        
        if ($keyword != '' && $startDate != '' && $endDate != '') {
            $builder->groupStart()
                ->like('nama_gi', $keyword)
                ->orLike('nama_lbs', $keyword)
                ->orLike('nama_modem', $keyword)
                ->orLike('nama_merklbs', $keyword)
                ->orLike('jenis_komkp', $keyword)
                ->orlike('nama_sec', $keyword)
                ->orLike('nama_user', $keyword)
                ->orLike('nama_dcc', $keyword)
                ->groupEnd()
                ->groupStart()
                ->where('tgl_komisioning >=', $startDate)
                ->where('tgl_komisioning <=', $endDate)
                ->groupEnd();
        }

        if ($keyword == '' && $startDate != '' &&  $endDate != '') {
            $builder->groupStart()
                ->where('tgl_komisioning >=', $startDate)
                ->where('tgl_komisioning <=', $endDate)
                ->groupEnd();
        }

        if ($keyword != '' && $startDate == '' && $endDate == '') {
            $builder->groupStart()->like('nama_gi', $keyword)
                ->orLike('nama_lbs', $keyword)
                ->orLike('nama_modem', $keyword)
                ->orLike('nama_merklbs', $keyword)
                ->orLike('jenis_komkp', $keyword)
                ->orLike('nama_user', $keyword)
                ->groupEnd();
        }

        return [
            'formkp' => $this->paginate($num, 'group1', $page),
            'pager' => $this->pager,
        ];
    }
	
	function getExportExcel($keyword = null, $startDate = null, $endDate = null) {
        $builder = $this->builder();
        $builder->join('tb_komkp', 'tb_komkp.id_komkp = tb_formkp.id_komkp', 'left')
            ->join('tb_merklbs', 'tb_merklbs.id_merkrtu = tb_formkp.id_merkrtu', 'left')
            ->join('tb_garduinduk', 'tb_garduinduk.id_gi = tb_formkp.id_gi', 'left')
            ->join('tb_modem', 'tb_modem.id_modem = tb_formkp.id_modem', 'left')
            ->join('tb_picmaster', 'tb_picmaster.id_picmaster = tb_formkp.id_picms', 'left')
            ->join('tb_sectoral', 'tb_sectoral.id_sec = tb_formkp.id_sec', 'left');
        
        if ($keyword != '' && $startDate != '' && $endDate != '') {
            $builder->groupStart()
                ->like('nama_gi', $keyword)
                ->orLike('nama_lbs', $keyword)
                ->orLike('nama_modem', $keyword)
                ->orLike('nama_merklbs', $keyword)
                ->orLike('jenis_komkp', $keyword)
                ->orlike('nama_sec', $keyword)
                ->orLike('nama_user', $keyword)
                ->orLike('nama_dcc', $keyword)
                ->groupEnd()
                ->groupStart()
                ->where('tgl_komisioning >=', $startDate)
                ->where('tgl_komisioning <=', $endDate)
                ->groupEnd();
        }

        if ($keyword == '' && $startDate != '' &&  $endDate != '') {
            $builder->groupStart()
                ->where('tgl_komisioning >=', $startDate)
                ->where('tgl_komisioning <=', $endDate)
                ->groupEnd();
        }

        if ($keyword != '' && $startDate == '' && $endDate == '') {
            $builder->groupStart()->like('nama_gi', $keyword)
                ->orLike('nama_lbs', $keyword)
                ->orLike('nama_modem', $keyword)
                ->orLike('nama_merklbs', $keyword)
                ->orLike('jenis_komkp', $keyword)
                ->orLike('nama_user', $keyword)
                ->groupEnd();
        }

        return [
            'formkp' => $this->get()->getResult(),
            'pager' => $this->pager,
        ];
    }
}


