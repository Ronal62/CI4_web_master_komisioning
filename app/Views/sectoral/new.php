<?= $this->extend('layout/template') ?>

<?= $this->section('title') ?>
	<title>Tambah Data Sectoral | Web Komisioning</title>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
	<section class="section">
		<div class="section-header">
            <div class="section-header-back">
                <a href="<?=site_url('sectoral')?>" class="btn"><i class="fas fa-arrow-left"></i></a>
			</div>
            <h1>Tambah Data Sectoral</h1>
		</div>
		<div class="section-body">
			<div class="card">
				<div class="card-header">
					<h4>Tambah Data Sectoral</h4>
				</div>
				<div class="card-body">
					<?php $errors = session()->getFlashdata('errors') ?>
					<form action="<?=site_url('sectoral')?>" method="post" autocomplete="off">
                        <?=csrf_field()?>
                        <div class="form-group">
                            <label>Nama Sectoral</label>
                            <input type="text" name="nama_sec" value="<?=old('nama_sec')?>" class="form-control text-uppercase <?=isset($errors['nama_sec']) ? 'is-invalid' : null?>" autofocus>
							<div class="is-invalid">
								<?=isset($errors['nama_sec']) ? $errors['nama_sec'] : null ?>
							</div>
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