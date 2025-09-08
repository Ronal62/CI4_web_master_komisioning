<?= $this->extend('layout/template') ?>

<?= $this->section('title') ?>
    <title>Update Data Gardu Induk | Web Komisioning</title>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
	<section class="section">
		<div class="section-header">
            <div class="section-header-back">
                <a href="<?=site_url('merklbs')?>" class="btn"><i class="fas fa-arrow-left"></i></a>
			</div>
            <h1>Update Data Gardu Induk</h1>
		</div>
		<div class="section-body">
			<div class="card">
				<div class="card-header">
					<h4>Edit Data Gardu Induk</h4>
				</div>
				<div class="card-body">
					<?php $errors = session()->getFlashdata('errors') ?>
					<form action="<?=site_url('gardu_induk/update/'.$gardu_induk->id_gi)?>" method="post" autocomplete="off">
						<?=csrf_field()?>
                        <div class="form-group">
                            <label>Nama Gardu Induk</label>
                            <input type="text" name="nama_gi" value="<?=old('nama_gi', $gardu_induk->nama_gi)?>" class="form-control text-uppercase <?=isset($errors['nama_gi']) ? 'is-invalid' : null?>" required autofocus>
							<div class="is-invalid">
								<?=isset($errors['nama_gi']) ? $errors['nama_gi'] : null ?>
							</div>
                        </div>
                        <div class="form-group">
                            <label>Nama DCC</label>
                            <select name="nama_dcc" class="form-control">
                                <option value="METROPOLIS" <?=$gardu_induk->nama_dcc === 'METROPOLIS' ? 'selected' : null?> >METROPOLIS</option>
                                <option value="BARAT" <?=$gardu_induk->nama_dcc === 'BARAT' ? 'selected' : null?> >BARAT</option>
                                <option value="TIMUR" <?=$gardu_induk->nama_dcc === 'TIMUR' ? 'selected' : null?> >TIMUR</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>IP Address</label>
                            <input type="text" name="ip_gi" value="<?=old('ip_gi', $gardu_induk->ip_gi)?>" maxlength="15" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>No HP</label>
                            <input type="text" name="no_hp" value="<?=old('no_hp', $gardu_induk->no_hp)?>" maxlength="12" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Textarea</label>
                            <textarea name="alamat_gi" value="<?=old('alamat_gi', $gardu_induk->alamat_gi)?>" class="form-control text-uppercase" style="height: 155px;"></textarea>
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