<?php

namespace App\Controllers;

use App\Models\AdminModel;
use App\Models\FormKomisioningKeypointModel;
use App\Models\FormPenyulangModel;
use App\Models\GarduIndukModel;
use App\Models\KomisioningKeypointModel;
use App\Models\MediaKomunikasiModel;
use App\Models\MerkLBSModel;
use App\Models\MerkRTUGarduIndukModel;
use App\Models\ModemModel;
use App\Models\PICMasterModel;
use App\Models\SectoralModel;
use CodeIgniter\RESTful\ResourcePresenter;

class Penyulang extends ResourcePresenter
{
    function __construct()
    {
        $this->formpeny = new FormPenyulangModel();
        $this->komkp = new KomisioningKeypointModel();
        $this->picmaster = new PICMasterModel();
        $this->medkom = new MediaKomunikasiModel();
        $this->garduinduk = new GarduIndukModel();
        $this->modem = new ModemModel();
        $this->sectoral = new SectoralModel();
        $this->admin = new AdminModel();
        $this->merkrtugi = new MerkRTUGarduIndukModel();
    }
    /**
     * Present a view of resource objects
     *
     * @return mixed
     */
    public function index()
    {
        $keyword = $this->request->getGet('keyword');
        $startDate = $this->request->getGet('start');
        $endDate = $this->request->getGet('end');

        $data = $this->formpeny->getPaginated(50, $keyword, $startDate, $endDate);
        $data['picmaster'] = $this->picmaster->findAll();

        // return dd($data['formpeny']);
        return view('penyulang/index', $data);
    }

    /**
     * Present a view to present a specific resource object
     *
     * @param mixed $id
     *
     * @return mixed
     */
    public function show($id = null)
    {
        //
    }

    /**
     * Present a view to present a new single resource object
     *
     * @return mixed
     */
    public function new()
    {
        $data['medkom'] = $this->medkom->findAll();
        $data['garduinduk'] = $this->garduinduk->findAll();
        $data['modem'] = $this->modem->findAll();
        $data['sectoral'] = $this->sectoral->findAll();
        $data['komkp'] = $this->komkp->findAll();
        $data['picmaster'] = $this->picmaster->findAll();
        $data['admin'] = $this->admin->findAll();
        $data['merkrtugi'] = $this->merkrtugi->findAll();
        return view('penyulang/new', $data);
    }

