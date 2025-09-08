<?= $this->extend('layout/template') ?>

<?= $this->section('title') ?>
    <title>Update Data Merk RTU | Web Komisioning</title>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
	<section class="section">
		<div class="section-header">
            <div class="section-header-back">
                <a href="<?=site_url('merklbs')?>" class="btn"><i class="fas fa-arrow-left"></i></a>
			</div>
            <h1>Update Data Merk RTU</h1>
		</div>
		<div class="section-body">
			<div class="card">
				<div class="card-header">
					<h4>Edit Data Merk RTU</h4>
				</div>
				<div class="card-body">
					<?php $errors = session()->getFlashdata('errors') ?>
					<form action="<?=site_url('merklbs/update/'.$merklbs->id_merkrtu)?>" method="post" autocomplete="off">
                        <?=csrf_field()?>
                        <div class="form-group">
                            <label>Nama Merk RTU</label>
                            <input type="text" name="nama_merklbs" class="form-control text-uppercase <?=isset($errors['nama_merklbs']) ? 'is-invalid' : null?>" value="<?=old('nama_merklbs', $merklbs->nama_merklbs)?>">
							<div class="is-invalid">
								<?=isset($errors['nama_merklbs']) ? $errors['nama_merklbs'] : null ?>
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