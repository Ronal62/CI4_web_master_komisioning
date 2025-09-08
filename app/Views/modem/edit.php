<?= $this->extend('layout/template') ?>

<?= $this->section('title') ?>
    <title>Update Data Modem | Web Komisioning</title>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
	<section class="section">
		<div class="section-header">
            <div class="section-header-back">
                <a href="<?=site_url('modem')?>" class="btn"><i class="fas fa-arrow-left"></i></a>
			</div>
            <h1>Update Data Modem</h1>
		</div>
		<div class="section-body">
			<div class="card">
				<div class="card-header">
					<h4>Edit Data Modem</h4>
				</div>
				<div class="card-body">
					<?php $errors = session()->getFlashdata('errors') ?>
					<form action="<?=site_url('modem/update/'.$modem->id_modem)?>" method="post" autocomplete="off">
                        <?=csrf_field()?>
                        <div class="form-group">
                            <label>Nama Modem</label>
                            <input type="text" name="nama_modem" class="form-control text-uppercase <?=isset($errors['nama_modem']) ? 'is-invalid' : null?>" value="<?=old('nama_modem', $modem->nama_modem)?>">
							<div class="is-invalid">
								<?=isset($errors['nama_modem']) ? $errors['nama_modem'] : null ?>
							</div>
						</div>
                        <div class="form-group">
                            <label>Sinyal</label>
                            <select name="sinyal" class="form-control">
                                <option value="3G" <?=$modem->sinyal === '3G' ? 'selected' : null?> >3G</option>
                                <option value="4G" <?=$modem->sinyal === '4G' ? 'selected' : null?> >4G</option>
                                <option value="5G" <?=$modem->sinyal === '5G' ? 'selected' : null?> >5G</option>
                            </select>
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