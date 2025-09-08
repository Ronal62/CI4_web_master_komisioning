<?php

namespace App\Controllers;

use App\Models\AbsensiModel;
use App\Models\MasukModel;

use App\Controllers\BaseController;
use App\Models\FormKomisioningKeypointModel;
use App\Models\FormPenyulangModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use App\Models\PICMasterModel;

class ExportExcel extends BaseController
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
        $absensi = $this->absensi->findAll();
        $masuk = $this->masuk->findAll();
        $filename = "Absensi Tanggal ".$tanggal.".xlsx";
        if ($keyword != '') {
            $absensi = $this->absensi->like('nama_absen', $keyword)->findAll();
            $filename = "Absensi Filter ".$keyword." Tanggal ".$tanggal.".xlsx";
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', '#');
        $sheet->setCellValue('B1', 'Tanggal');
        $sheet->setCellValue('C1', 'Waktu');
        $sheet->setCellValue('D1', 'Nama Pegawai');
        $sheet->setCellValue('E1', 'Jenis Absen');
        $sheet->setCellValue('F1', 'Keterangan');

        $column = 2; // Start data
        foreach ($absensi as $key => $value) {
            $sheet->setCellValue('A'.$column, ($column-1));
            $sheet->setCellValue('B'.$column, (date("l, d-m-Y", strtotime($value->tgl_absen))));
            $sheet->setCellValue('C'.$column, (date(" H:i:s", strtotime($value->tgl_absen))));
            $sheet->setCellValue('D'.$column, $value->nama_absen);
            foreach ($masuk as $keymasuk => $valuemasuk) {
                if ($valuemasuk->id_masuk === $value->id_absen) {
                    $sheet->setCellValue('E'.$column, $valuemasuk->jenis_masuk);
                }
            }
            $jam = $value->tgl_absen;
            $jenis = $value->id_absen;
            $t = date ("H:i:s", strtotime($jam));
            $in = strtotime("07:31");
            $infri = strtotime("07:00");
            $out =strtotime("16:00");
            $day =date("l", strtotime($jam));

            $w = strtotime(($t));

            $diff  = $w - $in;
            $jam1   = floor($diff / (60 * 60));
            $menit = $diff - $jam1 * (60 * 60);

            $diffo  = $w - $out;
            $jam2   = floor($diffo / (60 * 60));
            $menito = $diffo - $jam2 * (60 * 60);

            $diffo1  = $w - $out;
            $jamo1   = floor($diffo1 / (60 * 60));
            $menito1 = $diffo1 - $jamo1 * (60 * 60);

            $diffi  = $in - $w;
            $jami   = floor($diffi / (60 * 60));
            $meniti = $diffi - $jami * (60 * 60);

            if ($jenis<"2" and $t > "07:31" )  {
                $sheet->setCellValue('F'.$column, ('Datang terlambat ( ' . $jam1 .  ' jam, ' . floor( $menit / 60 ) . ' menit  )'));
            } elseif ($jenis>"1" and $t < "16:00"){
                $sheet->setCellValue('F'.$column, ('Pulang lebih awal ( ' . $jam2 .  ' jam, ' . floor( $menito / 60 ) . ' menit )'));
            } elseif ($jenis>"1" and $t >"16:01"){
                $sheet->setCellValue('F'.$column, ('Pulang lebih lama ( ' . $jamo1 .  ' jam, ' . floor( $menito1 / 60 ) . ' menit )'));
            } elseif ($jenis<"2" and $t < "07:29"){
                $sheet->setCellValue('F'.$column, ('Datang lebih awal ( ' . $jami .  ' jam, ' . floor( $meniti / 60 ) . ' menit )'));
            } else {
                $sheet->setCellValue('F'.$column, ('Tepat waktu'));
            }
            $column++;
        }

        $sheet->getStyle('A1:F1')->getFont()->setBold(true);

        $sheet->getColumnDimension('A')->setAutoSize(true);
        $sheet->getColumnDimension('B')->setAutoSize(true);
        $sheet->getColumnDimension('C')->setAutoSize(true);
        $sheet->getColumnDimension('D')->setAutoSize(true);
        $sheet->getColumnDimension('E')->setAutoSize(true);
        $sheet->getColumnDimension('F')->setAutoSize(true);
        
        $writer = new Xlsx($spreadsheet);
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml/sheet');
        header('Content-Disposition: attachment;filename='.$filename);
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit();
    }

    public function keypoint() {
        $keyword = $this->request->getGet('keyword');
        $page = (int)$this->request->getGet('page');
        $startDate = $this->request->getGet('start');
        $endDate = $this->request->getGet('end');
        // dd($page);
        $tanggal = date("d-m-Y", strtotime(date("Y-m-d")));
		$picmaster = $this->picmaster->findAll();

        $data = $this->formkp->getExportExcel($keyword, $startDate, $endDate);

        $filename = "Hasil Komisioning Keypoint ".$tanggal.".xlsx";
        
        if ($keyword != '') {
            $filename = "Hasil Komisioning Keypoint ".$keyword." ".$tanggal.".xlsx";
        }  
        
        $spreadsheet = new Spreadsheet();

        $sheet = $spreadsheet->getActiveSheet();
        $sheet->mergeCells('A1:BL1');
        $sheet->mergeCells('A2:BL2');
        $sheet->mergeCells('A3:BL3');
        $sheet->mergeCells('A4:A5');
        $sheet->mergeCells('B4:B5');
        $sheet->mergeCells('C4:C5');
        $sheet->mergeCells('D4:D5');
        $sheet->mergeCells('E4:E5');
        $sheet->mergeCells('F4:F5');
        $sheet->mergeCells('G4:G5');
        $sheet->mergeCells('H4:H5');
        $sheet->mergeCells('I4:L4');
        $sheet->mergeCells('M4:N4');
        $sheet->mergeCells('O4:P4');
        $sheet->mergeCells('Q4:R4');
        $sheet->mergeCells('S4:T4');
        $sheet->mergeCells('U4:V4');
        $sheet->mergeCells('W4:X4');
        $sheet->mergeCells('Y4:Z4');
        $sheet->mergeCells('AA4:AB4');
        $sheet->mergeCells('AC4:AD4');
        $sheet->mergeCells('AE4:AF4');
        $sheet->mergeCells('AG4:AH4');
        $sheet->mergeCells('AI4:AI5');
        $sheet->mergeCells('AJ4:AJ5');
        $sheet->mergeCells('AK4:AN4');
        $sheet->mergeCells('AO4:AP4');
        $sheet->mergeCells('AQ4:AQ5');
        $sheet->mergeCells('AR4:AT4');
        $sheet->mergeCells('AU4:AW4');
        $sheet->mergeCells('AX4:AZ4');
        $sheet->mergeCells('BA4:BC4');
        $sheet->mergeCells('BD4:BF4');
        $sheet->mergeCells('BG4:BI4');
        $sheet->mergeCells('BJ4:BJ5');
        $sheet->mergeCells('BK4:BK5');
        $sheet->mergeCells('BL4:BL5');
        
        $sheet->setCellValue('A1', 'Data Komisioning Keypoint');
        $sheet->setCellValue('A2', 'UP2D Jawa Timur');
        $sheet->setCellValue('A4', '#');
        $sheet->setCellValue('B4', 'Tanggal');
        $sheet->setCellValue('C4', 'Nama');
        $sheet->setCellValue('D4', 'Sectoral');
        $sheet->setCellValue('E4', 'Gardu Induk');
        $sheet->setCellValue('F4', 'PIC Master');
        $sheet->setCellValue('G4', 'PIC RTU');
        $sheet->setCellValue('H4', 'Keterangan');
        $sheet->setCellValue('I4', 'Status CB');
        $sheet->setCellValue('I5', 'Open');
        $sheet->setCellValue('J5', 'Close');
        $sheet->setCellValue('K5', 'Open 2');
        $sheet->setCellValue('L5', 'Close 2');
        $sheet->setCellValue('M4', 'Status LR');
        $sheet->setCellValue('M5', 'Local');
        $sheet->setCellValue('N5', 'Remote');
        $sheet->setCellValue('O4', 'Status Door');
        $sheet->setCellValue('O5', 'Open');
        $sheet->setCellValue('P5', 'Close');
        $sheet->setCellValue('Q4', 'Status ACF');
        $sheet->setCellValue('Q5', 'Normal');
        $sheet->setCellValue('R5', 'Failed');
        $sheet->setCellValue('S4', 'Status DCF');
        $sheet->setCellValue('S5', 'Normal');
        $sheet->setCellValue('T5', 'Failed');
        $sheet->setCellValue('U4', 'Status DCD');
        $sheet->setCellValue('U5', 'Normal');
        $sheet->setCellValue('V5', 'Failed');
        $sheet->setCellValue('W4', 'Status HLT');
        $sheet->setCellValue('W5', 'On');
        $sheet->setCellValue('X5', 'Off');
        $sheet->setCellValue('Y4', 'Status SF6');
        $sheet->setCellValue('Y5', 'Normal');
        $sheet->setCellValue('Z5', 'Failed');
        $sheet->setCellValue('AA4', 'Status FIR');
        $sheet->setCellValue('AA5', 'Normal');
        $sheet->setCellValue('AB5', 'Failed');
        $sheet->setCellValue('AC4', 'Status FIS');
        $sheet->setCellValue('AC5', 'Normal');
        $sheet->setCellValue('AD5', 'Failed');
        $sheet->setCellValue('AE4', 'Status FIT');
        $sheet->setCellValue('AE5', 'Normal');
        $sheet->setCellValue('AF5', 'Failed');
        $sheet->setCellValue('AG4', 'Status FIN');
        $sheet->setCellValue('AG5', 'Normal');
        $sheet->setCellValue('AH5', 'Failed');
        $sheet->setCellValue('AI4', 'Status COMF');
        $sheet->setCellValue('AJ4', 'Status LRUF');
        $sheet->setCellValue('AK4', 'Control CB');
        $sheet->setCellValue('AK5', 'Open');
        $sheet->setCellValue('AL5', 'Close');
        $sheet->setCellValue('AM5', 'Open 2');
        $sheet->setCellValue('AN5', 'Close 2');
        $sheet->setCellValue('AO4', 'Control HLT');
        $sheet->setCellValue('AO5', 'On');
        $sheet->setCellValue('AP5', 'Off');
        $sheet->setCellValue('AQ4', 'Reset');
        $sheet->setCellValue('AR4', 'Arus RTU');
        $sheet->setCellValue('AR5', 'IR');
        $sheet->setCellValue('AS5', 'IS');
        $sheet->setCellValue('AT5', 'IT');
        $sheet->setCellValue('AU4', 'Arus MS');
        $sheet->setCellValue('AU5', 'IR');
        $sheet->setCellValue('AV5', 'IS');
        $sheet->setCellValue('AW5', 'IT');
        $sheet->setCellValue('AX4', 'Arus Scale');
        $sheet->setCellValue('AX5', 'IR');
        $sheet->setCellValue('AY5', 'IS');
        $sheet->setCellValue('AZ5', 'IT');
        $sheet->setCellValue('BA4', 'Tegangan RTU');
        $sheet->setCellValue('BA5', 'VR');
        $sheet->setCellValue('BB5', 'VS');
        $sheet->setCellValue('BC5', 'VT');
        $sheet->setCellValue('BD4', 'Tegangan MS');
        $sheet->setCellValue('BD5', 'VR');
        $sheet->setCellValue('BE5', 'VS');
        $sheet->setCellValue('BF5', 'VT');
        $sheet->setCellValue('BG4', 'Tegangan Scale');
        $sheet->setCellValue('BG5', 'VR');
        $sheet->setCellValue('BH5', 'VS');
        $sheet->setCellValue('BI5', 'VT');
        $sheet->setCellValue('BJ4', 'Sign');
        $sheet->setCellValue('BK4', 'Keterangan');
        $sheet->setCellValue('BL4', 'IP Address');
        

        $column = 6; // Start data
        foreach ($data['formkp'] as $key => $value) {
            $sheet->setCellValue('A'.$column, ($column-5));
            $sheet->setCellValue('B'.$column, (date("l, d-m-Y", strtotime($value->tgl_komisioning))));
            $sheet->setCellValue('C'.$column, $value->nama_lbs);
            $sheet->setCellValue('D'.$column, $value->nama_sec);
            $sheet->setCellValue('E'.$column, $value->nama_gi);
			$pelmaster = [];

            if ($value->nama_user != null) {
                array_push($pelmaster, $value->nama_user);
            }
                        
            foreach($picmaster as $key => $tbpic) {
                foreach(explode(",", $value->id_picms) as $pic) {
                    if($tbpic->id_picmaster === $pic) {
                        array_push($pelmaster, $tbpic->nama_picmaster);
                    }
                }
            }

            $sheet->setCellValue('F'.$column, join(', ', $pelmaster));
            $sheet->setCellValue('G'.$column, $value->pelrtu);
            $sheet->setCellValue('H'.$column, $value->jenis_komkp);
           
            $vs_cbopen = '';
            if (strpos($value->s_cb, "open_1")+1) {
                $vs_cbopen .= 'OK ';
            } 
            if (strpos($value->s_cb, "open_2")) {
                $vs_cbopen .= ',NOK ';
            } 
            if (strpos($value->s_cb, "open_3")) {
                $vs_cbopen .= ',LOG ';
            } 
            if (strpos($value->s_cb, "open_4")) {
                $vs_cbopen .= ',SLD';
            }
            
            $sheet->setCellValue('I'.$column, $vs_cbopen);
            
            $vs_cbclose = '';
            if (strpos($value->s_cb, "close_1")+1) {
                $vs_cbclose .= 'OK ';
            } 
            if (strpos($value->s_cb, "close_2")) {
                $vs_cbclose .= ',NOK ';
            } 
            if (strpos($value->s_cb, "close_3")) {
                $vs_cbclose .= ',LOG ';
            } 
            if (strpos($value->s_cb, "close_4")) {
                $vs_cbclose .= ',SLD';
            }
            
            $sheet->setCellValue('J'.$column, $vs_cbclose);
            
            $vs_cbopen2 = '';
            if (strpos($value->s_cb2, "open_1")+1) {
                $vs_cbopen2 .= 'OK ';
            } 
            if (strpos($value->s_cb2, "open_2")) {
                $vs_cbopen2 .= ',NOK ';
            } 
            if (strpos($value->s_cb2, "open_3")) {
                $vs_cbopen2 .= ',LOG ';
            } 
            if (strpos($value->s_cb2, "open_4")) {
                $vs_cbopen2 .= ',SLD';
            }
            
            $sheet->setCellValue('K'.$column, $vs_cbopen2);
            
            $vs_cbclose2 = '';
            if (strpos($value->s_cb2, "close_1")+1) {
                $vs_cbclose2 .= 'OK ';
            } 
            if (strpos($value->s_cb2, "close_2")) {
                $vs_cbclose2 .= ',NOK ';
            } 
            if (strpos($value->s_cb2, "close_3")) {
                $vs_cbclose2 .= ',LOG ';
            } 
            if (strpos($value->s_cb2, "close_4")) {
                $vs_cbclose2 .= ',SLD';
            }
            
            $sheet->setCellValue('L'.$column, $vs_cbclose2);
            
            $vs_lrlocal = '';
            if (strpos($value->s_lr, "local_1")+1) {
                $vs_lrlocal .= 'OK ';
            } 
            if (strpos($value->s_lr, "local_2")) {
                $vs_lrlocal .= ',NOK ';
            } 
            if (strpos($value->s_lr, "local_3")) {
                $vs_lrlocal .= ',LOG ';
            } 
            if (strpos($value->s_lr, "local_4")) {
                $vs_lrlocal .= ',SLD';
            }
            
            $sheet->setCellValue('M'.$column, $vs_lrlocal);
            
            $vs_lrremote = '';
            if (strpos($value->s_lr, "remote_1")+1) {
                $vs_lrremote .= 'OK ';
            } 
            if (strpos($value->s_lr, "remote_2")) {
                $vs_lrremote .= ',NOK ';
            } 
            if (strpos($value->s_lr, "remote_3")) {
                $vs_lrremote .= ',LOG ';
            } 
            if (strpos($value->s_lr, "remote_4")) {
                $vs_lrremote .= ',SLD';
            }
            
            $sheet->setCellValue('N'.$column, $vs_lrremote);
            
            $vs_dooropen = '';
            if (strpos($value->s_door, "dropen_1")+1) {
                $vs_dooropen .= 'OK ';
            } 
            if (strpos($value->s_door, "dropen_2")) {
                $vs_dooropen .= ',NOK ';
            } 
            if (strpos($value->s_door, "dropen_3")) {
                $vs_dooropen .= ',LOG ';
            } 
            if (strpos($value->s_door, "dropen_4")) {
                $vs_dooropen .= ',SLD';
            }
            
            $sheet->setCellValue('O'.$column, $vs_dooropen);
            
            $vs_doorclose = '';
            if (strpos($value->s_door, "drclose_1")+1) {
                $vs_doorclose .= 'OK ';
            } 
            if (strpos($value->s_door, "drclose_2")) {
                $vs_doorclose .= ',NOK ';
            } 
            if (strpos($value->s_door, "drclose_3")) {
                $vs_doorclose .= ',LOG ';
            } 
            if (strpos($value->s_door, "drclose_4")) {
                $vs_doorclose .= ',SLD';
            }
            
            $sheet->setCellValue('P'.$column, $vs_doorclose);
            
            $vs_acfnormal = '';
            if (strpos($value->s_acf, "acnrml_1")+1) {
                $vs_acfnormal .= 'OK ';
            } 
            if (strpos($value->s_acf, "acnrml_2")) {
                $vs_acfnormal .= ',NOK ';
            } 
            if (strpos($value->s_acf, "acnrml_3")) {
                $vs_acfnormal .= ',LOG ';
            } 
            if (strpos($value->s_acf, "acnrml_4")) {
                $vs_acfnormal .= ',SLD';
            }
            
            $sheet->setCellValue('Q'.$column, $vs_acfnormal);
            
            $vs_acffailed = '';
            if (strpos($value->s_acf, "acfail_1")+1) {
                $vs_acffailed .= 'OK ';
            } 
            if (strpos($value->s_acf, "acfail_2")) {
                $vs_acffailed .= ',NOK ';
            } 
            if (strpos($value->s_acf, "acfail_3")) {
                $vs_acffailed .= ',LOG ';
            } 
            if (strpos($value->s_acf, "acfail_4")) {
                $vs_acffailed .= ',SLD';
            }
            
            $sheet->setCellValue('R'.$column, $vs_acffailed);
            
            $vs_dcfnormal = '';
            if (strpos($value->s_dcf, "dcfnrml_1")+1) {
                $vs_dcfnormal .= 'OK ';
            } 
            if (strpos($value->s_dcf, "dcfnrml_2")) {
                $vs_dcfnormal .= ',NOK ';
            } 
            if (strpos($value->s_dcf, "dcfnrml_3")) {
                $vs_dcfnormal .= ',LOG ';
            } 
            if (strpos($value->s_dcf, "dcfnrml_4")) {
                $vs_dcfnormal .= ',SLD';
            }
            
            $sheet->setCellValue('S'.$column, $vs_dcfnormal);
            
            $vs_dcffailed = '';
            if (strpos($value->s_dcf, "dcffail_1")+1) {
                $vs_dcffailed .= 'OK ';
            } 
            if (strpos($value->s_dcf, "dcffail_2")) {
                $vs_dcffailed .= ',NOK ';
            } 
            if (strpos($value->s_dcf, "dcffail_3")) {
                $vs_dcffailed .= ',LOG ';
            } 
            if (strpos($value->s_dcf, "dcffail_4")) {
                $vs_dcffailed .= ',SLD';
            }
            
            $sheet->setCellValue('T'.$column, $vs_dcffailed);
            
            $vs_dcdnormal = '';
            if (strpos($value->s_dcd, "dcnrml_1")+1) {
                $vs_dcdnormal .= 'OK ';
            } 
            if (strpos($value->s_dcd, "dcnrml_2")) {
                $vs_dcdnormal .= ',NOK ';
            } 
            if (strpos($value->s_dcd, "dcnrml_3")) {
                $vs_dcdnormal .= ',LOG ';
            } 
            if (strpos($value->s_dcd, "dcnrml_4")) {
                $vs_dcdnormal .= ',SLD';
            }
            
            $sheet->setCellValue('U'.$column, $vs_dcdnormal);
            
            $vs_dcdfailed = '';
            if (strpos($value->s_dcd, "dcfail_1")+1) {
                $vs_dcdfailed .= 'OK ';
            } 
            if (strpos($value->s_dcd, "dcfail_2")) {
                $vs_dcdfailed .= ',NOK ';
            } 
            if (strpos($value->s_dcd, "dcfail_3")) {
                $vs_dcdfailed .= ',LOG ';
            } 
            if (strpos($value->s_dcd, "dcfail_4")) {
                $vs_dcdfailed .= ',SLD';
            }
            
            $sheet->setCellValue('V'.$column, $vs_dcdfailed);
            
            $vs_hlton = '';
            if (strpos($value->s_hlt, "hlton_1")+1) {
                $vs_hlton .= 'OK ';
            } 
            if (strpos($value->s_hlt, "hlton_2")) {
                $vs_hlton .= ',NOK ';
            } 
            if (strpos($value->s_hlt, "hlton_3")) {
                $vs_hlton .= ',LOG ';
            } 
            if (strpos($value->s_hlt, "hlton_4")) {
                $vs_hlton .= ',SLD';
            }
            
            $sheet->setCellValue('W'.$column, $vs_hlton);

            $vs_hltoff = '';
            if (strpos($value->s_hlt, "hltoff_1")+1) {
                $vs_hltoff .= 'OK ';
            } 
            if (strpos($value->s_hlt, "hltoff_2")) {
                $vs_hltoff .= ',NOK ';
            } 
            if (strpos($value->s_hlt, "hltoff_3")) {
                $vs_hltoff .= ',LOG ';
            } 
            if (strpos($value->s_hlt, "hltoff_4")) {
                $vs_hltoff .= ',SLD';
            }
            
            $sheet->setCellValue('X'.$column, $vs_hltoff);
            
            $vs_sf6normal = '';
            if (strpos($value->s_sf6, "sf6nrml_1")+1) {
                $vs_sf6normal .= 'OK ';
            } 
            if (strpos($value->s_sf6, "sf6nrml_2")) {
                $vs_sf6normal .= ',NOK ';
            } 
            if (strpos($value->s_sf6, "sf6nrml_3")) {
                $vs_sf6normal .= ',LOG ';
            } 
            if (strpos($value->s_sf6, "sf6nrml_4")) {
                $vs_sf6normal .= ',SLD';
            }
            
            $sheet->setCellValue('Y'.$column, $vs_sf6normal);
            
            $vs_sf6failed = '';
            if (strpos($value->s_sf6, "sf6fail_1")+1) {
                $vs_sf6failed .= 'OK ';
            } 
            if (strpos($value->s_sf6, "sf6fail_2")) {
                $vs_sf6failed .= ',NOK ';
            } 
            if (strpos($value->s_sf6, "sf6fail_3")) {
                $vs_sf6failed .= ',LOG ';
            } 
            if (strpos($value->s_sf6, "sf6fail_4")) {
                $vs_sf6failed .= ',SLD';
            }
            
            $sheet->setCellValue('Z'.$column, $vs_sf6failed);
            
            $vs_firnormal = '';
            if (strpos($value->s_fir, "firnrml_1")+1) {
                $vs_firnormal .= 'OK ';
            } 
            if (strpos($value->s_fir, "firnrml_2")) {
                $vs_firnormal .= ',NOK ';
            } 
            if (strpos($value->s_fir, "firnrml_3")) {
                $vs_firnormal .= ',LOG ';
            } 
            if (strpos($value->s_fir, "firnrml_4")) {
                $vs_firnormal .= ',SLD';
            }
            
            $sheet->setCellValue('AA'.$column, $vs_firnormal);
            
            $vs_firfailed = '';
            if (strpos($value->s_fir, "firfail_1")+1) {
                $vs_firfailed .= 'OK ';
            } 
            if (strpos($value->s_fir, "firfail_2")) {
                $vs_firfailed .= ',NOK ';
            } 
            if (strpos($value->s_fir, "firfail_3")) {
                $vs_firfailed .= ',LOG ';
            } 
            if (strpos($value->s_fir, "firfail_4")) {
                $vs_firfailed .= ',SLD';
            }
            
            $sheet->setCellValue('AB'.$column, $vs_firfailed);
            
            $vs_fisnormal = '';
            if (strpos($value->s_fis, "fisnrml_1")+1) {
                $vs_fisnormal .= 'OK ';
            } 
            if (strpos($value->s_fis, "fisnrml_2")) {
                $vs_fisnormal .= ',NOK ';
            } 
            if (strpos($value->s_fis, "fisnrml_3")) {
                $vs_fisnormal .= ',LOG ';
            } 
            if (strpos($value->s_fis, "fisnrml_4")) {
                $vs_fisnormal .= ',SLD';
            }
            
            $sheet->setCellValue('AC'.$column, $vs_fisnormal);
            
            $vs_fisfailed = '';
            if (strpos($value->s_fis, "fisfail_1")+1) {
                $vs_fisfailed .= 'OK ';
            } 
            if (strpos($value->s_fis, "fisfail_2")) {
                $vs_fisfailed .= ',NOK ';
            } 
            if (strpos($value->s_fis, "fisfail_3")) {
                $vs_fisfailed .= ',LOG ';
            } 
            if (strpos($value->s_fis, "fisfail_4")) {
                $vs_fisfailed .= ',SLD';
            }
            
            $sheet->setCellValue('AD'.$column, $vs_fisfailed);
            
            $vs_fitnormal = '';
            if (strpos($value->s_fit, "fitnrml_1")+1) {
                $vs_fitnormal .= 'OK ';
            } 
            if (strpos($value->s_fit, "fitnrml_2")) {
                $vs_fitnormal .= ',NOK ';
            } 
            if (strpos($value->s_fit, "fitnrml_3")) {
                $vs_fitnormal .= ',LOG ';
            } 
            if (strpos($value->s_fit, "fitnrml_4")) {
                $vs_fitnormal .= ',SLD';
            }
            
            $sheet->setCellValue('AE'.$column, $vs_fitnormal);
            
            $vs_fitfailed = '';
            if (strpos($value->s_fit, "fitfail_1")+1) {
                $vs_fitfailed .= 'OK ';
            } 
            if (strpos($value->s_fit, "fitfail_2")) {
                $vs_fitfailed .= ',NOK ';
            } 
            if (strpos($value->s_fit, "fitfail_3")) {
                $vs_fitfailed .= ',LOG ';
            } 
            if (strpos($value->s_fit, "fitfail_4")) {
                $vs_fitfailed .= ',SLD';
            }
            
            $sheet->setCellValue('AF'.$column, $vs_fitfailed);
            
            $vs_finnormal = '';
            if (strpos($value->s_fin, "finnrml_1")+1) {
                $vs_finnormal .= 'OK ';
            } 
            if (strpos($value->s_fin, "finnrml_2")) {
                $vs_finnormal .= ',NOK ';
            } 
            if (strpos($value->s_fin, "finnrml_3")) {
                $vs_finnormal .= ',LOG ';
            } 
            if (strpos($value->s_fin, "finnrml_4")) {
                $vs_finnormal .= ',SLD';
            }
            
            $sheet->setCellValue('AG'.$column, $vs_finnormal);
            
            $vs_finfailed = '';
            if (strpos($value->s_fin, "finfail_1")+1) {
                $vs_finfailed .= 'OK ';
            } 
            if (strpos($value->s_fin, "finfail_2")) {
                $vs_finfailed .= ',NOK ';
            } 
            if (strpos($value->s_fin, "finfail_3")) {
                $vs_finfailed .= ',LOG ';
            } 
            if (strpos($value->s_fin, "finfail_4")) {
                $vs_finfailed .= ',SLD';
            }
            
            $sheet->setCellValue('AH'.$column, $vs_finfailed);
            
            $vs_comf = '';
            if (strpos($value->s_comf, "comf_nrml_1")+1) {
                $vs_comf .= 'NORMAL ';
            } 
            if (strpos($value->s_comf, "comf_nrml_2")) {
                $vs_comf .= ',FAILED ';
            } 
            if (strpos($value->s_comf, "comf_nrml_5")) {
                $vs_comf .= ',TIDAK ADA';
            } 
            
            $sheet->setCellValue('AI'.$column, $vs_comf);
            
            $vs_lruf = '';
            if (strpos($value->s_lruf, "lruf_nrml_1")+1) {
                $vs_lruf .= 'NORMAL ';
            } 
            if (strpos($value->s_lruf, "lruf_nrml_2")) {
                $vs_lruf .= ',FAILED ';
            } 
            if (strpos($value->s_lruf, "lruf_nrml_5")) {
                $vs_lruf .= ',TIDAK ADA';
            } 
            
            $sheet->setCellValue('AJ'.$column, $vs_lruf);

            $vc_cbopen = '';
            if (strpos($value->c_cb, "cbctrl_op_1")+1) {
                $vc_cbopen .= 'OK ';
            } 
            if (strpos($value->c_cb, "cbctrl_op_2")) {
                $vc_cbopen .= ',NOK ';
            } 
            if (strpos($value->c_cb, "cbctrl_op_3")) {
                $vc_cbopen .= ',LOG ';
            } 
            if (strpos($value->c_cb, "cbctrl_op_4")) {
                $vc_cbopen .= ',SLD';
            }
            
            $sheet->setCellValue('AK'.$column, $vc_cbopen);
            
            $vc_cbclose = '';
            if (strpos($value->c_cb, "cbctrl_cl_1")+1) {
                $vc_cbclose .= 'OK ';
            } 
            if (strpos($value->c_cb, "cbctrl_cl_2")) {
                $vc_cbclose .= ',NOK ';
            } 
            if (strpos($value->c_cb, "cbctrl_cl_3")) {
                $vc_cbclose .= ',LOG ';
            } 
            if (strpos($value->c_cb, "cbctrl_cl_4")) {
                $vc_cbclose .= ',SLD';
            }
            
            $sheet->setCellValue('AL'.$column, $vc_cbclose);
            
            $vc_cbopen2 = '';
            if (strpos($value->c_cb2, "cbctrl2_op_1")+1) {
                $vc_cbopen2 .= 'OK ';
            } 
            if (strpos($value->c_cb2, "cbctrl2_op_2")) {
                $vc_cbopen2 .= ',NOK ';
            } 
            if (strpos($value->c_cb2, "cbctrl2_op_3")) {
                $vc_cbopen2 .= ',LOG ';
            } 
            if (strpos($value->c_cb2, "cbctrl2_op_4")) {
                $vc_cbopen2 .= ',SLD';
            }
            
            $sheet->setCellValue('AM'.$column, $vc_cbopen2);
            
            $vc_cbclose = '';
            if (strpos($value->c_cb2, "cbctrl2_cl_1")+1) {
                $vc_cbclose .= 'OK ';
            } 
            if (strpos($value->c_cb2, "cbctrl2_cl_2")) {
                $vc_cbclose .= ',NOK ';
            } 
            if (strpos($value->c_cb2, "cbctrl2_cl_3")) {
                $vc_cbclose .= ',LOG ';
            } 
            if (strpos($value->c_cb2, "cbctrl2_cl_4")) {
                $vc_cbclose .= ',SLD';
            }
            
            $sheet->setCellValue('AN'.$column, $vc_cbclose);
            
            $vc_hlton = '';
            if (strpos($value->c_hlt, "hltctrl_on_1")+1) {
                $vc_hlton .= 'OK ';
            } 
            if (strpos($value->c_hlt, "hltctrl_on_2")) {
                $vc_hlton .= ',NOK ';
            } 
            if (strpos($value->c_hlt, "hltctrl_on_3")) {
                $vc_hlton .= ',LOG ';
            } 
            if (strpos($value->c_hlt, "hltctrl_on_4")) {
                $vc_hlton .= ',SLD';
            }
            
            $sheet->setCellValue('AO'.$column, $vc_hlton);
            
            $vc_hltoff = '';
            if (strpos($value->c_hlt, "hltctrl_off_1")+1) {
                $vc_hltoff .= 'OK ';
            } 
            if (strpos($value->c_hlt, "hltctrl_off_2")) {
                $vc_hltoff .= ',NOK ';
            } 
            if (strpos($value->c_hlt, "hltctrl_off_3")) {
                $vc_hltoff .= ',LOG ';
            } 
            if (strpos($value->c_hlt, "hltctrl_off_4")) {
                $vc_hltoff .= ',SLD';
            }
            
            $sheet->setCellValue('AP'.$column, $vc_hltoff);
            
            $vc_reset = '';
            if (strpos($value->c_rst, "rrctrl_on_1")+1) {
                $vc_reset .= 'OK ';
            } 
            if (strpos($value->c_rst, "rrctrl_on_2")) {
                $vc_reset .= ',NOK ';
            } 
            if (strpos($value->c_rst, "rrctrl_on_3")) {
                $vc_reset .= ',LOG ';
            } 
            if (strpos($value->c_rst, "rrctrl_on_4")) {
                $vc_reset .= ',SLD';
            }
            
            $sheet->setCellValue('AQ'.$column, $vc_reset);
            $sheet->setCellValue('AR'.$column, $value->ir_rtu);
            $sheet->setCellValue('AS'.$column, $value->is_rtu);
            $sheet->setCellValue('AT'.$column, $value->it_rtu);
            $sheet->setCellValue('AU'.$column, $value->ir_ms);
            $sheet->setCellValue('AV'.$column, $value->is_ms);
            $sheet->setCellValue('AW'.$column, $value->it_ms);
            $sheet->setCellValue('AX'.$column, $value->ir_scale);
            $sheet->setCellValue('AY'.$column, $value->is_scale);
            $sheet->setCellValue('AZ'.$column, $value->it_scale);
            $sheet->setCellValue('BA'.$column, $value->vr_rtu);
            $sheet->setCellValue('BB'.$column, $value->vs_rtu);
            $sheet->setCellValue('BC'.$column, $value->vt_rtu);
            $sheet->setCellValue('BD'.$column, $value->vr_ms);
            $sheet->setCellValue('BE'.$column, $value->vs_ms);
            $sheet->setCellValue('BF'.$column, $value->vt_ms);
            $sheet->setCellValue('BG'.$column, $value->vr_scale);
            $sheet->setCellValue('BH'.$column, $value->vs_scale);
            $sheet->setCellValue('BI'.$column, $value->vt_scale);
            $sheet->setCellValue('BJ'.$column, $value->sign_kp);
            $sheet->setCellValue('BK'.$column, $value->ketkp);
            $sheet->setCellValue('BL'.$column, $value->ip_kp);

            $column++;
        }

        $sheet->getStyle('A1:BL1')->getFont()->setBold(true);
        $sheet->getStyle('A2:BL2')->getFont()->setBold(true);
        $sheet->getStyle('A4:BL4')->getFont()->setBold(true);
        $sheet->getStyle('A5:BL5')->getFont()->setBold(true);
        $sheet->getStyle('A1:BL1')->getFont()->setSize(16);
        $sheet->getStyle('A2:BL2')->getFont()->setSize(16);
        $sheet->getStyle('A4:BL4')->getFont()->setSize(12);
        $sheet->getStyle('A5:BL5')->getFont()->setSize(12);
        $sheet->getStyle('A1:BL1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A1:BL1')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A2:BL2')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A2:BL2')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A4:BL4')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A4:BL4')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A5:BL5')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A5:BL5')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

        $sheet->getColumnDimension('A')->setAutoSize(true);
        $sheet->getColumnDimension('B')->setAutoSize(true);
        $sheet->getColumnDimension('C')->setAutoSize(true);
        $sheet->getColumnDimension('D')->setAutoSize(true);
        $sheet->getColumnDimension('E')->setAutoSize(true);
        $sheet->getColumnDimension('F')->setAutoSize(true);
        $sheet->getColumnDimension('G')->setAutoSize(true);
        $sheet->getColumnDimension('H')->setAutoSize(true);
        $sheet->getColumnDimension('I')->setAutoSize(true);
        $sheet->getColumnDimension('J')->setAutoSize(true);
        $sheet->getColumnDimension('K')->setAutoSize(true);
        $sheet->getColumnDimension('L')->setAutoSize(true);
        $sheet->getColumnDimension('M')->setAutoSize(true);
        $sheet->getColumnDimension('N')->setAutoSize(true);
        $sheet->getColumnDimension('O')->setAutoSize(true);
        $sheet->getColumnDimension('P')->setAutoSize(true);
        $sheet->getColumnDimension('Q')->setAutoSize(true);
        $sheet->getColumnDimension('R')->setAutoSize(true);
        $sheet->getColumnDimension('S')->setAutoSize(true);
        $sheet->getColumnDimension('T')->setAutoSize(true);
        $sheet->getColumnDimension('U')->setAutoSize(true);
        $sheet->getColumnDimension('V')->setAutoSize(true);
        $sheet->getColumnDimension('W')->setAutoSize(true);
        $sheet->getColumnDimension('X')->setAutoSize(true);
        $sheet->getColumnDimension('Y')->setAutoSize(true);
        $sheet->getColumnDimension('Z')->setAutoSize(true);
        $sheet->getColumnDimension('AA')->setAutoSize(true);
        $sheet->getColumnDimension('AB')->setAutoSize(true);
        $sheet->getColumnDimension('AC')->setAutoSize(true);
        $sheet->getColumnDimension('AD')->setAutoSize(true);
        $sheet->getColumnDimension('AE')->setAutoSize(true);
        $sheet->getColumnDimension('AF')->setAutoSize(true);
        $sheet->getColumnDimension('AG')->setAutoSize(true);
        $sheet->getColumnDimension('AH')->setAutoSize(true);
        $sheet->getColumnDimension('AI')->setAutoSize(true);
        $sheet->getColumnDimension('AJ')->setAutoSize(true);
        $sheet->getColumnDimension('AK')->setAutoSize(true);
        $sheet->getColumnDimension('AL')->setAutoSize(true);
        $sheet->getColumnDimension('AM')->setAutoSize(true);
        $sheet->getColumnDimension('AN')->setAutoSize(true);
        $sheet->getColumnDimension('AO')->setAutoSize(true);
        $sheet->getColumnDimension('AP')->setAutoSize(true);
        $sheet->getColumnDimension('AQ')->setAutoSize(true);
        $sheet->getColumnDimension('AR')->setAutoSize(true);
        $sheet->getColumnDimension('AS')->setAutoSize(true);
        $sheet->getColumnDimension('AT')->setAutoSize(true);
        $sheet->getColumnDimension('AU')->setAutoSize(true);
        $sheet->getColumnDimension('AV')->setAutoSize(true);
        $sheet->getColumnDimension('AW')->setAutoSize(true);
        $sheet->getColumnDimension('AX')->setAutoSize(true);
        $sheet->getColumnDimension('AY')->setAutoSize(true);
        $sheet->getColumnDimension('AZ')->setAutoSize(true);
        $sheet->getColumnDimension('BA')->setAutoSize(true);
        $sheet->getColumnDimension('BB')->setAutoSize(true);
        $sheet->getColumnDimension('BC')->setAutoSize(true);
        $sheet->getColumnDimension('BD')->setAutoSize(true);
        $sheet->getColumnDimension('BE')->setAutoSize(true);
        $sheet->getColumnDimension('BF')->setAutoSize(true);
        $sheet->getColumnDimension('BG')->setAutoSize(true);
        $sheet->getColumnDimension('BH')->setAutoSize(true);
        $sheet->getColumnDimension('BI')->setAutoSize(true);
        $sheet->getColumnDimension('BJ')->setAutoSize(true);
        $sheet->getColumnDimension('BK')->setAutoSize(true);
        $sheet->getColumnDimension('BL')->setAutoSize(true);
        
        $writer = new Xlsx($spreadsheet);
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml/sheet');
        header('Content-Disposition: attachment;filename='.$filename);
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit();
    }

    public function penyulang() {
        $keyword = $this->request->getGet('keyword');
        $page = (int)$this->request->getGet('page');
        $startDate = $this->request->getGet('start');
        $endDate = $this->request->getGet('end');
        
        $tanggal = date("d-m-Y", strtotime(date("Y-m-d")));
        $data = $this->formpeny->getExportExcel($keyword, $startDate, $endDate);
		
		//dd($data);

        $filename = "Hasil Komisioning Feeder and Inc ".$tanggal.".xlsx";
        
        if ($keyword != '') {
            $filename = "Hasil Komisioning Feeder and Inc ".$keyword." ".$tanggal.".xlsx";
        }

        $spreadsheet = new Spreadsheet();

        $sheet = $spreadsheet->getActiveSheet();

        $sheet->mergeCells('A1:BL1');
        $sheet->mergeCells('A2:BL2');
        $sheet->mergeCells('A4:A5');
        $sheet->mergeCells('B4:B5');
        $sheet->mergeCells('C4:C5');
        $sheet->mergeCells('D4:D5');
        $sheet->mergeCells('E4:E5');
        $sheet->mergeCells('F4:F5');
        $sheet->mergeCells('G4:G5');
        $sheet->mergeCells('H4:H5');
        $sheet->mergeCells('I4:I5');
        $sheet->mergeCells('J4:J5');
        $sheet->mergeCells('K4:L4');
        $sheet->mergeCells('M4:N4');
        $sheet->mergeCells('O4:P4');
        $sheet->mergeCells('Q4:R4');
        $sheet->mergeCells('S4:T4');
        $sheet->mergeCells('U4:V4');
        $sheet->mergeCells('W4:X4');
        $sheet->mergeCells('Y4:Z4');
        $sheet->mergeCells('AA4:AB4');
        $sheet->mergeCells('AC4:AD4');
        $sheet->mergeCells('AE4:AF4');
        $sheet->mergeCells('AG4:AG5');
        $sheet->mergeCells('AH4:AI4');
        $sheet->mergeCells('AJ4:AL4');
        $sheet->mergeCells('AM4:AO4');
        $sheet->mergeCells('AP4:AR4');
        $sheet->mergeCells('AS4:AU4');
        $sheet->mergeCells('AV4:AX4');
        $sheet->mergeCells('AY4:BA4');
        $sheet->mergeCells('BB4:BD4');
        $sheet->mergeCells('BE4:BG4');
        $sheet->mergeCells('BH4:BJ4');
        $sheet->mergeCells('BK4:BM4');
        $sheet->mergeCells('BN4:BN5');

        $sheet->setCellValue('A1', 'Data Komisioning Feeder & Inc');
        $sheet->setCellValue('A2', 'UP2D JAWA TIMUR');
        $sheet->setCellValue('A4', '#');
        $sheet->setCellValue('B4', 'Tanggal');
        $sheet->setCellValue('C4', 'Nama');
        $sheet->setCellValue('D4', 'Gardu Induk');
        $sheet->setCellValue('E4', 'Protocol/RTU Address');
        $sheet->setCellValue('F4', 'Media Komunikasi');
        $sheet->setCellValue('G4', 'Merk RTU');
        $sheet->setCellValue('H4', 'PIC Master');
        $sheet->setCellValue('I4', 'PIC RTU');
        $sheet->setCellValue('J4', 'Jenis Komisioning');
        $sheet->setCellValue('K4', 'Status CB');
        $sheet->setCellValue('K5', 'Open');
        $sheet->setCellValue('L5', 'Close');
        $sheet->setCellValue('M4', 'Status LR');
        $sheet->setCellValue('M5', 'Local');
        $sheet->setCellValue('N5', 'Remote');
        $sheet->setCellValue('O4', 'Status OCR');
        $sheet->setCellValue('O5', 'Dis');
        $sheet->setCellValue('P5', 'App');
        $sheet->setCellValue('Q4', 'Status OCRI');
        $sheet->setCellValue('Q5', 'Dis');
        $sheet->setCellValue('R5', 'App');
        $sheet->setCellValue('S4', 'Status DGR');
        $sheet->setCellValue('S5', 'Dis');
        $sheet->setCellValue('T5', 'App');
        $sheet->setCellValue('U4', 'Status CBTR');
        $sheet->setCellValue('U5', 'Dis');
        $sheet->setCellValue('V5', 'App');
        $sheet->setCellValue('W4', 'Status AR');
        $sheet->setCellValue('W5', 'Dis');
        $sheet->setCellValue('X5', 'App');
        $sheet->setCellValue('Y4', 'Status ARU');
        $sheet->setCellValue('Y5', 'Dis');
        $sheet->setCellValue('Z5', 'App');
        $sheet->setCellValue('AA4', 'Status TC');
        $sheet->setCellValue('AA5', 'Dis');
        $sheet->setCellValue('AB5', 'App');
        $sheet->setCellValue('AC4', 'Control CB');
        $sheet->setCellValue('AC5', 'Open');
        $sheet->setCellValue('AD5', 'Close');
        $sheet->setCellValue('AE4', 'Control ARU');
        $sheet->setCellValue('AE5', 'Use');
        $sheet->setCellValue('AF5', 'Unuse');
        $sheet->setCellValue('AG4', 'Control Reset On');
        $sheet->setCellValue('AH4', 'Control TC');
        $sheet->setCellValue('AH5', 'Raiser');
        $sheet->setCellValue('AI5', 'Lower');
        $sheet->setCellValue('AJ4', 'Arus Phase R');
        $sheet->setCellValue('AJ5', 'IR RTU');
        $sheet->setCellValue('AK5', 'IR MS');
        $sheet->setCellValue('AL5', 'IR Scale');
        $sheet->setCellValue('AM4', 'Arus Phase S');
        $sheet->setCellValue('AM5', 'IS RTU');
        $sheet->setCellValue('AN5', 'IS MS');
        $sheet->setCellValue('AO5', 'IS Scale');
        $sheet->setCellValue('AP4', 'Arus Phase T');
        $sheet->setCellValue('AP5', 'IT RTU');
        $sheet->setCellValue('AQ5', 'IT MS');
        $sheet->setCellValue('AR5', 'IT Scale');
        $sheet->setCellValue('AS4', 'Daya');
        $sheet->setCellValue('AS5', 'Daya RTU');
        $sheet->setCellValue('AT5', 'Daya MS');
        $sheet->setCellValue('AU5', 'Daya Scale');
        $sheet->setCellValue('AV4', 'Tegangan');
        $sheet->setCellValue('AV5', 'V RTU');
        $sheet->setCellValue('AW5', 'V MS');
        $sheet->setCellValue('AX5', 'V Scale');
        $sheet->setCellValue('AY4', 'Arus Gangguan Phase R');
        $sheet->setCellValue('AY5', 'FIR RTU');
        $sheet->setCellValue('AZ5', 'FIR MS');
        $sheet->setCellValue('BA5', 'FIR Scale');
        $sheet->setCellValue('BB4', 'Arus Gangguan Phase S');
        $sheet->setCellValue('BB5', 'FIS RTU');
        $sheet->setCellValue('BC5', 'FIS MS');
        $sheet->setCellValue('BD5', 'FIS Scale');
        $sheet->setCellValue('BE4', 'Arus Gangguan Phase T');
        $sheet->setCellValue('BE5', 'FIT RTU');
        $sheet->setCellValue('BF5', 'FIT MS');
        $sheet->setCellValue('BG5', 'FIT Scale');
        $sheet->setCellValue('BH4', 'Arus Gangguan Phase N');
        $sheet->setCellValue('BH5', 'FIN RTU');
        $sheet->setCellValue('BI5', 'FIN MS');
        $sheet->setCellValue('BJ5', 'FIN Scale');
        $sheet->setCellValue('BK4', 'Frekuensi');
        $sheet->setCellValue('BK5', 'F RTU');
        $sheet->setCellValue('BL5', 'F MS');
        $sheet->setCellValue('BM5', 'F Scale');
        $sheet->setCellValue('BN4', 'Keterangan');

        $column = 6; // Start data
        foreach ($data['formpeny'] as $key => $value) {
            $sheet->setCellValue('A'.$column, ($column-5));
            $sheet->setCellValue('B'.$column, (date("l, d-m-Y", strtotime($value->tgl_kom))));
            $sheet->setCellValue('C'.$column, $value->nama_peny);
            $sheet->setCellValue('D'.$column, $value->nama_gi);
            $sheet->setCellValue('E'.$column, $value->rtu_addrs);
            $sheet->setCellValue('F'.$column, $value->nama_medkom);
            $sheet->setCellValue('G'.$column, $value->nama_rtugi);
            $sheet->setCellValue('H'.$column, $value->nama_picmaster);
            $sheet->setCellValue('I'.$column, $value->pelrtu);
            $sheet->setCellValue('J'.$column, $value->jenis_komkp);

            $vs_cbopen = '';
            if (strpos($value->s_cb, "open_1")+1) {
                $vs_cbopen .= 'OK ';
            } 
            if (strpos($value->s_cb, "open_2")) {
                $vs_cbopen .= ',NOK ';
            } 
            if (strpos($value->s_cb, "open_3")) {
                $vs_cbopen .= ',LOG ';
            } 
            if (strpos($value->s_cb, "open_4")) {
                $vs_cbopen .= ',SLD';
            }
            
            $sheet->setCellValue('K'.$column, $vs_cbopen);
            
            $vs_cbclose = '';
            if (strpos($value->s_cb, "close_1")+1) {
                $vs_cbclose .= 'OK ';
            } 
            if (strpos($value->s_cb, "close_2")) {
                $vs_cbclose .= ',NOK ';
            } 
            if (strpos($value->s_cb, "close_3")) {
                $vs_cbclose .= ',LOG ';
            } 
            if (strpos($value->s_cb, "close_4")) {
                $vs_cbclose .= ',SLD';
            }
            
            $sheet->setCellValue('L'.$column, $vs_cbclose);
            
            $vs_lrlocal = '';
            if (strpos($value->s_lr, "local_1")+1) {
                $vs_lrlocal .= 'OK ';
            } 
            if (strpos($value->s_lr, "local_2")) {
                $vs_lrlocal .= ',NOK ';
            } 
            if (strpos($value->s_lr, "local_3")) {
                $vs_lrlocal .= ',LOG ';
            } 
            if (strpos($value->s_lr, "local_4")) {
                $vs_lrlocal .= ',SLD';
            }
            
            $sheet->setCellValue('M'.$column, $vs_lrlocal);
            
            $vs_lrremote = '';
            if (strpos($value->s_lr, "remote_1")+1) {
                $vs_lrremote .= 'OK ';
            } 
            if (strpos($value->s_lr, "remote_2")) {
                $vs_lrremote .= ',NOK ';
            } 
            if (strpos($value->s_lr, "remote_3")) {
                $vs_lrremote .= ',LOG ';
            } 
            if (strpos($value->s_lr, "remote_4")) {
                $vs_lrremote .= ',SLD';
            }
            
            $sheet->setCellValue('N'.$column, $vs_lrremote);
            
            $vs_ocrdiss = '';
            if (strpos($value->s_ocr, "ocrd_1")+1) {
                $vs_ocrdiss .= 'OK ';
            } 
            if (strpos($value->s_ocr, "ocrd_2")) {
                $vs_ocrdiss .= ',NOK ';
            } 
            if (strpos($value->s_ocr, "ocrd_3")) {
                $vs_ocrdiss .= ',LOG ';
            } 
            if (strpos($value->s_ocr, "ocrd_4")) {
                $vs_ocrdiss .= ',SLD';
            }
            
            $sheet->setCellValue('O'.$column, $vs_ocrdiss);
            
            $vs_ocrapp = '';
            if (strpos($value->s_ocr, "i")+1) {
                $vs_ocrapp .= 'OK ';
            } 
            if (strpos($value->s_ocr, "iocra_2")) {
                $vs_ocrapp .= ',NOK ';
            } 
            if (strpos($value->s_ocr, "ocra_3")) {
                $vs_ocrapp .= ',LOG ';
            } 
            if (strpos($value->s_ocr, "ocra_4")) {
                $vs_ocrapp .= ',SLD';
            }
            
            $sheet->setCellValue('P'.$column, $vs_ocrapp);
            
            $vs_ocridiss = '';
            if (strpos($value->s_ocri, "ocrid_1")+1) {
                $vs_ocridiss .= 'OK ';
            } 
            if (strpos($value->s_ocri, "ocrid_2")) {
                $vs_ocridiss .= ',NOK ';
            } 
            if (strpos($value->s_ocri, "ocrid_3")) {
                $vs_ocridiss .= ',LOG ';
            } 
            if (strpos($value->s_ocri, "ocrid_4")) {
                $vs_ocridiss .= ',SLD';
            }
            
            $sheet->setCellValue('Q'.$column, $vs_ocridiss);
            
            $vs_ocriapp = '';
            if (strpos($value->s_ocri, "ocria_1")+1) {
                $vs_ocriapp .= 'OK ';
            } 
            if (strpos($value->s_ocri, "ocria_2")) {
                $vs_ocriapp .= ',NOK ';
            } 
            if (strpos($value->s_ocri, "ocria_3")) {
                $vs_ocriapp .= ',LOG ';
            } 
            if (strpos($value->s_ocri, "ocria_4")) {
                $vs_ocriapp .= ',SLD';
            }
            
            $sheet->setCellValue('R'.$column, $vs_ocriapp);
            
            $vs_dgrdiss = '';
            if (strpos($value->s_dgr, "dgrd_1")+1) {
                $vs_dgrdiss .= 'OK ';
            } 
            if (strpos($value->s_dgr, "dgrd_2")) {
                $vs_dgrdiss .= ',NOK ';
            } 
            if (strpos($value->s_dgr, "dgrd_3")) {
                $vs_dgrdiss .= ',LOG ';
            } 
            if (strpos($value->s_dgr, "dgrd_4")) {
                $vs_dgrdiss .= ',SLD';
            }
            
            $sheet->setCellValue('S'.$column, $vs_dgrdiss);
            
            $vs_dgrapp = '';
            if (strpos($value->s_dgr, "dgra_1")+1) {
                $vs_dgrapp .= 'OK ';
            } 
            if (strpos($value->s_dgr, "dgra_2")) {
                $vs_dgrapp .= ',NOK ';
            } 
            if (strpos($value->s_dgr, "dgra_3")) {
                $vs_dgrapp .= ',LOG ';
            } 
            if (strpos($value->s_dgr, "dgra_4")) {
                $vs_dgrapp .= ',SLD';
            }
            
            $sheet->setCellValue('T'.$column, $vs_dgrapp);
            
            $vs_cbtrdiss = '';
            if (strpos($value->s_cbtr, "scbtrd_1")+1) {
                $vs_cbtrdiss .= 'OK ';
            } 
            if (strpos($value->s_cbtr, "scbtrd_2")) {
                $vs_cbtrdiss .= ',NOK ';
            } 
            if (strpos($value->s_cbtr, "scbtrd_3")) {
                $vs_cbtrdiss .= ',LOG ';
            } 
            if (strpos($value->s_cbtr, "scbtrd_4")) {
                $vs_cbtrdiss .= ',SLD';
            }
            
            $sheet->setCellValue('U'.$column, $vs_cbtrdiss);
            
            $vs_cbtrapp = '';
            if (strpos($value->s_cbtr, "scbtra_1")+1) {
                $vs_cbtrapp .= 'OK ';
            } 
            if (strpos($value->s_cbtr, "scbtra_2")) {
                $vs_cbtrapp .= ',NOK ';
            } 
            if (strpos($value->s_cbtr, "scbtra_3")) {
                $vs_cbtrapp .= ',LOG ';
            } 
            if (strpos($value->s_cbtr, "scbtra_4")) {
                $vs_cbtrapp .= ',SLD';
            }
            
            $sheet->setCellValue('V'.$column, $vs_cbtrapp);
            
            $vs_ardiss = '';
            if (strpos($value->s_ar, "ard_1")+1) {
                $vs_ardiss .= 'OK ';
            } 
            if (strpos($value->s_ar, "ard_2")) {
                $vs_ardiss .= ',NOK ';
            } 
            if (strpos($value->s_ar, "ard_3")) {
                $vs_ardiss .= ',LOG ';
            } 
            if (strpos($value->s_ar, "ard_4")) {
                $vs_ardiss .= ',SLD';
            }
            
            $sheet->setCellValue('W'.$column, $vs_ardiss);
            
            $vs_arapp = '';
            if (strpos($value->s_ar, "ara_1")+1) {
                $vs_arapp .= 'OK ';
            } 
            if (strpos($value->s_ar, "ara_2")) {
                $vs_arapp .= ',NOK ';
            } 
            if (strpos($value->s_ar, "ara_3")) {
                $vs_arapp .= ',LOG ';
            } 
            if (strpos($value->s_ar, "ara_4")) {
                $vs_arapp .= ',SLD';
            }
            
            $sheet->setCellValue('X'.$column, $vs_arapp);
            
            $vs_arudiss = '';
            if (strpos($value->s_aru, "arud_1")+1) {
                $vs_arudiss .= 'OK ';
            } 
            if (strpos($value->s_aru, "arud_2")) {
                $vs_arudiss .= ',NOK ';
            } 
            if (strpos($value->s_aru, "arud_3")) {
                $vs_arudiss .= ',LOG ';
            } 
            if (strpos($value->s_aru, "arud_4")) {
                $vs_arudiss .= ',SLD';
            }
            
            $sheet->setCellValue('Y'.$column, $vs_arudiss);
            
            $vs_aruapp = '';
            if (strpos($value->s_aru, "arua_1")+1) {
                $vs_aruapp .= 'OK ';
            } 
            if (strpos($value->s_aru, "arua_2")) {
                $vs_aruapp .= ',NOK ';
            } 
            if (strpos($value->s_aru, "arua_3")) {
                $vs_aruapp .= ',LOG ';
            } 
            if (strpos($value->s_aru, "arua_4")) {
                $vs_aruapp .= ',SLD';
            }
            
            $sheet->setCellValue('Z'.$column, $vs_aruapp);
            
            $vs_tcdiss = '';
            if (strpos($value->s_tc, "tcd_1")+1) {
                $vs_tcdiss .= 'OK ';
            } 
            if (strpos($value->s_tc, "tcd_2")) {
                $vs_tcdiss .= ',NOK ';
            } 
            if (strpos($value->s_tc, "tcd_3")) {
                $vs_tcdiss .= ',LOG ';
            } 
            if (strpos($value->s_tc, "tcd_4")) {
                $vs_tcdiss .= ',SLD';
            }
            
            $sheet->setCellValue('AA'.$column, $vs_tcdiss);
            
            $vs_tcapp = '';
            if (strpos($value->s_tc, "tca_1")+1) {
                $vs_tcapp .= 'OK ';
            } 
            if (strpos($value->s_tc, "tca_2")) {
                $vs_tcapp .= ',NOK ';
            } 
            if (strpos($value->s_tc, "tca_3")) {
                $vs_tcapp .= ',LOG ';
            } 
            if (strpos($value->s_tc, "tca_4")) {
                $vs_tcapp .= ',SLD';
            }
            
            $sheet->setCellValue('AB'.$column, $vs_tcapp);

            $vc_cbopen = '';
            if (strpos($value->c_cb, "cbctrl_op_1")+1) {
                $vc_cbopen .= 'OK ';
            } 
            if (strpos($value->c_cb, "cbctrl_op_2")) {
                $vc_cbopen .= ',NOK ';
            } 
            if (strpos($value->c_cb, "cbctrl_op_3")) {
                $vc_cbopen .= ',LOG ';
            } 
            if (strpos($value->c_cb, "cbctrl_op_4")) {
                $vc_cbopen .= ',SLD';
            }
            
            $sheet->setCellValue('AC'.$column, $vc_cbopen);
            
            $vc_cbclose = '';
            if (strpos($value->c_cb, "cbctrl_cl_1")+1) {
                $vc_cbclose .= 'OK ';
            } 
            if (strpos($value->c_cb, "cbctrl_cl_2")) {
                $vc_cbclose .= ',NOK ';
            } 
            if (strpos($value->c_cb, "cbctrl_cl_3")) {
                $vc_cbclose .= ',LOG ';
            } 
            if (strpos($value->c_cb, "cbctrl_cl_4")) {
                $vc_cbclose .= ',SLD';
            }
            
            $sheet->setCellValue('AD'.$column, $vc_cbclose);
            
            $vc_aruuse = '';
            if (strpos($value->c_aru, "caru_1")+1) {
                $vc_aruuse .= 'OK ';
            } 
            if (strpos($value->c_aru, "caru_2")) {
                $vc_aruuse .= ',NOK ';
            } 
            if (strpos($value->c_aru, "caru_3")) {
                $vc_aruuse .= ',LOG ';
            } 
            if (strpos($value->c_aru, "caru_4")) {
                $vc_aruuse .= ',SLD';
            }
            
            $sheet->setCellValue('AE'.$column, $vc_aruuse);
            
            $vc_aruunuse = '';
            if (strpos($value->c_aru, "carun_1")+1) {
                $vc_aruunuse .= 'OK ';
            } 
            if (strpos($value->c_aru, "carun_2")) {
                $vc_aruunuse .= ',NOK ';
            } 
            if (strpos($value->c_aru, "carun_3")) {
                $vc_aruunuse .= ',LOG ';
            } 
            if (strpos($value->c_aru, "carun_4")) {
                $vc_aruunuse .= ',SLD';
            }
            
            $sheet->setCellValue('AF'.$column, $vc_aruunuse);
            
            $vc_rston = '';
            if (strpos($value->c_rst, "rrctrl_on_1")+1) {
                $vc_rston .= 'OK ';
            } 
            if (strpos($value->c_rst, "rrctrl_on_2")) {
                $vc_rston .= ',NOK ';
            } 
            if (strpos($value->c_rst, "rrctrl_on_3")) {
                $vc_rston .= ',LOG ';
            } 
            if (strpos($value->c_rst, "rrctrl_on_4")) {
                $vc_rston .= ',SLD';
            }
            
            $sheet->setCellValue('AG'.$column, $vc_rston);
            
            $vc_tcuse = '';
            if (strpos($value->c_tc, "ctcr_1")+1) {
                $vc_tcuse .= 'OK ';
            } 
            if (strpos($value->c_tc, "ctcr_2")) {
                $vc_tcuse .= ',NOK ';
            } 
            if (strpos($value->c_tc, "ctcr_3")) {
                $vc_tcuse .= ',LOG ';
            } 
            if (strpos($value->c_tc, "ctcr_4")) {
                $vc_tcuse .= ',SLD';
            }
            
            $sheet->setCellValue('AH'.$column, $vc_tcuse);
            
            $vc_tcunuse = '';
            if (strpos($value->c_tc, "ctcl_1")+1) {
                $vc_tcunuse .= 'OK ';
            } 
            if (strpos($value->c_tc, "ctcl_2")) {
                $vc_tcunuse .= ',NOK ';
            } 
            if (strpos($value->c_tc, "ctcl_3")) {
                $vc_tcunuse .= ',LOG ';
            } 
            if (strpos($value->c_tc, "ctcl_4")) {
                $vc_tcunuse .= ',SLD';
            }
            
            $sheet->setCellValue('AI'.$column, $vc_tcunuse);
            
            $sheet->setCellValue('AJ'.$column, $value->ir_rtu);
            $sheet->setCellValue('AK'.$column, $value->ir_ms);
            $sheet->setCellValue('AL'.$column, $value->ir_scale);
            $sheet->setCellValue('AM'.$column, $value->is_rtu);
            $sheet->setCellValue('AN'.$column, $value->is_ms);
            $sheet->setCellValue('AO'.$column, $value->is_scale);
            $sheet->setCellValue('AP'.$column, $value->it_rtu);
            $sheet->setCellValue('AQ'.$column, $value->it_ms);
            $sheet->setCellValue('AR'.$column, $value->it_scale);
            $sheet->setCellValue('AS'.$column, $value->p_rtu);
            $sheet->setCellValue('AT'.$column, $value->p_ms);
            $sheet->setCellValue('AU'.$column, $value->p_scale);
            $sheet->setCellValue('AV'.$column, $value->v_rtu);
            $sheet->setCellValue('AW'.$column, $value->v_ms);
            $sheet->setCellValue('AX'.$column, $value->v_scale);
            $sheet->setCellValue('AY'.$column, $value->fir_rtu);
            $sheet->setCellValue('AZ'.$column, $value->fir_ms);
            $sheet->setCellValue('BA'.$column, $value->fir_scale);
            $sheet->setCellValue('BB'.$column, $value->fis_rtu);
            $sheet->setCellValue('BC'.$column, $value->fis_ms);
            $sheet->setCellValue('BD'.$column, $value->fis_scale);
            $sheet->setCellValue('BE'.$column, $value->fit_rtu);
            $sheet->setCellValue('BF'.$column, $value->fit_ms);
            $sheet->setCellValue('BG'.$column, $value->fit_scale);
            $sheet->setCellValue('BH'.$column, $value->fin_rtu);
            $sheet->setCellValue('BI'.$column, $value->fin_ms);
            $sheet->setCellValue('BJ'.$column, $value->fin_scale);
            $sheet->setCellValue('BK'.$column, $value->f_rtu);
            $sheet->setCellValue('BL'.$column, $value->f_ms);
            $sheet->setCellValue('BM'.$column, $value->f_scale);
            $sheet->setCellValue('BN'.$column, $value->ketpeny);
            
            $column++;
        }

        $sheet->getStyle('A1:BN1')->getFont()->setBold(true);
        $sheet->getStyle('A2:BN2')->getFont()->setBold(true);
        $sheet->getStyle('A4:BN4')->getFont()->setBold(true);
        $sheet->getStyle('A5:BN5')->getFont()->setBold(true);
        $sheet->getStyle('A1:BN1')->getFont()->setSize(16);
        $sheet->getStyle('A2:BN2')->getFont()->setSize(16);
        $sheet->getStyle('A4:BN4')->getFont()->setSize(12);
        $sheet->getStyle('A5:BN5')->getFont()->setSize(12);
        $sheet->getStyle('A1:BN1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A1:BN1')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A2:BN2')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A2:BN2')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A4:BN4')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A4:BN4')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A5:BN5')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A5:BN5')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

        $sheet->getColumnDimension('A')->setAutoSize(true);
        $sheet->getColumnDimension('B')->setAutoSize(true);
        $sheet->getColumnDimension('C')->setAutoSize(true);
        $sheet->getColumnDimension('D')->setAutoSize(true);
        $sheet->getColumnDimension('E')->setAutoSize(true);
        $sheet->getColumnDimension('F')->setAutoSize(true);
        $sheet->getColumnDimension('G')->setAutoSize(true);
        $sheet->getColumnDimension('H')->setAutoSize(true);
        $sheet->getColumnDimension('I')->setAutoSize(true);
        $sheet->getColumnDimension('J')->setAutoSize(true);
        $sheet->getColumnDimension('K')->setAutoSize(true);
        $sheet->getColumnDimension('L')->setAutoSize(true);
        $sheet->getColumnDimension('M')->setAutoSize(true);
        $sheet->getColumnDimension('N')->setAutoSize(true);
        $sheet->getColumnDimension('O')->setAutoSize(true);
        $sheet->getColumnDimension('P')->setAutoSize(true);
        $sheet->getColumnDimension('Q')->setAutoSize(true);
        $sheet->getColumnDimension('R')->setAutoSize(true);
        $sheet->getColumnDimension('S')->setAutoSize(true);
        $sheet->getColumnDimension('T')->setAutoSize(true);
        $sheet->getColumnDimension('U')->setAutoSize(true);
        $sheet->getColumnDimension('V')->setAutoSize(true);
        $sheet->getColumnDimension('W')->setAutoSize(true);
        $sheet->getColumnDimension('X')->setAutoSize(true);
        $sheet->getColumnDimension('Y')->setAutoSize(true);
        $sheet->getColumnDimension('Z')->setAutoSize(true);
        $sheet->getColumnDimension('AA')->setAutoSize(true);
        $sheet->getColumnDimension('AB')->setAutoSize(true);
        $sheet->getColumnDimension('AC')->setAutoSize(true);
        $sheet->getColumnDimension('AD')->setAutoSize(true);
        $sheet->getColumnDimension('AE')->setAutoSize(true);
        $sheet->getColumnDimension('AF')->setAutoSize(true);
        $sheet->getColumnDimension('AG')->setAutoSize(true);
        $sheet->getColumnDimension('AH')->setAutoSize(true);
        $sheet->getColumnDimension('AI')->setAutoSize(true);
        $sheet->getColumnDimension('AJ')->setAutoSize(true);
        $sheet->getColumnDimension('AK')->setAutoSize(true);
        $sheet->getColumnDimension('AL')->setAutoSize(true);
        $sheet->getColumnDimension('AM')->setAutoSize(true);
        $sheet->getColumnDimension('AN')->setAutoSize(true);
        $sheet->getColumnDimension('AO')->setAutoSize(true);
        $sheet->getColumnDimension('AP')->setAutoSize(true);
        $sheet->getColumnDimension('AQ')->setAutoSize(true);
        $sheet->getColumnDimension('AR')->setAutoSize(true);
        $sheet->getColumnDimension('AS')->setAutoSize(true);
        $sheet->getColumnDimension('AT')->setAutoSize(true);
        $sheet->getColumnDimension('AU')->setAutoSize(true);
        $sheet->getColumnDimension('AV')->setAutoSize(true);
        $sheet->getColumnDimension('AW')->setAutoSize(true);
        $sheet->getColumnDimension('AX')->setAutoSize(true);
        $sheet->getColumnDimension('AY')->setAutoSize(true);
        $sheet->getColumnDimension('AZ')->setAutoSize(true);
        $sheet->getColumnDimension('BA')->setAutoSize(true);
        $sheet->getColumnDimension('BB')->setAutoSize(true);
        $sheet->getColumnDimension('BC')->setAutoSize(true);
        $sheet->getColumnDimension('BD')->setAutoSize(true);
        $sheet->getColumnDimension('BE')->setAutoSize(true);
        $sheet->getColumnDimension('BF')->setAutoSize(true);
        $sheet->getColumnDimension('BG')->setAutoSize(true);
        $sheet->getColumnDimension('BH')->setAutoSize(true);
        $sheet->getColumnDimension('BI')->setAutoSize(true);
        $sheet->getColumnDimension('BJ')->setAutoSize(true);
        $sheet->getColumnDimension('BK')->setAutoSize(true);
        $sheet->getColumnDimension('BL')->setAutoSize(true);
        $sheet->getColumnDimension('BM')->setAutoSize(true);
        $sheet->getColumnDimension('BN')->setAutoSize(true);


        // dd($data);

        $writer = new Xlsx($spreadsheet);
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml/sheet');
        header('Content-Disposition: attachment;filename='.$filename);
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit();
    }
}