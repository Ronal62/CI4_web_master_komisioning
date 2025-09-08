<?= $this->extend('layout/template') ?>

<?= $this->section('title') ?>
	<title>Form Absensi | Web Komisioning</title>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
	<section class="section">
		<div class="section-header">
            <div class="section-header-back">
                <a href="<?=site_url('modem')?>" class="btn"><i class="fas fa-arrow-left"></i></a>
			</div>
            <h1>Form Absensi</h1>
		</div>
		<div class="section-body">
			<div class="card">
				<div class="card-header">
					<h4>Form Absensi</h4>
				</div>
				<div class="card-body">
					<?php $errors = session()->getFlashdata('errors') ?>
                    <?php use CodeIgniter\I18n\Time; ?>
					<form action="<?=site_url('absen')?>" method="post" autocomplete="off">
                        <?=csrf_field()?>
                        <div class="form-group">
                            <label>Waktu Absen</label>
                            <input type="datetime" value="<?=new Time('now')?>" readonly name="tgl_absen" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Nama Absen</label>
                            <input type="text" value="<?=userLogin()->nama_admin?>" readonly name="nama_absen" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Absen</label>
                            <select name="id_absen" class="form-control">
                                <?php foreach ($masuk as $key => $value) : ?>
									<option value="<?=$value->id_masuk?>"><?=$value->jenis_masuk?></option>
								<?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Keterangan</label>
                            <textarea name="ket_absen" class="form-control" style="height: 155px;"></textarea>
                        </div>
                        <div>
                            <button type="submit" class="btn btn-success"><i class="fas fa-paper-plane"> Simpan</i></button>
                        </div>
                    </form>
				</div>
			</div>
		</div>
	</section>
<?= $this->endSection() ?>