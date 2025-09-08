<?php foreach ($formpeny as $key => $value) : ?>
<div>
    <table align="center" border="0" cellpadding="0" cellspacing="0">
        <tr>
            <td></td>
        </tr>
    </table>
    <h2 align="center">HASIL KOMISIONING FEEDER & INC</h2>
    <table border="0" cellpadding="3" cellspacing="0">
        <tbody> 
            <tr>
                <td width="100">NAMA</td>
                <td width="400"> : <?=$value->nama_peny?> / (<?=$value->jenis_komkp?>)</td>
            </tr>
            <tr>
                <td width="100">TANGGAL</td>
                <td width="400"> : <?=date("d-m-Y", strtotime($value->tgl_kom))?></td>
            </tr>
            <tr>
                <td width="100">RTU</td>
                <td width="400"> : <?=$value->nama_rtugi?></td>
            </tr>
            <tr>
                <td width="100">GI/PENY</td>
                <td width="400"> : <?=$value->nama_gi?></td>
            </tr>
            <tr>
                <td width="100">STATUS</td>
                <td width="400"></td>
            </tr>
        </tbody>
    </table>
    <table border="1" cellpadding="3" cellspacing="0">
        <tr>
            <td width="80">CB (O)</td>
            <td width="180">
            <?php
                if (strpos($value->s_cb, "open_1")+1) {
                    echo 'OK ';
                } 
                if (strpos($value->s_cb, "open_2")) {
                    echo ',NOK ';
                } 
                if (strpos($value->s_cb, "open_3")) {
                    echo ',LOG ';
                } 
                if (strpos($value->s_cb, "open_4")) {
                    echo ',SLD';
                } 
            ?>
            </td>
            <td width="80">CB (C)</td>
            <td width="180">
            <?php
                if (strpos($value->s_cb, "close_1")+1) {
                    echo 'OK ';
                } 
                if (strpos($value->s_cb, "close_2")) {
                    echo ',NOK ';
                } 
                if (strpos($value->s_cb, "close_3")) {
                    echo ',LOG ';
                } 
                if (strpos($value->s_cb, "close_4")) {
                    echo ',SLD';
                } 
            ?>
            </td>
        </tr>
        <tr>
            <td width="80">LR (L)</td>
            <td width="180">
            <?php
                if (strpos($value->s_lr, "local_1")+1) {
                    echo 'OK ';
                } 
                if (strpos($value->s_lr, "local_2")) {
                    echo ',NOK ';
                } 
                if (strpos($value->s_lr, "local_3")) {
                    echo ',LOG ';
                } 
                if (strpos($value->s_lr, "local_4")) {
                    echo ',SLD';
                } 
            ?>
            </td>
            <td width="80">LR (R)</td>
            <td width="180">
            <?php
                if (strpos($value->s_lr, "remote_1")+1) {
                    echo 'OK ';
                } 
                if (strpos($value->s_lr, "remote_2")) {
                    echo ',NOK ';
                } 
                if (strpos($value->s_lr, "remote_3")) {
                    echo ',LOG ';
                } 
                if (strpos($value->s_lr, "remote_4")) {
                    echo ',SLD';
                } 
            ?>
            </td>
        </tr>
        <tr>
            <td width="80">OCR (DIS)</td>
            <td width="180">
            <?php
                if (strpos($value->s_ocr, "ocrd_1")+1) {
                    echo 'OK ';
                } 
                if (strpos($value->s_ocr, "ocrd_2")) {
                    echo ',NOK ';
                } 
                if (strpos($value->s_ocr, "ocrd_3")) {
                    echo ',LOG ';
                } 
                if (strpos($value->s_ocr, "ocrd_4")) {
                    echo ',SLD';
                } 
            ?>
            </td>
            <td width="80">OCR (APP)</td>
            <td width="180">
            <?php
                if (strpos($value->s_ocr, "ocra_1")+1) {
                    echo 'OK ';
                } 
                if (strpos($value->s_ocr, "ocra_2")) {
                    echo ',NOK ';
                } 
                if (strpos($value->s_ocr, "ocra_3")) {
                    echo ',LOG ';
                } 
                if (strpos($value->s_ocr, "ocra_4")) {
                    echo ',SLD';
                } 
            ?>
            </td>
        </tr>
        <tr>
            <td width="80">OCRI (DIS)</td>
            <td width="180">
            <?php
                if (strpos($value->s_ocri, "ocrid_1")+1) {
                    echo 'OK ';
                } 
                if (strpos($value->s_ocri, "ocrid_2")) {
                    echo ',NOK ';
                } 
                if (strpos($value->s_ocri, "ocrid_3")) {
                    echo ',LOG ';
                } 
                if (strpos($value->s_ocri, "ocrid_4")) {
                    echo ',SLD';
                } 
            ?>
            </td>
            <td width="80">OCRI (APP)</td>
            <td width="180">
            <?php
                if (strpos($value->s_ocri, "ocria_1")+1) {
                    echo 'OK ';
                } 
                if (strpos($value->s_ocri, "ocria_2")) {
                    echo ',NOK ';
                } 
                if (strpos($value->s_ocri, "ocria_3")) {
                    echo ',LOG ';
                } 
                if (strpos($value->s_ocri, "ocria_4")) {
                    echo ',SLD';
                } 
            ?>
            </td>
        </tr>
        <tr>
            <td width="80">DGR (DIS)</td>
            <td width="180">
            <?php
                if (strpos($value->s_dgr, "dgrd_1")+1) {
                    echo 'OK ';
                } 
                if (strpos($value->s_dgr, "dgrd_2")) {
                    echo ',NOK ';
                } 
                if (strpos($value->s_dgr, "dgrd_3")) {
                    echo ',LOG ';
                } 
                if (strpos($value->s_dgr, "dgrd_4")) {
                    echo ',SLD';
                } 
            ?>
            </td>
            <td width="80">DGR (APP)</td>
            <td width="180">
            <?php
                if (strpos($value->s_dgr, "dgra_1")+1) {
                    echo 'OK ';
                } 
                if (strpos($value->s_dgr, "dgra_2")) {
                    echo ',NOK ';
                } 
                if (strpos($value->s_dgr, "dgra_3")) {
                    echo ',LOG ';
                } 
                if (strpos($value->s_dgr, "dgra_4")) {
                    echo ',SLD';
                } 
            ?>
            </td>
        </tr>
        <tr>
            <td width="80">CBTR (DIS)</td>
            <td width="180">
            <?php
                if (strpos($value->s_cbtr, "scbtrd_1")+1) {
                    echo 'OK ';
                } 
                if (strpos($value->s_cbtr, "scbtrd_2")) {
                    echo ',NOK ';
                } 
                if (strpos($value->s_cbtr, "scbtrd_3")) {
                    echo ',LOG ';
                } 
                if (strpos($value->s_cbtr, "scbtrd_4")) {
                    echo ',SLD';
                } 
            ?>
            </td>
            <td width="80">CBTR (APP)</td>
            <td width="180">
            <?php
                if (strpos($value->s_cbtr, "scbtra_1")+1) {
                    echo 'OK ';
                } 
                if (strpos($value->s_cbtr, "scbtra_2")) {
                    echo ',NOK ';
                } 
                if (strpos($value->s_cbtr, "scbtra_3")) {
                    echo ',LOG ';
                } 
                if (strpos($value->s_cbtr, "scbtra_4")) {
                    echo ',SLD';
                } 
            ?>
            </td>
        </tr>
        <tr>
            <td width="80">AR (DIS)</td>
            <td width="180">
            <?php
                if (strpos($value->s_ar, "ard_1")+1) {
                    echo 'OK ';
                } 
                if (strpos($value->s_ar, "ard_2")) {
                    echo ',NOK ';
                } 
                if (strpos($value->s_ar, "ard_3")) {
                    echo ',LOG ';
                } 
                if (strpos($value->s_ar, "ard_4")) {
                    echo ',SLD';
                } 
            ?>
            </td>
            <td width="80">AR (APP)</td>
            <td width="180">
            <?php
                if (strpos($value->s_ar, "ara_1")+1) {
                    echo 'OK ';
                } 
                if (strpos($value->s_ar, "ara_2")) {
                    echo ',NOK ';
                } 
                if (strpos($value->s_ar, "ara_3")) {
                    echo ',LOG ';
                } 
                if (strpos($value->s_ar, "ara_4")) {
                    echo ',SLD';
                } 
            ?>
            </td>
        </tr>
        <tr>
            <td width="80">ARU (DIS)</td>
            <td width="180">
            <?php
                if (strpos($value->s_aru, "arud_1")+1) {
                    echo 'OK ';
                } 
                if (strpos($value->s_aru, "arud_2")) {
                    echo ',NOK ';
                } 
                if (strpos($value->s_aru, "arud_3")) {
                    echo ',LOG ';
                } 
                if (strpos($value->s_aru, "arud_4")) {
                    echo ',SLD';
                } 
            ?>
            </td>
            <td width="80">ARU (APP)</td>
            <td width="180">
            <?php
                if (strpos($value->s_aru, "arua_1")+1) {
                    echo 'OK ';
                } 
                if (strpos($value->s_aru, "arua_2")) {
                    echo ',NOK ';
                } 
                if (strpos($value->s_aru, "arua_3")) {
                    echo ',LOG ';
                } 
                if (strpos($value->s_aru, "arua_4")) {
                    echo ',SLD';
                } 
            ?>
            </td>
        </tr>
        <tr>
            <td width="80">TC (DIS)</td>
            <td width="180">
            <?php
                if (strpos($value->s_tc, "tcd_1")+1) {
                    echo 'OK ';
                } 
                if (strpos($value->s_tc, "tcd_2")) {
                    echo ',NOK ';
                } 
                if (strpos($value->s_tc, "tcd_3")) {
                    echo ',LOG ';
                } 
                if (strpos($value->s_tc, "tcd_4")) {
                    echo ',SLD';
                } 
            ?>
            </td>
            <td width="80">TC (APP)</td>
            <td width="180">
            <?php
                if (strpos($value->s_tc, "tca_1")+1) {
                    echo 'OK ';
                } 
                if (strpos($value->s_tc, "tca_2")) {
                    echo ',NOK ';
                } 
                if (strpos($value->s_tc, "tca_3")) {
                    echo ',LOG ';
                } 
                if (strpos($value->s_tc, "tca_4")) {
                    echo ',SLD';
                } 
            ?>
            </td>
        </tr>
    </table>
    <table border="0" cellpadding="3" cellspacing="0">
        <tbody>
            <tr>
                <td width="80"></td>
            </tr>
            <tr>
                <td width="80">CONTROL</td>
            </tr>
        </tbody>
    </table>
    <table border="1" cellpadding="3" cellspacing="0">
        <tr>
            <td width="80">CB (O)</td>
            <td width="180">
            <?php
                if (strpos($value->c_cb, "cbctrl_op1")+1) {
                    echo 'OK ';
                } 
                if (strpos($value->c_cb, "cbctrl_op2")) {
                    echo ',NOK ';
                } 
                if (strpos($value->c_cb, "cbctrl_op3")) {
                    echo ',LOG ';
                } 
                if (strpos($value->c_cb, "cbctrl_op4")) {
                    echo ',SLD';
                } 
            ?>
            </td>
            <td width="80">CB (C)</td>
            <td width="180">
            <?php
                if (strpos($value->c_cb, "cbctrl_cl_1")+1) {
                    echo 'OK ';
                } 
                if (strpos($value->c_cb, "cbctrl_cl_2")) {
                    echo ',NOK ';
                } 
                if (strpos($value->c_cb, "cbctrl_cl_3")) {
                    echo ',LOG ';
                } 
                if (strpos($value->c_cb, "cbctrl_cl_4")) {
                    echo ',SLD';
                } 
            ?>
            </td>
        </tr>
        <tr>
            <td width="80">ARU (USE)</td>
            <td width="180">
            <?php
                if (strpos($value->c_aru, "caru_1")+1) {
                    echo 'OK ';
                } 
                if (strpos($value->c_aru, "caru_2")) {
                    echo ',NOK ';
                } 
                if (strpos($value->c_aru, "caru_3")) {
                    echo ',LOG ';
                } 
                if (strpos($value->c_aru, "caru_4")) {
                    echo ',SLD';
                } 
            ?>
            </td>
            <td width="80">ARU (UNUSE)</td>
            <td width="180">
            <?php
                if (strpos($value->c_aru, "carun_1")+1) {
                    echo 'OK ';
                } 
                if (strpos($value->c_aru, "carun_2")) {
                    echo ',NOK ';
                } 
                if (strpos($value->c_aru, "carun_3")) {
                    echo ',LOG ';
                } 
                if (strpos($value->c_aru, "carun_4")) {
                    echo ',SLD';
                } 
            ?>
            </td>
        </tr>
        <tr>
            <td width="80">TC (RAISE)</td>
            <td width="180">
            <?php
                if (strpos($value->c_tc, "ctcr_1")+1) {
                    echo 'OK ';
                } 
                if (strpos($value->c_tc, "ctcr_2")) {
                    echo ',NOK ';
                } 
                if (strpos($value->c_tc, "ctcr_3")) {
                    echo ',LOG ';
                } 
                if (strpos($value->c_tc, "ctcr_4")) {
                    echo ',SLD';
                } 
            ?>
            </td>
            <td width="80">ARU (LOWER)</td>
            <td width="180">
            <?php
                if (strpos($value->c_tc, "ctcl_1")+1) {
                    echo 'OK ';
                } 
                if (strpos($value->c_tc, "ctcl_2")) {
                    echo ',NOK ';
                } 
                if (strpos($value->c_tc, "ctcl_3")) {
                    echo ',LOG ';
                } 
                if (strpos($value->c_tc, "ctcl_4")) {
                    echo ',SLD';
                } 
            ?>
            </td>
        </tr>
        <tr>
            <td width="80">RESET (ON)</td>
            <td width="180">
            <?php
                if (strpos($value->c_rst, "rrctrl_on_1")+1) {
                    echo 'OK ';
                } 
                if (strpos($value->c_rst, "rrctrl_on_2")) {
                    echo ',NOK ';
                } 
                if (strpos($value->c_rst, "rrctrl_on_3")) {
                    echo ',LOG ';
                } 
                if (strpos($value->c_rst, "rrctrl_on_4")) {
                    echo ',SLD';
                } 
            ?>
            </td>
            <td width="80"></td>
            <td width="180"></td>
        </tr>
    </table>
    <table border="0" cellpadding="3" cellspacing="0">
        <tbody>
            <tr>
                <td width="80"></td>
            </tr>
            <tr>
                <td width="80">METERING</td>
            </tr>
        </tbody>
    </table>
    <table border="1" cellpadding="3" cellspacing="0">
        <tr>
            <td width="80">Irst (MS)</td>
            <td width="180"><?=$value->ir_ms?>/<?=$value->is_ms?>/<?=$value->it_ms?>(Ampere)</td>        
            <td width="80">Irst (RTU)</td>
            <td width="180"><?=$value->ir_rtu?>/<?=$value->is_rtu?>/<?=$value->it_rtu?>(Ampere)</td>
        </tr>  
        <tr>
            <td width="80">FIrstn (MS)</td>
            <td width="180"><?=$value->fir_ms?>/<?=$value->fis_ms?>/<?=$value->fit_ms?>/<?=$value->fin_ms?>(Ampere)</td>        
            <td width="80">FIrstn (RTU)</td>
            <td width="180"><?=$value->fir_rtu?>/<?=$value->fis_rtu?>/<?=$value->fit_rtu?>/<?=$value->fin_rtu?>(Ampere)</td>
        </tr>  
        <tr>
            <td width="80">P (MS)</td>
            <td width="180"><?=$value->p_ms?>(Watt)</td>        
            <td width="80">P (RTU)</td>
            <td width="180"><?=$value->p_rtu?>(Watt)</td>
        </tr>
        <tr>
            <td width="80">V (MS)</td>
            <td width="180"><?=$value->v_ms?>(Voltage)</td>        
            <td width="80">V (RTU)</td>
            <td width="180"><?=$value->v_rtu?>(Voltage)</td>
        </tr>
        <tr>
            <td width="80">F (MS)</td>
            <td width="180"><?=$value->f_ms?>(Hertz)</td>        
            <td width="80">F (RTU)</td>
            <td width="180"><?=$value->f_rtu?>(Hertz)</td>
        </tr>
    </table>
    <table border="0" cellpadding="0" cellspacing="0"> 
        <tr>
            <td width="80"></td>
            <td width="360"></td>
        </tr>
        <tr>
            <td width="80">CATATAN</td>
            <td width="360"> : <?=$value->ketpeny?></td>
        </tr>
    </table>
    <table align="center" border="0" cellpadding="0" cellspacing="0">
        <tr>
            <td></td>
            <td>SURABAYA, <?= date("d-m-Y", strtotime($value->tgl_kom))?></td>
        </tr>
    </table>
    <table align="center" border="0" cellpadding="0" cellspacing="0">
        <tr>
            <td width="260"></td>
            <td width="260"></td>
        </tr>
        <tr>
            <td width="260"></td>
            <td width="260"></td>
        </tr>
        <tr>
            <td width="260"></td>
            <td width="260"></td>
        </tr>
        <tr>
            <td width="260"><?=$value->pelrtu?></td>
            <td width="260">
            <?php
                $pelmaster = [];

                if ($value->nama_user != null) {
                    array_push($pelmaster, $value->nama_user);
                }
                
                foreach($picmaster as $key => $tbpic) {
                    foreach(explode(",", $value->id_pelms) as $pic) {
                        if($tbpic->id_picmaster === $pic) {
                            array_push($pelmaster, $tbpic->nama_picmaster);
                        }
                    }
                }

                echo join(', ', $pelmaster);
            ?>
            </td>
        </tr>
    </table>
    <table align="center" border="0" cellpadding="0" cellspacing="0">
        <tr>
            <td width="260">ENGINEER RTU</td>
            <td width="260">ENGINEER MS</td>
        </tr>
        <tr>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td></td>
            <td></td>
        </tr>
    </table>
</div>            
<?php endforeach; ?>