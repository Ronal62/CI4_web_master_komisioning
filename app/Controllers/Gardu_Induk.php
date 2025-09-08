<?php

namespace App\Controllers;

use App\Models\GarduIndukModel;
use CodeIgniter\RESTful\ResourcePresenter;

class Gardu_Induk extends ResourcePresenter
{
    function __construct()
    {
        $this->gardu_induk = new GarduIndukModel();
    }
    /**
     * Present a view of resource objects
     *
     * @return mixed
     */
    public function index()
    {
        $data['gardu_induk'] = $this->gardu_induk->findAll();
        return view('gardu_induk/index', $data);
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
        return view('gardu_induk/new');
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
            'nama_gi'     => [
                'rules' => 'required|is_unique[tb_garduinduk.nama_gi]',
                'errors' => [
                    'required' => 'Nama Gardu Induk tidak boleh kosong !',
                    'is_unique' => 'Nama Gardu Induk sudah ada !'
                ],
            ],
            'ip_gi'     => [
                'rules' => 'max_length[15]',
                'errors' => [
                    'max_length' => 'Panjang IP Address maksimal 15 karakter !'
                ],
            ],
            'no_hp'     => [
                'rules' => 'max_length[12]',
                'errors' => [
                    'max_length' => 'Panjang Nomor HP maksimal 12 karakter !'
                ],
            ],
        ]);
        
        if (!$validate) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
            // return dd($validation->getErrors());
        } else {
            $data = $this->request->getPost();
            $this->gardu_induk->insert($data);
            return redirect()->to(site_url('gardu_induk'))->with('success', 'Data berhasil disimpan');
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
        $gardu_induk = $this->gardu_induk->where('id_gi', $id)->first();
        if (is_object($gardu_induk)) {
            $data['gardu_induk'] = $gardu_induk;
            return view('gardu_induk/edit', $data);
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
        $this->gardu_induk->update($id, $data);
        return redirect()->to(site_url('gardu_induk'))->with('success', 'Data berhasil diupdate');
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
        $this->gardu_induk->where('id_gi', $id)->delete();
        return redirect()->to(site_url('gardu_induk'))->with('success', 'Data berhasil dihapus');
    }
}
