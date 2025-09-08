<?php

namespace App\Controllers;

use App\Models\AbsensiModel;
use App\Models\MasukModel;
use CodeIgniter\RESTful\ResourcePresenter;

class Absen extends ResourcePresenter
{
    function __construct()
    {
        $this->absensi = new AbsensiModel();
        $this->masuk = new MasukModel();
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
        
        $data = $this->absensi->getPaginated(50, $keyword, $startDate, $endDate);

        return view('absen/index', $data);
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
        $data['masuk'] = $this->masuk->findAll();
        return view('absen/new', $data);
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
        // dd($data);
        $this->absensi->insert($data);
        return redirect()->to(site_url('absen'))->with('success', 'Anda berhasil melakukan presensi');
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
        //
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
        //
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
        //
    }
}
