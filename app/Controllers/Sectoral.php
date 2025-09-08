<?php

namespace App\Controllers;

use App\Models\SectoralModel;
use CodeIgniter\RESTful\ResourcePresenter;

class Sectoral extends ResourcePresenter
{
    function __construct()
    {
        $this->sectoral = new SectoralModel();
    }
    /**
     * Present a view of resource objects
     *
     * @return mixed
     */
    public function index()
    {
        $data['sectoral'] = $this->sectoral->findAll();
        return view('sectoral/index', $data);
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
        return view('sectoral/new');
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
        $save = $this->sectoral->insert($data);
        if (!$save) {
            return redirect()->back()->withInput()->with('errors', $this->sectoral->errors());
        } else {
            return redirect()->to(site_url('sectoral'))->with('success', 'Data berhasil disimpan');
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
        $sectoral = $this->sectoral->where('id_sec', $id)->first();
        if (is_object($sectoral)) {
            $data['sectoral'] = $sectoral;
            return view('sectoral/edit', $data);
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
        $this->sectoral->update($id, $data);
        return redirect()->to(site_url('sectoral'))->with('success', 'Data berhasil diupdate');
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
        $this->sectoral->where('id_sec', $id)->delete();
        return redirect()->to(site_url('sectoral'))->with('success', 'Data berhasil dihapus');
    }
}
