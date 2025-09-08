<?php

namespace App\Controllers;

use App\Models\MerkLBSModel;
use CodeIgniter\RESTful\ResourcePresenter;

class MerkLBS extends ResourcePresenter
{
    function __construct()
    {
        $this->merklbs = new MerkLBSModel();
    }
    /**
     * Present a view of resource objects
     *
     * @return mixed
     */
    public function index()
    {
        $data['merklbs'] = $this->merklbs->findAll();
        return view('merklbs/index', $data);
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
        return view('merklbs/new');
    }

    /**
     * Process the creation/insertion of a new resource object.
     * This should be a POST.
     *
     * @return mixed
     */
    public function create()
    {
        $data = $this->request->getPost();
        $save = $this->merklbs->insert($data);
        if (!$save) {
            return redirect()->back()->withInput()->with('errors', $this->merklbs->errors());
        } else {
            return redirect()->to(site_url('merklbs'))->with('success', 'Data berhasil disimpan');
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
        $merklbs = $this->merklbs->where('id_merkrtu', $id)->first();
        if (is_object($merklbs)) {
            $data['merklbs'] = $merklbs;
            return view('merklbs/edit', $data);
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
        $this->merklbs->update($id, $data);
        return redirect()->to(site_url('merklbs'))->with('success', 'Data berhasil diupdate');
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
        $this->merklbs->where('id_merkrtu', $id)->delete();
        return redirect()->to(site_url('merklbs'))->with('success', 'Data berhasil dihapus');
    }
}
