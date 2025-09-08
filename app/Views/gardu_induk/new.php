<?= $this->extend('layout/template') ?>

<?= $this->section('title') ?>
	<title>Tambah Data Gardu Induk | Web Komisioning</title>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
	<section class="section">
		<div class="section-header">
            <div class="section-header-back">
                <a href="<?=site_url('gardu_induk')?>" class="btn"><i class="fas fa-arrow-left"></i></a>
			</div>
            <h1>Tambah Data Gardu Induk</h1>
		</div>
		<div class="section-body">
			<div class="card">
				<div class="card-header">
					<h4>Tambah Data Gardu Induk</h4>
				</div>
				<div class="card-body">
					<?php $errors = session()->getFlashdata('errors') ?>
					<form action="<?=site_url('gardu_induk')?>" method="post" autocomplete="off">
                        <?=csrf_field()?>
                        <div class="form-group">
                            <label>Nama Gardu Induk</label>
                            <input type="text" name="nama_gi" value="<?=old('nama_gi')?>" class="form-control text-uppercase <?=isset($errors['nama_gi']) ? 'is-invalid' : null?>" autofocus>
							<div class="invalid-feedback">
								<?=isset($errors['nama_gi']) ? $errors['nama_gi'] : null ?>
							</div>
                        </div>
                        <div class="form-group">
                            <label>Nama DCC</label>
                            <select name="nama_dcc" class="form-control">
                                <option value="METROPOLIS">METROPOLIS</option>
                                <option value="BARAT">BARAT</option>
                                <option value="TIMUR">TIMUR</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>IP Address</label>
                            <input type="text" name="ip_gi" value="<?=old('ip_gi')?>" class="form-control <?=isset($errors['ip_gi']) ? 'is-invalid' : null?>">
                            <div class="invalid-feedback">
								<?=isset($errors['ip_gi']) ? $errors['ip_gi'] : null ?>
							</div>
                        </div>
                        <div class="form-group">
                            <label>No HP</label>
                            <input type="text" name="no_hp" value="<?=old('no_hp')?>" class="form-control <?=isset($errors['no_hp']) ? 'is-invalid' : null?>">
                            <div class="invalid-feedback">
								<?=isset($errors['no_hp']) ? $errors['no_hp'] : null ?>
							</div>
                        </div>
                        <div class="form-group">
                            <label>Alamat</label>
                            <textarea name="alamat_gi" class="form-control text-uppercase" style="height: 155px;"><?=old('alamat_gi')?></textarea>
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