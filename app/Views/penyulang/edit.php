<?= $this->extend('layout/template') ?>

<?= $this->section('title') ?>
	<title>Edit Data Feeder & Inc | Web Komisioning</title>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
	<section class="section">
		<div class="section-header">
            <div class="section-header-back">
                <a href="<?=site_url('penyulang')?>" class="btn"><i class="fas fa-arrow-left"></i></a>
			</div>
            <h1>Edit Data Feeder & Inc</h1>
		</div>
		<div class="section-body">
			<div class="card">
				<div class="card-header">
					<h4>Edit Data Feeder & Inc</h4>
				</div>
				<div class="card-body">
					<?php $errors = session()->getFlashdata('errors') ?>
					<form action="<?=site_url('penyulang/update/'.$formpeny->id_peny)?>" method="post" autocomplete="off">
                        <?=csrf_field()?>
                        <div class="row">
                            <div class="col-12 col-sm-12 col-md-3">
                                <ul class="nav nav-pills flex-column" id="myTab4" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active show" id="formdata-tab" data-toggle="tab" href="#formdata" role="tab" aria-controls="formdata" aria-selected="true">Form Data</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="formtelestatuspenyulang-tab" data-toggle="tab" href="#formtelestatuspenyulang" role="tab" aria-controls="formtelestatuspenyulang" aria-selected="false">Form Telestatus</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="formtelecontrolpenyulang-tab" data-toggle="tab" href="#formtelecontrolpenyulang" role="tab" aria-controls="formtelecontrolpenyulang" aria-selected="false">Form Telecontrol</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="formtelemeteringpenyulang-tab" data-toggle="tab" href="#formtelemeteringpenyulang" role="tab" aria-controls="formtelemeteringpenyulang" aria-selected="false">Form Telemetering</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="pickomisioningpenyulang-tab" data-toggle="tab" href="#pickomisioningpenyulang" role="tab" aria-controls="pickomisioningpenyulang" aria-selected="false">PIC Komisioning</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="col-12 col-sm-12 col-md-9">
                                <div class="tab-content no-padding" id="myTab2Content">
                                    <div class="tab-pane fade active show" id="formdata" role="tabpanel" aria-labelledby="formdata-tab">
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label>Tanggal Komisioning</label>
                                                <input type="date" value="<?= date("Y-m-d", strtotime($formpeny->tgl_kom)) ?>" name="tgl_kom" class="form-control <?=isset($errors['tgl_kom']) ? 'is-invalid' : null?>">
                                                <div class="invalid-feedback">
                                                    <?=isset($errors['tgl_kom']) ? $errors['tgl_kom'] : null ?>
                                                </div>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Protocol/RTU Address</label>
                                                <input type="text" value="<?=$formpeny->rtu_addrs?>" name="rtu_addrs" class="form-control <?=isset($errors['rtu_addrs']) ? 'is-invalid' : null?>">
                                                <div class="invalid-feedback">
                                                    <?=isset($errors['rtu_addrs']) ? $errors['rtu_addrs'] : null ?>
                                                </div>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Nama Feeder & Inc</label>
                                                <input type="text" value="<?=$formpeny->nama_peny?>" name="nama_peny" class="form-control text-uppercase <?=isset($errors['nama_peny']) ? 'is-invalid' : null?>">
                                                <div class="invalid-feedback">
                                                    <?=isset($errors['nama_peny']) ? $errors['nama_peny'] : null ?>
                                                </div>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Media Komunikasi</label>
                                                <select name="id_medkom" class="form-control select2 select2-hidden-accessible <?=isset($errors['id_medkom']) ? 'is-invalid' : null?>" tabindex="-1" aria-hidden="true">
                                                    <option value="" hidden></option>
                                                    <?php foreach($medkom as $key => $value) : ?>
                                                        <option value="<?=$value->id_medkom?>" <?=$value->id_medkom === $formpeny->id_medkom ? 'selected' : null?> ><?=$value->nama_medkom?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <div class="invalid-feedback">
                                                    <?=isset($errors['id_medkom']) ? $errors['id_medkom'] : null ?>
                                                </div>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Gardu Induk</label>
                                                <select name="id_gi" class="form-control select2 select2-hidden-accessible <?=isset($errors['id_gi']) ? 'is-invalid' : null?>" tabindex="-1" aria-hidden="true">
                                                    <option value="" hidden></option>
                                                    <?php foreach($garduinduk as $key => $value) : ?>
                                                        <option value="<?=$value->id_gi?>" <?=$value->id_gi === $formpeny->id_gi ? 'selected' : null?> ><?=$value->nama_gi?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <div class="invalid-feedback">
                                                    <?=isset($errors['id_gi']) ? $errors['id_gi'] : null ?>
                                                </div>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Merk RTU</label>
                                                <select name="id_rtugi" class="form-control select2 select2-hidden-accessible <?=isset($errors['id_rtugi']) ? 'is-invalid' : null?>" tabindex="-1" aria-hidden="true">
                                                    <option value="" hidden></option>
                                                    <?php foreach($merkrtugi as $key => $value) : ?>
                                                        <option value="<?=$value->id_rtugi?>" <?=$value->id_rtugi === $formpeny->id_rtugi ? 'selected' : null?> ><?=$value->nama_rtugi?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <div class="invalid-feedback">
                                                    <?=isset($errors['id_rtugi']) ? $errors['id_rtugi'] : null ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="formtelestatuspenyulang" role="tabpanel" aria-labelledby="formtelestatuspenyulang-tab">
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">ALL NORMAL</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keyTS" onchange="normalTS()">
                                                    <label class="custom-control-label" for="keyTS">ALL NORMAL TELESTATUS</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">CB Open</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keySCBO" onchange="normalSCBO()">
                                                    <label class="custom-control-label" for="keySCBO">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-scbo normal-TS" id="scbo-ok" name="scb[]" value="open_1" onchange="checkAllTS()" <?=in_array("open_1", explode(',', $formpeny->s_cb) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="scbo-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="scbo-nok" name="scb[]" value="open_2" <?=in_array("open_2", explode(',', $formpeny->s_cb) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="scbo-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-scbo normal-TS" id="scbo-log" name="scb[]" value="open_3" onchange="checkAllTS()" <?=in_array("open_3", explode(',', $formpeny->s_cb) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="scbo-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-scbo normal-TS" id="scbo-sld" name="scb[]" value="open_4" onchange="checkAllTS()" <?=in_array("open_4", explode(',', $formpeny->s_cb) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="scbo-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="scbo-tdkuji" name="scb[]" value="open_5" <?=in_array("open_5", explode(',', $formpeny->s_cb) ) ? 'checked' : null ?> >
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
                                                    <input type="checkbox" class="custom-control-input option-scbc normal-TS" id="scbs-ok" name="scb[]" value="close_1" onchange="checkAllTS()" <?=in_array("close_1", explode(',', $formpeny->s_cb) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="scbs-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="scbc-nok" name="scb[]" value="close_2" value="close_2" <?=in_array("close_2", explode(',', $formpeny->s_cb) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="scbc-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-scbc normal-TS" id="scbc-log" name="scb[]" value="close_3" onchange="checkAllTS()" <?=in_array("close_3", explode(',', $formpeny->s_cb) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="scbc-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-scbc normal-TS" id="scbc-sld" name="scb[]" value="close_4" onchange="checkAllTS()" <?=in_array("close_4", explode(',', $formpeny->s_cb) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="scbc-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="scbc-tdkuji" name="scb[]" value="close_5" value="close_5" <?=in_array("close_5", explode(',', $formpeny->s_cb) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="scbc-tdkuji">TDK UJI</label>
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
                                                    <input type="checkbox" class="custom-control-input option-sl normal-TS" id="sl-ok" name="slr[]" value="local_1" onchange="checkAllTS()" <?=in_array("local_1", explode(',', $formpeny->s_lr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sl-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sl-nok" name="slr[]" value="local_2" <?=in_array("local_2", explode(',', $formpeny->s_lr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sl-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sl normal-TS" id="sl-log" name="slr[]" value="local_3" onchange="checkAllTS()" <?=in_array("local_3", explode(',', $formpeny->s_lr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sl-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sl normal-TS" id="sl-sld" name="slr[]" value="local_4" onchange="checkAllTS()" <?=in_array("local_4", explode(',', $formpeny->s_lr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sl-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sl-tdkuji" name="slr[]" value="local_5" <?=in_array("local_5", explode(',', $formpeny->s_lr) ) ? 'checked' : null ?> >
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
                                                    <input type="checkbox" class="custom-control-input option-sr normal-TS" id="sr-ok" name="slr[]" value="remote_1" onchange="checkAllTS()" <?=in_array("remote_1", explode(',', $formpeny->s_lr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sr-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sr-nok" name="slr[]" value="remote_2" <?=in_array("remote_2", explode(',', $formpeny->s_lr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sr-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sr normal-TS" id="sr-log" name="slr[]" value="remote_3" onchange="checkAllTS()" <?=in_array("remote_3", explode(',', $formpeny->s_lr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sr-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sr normal-TS" id="sr-sld" name="slr[]" value="remote_4" onchange="checkAllTS()" <?=in_array("remote_4", explode(',', $formpeny->s_lr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sr-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sr-tdkuji" name="slr[]" value="remote_5" <?=in_array("remote_5", explode(',', $formpeny->s_lr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sr-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">OCR Dis</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keySOCRD" onchange="normalOCRD()">
                                                    <label class="custom-control-label" for="keySOCRD">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-socrd normal-TS" id="socrd-ok" name="socr[]" value="ocrd_1" onchange="checkAllTS()" <?=in_array("ocrd_1", explode(',', $formpeny->s_ocr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="socrd-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="socrd-nok" name="socr[]" value="ocrd_2" <?=in_array("ocrd_2", explode(',', $formpeny->s_ocr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="socrd-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-socrd normal-TS" id="socrd-log" name="socr[]" value="ocrd_3" onchange="checkAllTS()" <?=in_array("ocrd_3", explode(',', $formpeny->s_ocr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="socrd-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-socrd normal-TS" id="socrd-sld" name="socr[]" value="ocrd_4" onchange="checkAllTS()" <?=in_array("ocrd_4", explode(',', $formpeny->s_ocr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="socrd-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="socrd-tdkuji" name="socr[]" value="ocrd_5" <?=in_array("ocrd_5", explode(',', $formpeny->s_ocr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="socrd-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">OCR App</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keySOCRA" onchange="normalSOCRA()">
                                                    <label class="custom-control-label" for="keySOCRA">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-socra normal-TS" id="socra-ok" name="socr[]" value="ocra_1" onchange="checkAllTS()" <?=in_array("ocra_1", explode(',', $formpeny->s_ocr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="socra-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="socra-nok" name="socr[]" value="ocra_2" <?=in_array("ocra_2", explode(',', $formpeny->s_ocr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="socra-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-socra normal-TS" id="socra-log" name="socr[]" value="ocra_3" onchange="checkAllTS()" <?=in_array("ocra_3", explode(',', $formpeny->s_ocr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="socra-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-socra normal-TS" id="socra-sld" name="socr[]" value="ocra_4" onchange="checkAllTS()" <?=in_array("ocra_4", explode(',', $formpeny->s_ocr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="socra-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="socra-tdkuji" name="socr[]" value="ocra_5" <?=in_array("ocra_5", explode(',', $formpeny->s_ocr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="socra-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">OCRI Dis</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keySOCRID" onchange="normalSOCRID()">
                                                    <label class="custom-control-label" for="keySOCRID">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-socrid normal-TS" id="socrid-ok" name="socri[]" value="ocrid_1" onchange="checkAllTS()" <?=in_array("ocrid_1", explode(',', $formpeny->s_ocri) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="socrid-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="socrid-nok" name="socri[]" value="ocrid_2" <?=in_array("ocrid_2", explode(',', $formpeny->s_ocri) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="socrid-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-socrid normal-TS" id="socrid-log" name="socri[]" value="ocrid_3" onchange="checkAllTS()" <?=in_array("ocrid_3", explode(',', $formpeny->s_ocri) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="socrid-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-socrid normal-TS" id="socrid-sld" name="socri[]" value="ocrid_4" onchange="checkAllTS()" <?=in_array("ocrid_4", explode(',', $formpeny->s_ocri) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="socrid-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="socrid-tdkuji" name="socri[]" value="ocrid_5" <?=in_array("ocrid_5", explode(',', $formpeny->s_ocri) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="socrid-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">OCRI App</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keySOCRIA" onchange="normalSOCRIA()">
                                                    <label class="custom-control-label" for="keySOCRIA">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-socria normal-TS" id="socria-ok" name="socri[]" value="ocria_1" onchange="checkAllTS()" <?=in_array("ocria_1", explode(',', $formpeny->s_ocri) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="socria-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="socria-nok" name="socri[]" value="ocria_2" <?=in_array("ocria_2", explode(',', $formpeny->s_ocri) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="socria-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-socria normal-TS" id="socria-log" name="socri[]" value="ocria_3" onchange="checkAllTS()" <?=in_array("ocria_3", explode(',', $formpeny->s_ocri) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="socria-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-socria normal-TS" id="socria-sld" name="socri[]" value="ocria_4" onchange="checkAllTS()" <?=in_array("ocria_1", explode(',', $formpeny->s_ocri) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="socria-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="socria-tdkuji" name="socri[]" value="ocria_5" <?=in_array("ocria_5", explode(',', $formpeny->s_ocri) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="socria-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">DGR Dis</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keySDGRD" onchange="normalSDGRD()">
                                                    <label class="custom-control-label" for="keySDGRD">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sdgrd normal-TS" id="sdgrd-ok" name="sdgr[]" value="dgrd_1" onchange="checkAllTS()" <?=in_array("dgrd_1", explode(',', $formpeny->s_dgr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sdgrd-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sdgrd-nok" name="sdgr[]" value="dgrd_2" <?=in_array("dgrd_2", explode(',', $formpeny->s_dgr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sdgrd-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sdgrd normal-TS" id="sdgrd-log" name="sdgr[]" value="dgrd_3" onchange="checkAllTS()" <?=in_array("dgrd_3", explode(',', $formpeny->s_dgr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sdgrd-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sdgrd normal-TS" id="sdgrd-sld" name="sdgr[]" value="dgrd_4" onchange="checkAllTS()" <?=in_array("dgrd_4", explode(',', $formpeny->s_dgr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sdgrd-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sdgrd-tdkuji" name="sdgr[]" value="dgrd_5" <?=in_array("dgrd_5", explode(',', $formpeny->s_dgr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sdgrd-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">DGR App</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keySDGRA" onchange="normalSDGRA()">
                                                    <label class="custom-control-label" for="keySDGRA">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sdgra normal-TS" id="sdgra-ok" name="sdgr[]" value="dgra_1" onchange="checkAllTS()" <?=in_array("dgra_1", explode(',', $formpeny->s_dgr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sdgra-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sdgra-nok" name="sdgr[]" value="dgra_2" <?=in_array("dgra_2", explode(',', $formpeny->s_dgr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sdgra-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sdgra normal-TS" id="sdgra-log" name="sdgr[]" value="dgra_3" onchange="checkAllTS()" <?=in_array("dgra_3", explode(',', $formpeny->s_dgr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sdgra-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sdgra normal-TS" id="sdgra-sld" name="sdgr[]" value="dgra_4" onchange="checkAllTS()" <?=in_array("dgra_4", explode(',', $formpeny->s_dgr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sdgra-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sdgra-tdkuji" name="sdgr[]" value="dgra_5" <?=in_array("dgra_5", explode(',', $formpeny->s_dgr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sdgra-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">CBTR Dis</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keySCBTRD" onchange="normalSCBTRD()">
                                                    <label class="custom-control-label" for="keySCBTRD">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-scbtrd normal-TS" id="scbtrd-ok" name="scbtr[]" value="scbtrd_1" onchange="checkAllTS()" <?=in_array("scbtrd_1", explode(',', $formpeny->s_cbtr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="scbtrd-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="scbtrd-nok" name="scbtr[]" value="scbtrd_2" <?=in_array("scbtrd_2", explode(',', $formpeny->s_cbtr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="scbtrd-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-scbtrd normal-TS" id="scbtrd-log" name="scbtr[]" value="scbtrd_3" onchange="checkAllTS()" <?=in_array("scbtrd_3", explode(',', $formpeny->s_cbtr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="scbtrd-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-scbtrd" id="scbtrd-sld" name="scbtr[]" value="scbtrd_4" onchange="checkAllTS()" <?=in_array("scbtrd_4", explode(',', $formpeny->s_cbtr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="scbtrd-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="scbtrd-tdkuji" name="scbtr[]" value="scbtrd_5" <?=in_array("scbtrd_5", explode(',', $formpeny->s_cbtr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="scbtrd-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">CBTR App</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keySCBTRA" onchange="normalSCBTRA()">
                                                    <label class="custom-control-label" for="keySCBTRA">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-scbtra normal-TS" id="scbtra-ok" name="scbtr[]" value="scbtra_1" onchange="checkAllTS()" <?=in_array("scbtra_1", explode(',', $formpeny->s_cbtr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="scbtra-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="scbtra-nok" name="scbtr[]" value="scbtra_2" <?=in_array("scbtra_2", explode(',', $formpeny->s_cbtr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="scbtra-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-scbtra normal-TS" id="scbtra-log" name="scbtr[]" value="scbtra_3" onchange="checkAllTS()" <?=in_array("scbtra_3", explode(',', $formpeny->s_cbtr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="scbtra-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-scbtra" id="scbtra-sld" name="scbtr[]" value="scbtra_4" onchange="checkAllTS()" <?=in_array("scbtra_4", explode(',', $formpeny->s_cbtr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="scbtra-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="scbtra-tdkuji" name="scbtr[]" value="scbtra_5" <?=in_array("scbtra_5", explode(',', $formpeny->s_cbtr) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="scbtra-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">AR Dis</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keySARD" onchange="normalSARD()">
                                                    <label class="custom-control-label" for="keySARD">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sard" id="sard-ok" name="sar[]" value="ard_1" onchange="checkAllTS()" <?=in_array("ard_1", explode(',', $formpeny->s_ar) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sard-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sard-nok" name="sar[]" value="ard_2" <?=in_array("ard_2", explode(',', $formpeny->s_ar) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sard-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sard" id="sard-log" name="sar[]" value="ard_3" onchange="checkAllTS()" <?=in_array("ard_3", explode(',', $formpeny->s_ar) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sard-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sard" id="sard-sld" name="sar[]" value="ard_4" onchange="checkAllTS()" <?=in_array("ard_4", explode(',', $formpeny->s_ar) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sard-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sard-tdkuji" name="sar[]" value="ard_5" <?=in_array("ard_5", explode(',', $formpeny->s_ar) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sard-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">AR App</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keySARA" onchange="normalSARA()">
                                                    <label class="custom-control-label" for="keySARA">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sara" id="sara-ok" name="sar[]" value="ara_1" onchange="checkAllTS()" <?=in_array("ara_1", explode(',', $formpeny->s_ar) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sara-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sara-nok" name="sar[]" value="ara_2" <?=in_array("ara_2", explode(',', $formpeny->s_ar) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sara-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sara" id="sara-log" name="sar[]" value="ara_3" onchange="checkAllTS()" <?=in_array("ara_3", explode(',', $formpeny->s_ar) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sara-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sara" id="sara-sld" name="sar[]" value="ara_4" onchange="checkAllTS()" <?=in_array("ara_4", explode(',', $formpeny->s_ar) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sara-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sara-tdkuji" name="sar[]" value="ara_5" <?=in_array("ara_5", explode(',', $formpeny->s_ar) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sara-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">ARU Dis</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keySARUD" onchange="normalSARUD()">
                                                    <label class="custom-control-label" for="keySARUD">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sarud" id="sarud-ok" name="saru[]" value="arud_1" onchange="checkAllTS()" <?=in_array("arud_1", explode(',', $formpeny->s_aru) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sarud-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sarud-nok" name="saru[]" value="arud_2" <?=in_array("arud_2", explode(',', $formpeny->s_aru) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sarud-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sarud" id="sarud-log" name="saru[]" value="arud_3" onchange="checkAllTS()" <?=in_array("arud_3", explode(',', $formpeny->s_aru) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sarud-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sarud" id="sarud-sld" name="saru[]" value="arud_4" onchange="checkAllTS()" <?=in_array("arud_4", explode(',', $formpeny->s_aru) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sarud-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sarud-tdkuji" name="saru[]" value="arud_5" <?=in_array("arud_5", explode(',', $formpeny->s_aru) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sarud-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">ARU App</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keySARUA" onchange="normalSARUA()">
                                                    <label class="custom-control-label" for="keySARUA">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sarua" id="sarua-ok" name="saru[]" value="arua_1" onchange="checkAllTS()" <?=in_array("arua_1", explode(',', $formpeny->s_aru) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sarua-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sarua-nok" name="saru[]" value="arua_2" <?=in_array("arua_2", explode(',', $formpeny->s_aru) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sarua-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sarua" id="sarua-log" name="saru[]" value="arua_3" onchange="checkAllTS()" <?=in_array("arua_3", explode(',', $formpeny->s_aru) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sarua-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sarua" id="sarua-sld" name="saru[]" value="arua_4" onchange="checkAllTS()" <?=in_array("arua_1", explode(',', $formpeny->s_aru) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sarua-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="sarua-tdkuji" name="saru[]" value="arua_5" <?=in_array("arua_5", explode(',', $formpeny->s_aru) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="sarua-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">TC Dis</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keySTCD" onchange="normalSTCD()">
                                                    <label class="custom-control-label" for="keySTCD">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-stcd" id="stcd-ok" name="stc[]" value="tcd_1" onchange="checkAllTS()" <?=in_array("tcd_1", explode(',', $formpeny->s_tc) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="stcd-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="stcd-nok" name="stc[]" value="tcd_2" <?=in_array("tcd_2", explode(',', $formpeny->s_tc) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="stcd-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-stcd" id="stcd-log" name="stc[]" value="tcd_3" onchange="checkAllTS()" <?=in_array("tcd_3", explode(',', $formpeny->s_tc) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="stcd-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-stcd" id="stcd-sld" name="stc[]" value="tcd_4" onchange="checkAllTS()" <?=in_array("tcd_4", explode(',', $formpeny->s_tc) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="stcd-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="stcd-tdkuji" name="stc[]" value="tcd_5" <?=in_array("tcd_5", explode(',', $formpeny->s_tc) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="stcd-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">TC App</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keySTCA" onchange="normalSTCA()">
                                                    <label class="custom-control-label" for="keySTCA">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-stca" id="scta-ok" name="stc[]" value="tca_1" onchange="checkAllTS()" <?=in_array("tca_1", explode(',', $formpeny->s_tc) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="scta-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="stca-nok" name="stc[]" value="tca_2" <?=in_array("tca_2", explode(',', $formpeny->s_tc) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="stca-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-stca" id="stca-log" name="stc[]" value="tca_3" onchange="checkAllTS()" <?=in_array("tca_3", explode(',', $formpeny->s_tc) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="stca-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-stca" id="stca-sld" name="stc[]" value="tca_4" onchange="checkAllTS()" <?=in_array("tca_4", explode(',', $formpeny->s_tc) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="stca-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="stca-tdkuji" name="stc[]" value="tca_5" <?=in_array("tca_5", explode(',', $formpeny->s_tc) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="stca-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="formtelecontrolpenyulang" role="tabpanel" aria-labelledby="formtelecontrolpenyulang-tab">
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">ALL NORMAL</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keyTC" onchange="normalTC()">
                                                    <label class="custom-control-label" for="keyTC">ALL NORMAL TELECONTROL</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">CB Open</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keyCCBO" onchange="normalCCBO()">
                                                    <label class="custom-control-label" for="keyCCBO">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ccbo normal-TC" id="ccbo-ok" name="ccb[]" value="cbctrl_op_1" onchange="checkAllTC()" <?=in_array("cbctrl_op_1", explode(',', $formpeny->c_cb) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="ccbo-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="ccbo-nok" name="ccb[]" value="cbctrl_op_2" <?=in_array("cbctrl_op_2", explode(',', $formpeny->c_cb) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="ccbo-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ccbo normal-TC" id="ccbo-log" name="ccb[]" value="cbctrl_op_3" onchange="checkAllTC()" <?=in_array("cbctrl_op_3", explode(',', $formpeny->c_cb) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="ccbo-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ccbo normal-TC" id="ccbo-sld" name="ccb[]" value="cbctrl_op_4" onchange="checkAllTC()" <?=in_array("cbctrl_op_4", explode(',', $formpeny->c_cb) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="ccbo-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="ccbo-tdkuji" name="ccb[]" value="cbctrl_op_5" <?=in_array("cbctrl_op_5", explode(',', $formpeny->c_cb) ) ? 'checked' : null ?> >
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
                                                    <input type="checkbox" class="custom-control-input option-ccbc normal-TC" id="ccbc-ok" name="ccb[]" value="cbctrl_cl_1" onchange="checkAllTC()" <?=in_array("cbctrl_cl_1", explode(',', $formpeny->c_cb) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="ccbc-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="ccbc-nok" name="ccb[]" value="cbctrl_cl_2" <?=in_array("cbctrl_cl_2", explode(',', $formpeny->c_cb) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="ccbc-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ccbc normal-TC" id="ccbc-log" name="ccb[]" value="cbctrl_cl_3" onchange="checkAllTC()" <?=in_array("cbctrl_cl_3", explode(',', $formpeny->c_cb) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="ccbc-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ccbc normal-TC" id="ccbc-sld" name="ccb[]" value="cbctrl_cl_4" onchange="checkAllTC()" <?=in_array("cbctrl_cl_4", explode(',', $formpeny->c_cb) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="ccbc-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="ccbc-tdkuji" name="ccb[]" value="cbctrl_cl_5" <?=in_array("cbctrl_cl_5", explode(',', $formpeny->c_cb) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="ccbc-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">ARU USE</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keyCARUUSE" onchange="normalCARUUSE()">
                                                    <label class="custom-control-label" for="keyCARUUSE">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-caruuse" id="caruuse-ok" name="caru[]" value="caru_1" onchange="checkAllTC()" <?=in_array("caru_1", explode(',', $formpeny->c_aru) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="caruuse-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="caruuse-nok" name="caru[]" value="caru_2" <?=in_array("caru_2", explode(',', $formpeny->c_aru) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="caruuse-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-caruuse" id="caruuse-log" name="caru[]" value="caru_3" onchange="checkAllTC()" <?=in_array("caru_3", explode(',', $formpeny->c_aru) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="caruuse-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-caruuse" id="caruuse-sld" name="caru[]" value="caru_4" onchange="checkAllTC()" <?=in_array("caru_4", explode(',', $formpeny->c_aru) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="caruuse-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="caruuse-tdkuji" name="caru[]" value="caru_5" <?=in_array("caru_5", explode(',', $formpeny->c_aru) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="caruuse-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">ARU UNUSE</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keyCARUUNUSE" onchange="normalCARUUNUSE()">
                                                    <label class="custom-control-label" for="keyCARUUNUSE">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-caruunuse" id="caruunuse-ok" name="caru[]" value="carun_1" onchange="checkAllTC()" <?=in_array("carun_1", explode(',', $formpeny->c_aru) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="caruunuse-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="caruunuse-nok" name="caru[]" value="carun_2" <?=in_array("carun_2", explode(',', $formpeny->c_aru) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="caruunuse-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-caruunuse" id="caruunuse-log" name="caru[]" value="carun_3" onchange="checkAllTC()" <?=in_array("carun_3", explode(',', $formpeny->c_aru) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="caruunuse-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-caruunuse" id="caruunuse-sld" name="caru[]" value="carun_4" onchange="checkAllTC()" <?=in_array("carun_4", explode(',', $formpeny->c_aru) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="caruunuse-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="caruunuse-tdkuji" name="caru[]" value="carun_5" <?=in_array("carun_5", explode(',', $formpeny->c_aru) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="caruunuse-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">RESET ON</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keyCRO" onchange="normalCRO()">
                                                    <label class="custom-control-label" for="keyCRO">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-cro normal-TC" id="cro-ok" name="crst[]" value="rrctrl_on_1" onchange="checkAllTC()" <?=in_array("rrctrl_on_1", explode(',', $formpeny->c_rst) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="cro-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="cro-nok" name="crst[]" value="rrctrl_on_2" <?=in_array("rrctrl_on_2", explode(',', $formpeny->c_rst) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="cro-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-cro normal-TC" id="cro-log" name="crst[]" value="rrctrl_on_3" onchange="checkAllTC()" <?=in_array("rrctrl_on_3", explode(',', $formpeny->c_rst) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="cro-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-cro normal-TC" id="cro-sld" name="crst[]" value="rrctrl_on_4" onchange="checkAllTC()" <?=in_array("rrctrl_on_4", explode(',', $formpeny->c_rst) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="cro-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="cro-tdkuji" name="crst[]" value="rrctrl_on_5" <?=in_array("rrctrl_on_5", explode(',', $formpeny->c_rst) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="cro-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">TC RAISER</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keyCTCR" onchange="normalCTCR()">
                                                    <label class="custom-control-label" for="keyCTCR">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ctcr" id="ctcr-ok" name="ctc[]" value="ctcr_1" onchange="checkAllTC()" <?=in_array("ctcr_1", explode(',', $formpeny->c_tc) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="ctcr-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="ctcr-nok" name="ctc[]" value="ctcr_2" <?=in_array("ctcr_2", explode(',', $formpeny->c_tc) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="ctcr-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ctcr" id="ctcr-log" name="ctc[]" value="ctcr_3" onchange="checkAllTC()" <?=in_array("ctcr_3", explode(',', $formpeny->c_tc) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="ctcr-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ctcr" id="ctcr-sld" name="ctc[]" value="ctcr_4" onchange="checkAllTC()" <?=in_array("ctcr_4", explode(',', $formpeny->c_tc) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="ctcr-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="ctcr-tdkuji" name="ctc[]" value="ctcr_5" <?=in_array("ctcr_5", explode(',', $formpeny->c_tc) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="ctcr-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">TC LOWER</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="keyCTCL" onchange="normalCTCL()">
                                                    <label class="custom-control-label" for="keyCTCL">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ctcl" id="ctcl-ok" name="ctc[]" value="ctcl_1" onchange="checkAllTC()" <?=in_array("ctcl_1", explode(',', $formpeny->c_tc) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="ctcl-ok">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="ctcl-nok" name="ctc[]" value="ctcl_2" <?=in_array("ctcl_2", explode(',', $formpeny->c_tc) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="ctcl-nok">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ctcl" id="ctcl-log" name="ctc[]" value="ctcl_3" onchange="checkAllTC()" <?=in_array("ctcl_3", explode(',', $formpeny->c_tc) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="ctcl-log">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ctcl" id="ctcl-sld" name="ctc[]" value="ctcl_4" onchange="checkAllTC()" <?=in_array("ctcl_4", explode(',', $formpeny->c_tc) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="ctcl-sld">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="ctcl-tdkuji" name="ctc[]" value="ctcl_5" <?=in_array("ctcl_5", explode(',', $formpeny->c_tc) ) ? 'checked' : null ?> >
                                                    <label class="custom-control-label" for="ctcl-tdkuji">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="formtelemeteringpenyulang" role="tabpanel" aria-labelledby="formtelemeteringpenyulang-tab">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Arus Phase R</label>
                                                    <input class="form-control" placeholder="IR RTU" value="<?=$formpeny->ir_rtu?>" name="ir_rtu" />
                                                    <input class="form-control" placeholder="IR Master" value="<?=$formpeny->ir_ms?>" name="ir_ms" />
                                                    <input class="form-control" placeholder="Scale" value="<?=$formpeny->ir_scale?>" name="ir_scale" />
                                                </div>
                                                <div class="form-group">
                                                    <label>Arus Phase S</label>
                                                    <input class="form-control" placeholder="IS RTU" value="<?=$formpeny->is_rtu?>" name="is_rtu" />
                                                    <input class="form-control" placeholder="IS Master" value="<?=$formpeny->is_ms?>" name="is_ms" />
                                                    <input class="form-control" placeholder="Scale" value="<?=$formpeny->is_scale?>" name="is_scale" />
                                                </div>
                                                <div class="form-group">
                                                    <label>Arus Phase T</label>
                                                    <input class="form-control" placeholder="IT RTU" value="<?=$formpeny->it_rtu?>" name="it_rtu" />
                                                    <input class="form-control" placeholder="IT Master" value="<?=$formpeny->it_ms?>" name="it_ms" />
                                                    <input class="form-control" placeholder="Scale" value="<?=$formpeny->it_scale?>" name="it_scale" />
                                                </div>	
                                                <div class="form-group">
                                                    <label>Daya (P)</label>
                                                    <input class="form-control" placeholder="Daya RTU" value="<?=$formpeny->p_rtu?>" name="p_rtu" />
                                                    <input class="form-control" placeholder="Daya Master" value="<?=$formpeny->p_ms?>" name="p_ms" />
                                                    <input class="form-control" placeholder="Scale" value="<?=$formpeny->p_scale?>" name="p_scale" />
                                                </div>      
                                                <div class="form-group">
                                                    <label>Tegangan</label>
                                                    <input class="form-control" placeholder="V RTU" value="<?=$formpeny->v_rtu?>" name="v_rtu" />
                                                    <input class="form-control" placeholder="V Master" value="<?=$formpeny->v_ms?>" name="v_ms" />
                                                    <input class="form-control" placeholder="Scale" value="<?=$formpeny->v_scale?>" name="v_scale" />
                                                </div>											                                      
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Arus Gangguan Phase R</label>
                                                    <input class="form-control" placeholder="FIR RTU" value="<?=$formpeny->fir_rtu?>" name="fir_rtu" />
                                                    <input class="form-control" placeholder="FIR Master" value="<?=$formpeny->fir_ms?>" name="fir_ms" />
                                                    <input class="form-control" placeholder="Scale" value="<?=$formpeny->fir_scale?>" name="fir_scale" />
                                                </div>
                                                <div class="form-group">
                                                    <label>Arus Gangguan Phase S</label>
                                                    <input class="form-control" placeholder="FIS RTU" value="<?=$formpeny->fis_rtu?>" name="fis_rtu" />
                                                    <input class="form-control" placeholder="FIS Master" value="<?=$formpeny->fis_ms?>" name="fis_ms" />
                                                    <input class="form-control" placeholder="Scale" value="<?=$formpeny->fis_scale?>" name="fis_scale" />
                                                </div>							
                                                <div class="form-group">
                                                    <label>Arus Gangguan Phase T</label>
                                                    <input class="form-control" placeholder="FIT RTU" value="<?=$formpeny->fit_rtu?>" name="fit_rtu" />
                                                    <input class="form-control" placeholder="FIT Master" value="<?=$formpeny->fit_ms?>" name="fit_ms" />
                                                    <input class="form-control" placeholder="Scale" value="<?=$formpeny->fit_scale?>" name="fit_scale" />
                                                </div>	
                                                <div class="form-group">
                                                    <label>Arus Gangguan Phase N</label>
                                                    <input class="form-control" placeholder="FIN RTU" value="<?=$formpeny->fin_rtu?>" name="fin_rtu" />
                                                    <input class="form-control" placeholder="FIN Master" value="<?=$formpeny->fin_ms?>" name="fin_ms" />
                                                    <input class="form-control" placeholder="Scale" value="<?=$formpeny->fin_scale?>" name="fin_scale" />
                                                </div>
                                                <div class="form-group">
                                                    <label>Frekuensi</label>
                                                    <input class="form-control" placeholder="F RTU" value="<?=$formpeny->f_rtu?>" name="f_rtu" />
                                                    <input class="form-control" placeholder="F Master" value="<?=$formpeny->f_ms?>" name="f_ms" />
                                                    <input class="form-control" placeholder="Scale" value="<?=$formpeny->f_scale?>" name="f_scale" />
                                                </div> 
                                            </div>
                                        </div>                                                
                                    </div>
                                    <div class="tab-pane fade" id="pickomisioningpenyulang" role="tabpanel" aria-labelledby="pickomisioningpenyulang-tab">
                                        <div class="form-group">
                                            <label>Jenis Komisioning</label>
                                            <select name="id_kompeny" class="form-control select2 select2-hidden-accessible" tabindex="-1" aria-hidden="true">
                                                <option value="" hidden></option>
                                                <?php foreach($komkp as $key => $value) : ?>
                                                    <option value="<?=$value->id_komkp?>" <?=$value->id_komkp === $formpeny->id_kompeny ? 'selected' : null?> ><?=$value->jenis_komkp?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>Pelaksana Master</label>
                                            <input type="text" name="nama_user" value="<?=$formpeny->nama_user?>" class="form-control" readonly>
                                        </div>
                                        <div class="form-group">
                                            <label>Pelaksana Master II</label>
                                            <select name="pelms[]" class="form-control select2" multiple>
                                                <option value="" hidden></option>
                                                <?php 
                                                    $getName = [];

                                                    foreach($picmaster as $key => $value) {
                                                        foreach(explode(",", $formpeny->id_pelms) as $id) {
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
                                            <label>Pelaksana Master RTU</label>
                                            <input type="text" value="<?=$formpeny->pelrtu?>" name="pelrtu" class="form-control text-uppercase">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Keterangan</label>
                            <textarea name="ketpeny" class="form-control text-uppercase" style="height: 155px;"><?=$formpeny->ketpeny?></textarea>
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

        function normalTS() {
            let checkbox = document.querySelectorAll('.normal-TS');
            let button = document.getElementById('keyTS');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
            checkAllTS();
        }

        function normalSCBO() {
            let checkbox = document.querySelectorAll('.option-scbo')
            let button = document.getElementById('keySCBO');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
            checkNormalTS();
        }

        function normalSCBC() {
            let checkbox = document.querySelectorAll('.option-scbc')
            let button = document.getElementById('keySCBC');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
            checkNormalTS();
        }

        function normalSL() {
            let checkbox = document.querySelectorAll('.option-sl')
            let button = document.getElementById('keySL');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
            checkNormalTS();
        }

        function normalSR() {
            let checkbox = document.querySelectorAll('.option-sr')
            let button = document.getElementById('keySR');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
            checkNormalTS();
        }

        function normalSOCRD() {
            let checkbox = document.querySelectorAll('.option-socrd')
            let button = document.getElementById('keySOCRD');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
            checkNormalTS();
        }

        function normalSOCRA() {
            let checkbox = document.querySelectorAll('.option-socra')
            let button = document.getElementById('keySOCRA');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
            checkNormalTS();
        }

        function normalSOCRID() {
            let checkbox = document.querySelectorAll('.option-socrid')
            let button = document.getElementById('keySOCRID');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
            checkNormalTS();
        }

        function normalSOCRIA() {
            let checkbox = document.querySelectorAll('.option-socria')
            let button = document.getElementById('keySOCRIA');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
            checkNormalTS();
        }

        function normalSDGRD() {
            let checkbox = document.querySelectorAll('.option-sdgrd')
            let button = document.getElementById('keySDGRD');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
            checkNormalTS();
        }

        function normalSDGRA() {
            let checkbox = document.querySelectorAll('.option-sdgra')
            let button = document.getElementById('keySDGRA');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
            checkNormalTS();
        }

        function normalSCBTRD() {
            let checkbox = document.querySelectorAll('.option-scbtrd')
            let button = document.getElementById('keySCBTRD');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
            checkNormalTS();
        }

        function normalSCBTRA() {
            let checkbox = document.querySelectorAll('.option-scbtra')
            let button = document.getElementById('keySCBTRA');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
            checkNormalTS();
        }

        function normalSARD() {
            let checkbox = document.querySelectorAll('.option-sard')
            let button = document.getElementById('keySARD');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
            checkNormalTS();
        }

        function normalSARA() {
            let checkbox = document.querySelectorAll('.option-sara')
            let button = document.getElementById('keySARA');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
            checkNormalTS();
        }

        function normalSARUD() {
            let checkbox = document.querySelectorAll('.option-sarud')
            let button = document.getElementById('keySARUD');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
            checkNormalTS();
        }

        function normalSARUA() {
            let checkbox = document.querySelectorAll('.option-sarua')
            let button = document.getElementById('keySARUA');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
            checkNormalTS();
        }

        function normalSTCD() {
            let checkbox = document.querySelectorAll('.option-stcd')
            let button = document.getElementById('keySTCD');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
            checkNormalTS();
        }

        function normalSTCA() {
            let checkbox = document.querySelectorAll('.option-stca')
            let button = document.getElementById('keySTCA');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
            checkNormalTS();
        }

        function normalTC() {
            let checkbox = document.querySelectorAll('.normal-TC');
            let button = document.getElementById('keyTC');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
            checkAllTC();
        }

        function normalCCBO() {
            let checkbox = document.querySelectorAll('.option-ccbo')
            let button = document.getElementById('keyCCBO');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
            checkNormalTC();
        }

        function normalCCBC() {
            let checkbox = document.querySelectorAll('.option-ccbc')
            let button = document.getElementById('keyCCBC');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
            checkNormalTC();
        }

        function normalCARUUSE() {
            let checkbox = document.querySelectorAll('.option-caruuse')
            let button = document.getElementById('keyCARUUSE');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
            checkNormalTC();
        }

        function normalCARUUNUSE() {
            let checkbox = document.querySelectorAll('.option-caruunuse')
            let button = document.getElementById('keyCARUUNUSE');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
            checkNormalTC();
        }

        function normalCRO() {
            let checkbox = document.querySelectorAll('.option-cro')
            let button = document.getElementById('keyCRO');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
            checkNormalTC();
        }

        function normalCTCR() {
            let checkbox = document.querySelectorAll('.option-ctcr')
            let button = document.getElementById('keyCTCR');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
            checkNormalTC();
        }

        function normalCTCL() {
            let checkbox = document.querySelectorAll('.option-ctcl')
            let button = document.getElementById('keyCTCL');
            for (let i = 0, n=checkbox.length; i<n; i++) {
                checkbox[i].checked = button.checked;
            }
            checkNormalTC();
        }

        function checkNormalTS() {
            let checkbox = document.querySelectorAll('.normal-TS');
            let button = document.getElementById('keyTS');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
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

        function checkSOCRD() {
            let checkbox = document.querySelectorAll('.option-socrd');
            let button = document.getElementById('keySOCRD');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }

        function checkSOCRA() {
            let checkbox = document.querySelectorAll('.option-socra');
            let button = document.getElementById('keySOCRA');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }

        function checkSOCRID() {
            let checkbox = document.querySelectorAll('.option-socrid');
            let button = document.getElementById('keySOCRID');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }

        function checkSOCRIA() {
            let checkbox = document.querySelectorAll('.option-socria');
            let button = document.getElementById('keySOCRIA');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }

        function checkSDGRD() {
            let checkbox = document.querySelectorAll('.option-sdgrd');
            let button = document.getElementById('keySDGRD');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }

        function checkSDGRA() {
            let checkbox = document.querySelectorAll('.option-sdgra');
            let button = document.getElementById('keySDGRA');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }

        function checkSCBTRD() {
            let checkbox = document.querySelectorAll('.option-scbtrd');
            let button = document.getElementById('keySCBTRD');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }

        function checkSCBTRA() {
            let checkbox = document.querySelectorAll('.option-scbtra');
            let button = document.getElementById('keySCBTRA');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }

        function checkSARD() {
            let checkbox = document.querySelectorAll('.option-sard');
            let button = document.getElementById('keySARD');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }

        function checkSARA() {
            let checkbox = document.querySelectorAll('.option-sara');
            let button = document.getElementById('keySARA');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }

        function checkSARUD() {
            let checkbox = document.querySelectorAll('.option-sarud');
            let button = document.getElementById('keySARUD');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }

        function checkSARUA() {
            let checkbox = document.querySelectorAll('.option-sarua');
            let button = document.getElementById('keySARUA');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }

        function checkSTCD() {
            let checkbox = document.querySelectorAll('.option-stcd');
            let button = document.getElementById('keySTCD');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }

        function checkSTCA() {
            let checkbox = document.querySelectorAll('.option-stca');
            let button = document.getElementById('keySTCA');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }

        function checkNormalTC() {
            let checkbox = document.querySelectorAll('.normal-TC');
            let button = document.getElementById('keyTC');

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

        function checkCARUUSE() {
            let checkbox = document.querySelectorAll('.option-caruuse');
            let button = document.getElementById('keyCARUUSE');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }

        function checkCARUUNUSE() {
            let checkbox = document.querySelectorAll('.option-caruunuse');
            let button = document.getElementById('keyCARUUNUSE');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }

        function checkCRO() {
            let checkbox = document.querySelectorAll('.option-cro');
            let button = document.getElementById('keyCRO');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }

        function checkCTCR() {
            let checkbox = document.querySelectorAll('.option-ctcr');
            let button = document.getElementById('keyCTCR');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }

        function checkCTCL() {
            let checkbox = document.querySelectorAll('.option-ctcl');
            let button = document.getElementById('keyCTCL');

            for (let i = 0, n=checkbox.length; i<n; i++) {
                if (!checkbox[i].checked) {
                    button.checked = false;
                    return;
                }
            }

            button.checked = true;
        }

        function checkAllTS() {
            checkNormalTS();
            checkSCBO();
            checkSCBC();
            checkSL();
            checkSR();
            checkSOCRD();
            checkSOCRA();
            checkSOCRID();
            checkSOCRIA();
            checkSDGRD();
            checkSDGRA();
            checkSCBTRD();
            checkSCBTRA();
            checkSARD();
            checkSARA();
            checkSARUD();
            checkSARUA();
            checkSTCD();
            checkSTCA();
        }

        function checkAllTC() {
            checkNormalTC();
            checkCCBO();
            checkCCBC();
            checkCARUUSE();
            checkCARUUNUSE();
            checkCRO();
            checkCTCR();
            checkCTCL();
        }

        $(document).ready( function () {
            checkAllTS();   
            checkAllTC();   
        });
        </script>
<?= $this->endSection() ?>