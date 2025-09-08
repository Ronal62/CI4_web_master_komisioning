<?php

namespace App\Controllers;

use App\Models\AbsensiModel;
use App\Models\MasukModel;
use TCPDF;
use App\Controllers\BaseController;
use App\Models\FormKomisioningKeypointModel;
use App\Models\FormPenyulangModel;
use App\Models\PICMasterModel;

class ExportPdf extends BaseController
{
    function __construct()
    {
        $this->absensi = new AbsensiModel();
        $this->masuk = new MasukModel();
        $this->formkp = new FormKomisioningKeypointModel();
        $this->formpeny = new FormPenyulangModel();
        $this->picmaster = new PICMasterModel();
    }

    public function absen()
    {
        $keyword = $this->request->getGet('keyword');
        
        $tanggal = date("d-m-Y", strtotime(date("Y-m-d")));
        $data = $this->absensi->getPaginated(countData('tb_absensi'), $keyword);
        $filename = "Absensi Tanggal ".$tanggal.".pdf";
        
        if ($keyword != '') {
            $filename = "Absensi Filter ".$keyword." Tanggal ".$tanggal.".pdf";
        }  
        
        // create new PDF document
        $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetFont('times', '', 11);
        $pdf->AddPage('L', 'A4');

        $html = view('pdf/absen', $data);

        $pdf->writeHTML($html);
        $this->response->setContentType('application/pdf');
        $pdf->Output($filename ,'D');                

    }

    public function keypoint($id = null) {
        $data = $this->formkp->getOne(1, $id);
        $data['picmaster'] = $this->picmaster->findAll();
        
        // dd($data['formkp']->s_lruf);
        $tanggal = date("d-m-Y", strtotime(date("Y-m-d")));
        $filename = "Hasil Komisioning Keypoint ".$data['formkp']->nama_lbs." ".$tanggal.".pdf";

        $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        $pdf->SetMargins(15, 0, 15, 5);
        $pdf->SetFont('times', '', 11);
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->AddPage('P', 'A4');

        $html = view('pdf/singlekeypoint', $data);

        $pdf->writeHTML($html);
        $this->response->setContentType('application/pdf');
        $pdf->Output($filename ,'D');
    }

    public function keypointAll() {
        $keyword = $this->request->getGet('keyword');
        $page = (int)$this->request->getGet('page');
        $startDate = $this->request->getGet('start');
        $endDate = $this->request->getGet('end');
        
        $tanggal = date("d-m-Y", strtotime(date("Y-m-d")));
        $data = $this->formkp->getExport(50, $keyword, $page, $startDate, $endDate);
        $data['picmaster'] = $this->picmaster->findAll();

        $filename = "Hasil Komisioning Keypoint ".$tanggal.".pdf";
        
        if ($keyword != '') {
            $filename = "Hasil Komisioning Keypoint ".$keyword." ".$tanggal.".pdf";
        }  
        
        // create new PDF document
        $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetMargins(15, 5, 15, 5);
        $pdf->SetFont('times', '', 11);
        $pdf->AddPage('P', 'A4');

        $html = view('pdf/allkeypoint', $data);


        $pdf->writeHTML($html);
        $this->response->setContentType('application/pdf');
        $pdf->Output($filename ,'D');
    }

    public function penyulang($id = null) {
        $data = $this->formpeny->getOne(1, $id);
        $data['picmaster'] = $this->picmaster->findAll();

        
        // dd($data['formkp']->s_lruf);
        $tanggal = date("d-m-Y", strtotime(date("Y-m-d")));
        $filename = "Hasil Komisioning Feeder and Inc ".$data['formpeny']->nama_peny." ".$tanggal.".pdf";

        $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        $pdf->SetMargins(15, 5, 15, 5);
        $pdf->SetFont('times', '', 11);
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->AddPage('P', 'A4');

        $html = view('pdf/singlepenyulang', $data);

        $pdf->writeHTML($html);
        $this->response->setContentType('application/pdf');
        $pdf->Output($filename ,'D');
    }

    public function penyulangAll() {
        $keyword = $this->request->getGet('keyword');
        $page = (int)$this->request->getGet('page');
        $startDate = $this->request->getGet('start');
        $endDate = $this->request->getGet('end');

        $tanggal = date("d-m-Y", strtotime(date("Y-m-d")));
        $data = $this->formpeny->getExport(50, $keyword, $page, $startDate, $endDate);
        $data['picmaster'] = $this->picmaster->findAll();

        $filename = "Hasil Komisioning Feeder and Inc ".$tanggal.".pdf";
        
        if ($keyword != '') {
            $filename = "Hasil Komisioning Feeder and Inc ".$keyword." ".$tanggal.".pdf";
        }  
        
        // create new PDF document
        $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetMargins(10, 5, 10, 5);
        $pdf->SetFont('times', '', 11);
        $pdf->AddPage('P', 'A4');

        $html = view('pdf/allpenyulang', $data);


        $pdf->writeHTML($html);
        $this->response->setContentType('application/pdf');
        $pdf->Output($filename ,'D');
    }
}
