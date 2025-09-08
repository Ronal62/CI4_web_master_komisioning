<?php

namespace App\Controllers;

use App\Models\ModemModel;
use CodeIgniter\RESTful\ResourcePresenter;

class Modem extends ResourcePresenter
{
    function __construct()
    {
        $this->modem = new ModemModel();
    }
    /**
     * Present a view of resource objects
     *
     * @return mixed
     */
    public function index()
    {
        $data['modem'] = $this->modem->findAll();
        return view('modem/index', $data);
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
        return view('modem/new');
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
        
        $validate = $this->validate([
            'nama_modem'     => [
                'rules' => 'required|is_unique[tb_modem.nama_modem]',
                'errors' => [
                    'required' => 'Nama modem tidak boleh kosong !',
                    'is_unique' => 'Nama modem sudah ada !'
                ],
            ],
        ]);
        
        if (!$validate) {
            return redirect()->back()->withInput()->with('errors', $validation->getError('nama_modem'));
        } else {
            $data = $this->request->getPost();
            $this->modem->insert($data);
            return redirect()->to(site_url('modem'))->with('success', 'Data berhasil disimpan');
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
        $modem = $this->modem->where('id_modem', $id)->first();
        if (is_object($modem)) {
            $data['modem'] = $modem;
            return view('modem/edit', $data);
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
        $this->modem->update($id, $data);
        return redirect()->to(site_url('modem'))->with('success', 'Data berhasil diupdate');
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
        $this->modem->where('id_modem', $id)->delete();
        return redirect()->to(site_url('modem'))->with('success', 'Data berhasil dihapus');
    }
}