    /**
     * Process the creation/insertion of a new resource object.
     * This should be a POST.
     *
     * @return mixed
     */
    public function create()
    {
        $validation = \Config\Services::validation();
        $data = $this->request->getPost();
        
        $validate = $this->validate([
            'tgl_kom'     => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Tanggal tidak boleh kosong !',
                ],
            ],
            //'rtu_addrs'     => [
                //'rules' => 'required',
                //'errors' => [
                //'required' => 'Protocol/RTU Address tidak boleh kosong !'
                //],
           // ],
            'nama_peny'     => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Nama Penyulang tidak boleh kosong !'
                ],
            ],
            'id_medkom'     => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Media Komunikasi tidak boleh kosong !'
                ],
            ],
            'id_gi'     => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Gardu Induk tidak boleh kosong !'
                ],
            ],
            'id_rtugi'     => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Merk RTU Gardu Induk tidak boleh kosong !'
                ],
            ],
        ]);
        
        if (!$validate) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        } else {
        
            $scb = is_array($this->request->getPost('scb')) ? $this->request->getPost('scb') : [];
            $slr = is_array($this->request->getPost('slr')) ? $this->request->getPost('slr') : [];
            $socr = is_array($this->request->getPost('socr')) ? $this->request->getPost('socr') : [];
            $socri = is_array($this->request->getPost('socri')) ? $this->request->getPost('socri') : [];
            $sdgr = is_array($this->request->getPost('sdgr')) ? $this->request->getPost('sdgr') : [];
            $scbtr = is_array($this->request->getPost('scbtr')) ? $this->request->getPost('scbtr') : [];
            $sar = is_array($this->request->getPost('sar')) ? $this->request->getPost('sar') : [];
            $saru = is_array($this->request->getPost('saru')) ? $this->request->getPost('saru') : [];
            $stc = is_array($this->request->getPost('stc')) ? $this->request->getPost('stc') : [];
            $ccb = is_array($this->request->getPost('ccb')) ? $this->request->getPost('ccb') : [];
            $caru = is_array($this->request->getPost('caru')) ? $this->request->getPost('caru') : [];
            $crst = is_array($this->request->getPost('crst')) ? $this->request->getPost('crst') : [];
            $ctc = is_array($this->request->getPost('ctc')) ? $this->request->getPost('ctc') : [];
            $pelms = is_array($this->request->getPost('pelms')) ? $this->request->getPost('pelms') : [];

            $data += [
                's_cb' => implode(',', $scb),
                's_lr' => implode(',', $slr),
                's_ocr' => implode(',', $socr),
                's_ocri' => implode(',', $socri),
                's_dgr' => implode(',', $sdgr),
                's_cbtr' => implode(',', $scbtr),
                's_ar' => implode(',', $sar),
                's_aru' => implode(',', $saru),
                's_tc' => implode(',', $stc),
                'c_cb' => implode(',', $ccb),
                'c_aru' => implode(',', $caru),
                'c_rst' => implode(',', $crst),
                'c_tc' => implode(',', $ctc),
                'id_pelms' => implode(',', $pelms),
            ];

            $this->formpeny->insert($data);
            return redirect()->to(site_url('penyulang'))->with('success', 'Data berhasil disimpan');
        }
    }

    public function clone($id = null)
    {
        $data['medkom'] = $this->medkom->findAll();
        $data['garduinduk'] = $this->garduinduk->findAll();
        $data['modem'] = $this->modem->findAll();
        $data['sectoral'] = $this->sectoral->findAll();
        $data['komkp'] = $this->komkp->findAll();
        $data['picmaster'] = $this->picmaster->findAll();
        $data['admin'] = $this->admin->findAll();
        $data['merkrtugi'] = $this->merkrtugi->findAll();

        $formpeny = $this->formpeny->where('id_peny', $id)->first();
        if (is_object($formpeny)) {
            $data['formpeny'] = $formpeny;

            return view('penyulang/clone', $data);
        } else {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        
    }

    /**
     * Present a view to edit the properties of a specific resource object
     *
     * @param mixed $id
     *
     * @return mixed
     */
    
    public function edit($id = null)
    {
        $data['medkom'] = $this->medkom->findAll();
        $data['garduinduk'] = $this->garduinduk->findAll();
        $data['modem'] = $this->modem->findAll();
        $data['sectoral'] = $this->sectoral->findAll();
        $data['komkp'] = $this->komkp->findAll();
        $data['picmaster'] = $this->picmaster->findAll();
        $data['admin'] = $this->admin->findAll();
        $data['merkrtugi'] = $this->merkrtugi->findAll();

        $formpeny = $this->formpeny->where('id_peny', $id)->first();
        if (is_object($formpeny)) {
            $data['formpeny'] = $formpeny;

            return view('penyulang/edit', $data);
        } else {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
    }

    /**
     * Process the updating, full or partial, of a specific resource object.
     * This should be a POST.
     *
     * @param mixed $id
     *
     * @return mixed
     */
    public function update($id = null)
    {
        $data = $this->request->getPost();
        
        $scb = is_array($this->request->getPost('scb')) ? $this->request->getPost('scb') : [];
        $slr = is_array($this->request->getPost('slr')) ? $this->request->getPost('slr') : [];
        $socr = is_array($this->request->getPost('socr')) ? $this->request->getPost('socr') : [];
        $socri = is_array($this->request->getPost('socri')) ? $this->request->getPost('socri') : [];
        $sdgr = is_array($this->request->getPost('sdgr')) ? $this->request->getPost('sdgr') : [];
        $scbtr = is_array($this->request->getPost('scbtr')) ? $this->request->getPost('scbtr') : [];
        $sar = is_array($this->request->getPost('sar')) ? $this->request->getPost('sar') : [];
        $saru = is_array($this->request->getPost('saru')) ? $this->request->getPost('saru') : [];
        $stc = is_array($this->request->getPost('stc')) ? $this->request->getPost('stc') : [];
        $ccb = is_array($this->request->getPost('ccb')) ? $this->request->getPost('ccb') : [];
        $caru = is_array($this->request->getPost('caru')) ? $this->request->getPost('caru') : [];
        $crst = is_array($this->request->getPost('crst')) ? $this->request->getPost('crst') : [];
        $ctc = is_array($this->request->getPost('ctc')) ? $this->request->getPost('ctc') : [];
        $pelms = is_array($this->request->getPost('pelms')) ? $this->request->getPost('pelms') : [];

        $data += [
            's_cb' => implode(',', $scb),
            's_lr' => implode(',', $slr),
            's_ocr' => implode(',', $socr),
            's_ocri' => implode(',', $socri),
            's_dgr' => implode(',', $sdgr),
            's_cbtr' => implode(',', $scbtr),
            's_ar' => implode(',', $sar),
            's_aru' => implode(',', $saru),
            's_tc' => implode(',', $stc),
            'c_cb' => implode(',', $ccb),
            'c_aru' => implode(',', $caru),
            'c_rst' => implode(',', $crst),
            'c_tc' => implode(',', $ctc),
            'id_pelms' => implode(',', $pelms),
        ];

        $this->formpeny->update($id, $data);
        return redirect()->to(site_url('penyulang'))->with('success', 'Data berhasil diupdate');
    }

    /**
     * Present a view to confirm the deletion of a specific resource object
     *
     * @param mixed $id
     *
     * @return mixed
     */
    public function remove($id = null)
    {
        //
    }

    /**
     * Process the deletion of a specific resource object
     *
     * @param mixed $id
     *
     * @return mixed
     */
    public function delete($id = null)
    {
        $this->formpeny->where('id_peny', $id)->delete();
        return redirect()->to(site_url('penyulang'))->with('success', 'Data berhasil dihapus');
    }
}
