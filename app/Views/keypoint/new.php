<?= $this->extend('layout/template') ?>

<?= $this->section('title') ?>
	<title>Tambah Data Keypoint | Web Komisioning</title>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
	<section class="section">
		<div class="section-header">
            <div class="section-header-back">
                <a href="<?=site_url('keypoint')?>" class="btn"><i class="fas fa-arrow-left"></i></a>
			</div>
            <h1>Tambah Data Keypoint</h1>
		</div>
		<div class="section-body">
			<div class="card">
				<div class="card-header">
					<h4>Tambah Data Keypoint</h4>
				</div>
				<div class="card-body">
					<?php $errors = session()->getFlashdata('errors') ?>
                    <?php use CodeIgniter\I18n\Time; ?>
					<form action="<?=site_url('keypoint')?>" method="post" autocomplete="off">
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
                                                <input type="date" value="<?=date("Y-m-d")?>" name="tgl_komisioning" class="form-control <?=isset($errors['tgl_komisioning']) ? 'is-invalid' : null?>">
                                                <div class="invalid-feedback">
                                                    <?=isset($errors['tgl_komisioning']) ? $errors['tgl_komisioning'] : null ?>
                                                </div>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Media Komunikasi</label>
                                                <select name="id_medkom" class="form-control select2 select2-hidden-accessible <?=isset($errors['id_medkom']) ? 'is-invalid' : null?>" tabindex="-1" aria-hidden="true">
                                                    <option value="" hidden></option>
                                                    <?php foreach($medkom as $key => $value) : ?>
                                                        <option value="<?=$value->id_medkom?>"><?=$value->nama_medkom?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <div class="invalid-feedback">
                                                    <?=isset($errors['id_medkom']) ? $errors['id_medkom'] : null ?>
                                                </div>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Nama Keypoint</label>
                                                <input type="text" value="<?=old('nama_lbs')?>" name="nama_lbs" class="form-control text-uppercase <?=isset($errors['nama_lbs']) ? 'is-invalid' : null?>">
                                                <div class="invalid-feedback">
                                                    <?=isset($errors['nama_lbs']) ? $errors['nama_lbs'] : null ?>
                                                </div>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>IP Address/No. Kartu</label>
                                                <input type="text" value="<?=old('ip_kp')?>" name="ip_kp" class="form-control <?=isset($errors['ip_kp']) ? 'is-invalid' : null?>">
                                                <div class="invalid-feedback">
                                                    <?=isset($errors['ip_kp']) ? $errors['ip_kp'] : null ?>
                                                </div>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Merk RTU</label>
                                                <select name="id_merkrtu" class="form-control select2 select2-hidden-accessible <?=isset($errors['id_merkrtu']) ? 'is-invalid' : null?>" tabindex="-1" aria-hidden="true">
                                                    <option value="" hidden></option>
                                                    <?php foreach($merklbs as $key => $value) : ?>
                                                        <option value="<?=$value->id_merkrtu?>"><?=$value->nama_merklbs?></option>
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
                                                        <option value="<?=$value->id_gi?>"><?=$value->nama_gi?></option>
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
                                                        <option value="<?=$value->id_modem?>"><?=$value->nama_modem?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <div class="invalid-feedback">
                                                    <?=isset($errors['id_modem']) ? $errors['id_modem'] : null ?>
                                                </div>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Penyulang</label>
                                                <input type="text" value="<?=old('nama_peny')?>" name="nama_peny" class="form-control text-uppercase <?=isset($errors['nama_peny']) ? 'is-invalid' : null?>">
                                                <div class="invalid-feedback">
                                                    <?=isset($errors['nama_peny']) ? $errors['nama_peny'] : null ?>
                                                </div>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Protocol/RTU Address</label>
                                                <input type="text" value="<?=old('rtu_addrs')?>" name="rtu_addrs" class="form-control text-uppercase <?=isset($errors['rtu_addrs']) ? 'is-invalid' : null?>">
                                                <div class="invalid-feedback">
                                                    <?=isset($errors['rtu_addrs']) ? $errors['rtu_addrs'] : null ?>
                                                </div>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Sectoral</label>
                                                <select name="id_sec" class="form-control select2 select2-hidden-accessible <?=isset($errors['id_sec']) ? 'is-invalid' : null?>" tabindex="-1" aria-hidden="true">
                                                    <option value="" hidden></option>
                                                    <?php foreach($sectoral as $key => $value) : ?>
                                                        <option value="<?=$value->id_sec?>"><?=$value->nama_sec?></option>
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
                                                    <input type="checkbox" class="custom-control-input" id="NORMALSCBOPEN" onchange="selectAllOption(this, 'option-scbopen')">
                                                    <label class="custom-control-label" for="NORMALSCBOPEN">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-scbopen" id="OKSCBOPEN" name="scb[]" value="open_1" <?=in_array("open_1", explode(',', old('scb[]')) ) ? 'checked' : null ?> onchange="checkSelectAllOption('option-scbopen', document.getElementById('NORMALSCBOPEN'))">
                                                    <label class="custom-control-label" for="OKSCBOPEN">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="NOKSCBOPEN" name="scb[]" <?=in_array("open_2", explode(',', old('scb[]')) ) ? 'checked' : null ?> value="open_2">
                                                    <label class="custom-control-label" for="NOKSCBOPEN">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-scbopen" id="LOGSCBOPEN" name="scb[]" value="open_3" <?=in_array("open_3", explode(',', old('scb[]')) ) ? 'checked' : null ?> onchange="checkSelectAllOption('option-scbopen', document.getElementById('NORMALSCBOPEN'))">
                                                    <label class="custom-control-label" for="LOGSCBOPEN">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-scbopen" id="SLDSCBOPEN" name="scb[]" value="open_4" <?=in_array("open_4", explode(',', old('scb[]')) ) ? 'checked' : null ?> onchange="checkSelectAllOption('option-scbopen', document.getElementById('NORMALSCBOPEN'))">
                                                    <label class="custom-control-label" for="SLDSCBOPEN">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="TDK_UJISCBOPEN" name="scb[]" value="open_5" <?=in_array("open_2", explode(',', old('scb[]')) ) ? 'checked' : null ?>>
                                                    <label class="custom-control-label" for="TDK_UJISCBOPEN">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">CB Close</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="NORMALSCBCLOSE" onchange="selectAllOption(this, 'option-scbclose')">
                                                    <label class="custom-control-label" for="NORMALSCBCLOSE">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-scbclose" id="OKSCBCLOSE" name="scb[]" value="close_1" onchange="checkSelectAllOption('option-scbclose', document.getElementById('NORMALSCBCLOSE'))">
                                                    <label class="custom-control-label" for="OKSCBCLOSE">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="NOKSCBCLOSE" name="scb[]" value="close_2">
                                                    <label class="custom-control-label" for="NOKSCBCLOSE">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-scbclose" id="LOGSCBCLOSE" name="scb[]" value="close_3" onchange="checkSelectAllOption('option-scbclose', document.getElementById('NORMALSCBCLOSE'))">
                                                    <label class="custom-control-label" for="LOGSCBCLOSE">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-scbclose" id="SLDSCBCLOSE" name="scb[]" value="close_4" onchange="checkSelectAllOption('option-scbclose', document.getElementById('NORMALSCBCLOSE'))">
                                                    <label class="custom-control-label" for="SLDSCBCLOSE">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="TDK_UJISCBCLOSE" name="scb[]" value="close_5">
                                                    <label class="custom-control-label" for="TDK_UJISCBCLOSE">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">CB 2 Open</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="NORMALSCBOPEN2" onchange="selectAllOption(this, 'option-scbopen2')">
                                                    <label class="custom-control-label" for="NORMALSCBOPEN2">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-scbopen2" id="OKSCBOPEN2" name="scb2[]" value="open_1" onchange="checkSelectAllOption('option-scbopen2', document.getElementById('NORMALSCBOPEN2'))">
                                                    <label class="custom-control-label" for="OKSCBOPEN2">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="NOKSCBOPEN2" name="scb2[]" value="open_2">
                                                    <label class="custom-control-label" for="NOKSCBOPEN2">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-scbopen2" id="LOGSCBOPEN2" name="scb2[]" value="open_3" onchange="checkSelectAllOption('option-scbopen2', document.getElementById('NORMALSCBOPEN2'))">
                                                    <label class="custom-control-label" for="LOGSCBOPEN2">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-scbopen2" id="SLDSCBOPEN2" name="scb2[]" value="open_4" onchange="checkSelectAllOption('option-scbopen2', document.getElementById('NORMALSCBOPEN2'))">
                                                    <label class="custom-control-label" for="SLDSCBOPEN2">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="TDK_UJISCBOPEN2" name="scb2[]" value="open_5">
                                                    <label class="custom-control-label" for="TDK_UJISCBOPEN2">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">CB 2 Close</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="NORMALSCBCLOSE2" onchange="selectAllOption(this, 'option-scbclose2')">
                                                    <label class="custom-control-label" for="NORMALSCBCLOSE2">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-scbclose2" id="OKSCBCLOSE2" name="scb2[]" value="close_1" onchange="checkSelectAllOption('option-scbclose2', document.getElementById('NORMALSCBCLOSE2'))">
                                                    <label class="custom-control-label" for="OKSCBCLOSE2">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="NOKSCBCLOSE2" name="scb2[]" value="close_2">
                                                    <label class="custom-control-label" for="NOKSCBCLOSE2">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-scbclose2" id="LOGSCBCLOSE2" name="scb2[]" value="close_3" onchange="checkSelectAllOption('option-scbclose2', document.getElementById('NORMALSCBCLOSE2'))">
                                                    <label class="custom-control-label" for="LOGSCBCLOSE2">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-scbclose2" id="SLDSCBCLOSE2" name="scb2[]" value="close_4" onchange="checkSelectAllOption('option-scbclose2', document.getElementById('NORMALSCBCLOSE2'))">
                                                    <label class="custom-control-label" for="SLDSCBCLOSE2">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="TDK_UJISCBCLOSE2" name="scb2[]" value="close_5">
                                                    <label class="custom-control-label" for="TDK_UJISCBCLOSE2">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">Local</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="SLOCAL" onchange="selectAllOption(this, 'option-slocal')">
                                                    <label class="custom-control-label" for="SLOCAL">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-slocal" id="OKSLOCAL" name="slr[]" value="local_1" onchange="checkSelectAllOption('option-slocal', document.getElementById('SLOCAL'))">
                                                    <label class="custom-control-label" for="OKSLOCAL">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="NOKSLOCAL" name="slr[]" value="local_2">
                                                    <label class="custom-control-label" for="NOKSLOCAL">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-slocal" id="LOGSLOCAL" name="slr[]" value="local_3" onchange="checkSelectAllOption('option-slocal', document.getElementById('SLOCAL'))">
                                                    <label class="custom-control-label" for="LOGSLOCAL">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-slocal" id="SLDSLOCAL" name="slr[]" value="local_4" onchange="checkSelectAllOption('option-slocal', document.getElementById('SLOCAL'))">
                                                    <label class="custom-control-label" for="SLDSLOCAL">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="TDK_UJISLOCAL" name="slr[]" value="local_5">
                                                    <label class="custom-control-label" for="TDK_UJISLOCAL">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">Remote</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="SREMOTE" onchange="selectAllOption(this, 'option-sremote')">
                                                    <label class="custom-control-label" for="SREMOTE">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sremote" id="OKSREMOTE" name="slr[]" value="remote_1" onchange="checkSelectAllOption('option-sremote', document.getElementById('SREMOTE'))">
                                                    <label class="custom-control-label" for="OKSREMOTE">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="NOKSREMOTE" name="slr[]" value="remote_2">
                                                    <label class="custom-control-label" for="NOKSREMOTE">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sremote" id="LOGSREMOTE" name="slr[]" value="remote_3" onchange="checkSelectAllOption('option-sremote', document.getElementById('SREMOTE'))">
                                                    <label class="custom-control-label" for="LOGSREMOTE">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sremote" id="SLDSREMOTE" name="slr[]" value="remote_4" onchange="checkSelectAllOption('option-sremote', document.getElementById('SREMOTE'))">
                                                    <label class="custom-control-label" for="SLDSREMOTE">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="TDK_UJISREMOTE" name="slr[]" value="remote_5">
                                                    <label class="custom-control-label" for="TDK_UJISREMOTE">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">Door Open</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="SDOOROPEN" onchange="selectAllOption(this, 'option-sdooropen')">
                                                    <label class="custom-control-label" for="SDOOROPEN">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sdooropen" id="OKSDOOROPEN" name="sdoor[]" value="dropen_1" onchange="checkSelectAllOption('option-sdooropen', document.getElementById('SDOOROPEN'))">
                                                    <label class="custom-control-label" for="OKSDOOROPEN">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="NOKSDOOROPEN" name="sdoor[]" value="dropen_2">
                                                    <label class="custom-control-label" for="NOKSDOOROPEN">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sdooropen" id="LOGSDOOROPEN" name="sdoor[]" value="dropen_3" onchange="checkSelectAllOption('option-sdooropen', document.getElementById('SDOOROPEN'))">
                                                    <label class="custom-control-label" for="LOGSDOOROPEN">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sdooropen" id="SLDSDOOROPEN" name="sdoor[]" value="dropen_4" onchange="checkSelectAllOption('option-sdooropen', document.getElementById('SDOOROPEN'))">
                                                    <label class="custom-control-label" for="SLDSDOOROPEN">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="TDK_UJISDOOROPEN" name="sdoor[]" value="dropen_5">
                                                    <label class="custom-control-label" for="TDK_UJISDOOROPEN">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">Door Close</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="SDOORCLOSE" onchange="selectAllOption(this, 'option-sdoorclose')">
                                                    <label class="custom-control-label" for="SDOORCLOSE">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sdoorclose" id="OKSDOORCLOSE" name="sdoor[]" value="drclose_1" onchange="checkSelectAllOption('option-sdoorclose', document.getElementById('SDOORCLOSE'))">
                                                    <label class="custom-control-label" for="OKSDOORCLOSE">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="NOKSDOORCLOSE" name="sdoor[]" value="drclose_2">
                                                    <label class="custom-control-label" for="NOKSDOORCLOSE">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sdoorclose" id="LOGSDOORCLOSE" name="sdoor[]" value="drclose_3" onchange="checkSelectAllOption('option-sdoorclose', document.getElementById('SDOORCLOSE'))">
                                                    <label class="custom-control-label" for="LOGSDOORCLOSE">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sdoorclose" id="SLDSDOORCLOSE" name="sdoor[]" value="drclose_4" onchange="checkSelectAllOption('option-sdoorclose', document.getElementById('SDOORCLOSE'))">
                                                    <label class="custom-control-label" for="SLDSDOORCLOSE">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="TDK_UJISDOORCLOSE" name="sdoor[]" value="drclose_5">
                                                    <label class="custom-control-label" for="TDK_UJISDOORCLOSE">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">ACF Normal</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="SACFNORMAL" onchange="selectAllOption(this, 'option-sacfnormal')">
                                                    <label class="custom-control-label" for="SACFNORMAL">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sacfnormal" id="OKSACFNORMAL" name="sacf[]" value="acnrml_1" onchange="checkSelectAllOption('option-sacfnormal', document.getElementById('SACFNORMAL'))">
                                                    <label class="custom-control-label" for="OKSACFNORMAL">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="NOKSACFNORMAL" name="sacf[]" value="acnrml_2">
                                                    <label class="custom-control-label" for="NOKSACFNORMAL">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sacfnormal" id="LOGSACFNORMAL" name="sacf[]" value="acnrml_3" onchange="checkSelectAllOption('option-sacfnormal', document.getElementById('SACFNORMAL'))">
                                                    <label class="custom-control-label" for="LOGSACFNORMAL">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sacfnormal" id="SLDSACFNORMAL" name="sacf[]" value="acnrml_4" onchange="checkSelectAllOption('option-sacfnormal', document.getElementById('SACFNORMAL'))">
                                                    <label class="custom-control-label" for="SLDSACFNORMAL">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="TDK_UJISACFNORMAL" name="sacf[]" value="acnrml_5">
                                                    <label class="custom-control-label" for="TDK_UJISACFNORMAL">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">ACF Failed</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="SACFFAILED" onchange="selectAllOption(this, 'option-sacffailed')">
                                                    <label class="custom-control-label" for="SACFFAILED">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sacffailed" id="OKSACFFAILED" name="sacf[]" value="acfail_1" onchange="checkSelectAllOption('option-sacffailed', document.getElementById('SACFFAILED'))">
                                                    <label class="custom-control-label" for="OKSACFFAILED">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="NOKSACFFAILED" name="sacf[]" value="acfail_2">
                                                    <label class="custom-control-label" for="NOKSACFFAILED">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sacffailed" id="LOGSACFFAILED" name="sacf[]" value="acfail_3" onchange="checkSelectAllOption('option-sacffailed', document.getElementById('SACFFAILED'))">
                                                    <label class="custom-control-label" for="LOGSACFFAILED">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sacffailed" id="SLDSACFFAILED" name="sacf[]" value="acfail_4" onchange="checkSelectAllOption('option-sacffailed', document.getElementById('SACFFAILED'))">
                                                    <label class="custom-control-label" for="SLDSACFFAILED">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="TDK_UJISACFFAILED" name="sacf[]" value="acfail_5">
                                                    <label class="custom-control-label" for="TDK_UJISACFFAILED">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">DCD Normal</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="SDCDNORMAL" onchange="selectAllOption(this, 'option-sdcdnormal')">
                                                    <label class="custom-control-label" for="SDCDNORMAL">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sdcdnormal" id="OKSDCDNORMAL" name="sdcd[]" value="dcnrml_1" onchange="checkSelectAllOption('option-sdcdnormal', document.getElementById('SDCDNORMAL'))">
                                                    <label class="custom-control-label" for="OKSDCDNORMAL">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="NOKSDCDNORMAL" name="sdcd[]" value="dcnrml_2">
                                                    <label class="custom-control-label" for="NOKSDCDNORMAL">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sdcdnormal" id="LOGSDCDNORMAL" name="sdcd[]" value="dcnrml_3" onchange="checkSelectAllOption('option-sdcdnormal', document.getElementById('SDCDNORMAL'))">
                                                    <label class="custom-control-label" for="LOGSDCDNORMAL">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sdcdnormal" id="SLDSDCDNORMAL" name="sdcd[]" value="dcnrml_4" onchange="checkSelectAllOption('option-sdcdnormal', document.getElementById('SDCDNORMAL'))">
                                                    <label class="custom-control-label" for="SLDSDCDNORMAL">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="TDK_UJISDCDNORMAL" name="sdcd[]" value="dcnrml_5">
                                                    <label class="custom-control-label" for="TDK_UJISDCDNORMAL">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">DCD Failed</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="SDCDFAILED" onchange="selectAllOption(this, 'option-sdcdfailed')">
                                                    <label class="custom-control-label" for="SDCDFAILED">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sdcdfailed" id="OKSDCDFAILED" name="sdcd[]" value="dcfail_1" onchange="checkSelectAllOption('option-sdcdfailed', document.getElementById('SDCDFAILED'))">
                                                    <label class="custom-control-label" for="OKSDCDFAILED">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="NOKSDCDFAILED" name="sdcd[]" value="dcfail_2">
                                                    <label class="custom-control-label" for="NOKSDCDFAILED">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sdcdfailed" id="LOGSDCDFAILED" name="sdcd[]" value="dcfail_3" onchange="checkSelectAllOption('option-sdcdfailed', document.getElementById('SDCDFAILED'))">
                                                    <label class="custom-control-label" for="LOGSDCDFAILED">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sdcdfailed" id="SLDSDCDFAILED" name="sdcd[]" value="dcfail_4" onchange="checkSelectAllOption('option-sdcdfailed', document.getElementById('SDCDFAILED'))">
                                                    <label class="custom-control-label" for="SLDSDCDFAILED">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="TDK_UJISDCDFAILED" name="sdcd[]" value="dcfail_5">
                                                    <label class="custom-control-label" for="TDK_UJISDCDFAILED">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">DCF Normal</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="SDCFNORMAL" onchange="selectAllOption(this, 'option-sdcfnormal')">
                                                    <label class="custom-control-label" for="SDCFNORMAL">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sdcfnormal" id="OKSDCFNORMAL" name="sdcf[]" value="dcfnrml_1" onchange="checkSelectAllOption('option-sdcfnormal', document.getElementById('SDCFNORMAL'))">
                                                    <label class="custom-control-label" for="OKSDCFNORMAL">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="NOKSDCFNORMAL" name="sdcf[]" value="dcfnrml_2">
                                                    <label class="custom-control-label" for="NOKSDCFNORMAL">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sdcfnormal" id="LOGSDCFNORMAL" name="sdcf[]" value="dcfnrml_3" onchange="checkSelectAllOption('option-sdcfnormal', document.getElementById('SDCFNORMAL'))">
                                                    <label class="custom-control-label" for="LOGSDCFNORMAL">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sdcfnormal" id="SLDSDCFNORMAL" name="sdcf[]" value="dcfnrml_4" onchange="checkSelectAllOption('option-sdcfnormal', document.getElementById('SDCFNORMAL'))">
                                                    <label class="custom-control-label" for="SLDSDCFNORMAL">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="TDK_UJISDCFNORMAL" name="sdcf[]" value="dcfnrml_5">
                                                    <label class="custom-control-label" for="TDK_UJISDCFNORMAL">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">DCF Failed</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="SDCFFAILED" onchange="selectAllOption(this, 'option-sdcffailed')">
                                                    <label class="custom-control-label" for="SDCFFAILED">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sdcffailed" id="OKSDCFFAILED" name="sdcf[]" value="dcffail_1" onchange="checkSelectAllOption('option-sdcffailed', document.getElementById('SDCFFAILED'))">
                                                    <label class="custom-control-label" for="OKSDCFFAILED">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="NOKSDCFFAILED" name="sdcf[]" value="dcffail_2">
                                                    <label class="custom-control-label" for="NOKSDCFFAILED">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sdcffailed" id="LOGSDCFFAILED" name="sdcf[]" value="dcffail_3" onchange="checkSelectAllOption('option-sdcffailed', document.getElementById('SDCFFAILED'))">
                                                    <label class="custom-control-label" for="LOGSDCFFAILED">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sdcffailed" id="SLDSDCFFAILED" name="sdcf[]" value="dcffail_4" onchange="checkSelectAllOption('option-sdcffailed', document.getElementById('SDCFFAILED'))">
                                                    <label class="custom-control-label" for="SLDSDCFFAILED">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="TDK_UJISDCFFAILED" name="sdcf[]" value="dcffail_5">
                                                    <label class="custom-control-label" for="TDK_UJISDCFFAILED">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">HLT OFF</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="SHLTOFF" onchange="selectAllOption(this, 'option-shltoff')">
                                                    <label class="custom-control-label" for="SHLTOFF">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-shltoff" id="OKSHLTOFF" name="shlt[]" value="hltoff_1" onchange="checkSelectAllOption('option-shltoff', document.getElementById('SHLTOFF'))">
                                                    <label class="custom-control-label" for="OKSHLTOFF">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="NOKSHLTOFF" name="shlt[]" value="hltoff_2">
                                                    <label class="custom-control-label" for="NOKSHLTOFF">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-shltoff" id="LOGSHLTOFF" name="shlt[]" value="hltoff_3" onchange="checkSelectAllOption('option-shltoff', document.getElementById('SHLTOFF'))">
                                                    <label class="custom-control-label" for="LOGSHLTOFF">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-shltoff" id="SLDSHLTOFF" name="shlt[]" value="hltoff_4" onchange="checkSelectAllOption('option-shltoff', document.getElementById('SHLTOFF'))">
                                                    <label class="custom-control-label" for="SLDSHLTOFF">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="TDK_UJISHLTOFF" name="shlt[]" value="hltoff_5">
                                                    <label class="custom-control-label" for="TDK_UJISHLTOFF">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">HLT ON</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="SHLTON" onchange="selectAllOption(this, 'option-shlton')">
                                                    <label class="custom-control-label" for="SHLTON">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-shlton" id="OKSHLTON" name="shlt[]" value="hlton_1" onchange="checkSelectAllOption('option-shlton', document.getElementById('SHLTON'))">
                                                    <label class="custom-control-label" for="OKSHLTON">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="NOKSHLTON" name="shlt[]" value="hlton_2">
                                                    <label class="custom-control-label" for="NOKSHLTON">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-shlton" id="LOGSHLTON" name="shlt[]" value="hlton_3" onchange="checkSelectAllOption('option-shlton', document.getElementById('SHLTON'))">
                                                    <label class="custom-control-label" for="LOGSHLTON">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-shlton" id="SLDSHLTON" name="shlt[]" value="hlton_4" onchange="checkSelectAllOption('option-shlton', document.getElementById('SHLTON'))">
                                                    <label class="custom-control-label" for="SLDSHLTON">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="TDK_UJISHLTON" name="shlt[]" value="hlton_5">
                                                    <label class="custom-control-label" for="TDK_UJISHLTON">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">SF6 Normal</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="SSF6NORMAL" onchange="selectAllOption(this, 'option-ssf6normal')">
                                                    <label class="custom-control-label" for="SSF6NORMAL">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ssf6normal" id="OKSSF6NORMAL" name="ssf6[]" value="sf6nrml_1" onchange="checkSelectAllOption('option-ssf6normal', document.getElementById('SSF6NORMAL'))">
                                                    <label class="custom-control-label" for="OKSSF6NORMAL">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="NOKSSF6NORMAL" name="ssf6[]" value="sf6nrml_2">
                                                    <label class="custom-control-label" for="NOKSSF6NORMAL">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ssf6normal" id="LOGSSF6NORMAL" name="ssf6[]" value="sf6nrml_3" onchange="checkSelectAllOption('option-ssf6normal', document.getElementById('SSF6NORMAL'))">
                                                    <label class="custom-control-label" for="LOGSSF6NORMAL">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ssf6normal" id="SLDSSF6NORMAL" name="ssf6[]" value="sf6nrml_4" onchange="checkSelectAllOption('option-ssf6normal', document.getElementById('SSF6NORMAL'))">
                                                    <label class="custom-control-label" for="SLDSSF6NORMAL">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="TDK_UJISSF6NORMAL" name="ssf6[]" value="sf6nrml_5">
                                                    <label class="custom-control-label" for="TDK_UJISSF6NORMAL">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">SF6 Failed</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="SSF6FAILED" onchange="selectAllOption(this, 'option-ssf6failed')">
                                                    <label class="custom-control-label" for="SSF6FAILED">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ssf6failed" id="OKSSF6FAILED" name="ssf6[]" value="sf6fail_1" onchange="checkSelectAllOption('option-ssf6failed', document.getElementById('SSF6FAILED'))">
                                                    <label class="custom-control-label" for="OKSSF6FAILED">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="NOKSSF6FAILED" name="ssf6[]" value="sf6fail_2">
                                                    <label class="custom-control-label" for="NOKSSF6FAILED">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ssf6failed" id="LOGSSF6FAILED" name="ssf6[]" value="sf6fail_3" onchange="checkSelectAllOption('option-ssf6failed', document.getElementById('SSF6FAILED'))">
                                                    <label class="custom-control-label" for="LOGSSF6FAILED">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ssf6failed" id="SLDSSF6FAILED" name="ssf6[]" value="sf6fail_4" onchange="checkSelectAllOption('option-ssf6failed', document.getElementById('SSF6FAILED'))">
                                                    <label class="custom-control-label" for="SLDSSF6FAILED">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="TDK_UJISSF6FAILED" name="ssf6[]" value="sf6fail_5">
                                                    <label class="custom-control-label" for="TDK_UJISSF6FAILED">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">FIR Normal</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="SFIRNORMAL" onchange="selectAllOption(this, 'option-sfirnormal')">
                                                    <label class="custom-control-label" for="SFIRNORMAL">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfirnormal" id="OKSFIRNORMAL" name="sfir[]" value="firnrml_1" onchange="checkSelectAllOption('option-sfirnormal', document.getElementById('SFIRNORMAL'))">
                                                    <label class="custom-control-label" for="OKSFIRNORMAL">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="NOKSFIRNORMAL" name="sfir[]" value="firnrml_2">
                                                    <label class="custom-control-label" for="NOKSFIRNORMAL">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfirnormal" id="LOGSFIRNORMAL" name="sfir[]" value="firnrml_3" onchange="checkSelectAllOption('option-sfirnormal', document.getElementById('SFIRNORMAL'))">
                                                    <label class="custom-control-label" for="LOGSFIRNORMAL">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfirnormal" id="SLDSFIRNORMAL" name="sfir[]" value="firnrml_4" onchange="checkSelectAllOption('option-sfirnormal', document.getElementById('SFIRNORMAL'))">
                                                    <label class="custom-control-label" for="SLDSFIRNORMAL">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="TDK_UJISFIRNORMAL" name="sfir[]" value="firnrml_5">
                                                    <label class="custom-control-label" for="TDK_UJISFIRNORMAL">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">FIR Failed</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="SFIRFAILED" onchange="selectAllOption(this, 'option-sfirfailed')">
                                                    <label class="custom-control-label" for="SFIRFAILED">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfirfailed" id="OKSFIRFAILED" name="sfir[]" value="firfail_1" onchange="checkSelectAllOption('option-sfirfailed', document.getElementById('SFIRFAILED'))">
                                                    <label class="custom-control-label" for="OKSFIRFAILED">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="NOKSFIRFAILED" name="sfir[]" value="firfail_2">
                                                    <label class="custom-control-label" for="NOKSFIRFAILED">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfirfailed" id="LOGSFIRFAILED" name="sfir[]" value="firfail_3" onchange="checkSelectAllOption('option-sfirfailed', document.getElementById('SFIRFAILED'))">
                                                    <label class="custom-control-label" for="LOGSFIRFAILED">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfirfailed" id="SLDSFIRFAILED" name="sfir[]" value="firfail_4" onchange="checkSelectAllOption('option-sfirfailed', document.getElementById('SFIRFAILED'))">
                                                    <label class="custom-control-label" for="SLDSFIRFAILED">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="TDK_UJISFIRFAILED" name="sfir[]" value="firfail_5">
                                                    <label class="custom-control-label" for="TDK_UJISFIRFAILED">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">FIS Normal</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="SFISNORMAL" onchange="selectAllOption(this, 'option-sfisnormal')">
                                                    <label class="custom-control-label" for="SFISNORMAL">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfisnormal" id="OKSFISNORMAL" name="sfis[]" value="fisnrml_1" onchange="checkSelectAllOption('option-sfisnormal', document.getElementById('SFISNORMAL'))">
                                                    <label class="custom-control-label" for="OKSFISNORMAL">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="NOKSFISNORMAL" name="sfis[]" value="fisnrml_2">
                                                    <label class="custom-control-label" for="NOKSFISNORMAL">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfisnormal" id="LOGSFISNORMAL" name="sfis[]" value="fisnrml_3" onchange="checkSelectAllOption('option-sfisnormal', document.getElementById('SFISNORMAL'))">
                                                    <label class="custom-control-label" for="LOGSFISNORMAL">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfisnormal" id="SLDSFISNORMAL" name="sfis[]" value="fisnrml_4" onchange="checkSelectAllOption('option-sfisnormal', document.getElementById('SFISNORMAL'))">
                                                    <label class="custom-control-label" for="SLDSFISNORMAL">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="TDK_UJISFISNORMAL" name="sfis[]" value="fisnrml_5">
                                                    <label class="custom-control-label" for="TDK_UJISFISNORMAL">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">FIS Failed</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="SFISFAILED" onchange="selectAllOption(this, 'option-sfisfailed')">
                                                    <label class="custom-control-label" for="SFISFAILED">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfisfailed" id="OKSFISFAILED" name="sfis[]" value="fisfail_1" onchange="checkSelectAllOption('option-sfisfailed', document.getElementById('SFISFAILED'))">
                                                    <label class="custom-control-label" for="OKSFISFAILED">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="NOKSFISFAILED" name="sfis[]" value="fisfail_2">
                                                    <label class="custom-control-label" for="NOKSFISFAILED">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfisfailed" id="LOGSFISFAILED" name="sfis[]" value="fisfail_3" onchange="checkSelectAllOption('option-sfisfailed', document.getElementById('SFISFAILED'))">
                                                    <label class="custom-control-label" for="LOGSFISFAILED">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfisfailed" id="SLDSFISFAILED" name="sfis[]" value="fisfail_4" onchange="checkSelectAllOption('option-sfisfailed', document.getElementById('SFISFAILED'))">
                                                    <label class="custom-control-label" for="SLDSFISFAILED">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="TDK_UJISFISFAILED" name="sfis[]" value="fisfail_5">
                                                    <label class="custom-control-label" for="TDK_UJISFISFAILED">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">FIT Normal</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="SFITNORMAL" onchange="selectAllOption(this, 'option-sfitnormal')">
                                                    <label class="custom-control-label" for="SFITNORMAL">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfitnormal" id="OKSFITNORMAL" name="sfit[]" value="fitnrml_1" onchange="checkSelectAllOption('option-sfitnormal', document.getElementById('SFITNORMAL'))">
                                                    <label class="custom-control-label" for="OKSFITNORMAL">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="NOKSFITNORMAL" name="sfit[]" value="fitnrml_2">
                                                    <label class="custom-control-label" for="NOKSFITNORMAL">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfitnormal" id="LOGSFITNORMAL" name="sfit[]" value="fitnrml_3" onchange="checkSelectAllOption('option-sfitnormal', document.getElementById('SFITNORMAL'))">
                                                    <label class="custom-control-label" for="LOGSFITNORMAL">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfitnormal" id="SLDSFITNORMAL" name="sfit[]" value="fitnrml_4" onchange="checkSelectAllOption('option-sfitnormal', document.getElementById('SFITNORMAL'))">
                                                    <label class="custom-control-label" for="SLDSFITNORMAL">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="TDK_UJISFITNORMAL" name="sfit[]" value="fitnrml_5">
                                                    <label class="custom-control-label" for="TDK_UJISFITNORMAL">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">FIT Failed</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="SFITFAILED" onchange="selectAllOption(this, 'option-sfitfailed')">
                                                    <label class="custom-control-label" for="SFITFAILED">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfitfailed" id="OKSFITFAILED" name="sfit[]" value="fitfail_1" onchange="checkSelectAllOption('option-sfitfailed', document.getElementById('SFITFAILED'))">
                                                    <label class="custom-control-label" for="OKSFITFAILED">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="NOKSFITFAILED" name="sfit[]" value="fitfail_2">
                                                    <label class="custom-control-label" for="NOKSFITFAILED">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfitfailed" id="LOGSFITFAILED" name="sfit[]" value="fitfail_3" onchange="checkSelectAllOption('option-sfitfailed', document.getElementById('SFITFAILED'))">
                                                    <label class="custom-control-label" for="LOGSFITFAILED">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfitfailed" id="SLDSFITFAILED" name="sfit[]" value="fitfail_4" onchange="checkSelectAllOption('option-sfitfailed', document.getElementById('SFITFAILED'))">
                                                    <label class="custom-control-label" for="SLDSFITFAILED">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="TDK_UJISFITFAILED" name="sfit[]" value="fitfail_5">
                                                    <label class="custom-control-label" for="TDK_UJISFITFAILED">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">FIN Normal</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="SFINNORMAL" onchange="selectAllOption(this, 'option-sfinnormal')">
                                                    <label class="custom-control-label" for="SFINNORMAL">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfinnormal" id="OKSFINNORMAL" name="sfin[]" value="finnrml_1" onchange="checkSelectAllOption('option-sfinnormal', document.getElementById('SFINNORMAL'))">
                                                    <label class="custom-control-label" for="OKSFINNORMAL">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="NOKSFINNORMAL" name="sfin[]" value="finnrml_2">
                                                    <label class="custom-control-label" for="NOKSFINNORMAL">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfinnormal" id="LOGSFINNORMAL" name="sfin[]" value="finnrml_3" onchange="checkSelectAllOption('option-sfinnormal', document.getElementById('SFINNORMAL'))">
                                                    <label class="custom-control-label" for="LOGSFINNORMAL">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfinnormal" id="SLDSFINNORMAL" name="sfin[]" value="finnrml_4" onchange="checkSelectAllOption('option-sfinnormal', document.getElementById('SFINNORMAL'))">
                                                    <label class="custom-control-label" for="SLDSFINNORMAL">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="TDK_UJISFINNORMAL" name="sfin[]" value="finnrml_5">
                                                    <label class="custom-control-label" for="TDK_UJISFINNORMAL">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">FIN Failed</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="SFINFAILED" onchange="selectAllOption(this, 'option-sfinfailed')">
                                                    <label class="custom-control-label" for="SFINFAILED">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfinfailed" id="OKSFINFAILED" name="sfin[]" value="finfail_1" onchange="checkSelectAllOption('option-sfinfailed', document.getElementById('SFINFAILED'))">
                                                    <label class="custom-control-label" for="OKSFINFAILED">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="NOKSFINFAILED" name="sfin[]" value="finfail_2">
                                                    <label class="custom-control-label" for="NOKSFINFAILED">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfinfailed" id="LOGSFINFAILED" name="sfin[]" value="finfail_3" onchange="checkSelectAllOption('option-sfinfailed', document.getElementById('SFINFAILED'))">
                                                    <label class="custom-control-label" for="LOGSFINFAILED">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-sfinfailed" id="SLDSFINFAILED" name="sfin[]" value="finfail_4" onchange="checkSelectAllOption('option-sfinfailed', document.getElementById('SFINFAILED'))">
                                                    <label class="custom-control-label" for="SLDSFINFAILED">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="TDK_UJISFINFAILED" name="sfin[]" value="finfail_5">
                                                    <label class="custom-control-label" for="TDK_UJISFINFAILED">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">COMF Normal</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="OKSCOMFNORMAL" name="scomf[]" value="comf_nrml_1">
                                                    <label class="custom-control-label" for="OKSCOMFNORMAL">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="NOKSCOMFNORMAL" name="scomf[]" value="comf_nrml_2">
                                                    <label class="custom-control-label" for="NOKSCOMFNORMAL">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="TDK_ADASCOMFNORMAL" name="scomf[]" value="comf_nrml_5">
                                                    <label class="custom-control-label" for="TDK_ADASCOMFNORMAL">TDK ADA</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">LRUF Normal</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="OKSLRUFNORMAL" name="slruf[]" value="lruf_nrml_1">
                                                    <label class="custom-control-label" for="OKSLRUFNORMAL">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="NOKSLRUFNORMAL" name="slruf[]" value="lruf_nrml_2">
                                                    <label class="custom-control-label" for="NOKSLRUFNORMAL">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="TDK_ADASLRUFNORMAL" name="slruf[]" value="lruf_nrml_5">
                                                    <label class="custom-control-label" for="TDK_ADASLRUFNORMAL">TDK ADA</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="formtelecontrolkeypoint" role="tabpanel" aria-labelledby="formtelecontrolkeypoint-tab">
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">CB Open</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="NORMALCCBOPEN" onchange="selectAllOption(this, 'option-ccbopen')">
                                                    <label class="custom-control-label" for="NORMALCCBOPEN">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ccbopen" id="OKCCBOPEN" name="ccb[]" value="cbctrl_op_1" onchange="checkSelectAllOption('option-ccbopen', document.getElementById('NORMALCCBOPEN'))">
                                                    <label class="custom-control-label" for="OKCCBOPEN">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="NOKCCBOPEN" name="ccb[]" value="cbctrl_op_2">
                                                    <label class="custom-control-label" for="NOKCCBOPEN">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ccbopen" id="LOGCCBOPEN" name="ccb[]" value="cbctrl_op_3" onchange="checkSelectAllOption('option-ccbopen', document.getElementById('NORMALCCBOPEN'))">
                                                    <label class="custom-control-label" for="LOGCCBOPEN">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ccbopen" id="SLDCCBOPEN" name="ccb[]" value="cbctrl_op_4" onchange="checkSelectAllOption('option-ccbopen', document.getElementById('NORMALCCBOPEN'))">
                                                    <label class="custom-control-label" for="SLDCCBOPEN">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="TDK_UJICCBOPEN" name="ccb[]" value="cbctrl_op_5">
                                                    <label class="custom-control-label" for="TDK_UJICCBOPEN">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">CB Close</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="NORMALCCBCLOSE" onchange="selectAllOption(this, 'option-ccbclose')">
                                                    <label class="custom-control-label" for="NORMALCCBCLOSE">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ccbclose" id="OKCCBCLOSE" name="ccb[]" value="cbctrl_cl_1" onchange="checkSelectAllOption('option-ccbclose', document.getElementById('NORMALCCBCLOSE'))">
                                                    <label class="custom-control-label" for="OKCCBCLOSE">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="NOKCCBCLOSE" name="ccb[]" value="cbctrl_cl_2">
                                                    <label class="custom-control-label" for="NOKCCBCLOSE">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ccbclose" id="LOGCCBCLOSE" name="ccb[]" value="cbctrl_cl_3" onchange="checkSelectAllOption('option-ccbclose', document.getElementById('NORMALCCBCLOSE'))">
                                                    <label class="custom-control-label" for="LOGCCBCLOSE">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ccbclose" id="SLDCCBCLOSE" name="ccb[]" value="cbctrl_cl_4" onchange="checkSelectAllOption('option-ccbclose', document.getElementById('NORMALCCBCLOSE'))">
                                                    <label class="custom-control-label" for="SLDCCBCLOSE">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="TDK_UJICCBCLOSE" name="ccb[]" value="cbctrl_cl_5">
                                                    <label class="custom-control-label" for="TDK_UJICCBCLOSE">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">CB 2 Open</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="NORMALCCBOPEN2" onchange="selectAllOption(this, 'option-ccbopen2')">
                                                    <label class="custom-control-label" for="NORMALCCBOPEN2">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ccbopen2" id="OKCCBOPEN2" name="ccb2[]" value="cbctrl2_op_1" onchange="checkSelectAllOption('option-ccbopen2', document.getElementById('NORMALCCBOPEN2'))">
                                                    <label class="custom-control-label" for="OKCCBOPEN2">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="NOKCCBOPEN2" name="ccb2[]" value="cbctrl2_op_2">
                                                    <label class="custom-control-label" for="NOKCCBOPEN2">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ccbopen2" id="LOGCCBOPEN2" name="ccb2[]" value="cbctrl2_op_3" onchange="checkSelectAllOption('option-ccbopen2', document.getElementById('NORMALCCBOPEN2'))">
                                                    <label class="custom-control-label" for="LOGCCBOPEN2">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ccbopen2" id="SLDCCBOPEN2" name="ccb2[]" value="cbctrl2_op_4" onchange="checkSelectAllOption('option-ccbopen2', document.getElementById('NORMALCCBOPEN2'))">
                                                    <label class="custom-control-label" for="SLDCCBOPEN2">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="TDK_UJICCBOPEN2" name="ccb2[]" value="cbctrl2_op_5">
                                                    <label class="custom-control-label" for="TDK_UJICCBOPEN2">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">CB 2 Close</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="NORMALCCBCLOSE2" onchange="selectAllOption(this, 'option-ccbclose2')">
                                                    <label class="custom-control-label" for="NORMALCCBCLOSE2">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ccbclose2" id="OKCCBCLOSE2" name="ccb2[]" value="cbctrl2_cl_1" onchange="checkSelectAllOption('option-ccbclose2', document.getElementById('NORMALCCBCLOSE2'))">
                                                    <label class="custom-control-label" for="OKCCBCLOSE2">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="NOKCCBCLOSE2" name="ccb2[]" value="cbctrl2_cl_2">
                                                    <label class="custom-control-label" for="NOKCCBCLOSE2">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ccbclose2" id="LOGCCBCLOSE2" name="ccb2[]" value="cbctrl2_cl_3" onchange="checkSelectAllOption('option-ccbclose2', document.getElementById('NORMALCCBCLOSE2'))">
                                                    <label class="custom-control-label" for="LOGCCBCLOSE2">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-ccbclose2" id="SLDCCBCLOSE2" name="ccb2[]" value="cbctrl2_cl_4" onchange="checkSelectAllOption('option-ccbclose2', document.getElementById('NORMALCCBCLOSE2'))">
                                                    <label class="custom-control-label" for="SLDCCBCLOSE2">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="TDK_UJICCBCLOSE2" name="ccb2[]" value="cbctrl2_cl_5">
                                                    <label class="custom-control-label" for="TDK_UJICCBCLOSE2">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">HLT OFF</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="CHLTOFF" onchange="selectAllOption(this, 'option-chltoff')">
                                                    <label class="custom-control-label" for="CHLTOFF">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-chltoff" id="OKCHLTOFF" name="chlt[]" value="hltctrl_off_1" onchange="checkSelectAllOption('option-chltoff', document.getElementById('CHLTOFF'))">
                                                    <label class="custom-control-label" for="OKCHLTOFF">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="NOKCHLTOFF" name="chlt[]" value="hltctrl_off_2">
                                                    <label class="custom-control-label" for="NOKCHLTOFF">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-chltoff" id="LOGCHLTOFF" name="chlt[]" value="hltctrl_off_3" onchange="checkSelectAllOption('option-chltoff', document.getElementById('CHLTOFF'))">
                                                    <label class="custom-control-label" for="LOGCHLTOFF">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-chltoff" id="SLDCHLTOFF" name="chlt[]" value="hltctrl_off_4" onchange="checkSelectAllOption('option-chltoff', document.getElementById('CHLTOFF'))">
                                                    <label class="custom-control-label" for="SLDCHLTOFF">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="TDK_UJICHLTOFF" name="chlt[]" value="hltctrl_off_5">
                                                    <label class="custom-control-label" for="TDK_UJICHLTOFF">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">HLT ON</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="CHLTON" onchange="selectAllOption(this, 'option-chlton')">
                                                    <label class="custom-control-label" for="CHLTON">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-chlton" id="OKCHLTON" name="chlt[]" value="hltctrl_on_1" onchange="checkSelectAllOption('option-chlton', document.getElementById('CHLTON'))">
                                                    <label class="custom-control-label" for="OKCHLTON">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="NOKCHLTON" name="chlt[]" value="hltctrl_on_2">
                                                    <label class="custom-control-label" for="NOKCHLTON">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-chlton" id="LOGCHLTON" name="chlt[]" value="hltctrl_on_3" onchange="checkSelectAllOption('option-chlton', document.getElementById('CHLTON'))">
                                                    <label class="custom-control-label" for="LOGCHLTON">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-chlton" id="SLDCHLTON" name="chlt[]" value="hltctrl_on_4" onchange="checkSelectAllOption('option-chlton', document.getElementById('CHLTON'))">
                                                    <label class="custom-control-label" for="SLDCHLTON">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="TDK_UJICHLTON" name="chlt[]" value="hltctrl_on_5">
                                                    <label class="custom-control-label" for="TDK_UJICHLTON">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-2 font-weight-bold">Reset</div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="CRESET" onchange="selectAllOption(this, 'option-creset')">
                                                    <label class="custom-control-label" for="CRESET">NORMAL</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-creset" id="OKCRESET" name="crst[]" value="rrctrl_on_1" onchange="checkSelectAllOption('option-creset', document.getElementById('CRESET'))">
                                                    <label class="custom-control-label" for="OKCRESET">OK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="NOKCRESET" name="crst[]" value="rrctrl_on_2">
                                                    <label class="custom-control-label" for="NOKCRESET">NOK</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-creset" id="LOGCRESET" name="crst[]" value="rrctrl_on_3" onchange="checkSelectAllOption('option-creset', document.getElementById('CRESET'))">
                                                    <label class="custom-control-label" for="LOGCRESET">LOG</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input option-creset" id="SLDCRESET" name="crst[]" value="rrctrl_on_4" onchange="checkSelectAllOption('option-creset', document.getElementById('CRESET'))">
                                                    <label class="custom-control-label" for="SLDCRESET">SLD</label>
                                                </div>
                                                <div class="col custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="TDK_UJICRESET" name="crst[]" value="rrctrl_on_5">
                                                    <label class="custom-control-label" for="TDK_UJICRESET">TDK UJI</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="formtelemeteringkeypoint" role="tabpanel" aria-labelledby="formtelemeteringkeypoint-tab">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Arus Phase R</label>                                                        
                                                    <input class="form-control" placeholder="IR RTU" name="ir_rtu">
                                                    <input class="form-control" placeholder="IR Master" name="ir_ms">
                                                    <input class="form-control" placeholder="Scale" name="ir_scale">
                                                </div>
                                                <div class="form-group">
                                                    <label>Arus Phase S</label>
                                                    <input class="form-control" placeholder="IS RTU" name="is_rtu">
                                                    <input class="form-control" placeholder="IS Master" name="is_ms">
                                                    <input class="form-control" placeholder="Scale" name="is_scale">
                                                </div>
                                                
                                                <div class="form-group">
                                                    <label>Arus Phase T</label>
                                                    <input class="form-control" placeholder="IT RTU" name="it_rtu">
                                                    <input class="form-control" placeholder="IT Master" name="it_ms">
                                                    <input class="form-control" placeholder="Scale" name="it_scale">
                                                </div>                                                  
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Teg Phase R</label>
                                                    <input class="form-control" placeholder="VR RTU" name="vr_rtu">
                                                    <input class="form-control" placeholder="VR Master" name="vr_ms">
                                                    <input class="form-control" placeholder="Scale" name="vr_scale">
                                                </div>
                                                <div class="form-group">
                                                    <label>Teg Phase S</label>
                                                    <input class="form-control" placeholder="VS RTU" name="vs_rtu">
                                                    <input class="form-control" placeholder="VS Master" name="vs_ms">
                                                    <input class="form-control" placeholder="Scale" name="vs_scale">
                                                </div>
                                                <div class="form-group">
                                                    <label>Teg Phase T</label>
                                                    <input class="form-control" placeholder="VT RTU" name="vt_rtu">
                                                    <input class="form-control" placeholder="VT Master" name="vt_ms">
                                                    <input class="form-control" placeholder="Scale" name="vt_scale">
                                                </div>  
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label>Sign Strength</label>
                                                    <input class="form-control" placeholder="30 db" name="sign_kp">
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
                                                        <option value="<?=$value->id_komkp?>"><?=$value->jenis_komkp?></option>
                                                    <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>Pelaksana Master</label>
                                            <input type="text" name="nama_user" value="<?=userLogin()->nama_admin?>" class="form-control" readonly>
                                        </div>
                                        <div class="form-group">
                                            <label>Pelaksana Master II</label>
                                            <select name="id_picmaster[]" class="form-control select2 select2-hidden-accessible" multiple="" tabindex="-1" aria-hidden="true">
                                                <option value="" hidden></option>
                                                <?php foreach($picmaster as $key => $value) : ?>
                                                    <option value="<?=$value->id_picmaster?>"><?=$value->nama_picmaster?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>Pelaksana RTU</label>
                                            <input name="pelrtu" type="text" class="form-control text-uppercase">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Keterangan</label>
                            <textarea name="ketkp" class="form-control text-uppercase" style="height: 155px;"></textarea>
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="btn btn-success"><i class="fas fa-paper-plane"> Simpan</i></button>
                        </div>
                    </form>
				</div>
			</div>
		</div>
	</section>
<?= $this->endSection() ?>

<?= $this->section('script') ?>
    <script type="text/javascript">
		function selectAllOption(source, key) {
            var checkboxes = document.querySelectorAll(`.${key}`);
			for(var i=0, n=checkboxes.length;i<n;i++) {
				checkboxes[i].checked = source.checked;
			}
		}
		
        function checkSelectAllOption(option,key) {
			var checkboxes = document.querySelectorAll(`.${option}`);
			var selectAllCheckbox = key;
			for(var i=0, n=checkboxes.length;i<n;i++) {
				if (!checkboxes[i].checked) {
					selectAllCheckbox.checked = false;
					return;
				}
			}
			selectAllCheckbox.checked = true;
		}
	</script>
<?= $this->endSection() ?>