<?= $this->extend('layout/template') ?>

<?= $this->section('title') ?>
	<title>Data Sectoral | Web Komisioning</title>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
	<section class="section">
		<div class="section-header">
			<h1>Data Sectoral</h1>
			<div class="section-header-button">
				<a href="<?=site_url('sectoral/new')?>" class="btn btn-primary">Tambah Data</a>
			</div>
		</div>
		
		<?php if (session()->getFlashdata('success')) : ?>
			<div class="alert alert-success alert-dismissible show fade">
				<div class="alert-body">
					<button class="close" data-dismiss="alert">x</button>
					<b>Success</b>
					<?=session()->getFlashdata('success')?>
				</div>
			</div>
		<?php endif; ?>
		
		<?php if (session()->getFlashdata('error')) : ?>
			<div class="alert alert-danger alert-dismissible show fade">
				<div class="alert-body">
					<button class="close" data-dismiss="alert">x</button>
					<b>Error</b>
					<?=session()->getFlashdata('error')?>
				</div>
			</div>
		<?php endif; ?>
		
		<div class="section-body">
			<div class="card">
				<div class="card-header">
					<h4>Data Sektoral</h4>
				</div>
				<div class="card-body p-0">
					<div class="table-responsive">
						<div class="p-4">
							<table class="table table-striped table-md p-2" id="table1">
								<thead>
									<tr>
										<th>#</th>
										<th>Nama Sectoral</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
									<?php foreach ($sectoral as $key => $value) : ?>
										<tr>
											<td><?= $key+1 ?></td>
											<td><?= $value->nama_sec ?></td>
											<td>
												<a href="<?=site_url('sectoral/edit/'.$value->id_sec)?>" class="btn btn-warning"><i class="fas fa-pencil-alt"></i></a>
												<form action="<?=site_url('sectoral/delete/'.$value->id_sec)?>" method="post" class="d-inline" id="del-<?=$value->id_sec?>">
													<?=csrf_field()?>
													<button class="btn btn-danger" data-confirm="Hapus data ?|Apakah anda ingin menghapus data ?" data-confirm-yes="submitDel(<?=$value->id_sec?>)">
														<i class="fas fa-trash"></i>
													</button>
												</form>
											</td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
<?= $this->endSection() ?>