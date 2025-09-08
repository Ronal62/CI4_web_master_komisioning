<?php

namespace App\Controllers;

use App\Models\AdminModel;
use App\Models\FormKomisioningKeypointModel;
use App\Models\GarduIndukModel;
use App\Models\KomisioningKeypointModel;
use App\Models\MediaKomunikasiModel;
use App\Models\MerkLBSModel;
use App\Models\ModemModel;
use App\Models\PICMasterModel;
use App\Models\SectoralModel;
use CodeIgniter\RESTful\ResourcePresenter;

class Keypoint extends ResourcePresenter
{
    function __construct()
    {
        $this->formkp = new FormKomisioningKeypointModel();
        $this->komkp = new KomisioningKeypointModel();
        $this->picmaster = new PICMasterModel();
        $this->medkom = new MediaKomunikasiModel();
        $this->merklbs = new MerkLBSModel();
        $this->garduinduk = new GarduIndukModel();
        $this->modem = new ModemModel();
        $this->sectoral = new SectoralModel();
        $this->admin = new AdminModel();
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

        $data = $this->formkp->getPaginated(70, $keyword, $startDate, $endDate);
        $data['picmaster'] = $this->picmaster->findAll();
		
        return view('keypoint/index', $data);
        // $formkp = $this->formkp->where('id_formkp', 179)->first();
        // $data['formkp'] = $formkp;

        // dd($data['formkp']);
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
        $data['merklbs'] = $this->merklbs->findAll();
        $data['garduinduk'] = $this->garduinduk->findAll();
        $data['modem'] = $this->modem->findAll();
        $data['sectoral'] = $this->sectoral->findAll();
        $data['komkp'] = $this->komkp->findAll();
        $data['picmaster'] = $this->picmaster->findAll();
        $data['admin'] = $this->admin->findAll();
        return view('keypoint/new', $data);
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
            'tgl_komisioning'     => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Tanggal tidak boleh kosong !',
                ],
            ],
            'id_medkom'     => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Media Komunikasi tidak boleh kosong !'
                ],
            ],
            'nama_lbs'     => [
                'rules' => 'required',
                'errors' => [
                'required' => 'Nama LBS/Keypoint tidak boleh kosong !'
                ],
            ],
            //'ip_kp'     => [
            //    'rules' => 'required',
            //    'errors' => [
            //    'required' => 'IP KP tidak boleh kosong !'
            // ],
            'id_merkrtu'     => [
                'rules' => 'required',
                'errors' => [
                'required' => 'Merk RTU tidak boleh kosong !'
                ],
            ],
            'id_gi'     => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Gardu Induk tidak boleh kosong !'
                ],
            ],
            'id_modem'     => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Modem tidak boleh kosong !'
                ],
            ],
            'nama_peny'     => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Nama Penyulang tidak boleh kosong !'
                ],
            ],
            'rtu_addrs'     => [
                //'rules' => 'required',
				//'errors' => [
				//'required' => 'Protokol tidak boleh kosong !'
            ],
            'id_sec'     => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Nama Sectoral tidak boleh kosong !'
                ],
            ],
        ]);
        
        if (!$validate) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
            // return dd($validation->getErrors());
        } else {
            $scb = is_array($this->request->getPost('scb')) ? $this->request->getPost('scb') : [];
            $scb2 = is_array($this->request->getPost('scb2')) ? $this->request->getPost('scb2') : [];
            $slr = is_array($this->request->getPost('slr')) ? $this->request->getPost('slr') : [];
            $sdoor = is_array($this->request->getPost('sdoor')) ? $this->request->getPost('sdoor') : [];
            $sacf = is_array($this->request->getPost('sacf')) ? $this->request->getPost('sacf') : [];
            $sdcd = is_array($this->request->getPost('sdcd')) ? $this->request->getPost('sdcd') : [];
            $sdcf = is_array($this->request->getPost('sdcf')) ? $this->request->getPost('sdcf') : [];
            $shlt = is_array($this->request->getPost('shlt')) ? $this->request->getPost('shlt') : [];
            $ssf6 = is_array($this->request->getPost('ssf6')) ? $this->request->getPost('ssf6') : [];
            $sfir = is_array($this->request->getPost('sfir')) ? $this->request->getPost('sfir') : [];
            $sfis = is_array($this->request->getPost('sfis')) ? $this->request->getPost('sfis') : [];
            $sfit = is_array($this->request->getPost('sfit')) ? $this->request->getPost('sfit') : [];
            $sfin = is_array($this->request->getPost('sfin')) ? $this->request->getPost('sfin') : [];
            $scomf = is_array($this->request->getPost('scomf')) ? $this->request->getPost('scomf') : [];
            $slruf = is_array($this->request->getPost('slruf')) ? $this->request->getPost('slruf') : [];
            $ccb = is_array($this->request->getPost('ccb')) ? $this->request->getPost('ccb') : [];
            $ccb2 = is_array($this->request->getPost('ccb2')) ? $this->request->getPost('ccb2') : [];
            $chlt = is_array($this->request->getPost('chlt')) ? $this->request->getPost('chlt') : [];
            $crst = is_array($this->request->getPost('crst')) ? $this->request->getPost('crst') : [];
            $pelms = is_array($this->request->getPost('pelms')) ? $this->request->getPost('pelms') : [];

            $data += [
                's_cb' => implode(',', $scb),
                's_cb2' => implode(',', $scb2),
                's_lr' => implode(',', $slr),
                's_door' => implode(',', $sdoor),
                's_acf' => implode(',', $sacf),
                's_dcd' => implode(',', $sdcd),
                's_dcf' => implode(',', $sdcf),
                's_hlt' => implode(',', $shlt),
                's_sf6' => implode(',', $ssf6),
                's_fir' => implode(',', $sfir),
                's_fis' => implode(',', $sfis),
                's_fit' => implode(',', $sfit),
                's_fin' => implode(',', $sfin),
                's_comf' => implode(',', $scomf),
                's_lruf' => implode(',', $slruf),
                'c_cb' => implode(',', $ccb),
                'c_cb2' => implode(',', $ccb2),
                'c_hlt' => implode(',', $chlt),
                'c_rst' => implode(',', $crst),
                'id_picmaster' => implode(',', $pelms),
            ];

            $this->formkp->insert($data);
            return redirect()->to(site_url('keypoint'))->with('success', 'Data berhasil disimpan');
        }

    }

    public function clone($id = null)
    {
        $data['medkom'] = $this->medkom->findAll();
        $data['merklbs'] = $this->merklbs->findAll();
        $data['garduinduk'] = $this->garduinduk->findAll();
        $data['modem'] = $this->modem->findAll();
        $data['sectoral'] = $this->sectoral->findAll();
        $data['komkp'] = $this->komkp->findAll();
        $data['picmaster'] = $this->picmaster->findAll();
        $data['admin'] = $this->admin->findAll();

        $formkp = $this->formkp->where('id_formkp', $id)->first();
        if (is_object($formkp)) {
            $data['formkp'] = $formkp;
            
            return view('keypoint/clone', $data);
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
        $data['merklbs'] = $this->merklbs->findAll();
        $data['garduinduk'] = $this->garduinduk->findAll();
        $data['modem'] = $this->modem->findAll();
        $data['sectoral'] = $this->sectoral->findAll();
        $data['komkp'] = $this->komkp->findAll();
        $data['picmaster'] = $this->picmaster->findAll();
        $data['admin'] = $this->admin->findAll();

        $formkp = $this->formkp->where('id_formkp', $id)->first();
        if (is_object($formkp)) {
            $data['formkp'] = $formkp;
            
            return view('keypoint/edit', $data);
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
        $scb2 = is_array($this->request->getPost('scb2')) ? $this->request->getPost('scb2') : [];
        $slr = is_array($this->request->getPost('slr')) ? $this->request->getPost('slr') : [];
        $sdoor = is_array($this->request->getPost('sdoor')) ? $this->request->getPost('sdoor') : [];
        $sacf = is_array($this->request->getPost('sacf')) ? $this->request->getPost('sacf') : [];
        $sdcd = is_array($this->request->getPost('sdcd')) ? $this->request->getPost('sdcd') : [];
        $sdcf = is_array($this->request->getPost('sdcf')) ? $this->request->getPost('sdcf') : [];
        $shlt = is_array($this->request->getPost('shlt')) ? $this->request->getPost('shlt') : [];
        $ssf6 = is_array($this->request->getPost('ssf6')) ? $this->request->getPost('ssf6') : [];
        $sfir = is_array($this->request->getPost('sfir')) ? $this->request->getPost('sfir') : [];
        $sfis = is_array($this->request->getPost('sfis')) ? $this->request->getPost('sfis') : [];
        $sfit = is_array($this->request->getPost('sfit')) ? $this->request->getPost('sfit') : [];
        $sfin = is_array($this->request->getPost('sfin')) ? $this->request->getPost('sfin') : [];
        $scomf = is_array($this->request->getPost('scomf')) ? $this->request->getPost('scomf') : [];
        $slruf = is_array($this->request->getPost('slruf')) ? $this->request->getPost('slruf') : [];
        $ccb = is_array($this->request->getPost('ccb')) ? $this->request->getPost('ccb') : [];
        $ccb2 = is_array($this->request->getPost('ccb2')) ? $this->request->getPost('ccb2') : [];
        $chlt = is_array($this->request->getPost('chlt')) ? $this->request->getPost('chlt') : [];
        $crst = is_array($this->request->getPost('crst')) ? $this->request->getPost('crst') : [];
        $pelms = is_array($this->request->getPost('pelms')) ? $this->request->getPost('pelms') : [];

        $data += [
            's_cb' => implode(',', $scb),
            's_cb2' => implode(',', $scb2),
            's_lr' => implode(',', $slr),
            's_door' => implode(',', $sdoor),
            's_acf' => implode(',', $sacf),
            's_dcd' => implode(',', $sdcd),
            's_dcf' => implode(',', $sdcf),
            's_hlt' => implode(',', $shlt),
            's_sf6' => implode(',', $ssf6),
            's_fir' => implode(',', $sfir),
            's_fis' => implode(',', $sfis),
            's_fit' => implode(',', $sfit),
            's_fin' => implode(',', $sfin),
            's_comf' => implode(',', $scomf),
            's_lruf' => implode(',', $slruf),
            'c_cb' => implode(',', $ccb),
            'c_cb2' => implode(',', $ccb2),
            'c_hlt' => implode(',', $chlt),
            'c_rst' => implode(',', $crst),
            'id_picmaster' => implode(',', $pelms),
        ];

        $this->formkp->update($id, $data);
        return redirect()->to(site_url('keypoint'))->with('success', 'Data berhasil diupdate');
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
        $this->formkp->where('id_formkp', $id)->delete();
        return redirect()->to(site_url('keypoint'))->with('success', 'Data berhasil dihapus');
    }
}
