<?= $this->extend('layout/template') ?>

<?= $this->section('title') ?>
	<title>Edit Data Keypoint | Web Komisioning</title>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
	<section class="section">
		<div class="section-header">
            <div class="section-header-back">
                <a href="<?=site_url('keypoint')?>" class="btn"><i class="fas fa-arrow-left"></i></a>
			</div>
            <h1>Edit Data Keypoint</h1>
		</div>
		<div class="section-body">
			<div class="card">
				<div class="card-header">
					<h4>Edit Data Keypoint</h4>
				</div>
				<div class="card-body">
					<?php $errors = session()->getFlashdata('errors') ?>
                    <?php use CodeIgniter\I18n\Time; ?>
					<form action="<?=site_url('keypoint/update/'.$formkp->id_formkp)?>" method="post" autocomplete="off">
                        <?=csrf_field()?>
                        <div class="row">
                            <div class="col-12 col-sm-12 col-md-3">
                                <ul class="nav nav-pills flex-column" id="myTab4" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active show" id="formdata-tab" data-toggle="tab" href="#formdata" role="tab" aria-controls="formdata" aria-selected="true">Form Data</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="formtelestatuskeypoint-tab" data-toggle="tab" href="#formtelestatuskeypoint" role="tab" aria-controls="formtelestatuskeypoint" aria-selected="false">Form Telestatus</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="formtelecontrolkeypoint-tab" data-toggle="tab" href="#formtelecontrolkeypoint" role="tab" aria-controls="formtelecontrolkeypoint" aria-selected="false">Form Telecontrol</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="formtelemeteringkeypoint-tab" data-toggle="tab" href="#formtelemeteringkeypoint" role="tab" aria-controls="formtelemeteringkeypoint" aria-selected="false">Form Telemetering</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="pickomisioningkeypoint-tab" data-toggle="tab" href="#pickomisioningkeypoint" role="tab" aria-controls="pickomisioningkeypoint" aria-selected="false">PIC Komisioning</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="col-12 col-sm-12 col-md-9">
                                <div class="tab-content no-padding" id="myTab2Content">
                                    <div class="tab-pane fade active show" id="formdata" role="tabpanel" aria-labelledby="formdata-tab">
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label>Tanggal Komisioning</label>
                                                <input type="date" value="<?= date("Y-m-d", strtotime($formkp->tgl_komisioning)) ?>" name="tgl_komisioning" class="form-control <?=isset($errors['tgl_komisioning']) ? 'is-invalid' : null?>">
                                                <div class="invalid-feedback">
                                                    <?=isset($errors['tgl_komisioning']) ? $errors['tgl_komisioning'] : null ?>
                                                </div>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Media Komunikasi</label>
                                                <select name="id_medkom" class="form-control select2 select2-hidden-accessible <?=isset($errors['id_medkom']) ? 'is-invalid' : null?>" tabindex="-1" aria-hidden="true">
                                                    <option value="" hidden></option>
                                                    <?php foreach($medkom as $key => $value) : ?>
                                                        <option value="<?=$value->id_medkom?>" <?=$value->id_medkom === $formkp->id_medkom ? 'selected' : null?> ><?=$value->nama_medkom?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <div class="invalid-feedback">
                                                    <?=isset($errors['id_medkom']) ? $errors['id_medkom'] : null ?>
                                                </div>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Nama Keypoint</label>
                                                <input type="text" value="<?=$formkp->nama_lbs?>" name="nama_lbs" class="form-control text-uppercase <?=isset($errors['nama_lbs']) ? 'is-invalid' : null?>">
                                                <div class="invalid-feedback">
                                                    <?=isset($errors['name_lbs']) ? $errors['name_lbs'] : null ?>
                                                </div>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>IP Address/No. Kartu</label>
                                                <input type="text" value="<?=$formkp->ip_kp?>" name="ip_kp" class="form-control <?=isset($errors['ip_kp']) ? 'is-invalid' : null?>">
                                                <div class="invalid-feedback">
                                                    <?=isset($errors['ip_kp']) ? $errors['ip_kp'] : null ?>
                                                </div>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Merk RTU</label>
                                                <select name="id_merkrtu" class="form-control select2 select2-hidden-accessible <?=isset($errors['id_merkrtu']) ? 'is-invalid' : null?>" tabindex="-1" aria-hidden="true">
                                                    <option value="" hidden></option>
                                                    <?php foreach($merklbs as $key => $value) : ?>
                                                        <option value="<?=$value->id_merkrtu?>" <?=$value->id_merkrtu === $formkp->id_merkrtu ? 'selected' : null?> ><?=$value->nama_merklbs?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <div class="invalid-feedback">
                                                    <?=isset($errors['id_merkrtu']) ? $errors['id_merkrtu'] : null ?>
                                                </div>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Gardu Induk</label>
                                                <select name="id_gi" class="form-control select2 select2-hidden-accessible <?=isset($errors['id_gi']) ? 'is-invalid' : null?>" tabindex="-1" aria-hidden="true">
                                                    <option value="" hidden></option>
                                                    <?php foreach($garduinduk as $key => $value) : ?>
                                                        <option value="<?=$value->id_gi?>" <?=$value->id_gi === $formkp->id_gi ? 'selected' : null?> ><?=$value->nama_gi?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <div class="invalid-feedback">
                                                    <?=isset($errors['id_gi']) ? $errors['id_gi'] : null ?>
                                                </div>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Merk Modem</label>
                                                <select name="id_modem" class="form-control select2 select2-hidden-accessible <?=isset($errors['id_modem']) ? 'is-invalid' : null?>" tabindex="-1" aria-hidden="true">
                                                    <option value="" hidden></option>
                                                    <?php foreach($modem as $key => $value) : ?>
                                                        <option value="<?=$value->id_modem?>" <?=$value->id_modem === $formkp->id_modem ? 'selected' : null?> ><?=$value->nama_modem?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <div class="invalid-feedback">
                                                    <?=isset($errors['id_modem']) ? $errors['id_modem'] : null ?>
                                                </div>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Penyulang</label>
                                                <input type="text" value="<?=$formkp->nama_peny?>" name="nama_peny" class="form-control text-uppercase <?=isset($errors['nama_peny']) ? 'is-invalid' : null?>">
                                                <div class="invalid-feedback">
                                                    <?=isset($errors['nama_peny']) ? $errors['nama_peny'] : null ?>
                                                </div>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Protocol/RTU Address</label>
                                                <input type="text" value="<?=$formkp->rtu_addrs?>" name="rtu_addrs" class="form-control <?=isset($errors['rtu_addrs']) ? 'is-invalid' : null?>">
                                                <div class="invalid-feedback">
                                                    <?=isset($errors['rtu_addrs']) ? $errors['rtu_addrs'] : null ?>
                                                </div>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Sectoral</label>
                                                <select name="id_sec" class="form-control select2 select2-hidden-accessible <?=isset($errors['id_sec']) ? 'is-invalid' : null?>" tabindex="-1" aria-hidden="true">
                                                    <option value="" hidden></option>
                                                    <?php foreach($sectoral as $key => $value) : ?>
                                                        <option value="<?=$value->id_sec?>" <?=$value->id_sec === $formkp->id_sec ? 'selected' : null?> ><?=$value->nama_sec?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <div class="invalid-feedback">
                                                    <?=isset($errors['id_sec']) ? $errors['id_sec'] : null ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="formtelestatuskeypoint" role="tabpanel" aria-labelledby="formtelestatuskeypoint-tab">
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">CB Open</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keySCBO" onchange="normalSCBO()">
                                                    <label class="custom-control-label" for="keySCBO">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-scbo" id="scbo-ok" name="scb[]" value="open_1" onchange="checkAllTS()" <?=in_array("open_1", explode(',', $formkp->s_cb) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="scbo-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="scbo-nok" name="scb[]" value="open_2" <?=in_array("open_2", explode(',', $formkp->s_cb) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="scbo-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-scbo" id="scbo-log" name="scb[]" value="open_3" onchange="checkAllTS()" <?=in_array("open_3", explode(',', $formkp->s_cb) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="scbo-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-scbo" id="scbo-sld" name="scb[]" value="open_4" onchange="checkAllTS()" <?=in_array("open_4", explode(',', $formkp->s_cb) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="scbo-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="scbo-tdkuji" name="scb[]" value="open_5" <?=in_array("open_5", explode(',', $formkp->s_cb) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="scbo-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">CB Close</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keySCBC" onchange="normalSCBC()">
                                                    <label class="custom-control-label" for="keySCBC">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-scbc" id="scbc-ok" name="scb[]" value="close_1" onchange="checkAllTS()" <?=in_array("close_1", explode(',', $formkp->s_cb) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="scbc-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="scbc-nok" name="scb[]" value="close_2" <?=in_array("close_2", explode(',', $formkp->s_cb) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="scbc-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-scbc" id="scbc-log" name="scb[]" value="close_3" onchange="checkAllTS()" <?=in_array("close_3", explode(',', $formkp->s_cb) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="scbc-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-scbc" id="scbc-sld" name="scb[]" value="close_4" onchange="checkAllTS()" <?=in_array("close_4", explode(',', $formkp->s_cb) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="scbc-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="scbc-tdkuji" name="scb[]" value="close_5" <?=in_array("close_5", explode(',', $formkp->s_cb) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="scbc-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">CB 2 Open</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keySCBO2" onchange="normalSCBO2()">
                                                    <label class="custom-control-label" for="keySCBO2">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-scbo2" id="scbo-ok2" name="scb2[]" value="open_1" onchange="checkAllTS()" <?=in_array("open_1", explode(',', $formkp->s_cb2) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="scbo-ok2">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="scbo-nok2" name="scb2[]" value="open_2" <?=in_array("open_2", explode(',', $formkp->s_cb2) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="scbo-nok2">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-scbo2" id="scbo-log2" name="scb2[]" value="open_3" onchange="checkAllTS()" <?=in_array("open_3", explode(',', $formkp->s_cb2) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="scbo-log2">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-scbo2" id="scbo-sld2" name="scb2[]" value="open_4" onchange="checkAllTS()" <?=in_array("open_4", explode(',', $formkp->s_cb2) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="scbo-sld2">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="scbo-tdkuji2" name="scb2[]" value="open_5" <?=in_array("open_5", explode(',', $formkp->s_cb2) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="scbo-tdkuji2">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">CB 2 Close</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keySCBC2" onchange="normalSCBC2()">
                                                    <label class="custom-control-label" for="keySCBC2">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-scbc2" id="scbc-ok2" name="scb2[]" value="close_1" onchange="checkAllTS()" <?=in_array("close_1", explode(',', $formkp->s_cb2) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="scbc-ok2">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="scbc-nok2" name="scb2[]" value="close_2" <?=in_array("close_2", explode(',', $formkp->s_cb2) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="scbc-nok2">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-scbc2" id="scbc-log2" name="scb2[]" value="close_3" onchange="checkAllTS()" <?=in_array("close_3", explode(',', $formkp->s_cb2) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="scbc-log2">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-scbc2" id="scbc-sld2" name="scb2[]" value="close_4" onchange="checkAllTS()" <?=in_array("close_4", explode(',', $formkp->s_cb2) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="scbc-sld2">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="scbc-tdkuji2" name="scb2[]" value="close_5" <?=in_array("close_5", explode(',', $formkp->s_cb2) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="scbc-tdkuji2">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">Local</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keySL" onchange="normalSL()">
                                                    <label class="custom-control-label" for="keySL">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sl" id="sl-ok" name="slr[]" value="local_1" onchange="checkAllTS()" <?=in_array("local_1", explode(',', $formkp->s_lr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sl-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sl-nok" name="slr[]" value="local_2" <?=in_array("local_2", explode(',', $formkp->s_lr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sl-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sl" id="sl-log" name="slr[]" value="local_3" onchange="checkAllTS()" <?=in_array("local_3", explode(',', $formkp->s_lr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sl-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sl" id="sl-sld" name="slr[]" value="local_4" onchange="checkAllTS()" <?=in_array("local_4", explode(',', $formkp->s_lr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sl-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sl-tdkuji" name="slr[]" value="local_5" <?=in_array("local_5", explode(',', $formkp->s_lr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sl-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">Remote</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keySR" onchange="normalSR()">
                                                    <label class="custom-control-label" for="keySR">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sr" id="sr-ok" name="slr[]" value="remote_1" onchange="checkAllTS()" <?=in_array("remote_1", explode(',', $formkp->s_lr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sr-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sr-nok" name="slr[]" value="remote_2" <?=in_array("remote_2", explode(',', $formkp->s_lr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sr-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sr" id="sr-log" name="slr[]" value="remote_3" onchange="checkAllTS()" <?=in_array("remote_3", explode(',', $formkp->s_lr) ) ? 'checked' : null ?>>
                                                    <label class="custom-control-label" for="sr-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sr" id="sr-sld" name="slr[]" value="remote_4" onchange="checkAllTS()" <?=in_array("remote_4", explode(',', $formkp->s_lr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sr-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sr-tdkuji" name="slr[]" value="remote_5" <?=in_array("remote_5", explode(',', $formkp->s_lr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sr-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">Door Open</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keySDO" onchange="normalSDO()">
                                                    <label class="custom-control-label" for="keySDO">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sdo" id="sdo-ok" name="sdoor[]" value="dropen_1" onchange="checkAllTS()" <?=in_array("dropen_1", explode(',', $formkp->s_door) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sdo-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sdo-nok" name="sdoor[]" value="dropen_2" <?=in_array("dropen_2", explode(',', $formkp->s_door) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sdo-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sdo" id="sdo-log" name="sdoor[]" value="dropen_3" onchange="checkAllTS()" <?=in_array("dropen_3", explode(',', $formkp->s_door) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sdo-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sdo" id="sdo-sld" name="sdoor[]" value="dropen_4" onchange="checkAllTS()" <?=in_array("dropen_4", explode(',', $formkp->s_door) ) ? 'checked' : null ?>>
                                                    <label class="custom-control-label" for="sdo-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sdo-tdkuji" name="sdoor[]" value="dropen_5" <?=in_array("dropen_5", explode(',', $formkp->s_door) ) ? 'checked' : null ?>>
                                                    <label class="custom-control-label" for="sdo-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">Door Close</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keySDC" onchange="normalSDC()">
                                                    <label class="custom-control-label" for="keySDC">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sdc" id="sdc-ok" name="sdoor[]" value="drclose_1" onchange="checkAllTS()" <?=in_array("drclose_1", explode(',', $formkp->s_door) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sdc-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sdc-nok" name="sdoor[]" value="drclose_2" <?=in_array("drclose_2", explode(',', $formkp->s_door) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sdc-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sdc" id="sdc-log" name="sdoor[]" value="drclose_3" onchange="checkAllTS()" <?=in_array("drclose_3", explode(',', $formkp->s_door) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sdc-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sdc" id="sdc-sld" name="sdoor[]" value="drclose_4" onchange="checkAllTS()" <?=in_array("drclose_4", explode(',', $formkp->s_door) ) ? 'checked' : null ?>>
                                                    <label class="custom-control-label" for="sdc-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sdc-tdkuji" name="sdoor[]" value="drclose_5" <?=in_array("drclose_5", explode(',', $formkp->s_door) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sdc-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">ACF Normal</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keySACFN" onchange="normalSACFN()">
                                                    <label class="custom-control-label" for="keySACFN">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sacfn" id="scafn-ok" name="sacf[]" value="acnrml_1" onchange="checkAllTS()" <?=in_array("acnrml_1", explode(',', $formkp->s_acf) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="scafn-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sacfn-nok" name="sacf[]" value="acnrml_2" <?=in_array("acnrml_2", explode(',', $formkp->s_acf) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sacfn-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sacfn" id="sacfn-log" name="sacf[]" value="acnrml_3" onchange="checkAllTS()" <?=in_array("acnrml_3", explode(',', $formkp->s_acf) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sacfn-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sacfn" id="sacfn-sld" name="sacf[]" value="acnrml_4" onchange="checkAllTS()" <?=in_array("acnrml_4", explode(',', $formkp->s_acf) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sacfn-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sacfn-tdkuji" name="sacf[]" value="acnrml_5" <?=in_array("acnrml_5", explode(',', $formkp->s_acf) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sacfn-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">ACF Failed</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keySACFF" onchange="normalSACFF()">
                                                    <label class="custom-control-label" for="keySACFF">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sacff" id="sacff-ok" name="sacf[]" value="acfail_1" onchange="checkAllTS()" <?=in_array("acfail_1", explode(',', $formkp->s_acf) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sacff-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sacff-nok" name="sacf[]" value="acfail_2" <?=in_array("acfail_2", explode(',', $formkp->s_acf) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sacff-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sacff" id="sacff-log" name="sacf[]" value="acfail_3" onchange="checkAllTS()" <?=in_array("acfail_3", explode(',', $formkp->s_acf) ) ? 'checked' : null ?>>
                                                    <label class="custom-control-label" for="sacff-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sacff" id="sacff-sld" name="sacf[]" value="acfail_4" onchange="checkAllTS()" <?=in_array("acfail_4", explode(',', $formkp->s_acf) ) ? 'checked' : null ?>>
                                                    <label class="custom-control-label" for="sacff-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sacff-tdkuji" name="sacf[]" value="acfail_5" <?=in_array("acfail_5", explode(',', $formkp->s_acf) ) ? 'checked' : null ?>>
                                                    <label class="custom-control-label" for="sacff-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">DCD Normal</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keySDCDN" onchange="normalSDCDN()">
                                                    <label class="custom-control-label" for="keySDCDN">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sdcdn" id="sdcdn-ok" name="sdcd[]" value="dcnrml_1" onchange="checkAllTS()" <?=in_array("dcnrml_1", explode(',', $formkp->s_dcd) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sdcdn-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sdcdn-nok" name="sdcd[]" value="dcnrml_2" <?=in_array("dcnrml_2", explode(',', $formkp->s_dcd) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sdcdn-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sdcdn" id="sdcdn-log" name="sdcd[]" value="dcnrml_3" onchange="checkAllTS()" <?=in_array("dcnrml_3", explode(',', $formkp->s_dcd) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sdcdn-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sdcdn" id="sdcdn-sld" name="sdcd[]" value="dcnrml_4" onchange="checkAllTS()" <?=in_array("dcnrml_4", explode(',', $formkp->s_dcd) ) ? 'checked' : null ?>>
                                                    <label class="custom-control-label" for="sdcdn-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sdcdn-tdkuji" name="sdcd[]" value="dcnrml_5" <?=in_array("dcnrml_5", explode(',', $formkp->s_dcd) ) ? 'checked' : null ?>>
                                                    <label class="custom-control-label" for="sdcdn-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">DCD Failed</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keySDCDF" onchange="normalSDCDF()">
                                                    <label class="custom-control-label" for="keySDCDF">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sdcdf" id="sdcdf-ok" name="sdcd[]" value="dcfail_1" onchange="checkAllTS()" <?=in_array("dcfail_1", explode(',', $formkp->s_dcd) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sdcdf-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sdcdf-nok" name="sdcd[]" value="dcfail_2" <?=in_array("dcfail_2", explode(',', $formkp->s_dcd) ) ? 'checked' : null ?>>
                                                    <label class="custom-control-label" for="sdcdf-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sdcdf" id="sdcdf-log" name="sdcd[]" value="dcfail_3" onchange="checkAllTS()" <?=in_array("dcfail_3", explode(',', $formkp->s_dcd) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sdcdf-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sdcdf" id="sdcdf-sld" name="sdcd[]" value="dcfail_4" onchange="checkAllTS()" <?=in_array("dcfail_4", explode(',', $formkp->s_dcd) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sdcdf-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sdcdf-tdkuji" name="sdcd[]" value="dcfail_5" <?=in_array("dcfail_5", explode(',', $formkp->s_dcd) ) ? 'checked' : null ?>>
                                                    <label class="custom-control-label" for="sdcdf-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">DCF Normal</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keySDCFN" onchange="normalSDCFN()">
                                                    <label class="custom-control-label" for="keySDCFN">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sdcfn" id="sdcfn-ok" name="sdcf[]" value="dcfnrml_1" onchange="checkAllTS()" <?=in_array("dcfnrml_1", explode(',', $formkp->s_dcf) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sdcfn-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sdcfn-nok" name="sdcf[]" value="dcfnrml_2" <?=in_array("dcfnrml_2", explode(',', $formkp->s_dcf) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sdcfn-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sdcfn" id="sdcfn-log" name="sdcf[]" value="dcfnrml_3" onchange="checkAllTS()" <?=in_array("dcfnrml_3", explode(',', $formkp->s_dcf) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sdcfn-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sdcfn" id="sdcfn-sld" name="sdcf[]" value="dcfnrml_4" onchange="checkAllTS()" <?=in_array("dcfnrml_4", explode(',', $formkp->s_dcf) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sdcfn-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sdcfn-tdkuji" name="sdcf[]" value="dcfnrml_5" <?=in_array("dcfnrml_5", explode(',', $formkp->s_dcf) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sdcfn-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">DCF Failed</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keySDCFF" onchange="normalSDCFF()">
                                                    <label class="custom-control-label" for="keySDCFF">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sdcff" id="sdcff-ok" name="sdcf[]" value="dcffail_1" onchange="checkAllTS()" <?=in_array("dcffail_1", explode(',', $formkp->s_dcf) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sdcff-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sdcff-nok" name="sdcf[]" value="dcffail_2" <?=in_array("dcffail_2", explode(',', $formkp->s_dcf) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sdcff-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sdcff" id="sdcff-log" name="sdcf[]" value="dcffail_3" onchange="checkAllTS()" <?=in_array("dcffail_3", explode(',', $formkp->s_dcf) ) ? 'checked' : null ?>>
                                                    <label class="custom-control-label" for="sdcff-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sdcff" id="sdcff-sld" name="sdcf[]" value="dcffail_4" onchange="checkAllTS()" <?=in_array("dcffail_4", explode(',', $formkp->s_dcf) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sdcff-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sdcff-tdkuji" name="sdcf[]" value="dcffail_5" <?=in_array("dcffail_5", explode(',', $formkp->s_dcf) ) ? 'checked' : null ?>>
                                                    <label class="custom-control-label" for="sdcff-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">HLT OFF</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keySHLTOFF" onchange="normalSHLTOFF()">
                                                    <label class="custom-control-label" for="keySHLTOFF">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-shltoff" id="shltoff-ok" name="shlt[]" value="hltoff_1" onchange="checkAllTS()" <?=in_array("hltoff_1", explode(',', $formkp->s_hlt) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="shltoff-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="shltoff-nok" name="shlt[]" value="hltoff_2" <?=in_array("hltoff_2", explode(',', $formkp->s_hlt) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="shltoff-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-shltoff" id="shltoff-log" name="shlt[]" value="hltoff_3" onchange="checkAllTS()" <?=in_array("hltoff_3", explode(',', $formkp->s_hlt) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="shltoff-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-shltoff" id="shltoff-sld" name="shlt[]" value="hltoff_4" onchange="checkAllTS()" <?=in_array("hltoff_4", explode(',', $formkp->s_hlt) ) ? 'checked' : null ?>>
                                                    <label class="custom-control-label" for="shltoff-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="shltoff-tdkuji" name="shlt[]" value="hltoff_5" <?=in_array("hltoff_5", explode(',', $formkp->s_hlt) ) ? 'checked' : null ?>>
                                                    <label class="custom-control-label" for="shltoff-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">HLT ON</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keySHLTON" onchange="normalSHLTON()">
                                                    <label class="custom-control-label" for="keySHLTON">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-shlton" id="shlton-ok" name="shlt[]" value="hlton_1" onchange="checkAllTS()" <?=in_array("hlton_1", explode(',', $formkp->s_hlt) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="shlton-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="shlton-nok" name="shlt[]" value="hlton_2" <?=in_array("hlton_2", explode(',', $formkp->s_hlt) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="shlton-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-shlton" id="shlton-log" name="shlt[]" value="hlton_3" onchange="checkAllTS()" <?=in_array("hlton_3", explode(',', $formkp->s_hlt) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="shlton-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-shlton" id="shlton-sld" name="shlt[]" value="hlton_4" onchange="checkAllTS()" <?=in_array("hlton_4", explode(',', $formkp->s_hlt) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="shlton-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="shlton-tdkuji" name="shlt[]" value="hlton_5" <?=in_array("hlton_5", explode(',', $formkp->s_hlt) ) ? 'checked' : null ?>>
                                                    <label class="custom-control-label" for="shlton-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">SF6 Normal</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keySSF6N" onchange="normalSSF6N()">
                                                    <label class="custom-control-label" for="keySSF6N">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ssf6n" id="ssf6n-ok" name="ssf6[]" value="sf6nrml_1" onchange="checkAllTS()" <?=in_array("sf6nrml_1", explode(',', $formkp->s_sf6) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="ssf6n-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="ssf6n-nok" name="ssf6[]" value="sf6nrml_2" <?=in_array("sf6nrml_2", explode(',', $formkp->s_sf6) ) ? 'checked' : null ?>>
                                                    <label class="custom-control-label" for="ssf6n-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ssf6n" id="ssf6n-log" name="ssf6[]" value="sf6nrml_3" onchange="checkAllTS()" <?=in_array("sf6nrml_3", explode(',', $formkp->s_sf6) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="ssf6n-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ssf6n" id="ssf6n-sld" name="ssf6[]" value="sf6nrml_4" onchange="checkAllTS()" <?=in_array("sf6nrml_4", explode(',', $formkp->s_sf6) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="ssf6n-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="ssf6n-tdkuji" name="ssf6[]" value="sf6nrml_5" <?=in_array("sf6nrml_5", explode(',', $formkp->s_sf6) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="ssf6n-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">SF6 Failed</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keySSF6F" onchange="normalSSF6F()">
                                                    <label class="custom-control-label" for="keySSF6F">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ssf6f" id="ssf6f-ok" name="ssf6[]" value="sf6fail_1" onchange="checkAllTS()" <?=in_array("sf6fail_1", explode(',', $formkp->s_sf6) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="ssf6f-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="ssf6f-nok" name="ssf6[]" value="sf6fail_2" <?=in_array("sf6fail_2", explode(',', $formkp->s_sf6) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="ssf6f-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ssf6f" id="ssf6f-log" name="ssf6[]" value="sf6fail_3" onchange="checkAllTS()" <?=in_array("sf6fail_3", explode(',', $formkp->s_sf6) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="ssf6f-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ssf6f" id="ssf6f-sld" name="ssf6[]" value="sf6fail_4" onchange="checkAllTS()" <?=in_array("sf6fail_4", explode(',', $formkp->s_sf6) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="ssf6f-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="ssf6f-tdkuji" name="ssf6[]" value="sf6fail_5" <?=in_array("sf6fail_5", explode(',', $formkp->s_sf6) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="ssf6f-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">FIR Normal</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keySFIRN" onchange="normalSFIRN()">
                                                    <label class="custom-control-label" for="keySFIRN">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfirn" id="sfirn-ok" name="sfir[]" value="firnrml_1" onchange="checkAllTS()" <?=in_array("firnrml_1", explode(',', $formkp->s_fir) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sfirn-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sfirn-nok" name="sfir[]" value="firnrml_2" <?=in_array("firnrml_2", explode(',', $formkp->s_fir) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sfirn-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfirn" id="sfirn-log" name="sfir[]" value="firnrml_3" onchange="checkAllTS()" <?=in_array("firnrml_3", explode(',', $formkp->s_fir) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sfirn-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfirn" id="sfirn-sld" name="sfir[]" value="firnrml_4" onchange="checkAllTS()" <?=in_array("firnrml_4", explode(',', $formkp->s_fir) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sfirn-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sfirn-tdkuji" name="sfir[]" value="firnrml_5" <?=in_array("firnrml_5", explode(',', $formkp->s_fir) ) ? 'checked' : null ?>>
                                                    <label class="custom-control-label" for="sfirn-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">FIR Failed</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keySFIRF" onchange="normalSFIRF()">
                                                    <label class="custom-control-label" for="keySFIRF">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfirf" id="sfirf-ok" name="sfir[]" value="firfail_1" onchange="checkAllTS()" <?=in_array("firfail_1", explode(',', $formkp->s_fir) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sfirf-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sfirf-nok" name="sfir[]" value="firfail_2" <?=in_array("firfail_2", explode(',', $formkp->s_fir) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sfirf-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfirf" id="sfirf-log" name="sfir[]" value="firfail_3" onchange="checkAllTS()" <?=in_array("firfail_3", explode(',', $formkp->s_fir) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sfirf-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfirf" id="sfirf-sld" name="sfir[]" value="firfail_4" onchange="checkAllTS()" <?=in_array("firfail_4", explode(',', $formkp->s_fir) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sfirf-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sfirf-tdkuji" name="sfir[]" value="firfail_5" <?=in_array("firfail_5", explode(',', $formkp->s_fir) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sfirf-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">FIS Normal</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keySFISN" onchange="normalSFISN()">
                                                    <label class="custom-control-label" for="keySFISN">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfisn" id="sfisn-ok" name="sfis[]" value="fisnrml_1" onchange="checkAllTS()" <?=in_array("fisnrml_1", explode(',', $formkp->s_fis) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sfisn-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sfisn-nok" name="sfis[]" value="fisnrml_2" <?=in_array("fisnrml_2", explode(',', $formkp->s_fis) ) ? 'checked' : null ?>>
                                                    <label class="custom-control-label" for="sfisn-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfisn" id="sfisn-log" name="sfis[]" value="fisnrml_3" onchange="checkAllTS()" <?=in_array("fisnrml_3", explode(',', $formkp->s_fis) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sfisn-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfisn" id="sfisn-sld" name="sfis[]" value="fisnrml_4" onchange="checkAllTS()" <?=in_array("fisnrml_4", explode(',', $formkp->s_fis) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sfisn-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sfisn-tdkuji" name="sfis[]" value="fisnrml_5" <?=in_array("fisnrml_5", explode(',', $formkp->s_fis) ) ? 'checked' : null ?>>
                                                    <label class="custom-control-label" for="sfisn-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">FIS Failed</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keySFISF" onchange="normalSFISF()">
                                                    <label class="custom-control-label" for="keySFISF">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfisf" id="sfisf-ok" name="sfis[]" value="fisfail_1" onchange="checkAllTS()" <?=in_array("fisfail_1", explode(',', $formkp->s_fis) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sfisf-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sfisf-nok" name="sfis[]" value="fisfail_2" <?=in_array("fisfail_2", explode(',', $formkp->s_fis) ) ? 'checked' : null ?>>
                                                    <label class="custom-control-label" for="sfisf-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfisf" id="sfisf-log" name="sfis[]" value="fisfail_3" onchange="checkAllTS()" <?=in_array("fisfail_3", explode(',', $formkp->s_fis) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sfisf-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfisf" id="sfisf-sld" name="sfis[]" value="fisfail_4" onchange="checkAllTS()" <?=in_array("fisfail_4", explode(',', $formkp->s_fis) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sfisf-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sfisf-tdkuji" name="sfis[]" value="fisfail_5" <?=in_array("fisfail_5", explode(',', $formkp->s_fis) ) ? 'checked' : null ?>>
                                                    <label class="custom-control-label" for="sfisf-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">FIT Normal</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keySFITN" onchange="normalSFITN()">
                                                    <label class="custom-control-label" for="keySFITN">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfitn" id="sfitn-ok" name="sfit[]" value="fitnrml_1" onchange="checkAllTS()" <?=in_array("fitnrml_1", explode(',', $formkp->s_fit) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sfitn-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sfitn-nok" name="sfit[]" value="fitnrml_2" <?=in_array("fitnrml_2", explode(',', $formkp->s_fit) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sfitn-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfitn" id="sfitn-log" name="sfit[]" value="fitnrml_3" onchange="checkAllTS()" <?=in_array("fitnrml_3", explode(',', $formkp->s_fit) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sfitn-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfitn" id="sfitn-sld" name="sfit[]" value="fitnrml_4" onchange="checkAllTS()" <?=in_array("fitnrml_4", explode(',', $formkp->s_fit) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sfitn-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sfitn-tdkuji" name="sfit[]" value="fitnrml_5" <?=in_array("fitnrml_5", explode(',', $formkp->s_fit) ) ? 'checked' : null ?>>
                                                    <label class="custom-control-label" for="sfitn-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">FIT Failed</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keySFITF" onchange="normalSFITF()">
                                                    <label class="custom-control-label" for="keySFITF">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfitf" id="sfitf-ok" name="sfit[]" value="fitfail_1" onchange="checkAllTS()" <?=in_array("fitfail_1", explode(',', $formkp->s_fit) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sfitf-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sfitf-nok" name="sfit[]" value="fitfail_2" <?=in_array("fitfail_2", explode(',', $formkp->s_fit) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sfitf-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfitf" id="sfitf-log" name="sfit[]" value="fitfail_3" onchange="checkAllTS()" <?=in_array("fitfail_3", explode(',', $formkp->s_fit) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sfitf-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfitf" id="sfitf-sld" name="sfit[]" value="fitfail_4" onchange="checkAllTS()" <?=in_array("fitfail_4", explode(',', $formkp->s_fit) ) ? 'checked' : null ?>>
                                                    <label class="custom-control-label" for="sfitf-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sfitf-tdkuji" name="sfit[]" value="fitfail_5" <?=in_array("fitfail_1", explode(',', $formkp->s_fit) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sfitf-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">FIN Normal</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keySFINN" onchange="normalSFINN()">
                                                    <label class="custom-control-label" for="keySFINN">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfinn" id="sfinn-ok" name="sfin[]" value="finnrml_1" onchange="checkAllTS()" <?=in_array("finnrml_1", explode(',', $formkp->s_fin) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sfinn-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sfinn-nok" name="sfin[]" value="finnrml_2" <?=in_array("finnrml_2", explode(',', $formkp->s_fin) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sfinn-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfinn" id="sfinn-log" name="sfin[]" value="finnrml_3" onchange="checkAllTS()" <?=in_array("finnrml_3", explode(',', $formkp->s_fin) ) ? 'checked' : null ?>>
                                                    <label class="custom-control-label" for="sfinn-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfinn" id="sfinn-sld" name="sfin[]" value="finnrml_4" onchange="checkAllTS()" <?=in_array("finnrml_4", explode(',', $formkp->s_fin) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sfinn-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sfinn-tdkuji" name="sfin[]" value="finnrml_5" <?=in_array("finnrml_5", explode(',', $formkp->s_fin) ) ? 'checked' : null ?>>
                                                    <label class="custom-control-label" for="sfinn-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">FIN Failed</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keySFINF" onchange="normalSFINF()">
                                                    <label class="custom-control-label" for="keySFINF">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfinf" id="sfinf-ok" name="sfin[]" value="finfail_1" onchange="checkAllTS()" <?=in_array("finfail_1", explode(',', $formkp->s_fin) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sfinf-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sfinf-nok" name="sfin[]" value="finfail_2" <?=in_array("finfail_2", explode(',', $formkp->s_fin) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sfinf-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfinf" id="sfinf-log" name="sfin[]" value="finfail_3" onchange="checkAllTS()" <?=in_array("finfail_3", explode(',', $formkp->s_fin) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sfinf-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfinf" id="sfinf-sld" name="sfin[]" value="finfail_4" onchange="checkAllTS()" <?=in_array("finfail_1", explode(',', $formkp->s_fin) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sfinf-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sfinf-tdkuji" name="sfin[]" value="finfail_5" <?=in_array("finfail_5", explode(',', $formkp->s_fin) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sfinf-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">COMF Normal</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="scomf-ok" name="scomf[]" value="comf_nrml_1" <?=in_array("comf_nrml_1", explode(',', $formkp->s_comf) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="scomf-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="scomf-nok" name="scomf[]" value="comf_nrml_2" <?=in_array("comf_nrml_2", explode(',', $formkp->s_comf) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="scomf-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="scomf-tdkada" name="scomf[]" value="comf_nrml_5" <?=in_array("comf_nrml_5", explode(',', $formkp->s_comf) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="scomf-tdkada">TDK ADA</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">LRUF Normal</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="slruf-ok" name="slruf[]" value="lruf_nrml_1" <?=in_array("lruf_nrml_1", explode(',', $formkp->s_lruf) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="slruf-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="slruf-nok" name="slruf[]" value="lruf_nrml_2" <?=in_array("lruf_nrml_2", explode(',', $formkp->s_lruf) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="slruf-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="slruf-tdkada" name="slruf[]" value="lruf_nrml_5" <?=in_array("lruf_nrml_5", explode(',', $formkp->s_lruf) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="slruf-tdkada">TDK ADA</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="formtelecontrolkeypoint" role="tabpanel" aria-labelledby="formtelecontrolkeypoint-tab">
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">CB Open</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keyCCBO" onchange="normalCCBO()">
                                                    <label class="custom-control-label" for="keyCCBO">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ccbo" id="ccbo-ok" name="ccb[]" value="cbctrl_op_1" onchange="checkAllTC()" <?=in_array("cbctrl_op_1", explode(',', $formkp->c_cb) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="ccbo-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="ccbo-nok" name="ccb[]" value="cbctrl_op_2" <?=in_array("cbctrl_op_2", explode(',', $formkp->c_cb) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="ccbo-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ccbo" id="ccbo-log" name="ccb[]" value="cbctrl_op_3" onchange="checkAllTC()" <?=in_array("cbctrl_op_3", explode(',', $formkp->c_cb) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="ccbo-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ccbo" id="ccbo-sld" name="ccb[]" value="cbctrl_op_4" onchange="checkAllTC()" <?=in_array("cbctrl_op_4", explode(',', $formkp->c_cb) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="ccbo-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="ccbo-tdkuji" name="ccb[]" value="cbctrl_op_5" <?=in_array("cbctrl_op_5", explode(',', $formkp->c_cb) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="ccbo-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">CB Close</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keyCCBC" onchange="normalCCBC()">
                                                    <label class="custom-control-label" for="keyCCBC">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ccbc" id="ccbc-ok" name="ccb[]" value="cbctrl_cl_1" onchange="checkAllTC()" <?=in_array("cbctrl_cl_1", explode(',', $formkp->c_cb) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="ccbc-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="ccbc-nok" name="ccb[]" value="cbctrl_cl_2" <?=in_array("cbctrl_cl_2", explode(',', $formkp->c_cb) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="ccbc-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ccbc" id="ccbc-log" name="ccb[]" value="cbctrl_cl_3" onchange="checkAllTC()" <?=in_array("cbctrl_cl_3", explode(',', $formkp->c_cb) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="ccbc-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ccbc" id="ccbc-sld" name="ccb[]" value="cbctrl_cl_4" onchange="checkAllTC()" <?=in_array("cbctrl_cl_4", explode(',', $formkp->c_cb) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="ccbc-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="ccbc-tdkuji" name="ccb[]" value="cbctrl_cl_5" <?=in_array("cbctrl_cl_5", explode(',', $formkp->c_cb) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="ccbc-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">CB 2 Open</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keyCCBO2" onchange="normalCCBO2()">
                                                    <label class="custom-control-label" for="keyCCBO2">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ccbo2" id="ccbo-ok2" name="ccb2[]" value="cbctrl2_op_1" onchange="checkAllTC()" <?=in_array("cbctrl2_op_1", explode(',', $formkp->c_cb2) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="ccbo-ok2">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="ccbo-nok2" name="ccb2[]" value="cbctrl2_op_2" <?=in_array("cbctrl2_op_2", explode(',', $formkp->c_cb2) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="ccbo-nok2">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ccbo2" id="ccbo-log2" name="ccb2[]" value="cbctrl2_op_3" onchange="checkAllTC()" <?=in_array("cbctrl2_op_3", explode(',', $formkp->c_cb2) ) ? 'checked' : null ?>>
                                                    <label class="custom-control-label" for="ccbo-log2">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ccbo2" id="ccbo-sld2" name="ccb2[]" value="cbctrl2_op_4" onchange="checkAllTC()" <?=in_array("cbctrl2_op_4", explode(',', $formkp->c_cb2) ) ? 'checked' : null ?>>
                                                    <label class="custom-control-label" for="ccbo-sld2">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="ccbo-tdkuji2" name="ccb2[]" value="cbctrl2_op_5" <?=in_array("cbctrl2_op_5", explode(',', $formkp->c_cb2) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="ccbo-tdkuji2">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">CB 2 Close</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keyCCBC2" onchange="normalCCBC2()">
                                                    <label class="custom-control-label" for="keyCCBC2">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ccbc2" id="ccbc-ok2" name="ccb2[]" value="cbctrl2_cl_1" onchange="checkAllTC()" <?=in_array("cbctrl2_cl_1", explode(',', $formkp->c_cb2) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="ccbc-ok2">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="ccbc-nok2" name="ccb2[]" value="cbctrl2_cl_2" <?=in_array("cbctrl2_cl_2", explode(',', $formkp->c_cb2) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="ccbc-nok2">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ccbc2" id="ccbc-log2" name="ccb2[]" value="cbctrl2_cl_3" onchange="checkAllTC()" <?=in_array("cbctrl2_cl_3", explode(',', $formkp->c_cb2) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="ccbc-log2">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ccbc2" id="ccbc-sld2" name="ccb2[]" value="cbctrl2_cl_4" onchange="checkAllTC()" <?=in_array("cbctrl2_cl_4", explode(',', $formkp->c_cb2) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="ccbc-sld2">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="ccbc-tdkuji2" name="ccb2[]" value="cbctrl2_cl_5" <?=in_array("cbctrl2_cl_5", explode(',', $formkp->c_cb2) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="ccbc-tdkuji2">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">HLT OFF</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keyCHLTOFF" onchange="normalCHLTOFF()">
                                                    <label class="custom-control-label" for="keyCHLTOFF">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-chltoff" id="chltoff-ok" name="chlt[]" value="hltctrl_off_1" onchange="checkAllTC()" <?=in_array("hltctrl_off_1", explode(',', $formkp->c_hlt) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="chltoff-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="chltoff-nok" name="chlt[]" value="hltctrl_off_2" <?=in_array("hltctrl_off_2", explode(',', $formkp->c_hlt) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="chltoff-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-chltoff" id="chltoff-log" name="chlt[]" value="hltctrl_off_3" onchange="checkAllTC()" <?=in_array("hltctrl_off_3", explode(',', $formkp->c_hlt) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="chltoff-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-chltoff" id="chltoff-sld" name="chlt[]" value="hltctrl_off_4" onchange="checkAllTC()" <?=in_array("hltctrl_off_4", explode(',', $formkp->c_hlt) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="chltoff-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="chltoff-tdkuji" name="chlt[]" value="hltctrl_off_5" <?=in_array("hltctrl_off_5", explode(',', $formkp->c_hlt) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="chltoff-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">HLT ON</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keyCHLTON" onchange="normalCHLTON()">
                                                    <label class="custom-control-label" for="keyCHLTON">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-chlton" id="chlton-ok" name="chlt[]" value="hltctrl_on_1" onchange="checkAllTC()" <?=in_array("hltctrl_on_1", explode(',', $formkp->c_hlt) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="chlton-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="chlton-nok" name="chlt[]" value="hltctrl_on_2" <?=in_array("hltctrl_on_2", explode(',', $formkp->c_hlt) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="chlton-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-chlton" id="chlton-log" name="chlt[]" value="hltctrl_on_3" onchange="checkAllTC()" <?=in_array("hltctrl_on_3", explode(',', $formkp->c_hlt) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="chlton-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-chlton" id="chlton-sld" name="chlt[]" value="hltctrl_on_4" onchange="checkAllTC()" <?=in_array("hltctrl_on_4", explode(',', $formkp->c_hlt) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="chlton-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="chlton-tdkuji" name="chlt[]" value="hltctrl_on_5" <?=in_array("hltctrl_on_5", explode(',', $formkp->c_hlt) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="chlton-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">Reset</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keyCR" onchange="normalCR()">
                                                    <label class="custom-control-label" for="keyCR">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-cr" id="cr-ok" name="crst[]" value="rrctrl_on_1" onchange="checkAllTC()" <?=in_array("rrctrl_on_1", explode(',', $formkp->c_rst) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="cr-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="crr-nok" name="crst[]" value="rrctrl_on_2" <?=in_array("rrctrl_on_2", explode(',', $formkp->c_rst) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="crr-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-cr" id="cr-log" name="crst[]" value="rrctrl_on_3" onchange="checkAllTC()" <?=in_array("rrctrl_on_3", explode(',', $formkp->c_rst) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="cr-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-cr" id="cr-sld" name="crst[]" value="rrctrl_on_4" onchange="checkAllTC()" <?=in_array("rrctrl_on_4", explode(',', $formkp->c_rst) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="cr-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="cr-tdkuji" name="crst[]" value="rrctrl_on_5" <?=in_array("rrctrl_on_5", explode(',', $formkp->c_rst) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="cr-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="formtelemeteringkeypoint" role="tabpanel" aria-labelledby="formtelemeteringkeypoint-tab">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Arus Phase R</label>                                                        
                                                    <input class="form-control" placeholder="IR RTU" name="ir_rtu" value="<?=$formkp->ir_rtu?>">
                                                    <input class="form-control" placeholder="IR Master" name="ir_ms" value="<?=$formkp->ir_ms?>">
                                                    <input class="form-control" placeholder="Scale" name="ir_scale" value="<?=$formkp->ir_scale?>">
                                                </div>
                                                <div class="form-group">
                                                    <label>Arus Phase S</label>
                                                    <input class="form-control" placeholder="IS RTU" name="is_rtu" value="<?=$formkp->is_rtu?>">
                                                    <input class="form-control" placeholder="IS Master" name="is_ms" value="<?=$formkp->is_ms?>">
                                                    <input class="form-control" placeholder="Scale" name="is_scale" value="<?=$formkp->is_scale?>">
                                                </div>
                                                
                                                <div class="form-group">
                                                    <label>Arus Phase T</label>
                                                    <input class="form-control" placeholder="IT RTU" name="it_rtu" value="<?=$formkp->it_rtu?>">
                                                    <input class="form-control" placeholder="IT Master" name="it_ms" value="<?=$formkp->it_ms?>">
                                                    <input class="form-control" placeholder="Scale" name="it_scale" value="<?=$formkp->ir_scale?>">
                                                </div>                                                  
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Teg Phase R</label>
                                                    <input class="form-control" placeholder="VR RTU" name="vr_rtu" value="<?=$formkp->vr_rtu?>">
                                                    <input class="form-control" placeholder="VR Master" name="vr_ms" value="<?=$formkp->vr_ms?>">
                                                    <input class="form-control" placeholder="Scale" name="vr_scale" value="<?=$formkp->vs_scale?>">
                                                </div>
                                                <div class="form-group">
                                                    <label>Teg Phase S</label>
                                                    <input class="form-control" placeholder="VS RTU" name="vs_rtu" value="<?=$formkp->vs_rtu?>">
                                                    <input class="form-control" placeholder="VS Master" name="vs_ms" value="<?=$formkp->vs_ms?>">
                                                    <input class="form-control" placeholder="Scale" name="vs_scale" value="<?=$formkp->vs_scale?>">
                                                </div>
                                                <div class="form-group">
                                                    <label>Teg Phase T</label>
                                                    <input class="form-control" placeholder="VT RTU" name="vt_rtu" value="<?=$formkp->vt_rtu?>">
                                                    <input class="form-control" placeholder="VT Master" name="vt_ms" value="<?=$formkp->vt_ms?>">
                                                    <input class="form-control" placeholder="Scale" name="vt_scale" value="<?=$formkp->vt_scale?>">
                                                </div>  
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label>Sign Strength</label>
                                                    <input class="form-control" placeholder="30 db" name="sign_kp" value="<?=$formkp->sign_kp?>">
                                                </div>
                                            </div>               
                                        </div>                                                  
                                    </div>
                                    <div class="tab-pane fade" id="pickomisioningkeypoint" role="tabpanel" aria-labelledby="pickomisioningkeypoint-tab">
                                        <div class="form-group">
                                            <label>Jenis Komisioning</label>
                                            <select name="id_komkp" class="form-control select2 select2-hidden-accessible" tabindex="-1" aria-hidden="true">
                                                    <option value="" hidden></option>
                                                    <?php foreach($komkp as $key => $value) : ?>
                                                        <option value="<?=$value->id_komkp?>" <?=$value->id_komkp === $formkp->id_komkp ? 'selected' : null?> ><?=$value->jenis_komkp?></option>
                                                    <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>Pelaksana Master</label>
                                            <input type="text" name="nama_user" value="<?=$formkp->nama_user?>" class="form-control" readonly>
                                        </div>
                                        <div class="form-group">
                                            <label>Pelaksana Master II</label>
                                            <select name="pelms[]" class="form-control select2" multiple>
                                                <option value="" hidden></option>
                                                <?php 
                                                    $getName = [];

                                                    foreach($picmaster as $key => $value) {
                                                        foreach(explode(",", $formkp->id_picms) as $id) {
                                                            if($value->id_picmaster == $id) {
                                                                $getName[$key] = $value->nama_picmaster;
                                                            }
                                                        }
                                                    }
                                                    
                                                    $i = 0;

                                                    while ($i <= count($picmaster)) {
                                                        if (!isset($getName[$i])) {
                                                            $getName[$i] = $i;
                                                        }
                                                        $i++;
                                                    }
                                                    
                                                    
                                                ?>
                                                <?php foreach($picmaster as $key => $value) : ?>
                                                    <option value="<?=$value->id_picmaster?>" <?=$getName[$key] == $value->nama_picmaster ? 'selected' : null ?> >
                                                        <?=$value->nama_picmaster?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>Pelaksana RTU</label>
                                            <input name="pelrtu" type="text" value="<?=$formkp->pelrtu?>" class="form-control text-uppercase">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Keterangan</label>
                            <textarea name="ketkp" class="form-control text-uppercase" style="height: 155px;"><?=$formkp->ketkp?></textarea>
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="btn btn-success"><i class="fas fa-paper-plane"> Update</i></button>
                        </div>
                    </form>
				</div>
			</div>
		</div>
	</section>
<?= $this->endSection() ?>

<?= $this->section('script') ?>
    <script type="text/javascript">
		function normalSCBO() {
            let checkbox = document.querySelectorAll('.option-scbo')
            let button = document.getElementById('keySCBO');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
        }

		function normalSCBC() {
            let checkbox = document.querySelectorAll('.option-scbc')
            let button = document.getElementById('keySCBC');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
        }

		function normalSCBO2() {
            let checkbox = document.querySelectorAll('.option-scbo2')
            let button = document.getElementById('keySCBO2');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
        }

		function normalSCBC2() {
            let checkbox = document.querySelectorAll('.option-scbc2')
            let button = document.getElementById('keySCBC2');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
        }

		function normalSL() {
            let checkbox = document.querySelectorAll('.option-sl')
            let button = document.getElementById('keySL');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
        }

		function normalSR() {
            let checkbox = document.querySelectorAll('.option-sr')
            let button = document.getElementById('keySR');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
        }

		function normalSDO() {
            let checkbox = document.querySelectorAll('.option-sdo')
            let button = document.getElementById('keySDO');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
        }

		function normalSDC() {
            let checkbox = document.querySelectorAll('.option-sdc')
            let button = document.getElementById('keySDC');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
        }

		function normalSACFN() {
            let checkbox = document.querySelectorAll('.option-sacfn')
            let button = document.getElementById('keySACFN');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
        }

		function normalSACFF() {
            let checkbox = document.querySelectorAll('.option-sacff')
            let button = document.getElementById('keySACFF');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
        }

		function normalSDCDN() {
            let checkbox = document.querySelectorAll('.option-sdcdn')
            let button = document.getElementById('keySDCDN');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
        }
		
        function normalSDCDF() {
            let checkbox = document.querySelectorAll('.option-sdcdf')
            let button = document.getElementById('keySDCDF');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
        }

		function normalSDCFN() {
            let checkbox = document.querySelectorAll('.option-sdcfn')
            let button = document.getElementById('keySDCFN');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
        }
		
        function normalSDCFF() {
            let checkbox = document.querySelectorAll('.option-sdcff')
            let button = document.getElementById('keySDCFF');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
        }

        function normalSHLTOFF() {
            let checkbox = document.querySelectorAll('.option-shltoff')
            let button = document.getElementById('keySHLTOFF');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
        }
        
        function normalSHLTON() {
            let checkbox = document.querySelectorAll('.option-shlton')
            let button = document.getElementById('keySHLTON');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
        }
        
        function normalSSF6N() {
            let checkbox = document.querySelectorAll('.option-ssf6n')
            let button = document.getElementById('keySSF6N');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
        }
        
        function normalSSF6F() {
            let checkbox = document.querySelectorAll('.option-ssf6f')
            let button = document.getElementById('keySSF6F');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
        }

        function normalSFIRN() {
            let checkbox = document.querySelectorAll('.option-sfirn')
            let button = document.getElementById('keySFIRN');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
        }
        
        function normalSFIRF() {
            let checkbox = document.querySelectorAll('.option-sfirf')
            let button = document.getElementById('keySFIRF');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
        }
        
        function normalSFISN() {
            let checkbox = document.querySelectorAll('.option-sfisn')
            let button = document.getElementById('keySFISN');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
        }
        
        function normalSFISF() {
            let checkbox = document.querySelectorAll('.option-sfisf')
            let button = document.getElementById('keySFISF');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
        }
        
        function normalSFITN() {
            let checkbox = document.querySelectorAll('.option-sfitn')
            let button = document.getElementById('keySFITN');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
        }
        
        function normalSFITF() {
            let checkbox = document.querySelectorAll('.option-sfitf')
            let button = document.getElementById('keySFITF');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
        }
        
        function normalSFINN() {
            let checkbox = document.querySelectorAll('.option-sfinn')
            let button = document.getElementById('keySFINN');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
        }
        
        function normalSFINF() {
            let checkbox = document.querySelectorAll('.option-sfinf')
            let button = document.getElementById('keySFINF');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
        }
        
        function normalCCBO() {
            let checkbox = document.querySelectorAll('.option-ccbo')
            let button = document.getElementById('keyCCBO');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
        }
        
        function normalCCBC() {
            let checkbox = document.querySelectorAll('.option-ccbc')
            let button = document.getElementById('keyCCBC');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
        }
        
        function normalCCBO2() {
            let checkbox = document.querySelectorAll('.option-ccbo2')
            let button = document.getElementById('keyCCBO2');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
        }
        
        function normalCCBC2() {
            let checkbox = document.querySelectorAll('.option-ccbc2')
            let button = document.getElementById('keyCCBC2');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
        }
        
        function normalCHLTOFF() {
            let checkbox = document.querySelectorAll('.option-chltoff')
            let button = document.getElementById('keyCHLTOFF');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
        }
        
        function normalCHLTON() {
            let checkbox = document.querySelectorAll('.option-chlton')
            let button = document.getElementById('keyCHLTON');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
        }
        
        function normalCR() {
            let checkbox = document.querySelectorAll('.option-cr')
            let button = document.getElementById('keyCR');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
        }

        function checkSCBO() {
            let checkbox = document.querySelectorAll('.option-scbo');
            let button = document.getElementById('keySCBO');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }

        function checkSCBC() {
            let checkbox = document.querySelectorAll('.option-scbc');
            let button = document.getElementById('keySCBC');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }

        function checkSCBO2() {
            let checkbox = document.querySelectorAll('.option-scbo2');
            let button = document.getElementById('keySCBO2');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }

        function checkSCBC2() {
            let checkbox = document.querySelectorAll('.option-scbc2');
            let button = document.getElementById('keySCBC2');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }

        function checkSL() {
            let checkbox = document.querySelectorAll('.option-sl');
            let button = document.getElementById('keySL');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }

        function checkSR() {
            let checkbox = document.querySelectorAll('.option-sr');
            let button = document.getElementById('keySR');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }

        function checkSDO() {
            let checkbox = document.querySelectorAll('.option-sdo');
            let button = document.getElementById('keySDO');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }

        function checkSDC() {
            let checkbox = document.querySelectorAll('.option-sdc');
            let button = document.getElementById('keySDC');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }

        function checkSACFN() {
            let checkbox = document.querySelectorAll('.option-sacfn');
            let button = document.getElementById('keySACFN');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }

        function checkSACFF() {
            let checkbox = document.querySelectorAll('.option-sacff');
            let button = document.getElementById('keySACFF');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }

        function checkSDCDN() {
            let checkbox = document.querySelectorAll('.option-sdcdn');
            let button = document.getElementById('keySDCDN');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }

        function checkSDCDF() {
            let checkbox = document.querySelectorAll('.option-sdcdf');
            let button = document.getElementById('keySDCDF');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }
        
        function checkSDCFN() {
            let checkbox = document.querySelectorAll('.option-sdcfn');
            let button = document.getElementById('keySDCFN');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }

        function checkSDCFF() {
            let checkbox = document.querySelectorAll('.option-sdcff');
            let button = document.getElementById('keySDCFF');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }
        
        function checkSHLTOFF() {
            let checkbox = document.querySelectorAll('.option-shltoff');
            let button = document.getElementById('keySHLTOFF');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }
        
        function checkSHLTON() {
            let checkbox = document.querySelectorAll('.option-shlton');
            let button = document.getElementById('keySHLTON');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }
        
        function checkSSF6N() {
            let checkbox = document.querySelectorAll('.option-ssf6n');
            let button = document.getElementById('keySSF6N');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }
        
        function checkSSF6F() {
            let checkbox = document.querySelectorAll('.option-ssf6f');
            let button = document.getElementById('keySSF6F');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }
        
        function checkSFIRN() {
            let checkbox = document.querySelectorAll('.option-sfirn');
            let button = document.getElementById('keySFIRN');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }
        
        function checkSFIRF() {
            let checkbox = document.querySelectorAll('.option-sfirf');
            let button = document.getElementById('keySFIRF');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }
        
        function checkSFISN() {
            let checkbox = document.querySelectorAll('.option-sfisn');
            let button = document.getElementById('keySFISN');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }
        
        function checkSFISF() {
            let checkbox = document.querySelectorAll('.option-sfisf');
            let button = document.getElementById('keySFISF');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }
        
        function checkSFITN() {
            let checkbox = document.querySelectorAll('.option-sfitn');
            let button = document.getElementById('keySFITN');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }
        
        function checkSFITF() {
            let checkbox = document.querySelectorAll('.option-sfitf');
            let button = document.getElementById('keySFITF');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }
        
        function checkSFINN() {
            let checkbox = document.querySelectorAll('.option-sfinn');
            let button = document.getElementById('keySFINN');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }
        
        function checkSFINF() {
            let checkbox = document.querySelectorAll('.option-sfinf');
            let button = document.getElementById('keySFINF');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }
        
        function checkCCBO() {
            let checkbox = document.querySelectorAll('.option-ccbo');
            let button = document.getElementById('keyCCBO');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }
        
        function checkCCBC() {
            let checkbox = document.querySelectorAll('.option-ccbc');
            let button = document.getElementById('keyCCBC');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }
        
        function checkCCBO2() {
            let checkbox = document.querySelectorAll('.option-ccbo2');
            let button = document.getElementById('keyCCBO2');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }
        
        function checkCCBC2() {
            let checkbox = document.querySelectorAll('.option-ccbc2');
            let button = document.getElementById('keyCCBC2');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }
        
        function checkCHLTOFF() {
            let checkbox = document.querySelectorAll('.option-chltoff');
            let button = document.getElementById('keyCHLTOFF');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }
        
        function checkCHLTON() {
            let checkbox = document.querySelectorAll('.option-chlton');
            let button = document.getElementById('keyCHLTON');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }
        
        function checkCR() {
            let checkbox = document.querySelectorAll('.option-cr');
            let button = document.getElementById('keyCR');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }

        function checkAllTS() {
            checkSCBO();
            checkSCBC();
            checkSCBO2();
            checkSCBC2();
            checkSL();
            checkSR();
            checkSDO();
            checkSDC();
            checkSACFN();
            checkSACFF();
            checkSDCDN();
            checkSDCDF();
            checkSDCFN();
            checkSDCFF();
            checkSHLTOFF();
            checkSHLTON();
            checkSSF6N();
            checkSSF6F();
            checkSFIRN();
            checkSFIRF();
            checkSFISN();
            checkSFISF();
            checkSFITN();
            checkSFITF();
            checkSFINN();
            checkSFINF();
        }

        function checkAllTC() {
            checkCCBO();
            checkCCBC();
            checkCCBO2();
            checkCCBC2();
            checkCHLTOFF();
            checkCHLTON();
            checkCR();
        }

        $(document).ready( function () {
            checkAllTS();  
            checkAllTC();  
        });
	</script>
<?= $this->endSection() ?>