<?= $this->extend('layout/template') ?>

<?= $this->section('title') ?>
	<title>Data Feeder & Inc | Web Komisioning</title>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
	<section class="section">
		<div class="section-header">
			<h1>Data Feeder & Inc</h1>
			<div class="section-header-button">
				<a href="<?=site_url('penyulang/new')?>" class="btn btn-primary">Tambah Data</a>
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

		<?php	if ($formpeny == []) : ?>
			<div class="card">
				<div class="card-header">
					<h4>Tidak Ada Data Feeder & Inc</h4>
				</div>
				<div class="card-body">
					<div class="card">
						<div class="card-header">
							<div class="card-header-form">
								<form action="" method="get" autocomplete="off">
									<div class="">
										<?php
											$request = \Config\Services::request();
											$keyword = $request->getGet('keyword');
											$pageactive = $request->getGet('page');
											if ($keyword != '') {
												$param = "?keyword=".$keyword;
											} else {
												$param = "";
											}
											if ($pageactive != '') {
												$param = "?page=".$pageactive;
											} else {
												$param = "";
											}
											if ($keyword != '' && $pageactive != '') {
												$param = "?keyword=".$keyword."&page=".$pageactive;
											} elseif ($keyword != '' && $pageactive == ''){
												$param = "";
											}
										?>
										<div class="d-flex input-group">
											<label for="start" class="font-weight-bold">Dari Tanggal : </label>
											<input class="form-control mx-2" type="date" name="start" id="start" value="<?=$request->getGet('start')?>">
											<label for="start" class="font-weight-bold">Sampai Tanggal : </label>
											<input class="form-control mx-2" type="date" name="end" id="end" value="<?=$request->getGet('end')?>">
										</div>
										
										<div class="input-group">
											<input type="text" name="keyword" value="<?=$request->getGet('keyword')?>" class="form-control" placeholder="Search ...">
											<div class="input-group-btn">
												<button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
											</div>
										</div>
									</div>
								</form>
							</div>
						</div>
					</div>
					No data available
				</div>
			</div>
		<?php endif; ?>

		<?php	if ($formpeny !== []) : ?>
			<div class="section-body">
			<div class="card">
				<div class="card-header">
					<h4>Data Feeder & Inc</h4>
				</div>
				<div class="card-body p-0">
					<div class="card">
						<div class="card-header justify-content-between">
							<div class="card-header-form">
								<form action="" method="get" autocomplete="off">
									<div class="">
										<?php
										$request = \Config\Services::request();
										$keyword = $request->getGet('keyword');
										$pageactive = $request->getGet('page');
										if ($keyword != '') {
											$param = "?keyword=".$keyword;
										} else {
											$param = "";
										}
										if ($pageactive != '') {
											$param = "?page=".$pageactive;
										} else {
											$param = "";
										}
										if ($keyword != '' && $pageactive != '') {
											$param = "?keyword=".$keyword."&page=".$pageactive;
										} elseif ($keyword != '' && $pageactive == ''){
											$param = "";
										}
										?>
										<div class="d-flex input-group">
											<label for="start" class="font-weight-bold">Dari Tanggal : </label>
											<input class="form-control mx-2" type="date" name="start" id="start" value="<?=$request->getGet('start')?>">
											<label for="start" class="font-weight-bold">Sampai Tanggal : </label>
											<input class="form-control mx-2" type="date" name="end" id="end" value="<?=$request->getGet('end')?>">
										</div>
										
										<div class="input-group">
											<input type="text" name="keyword" value="<?=$request->getGet('keyword')?>" class="form-control" placeholder="Search ...">
											<div class="input-group-btn">
												<button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
											</div>
										</div>
									</div>
								</form>
							</div>
							<div class="flex d-flex card-header-form">
								<form class="mr-1" action="<?=site_url('exportpdf/penyulangAll')?>" method="get" target="_blank">
									<input type="date" name="start" value="<?=$request->getGet('start')?>" hidden>
									<input type="date" name="end" value="<?=$request->getGet('end')?>" hidden>
									<input type="text" name="keyword" value="<?=$request->getGet('keyword')?>" hidden>
									<input type="number" name="page" value="<?=$request->getGet('page')?>" hidden>
									<button class="btn btn-danger" type="submit"><i class="fas fa-file-pdf"></i> Export PDF</button>
								</form>
								<form class="ml-1" action="<?=site_url('exportexcel/penyulang')?>" method="get" target="_blank">
									<input type="date" name="start" value="<?=$request->getGet('start')?>" hidden>
									<input type="date" name="end" value="<?=$request->getGet('end')?>" hidden>
									<input type="text" name="keyword" value="<?=$request->getGet('keyword')?>" hidden>
									<input type="number" name="page" value="<?=$request->getGet('page')?>" hidden>
									<button class="btn btn-success" type="submit"><i class="fas fa-file-excel"></i> Export Excel</button>
								</form>
							</div>
						</div>
					</div>
					<div class="table-responsive">
						<div class="p-4">
							<table class="table table-striped table-md p-2">
								<thead>
									<tr>
										<th>#</th>
										<th>Tanggal</th>
										<th>Penyulang</th>
										<th>Gardu Induk</th>
										<th>Wilayah DCC</th>
										<th>Keterangan</th>
										<th>PIC Master</th>
										<th>PIC RTU</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
								<?php
									$page = isset($_GET['page']) ? $_GET['page'] : 1;
									$no = 1 + (50 * ($page - 1));
									foreach ($formpeny as $key => $value) : 
								?>
                                    <tr>
                                        <td class="align-middle"><?= $no++ ?></td>
                                        <td class="align-middle"><?= date("l, d-m-Y", strtotime($value->tgl_kom)) ?></td>
                                        <td class="align-middle"><?= $value->nama_peny ?></td>
                                        <td class="align-middle"><?= $value->nama_gi ?></td>
										<td class="align-middle"><?= $value->nama_dcc ?></td>
                                        <td class="align-middle"><?= $value->jenis_komkp ?></td>
										<?php 
											$nama_pic = [];
											if (!is_null($value->nama_user)) {
												array_push($nama_pic, $value->nama_user);
											}
											foreach($picmaster as $key => $tbpic) {
												foreach(explode(",", $value->id_pelms) as $pic) {
													if ( $tbpic->id_picmaster === $pic ) {
														array_push($nama_pic, $tbpic->nama_picmaster);
													}
												}
											}
										?>
                                        <td class="align-middle"><?= join(', ', $nama_pic) ?></td>
                                        <td class="align-middle"><?= $value->pelrtu ?></td>
                                    	<td class="align-middle">
											<div class="align-middle d-flex justify-content-between">
												<a href="<?=site_url('penyulang/clone/'.$value->id_peny)?>" class="btn btn-info btn-sm"><i class="fas fa-clone"></i></a>
												<a href="<?=site_url('penyulang/edit/'.$value->id_peny)?>" class="btn btn-warning btn-sm"><i class="fas fa-pencil-alt"></i></a>
												<a href="<?=site_url('exportpdf/penyulang/'.$value->id_peny)?>" target="_blank" class="btn btn-success btn-sm"><i class="fas fa-file"></i></a>
												<div class="<?=(userLogin()->nama_admin != 'admin') ? 'd-none' : null ?>">
													<form action="<?=site_url('penyulang/delete/'.$value->id_peny)?>" method="post" id="del-<?=$value->id_peny?>">
														<?=csrf_field()?>
														<button class="btn btn-danger btn-sm" data-confirm="Hapus data ?|Apakah anda ingin menghapus data ?" data-confirm-yes="submitDel(<?=$value->id_peny?>)">
															<i class="fas fa-trash"></i>
														</button>
													</form>
												</div>
											</div>
										</td>		
                                    </tr>
								<?php endforeach; ?>
								</tbody>
							</table>
							<div class="float-left">
								<i>Showing <?= 1 + (20 * ($page - 1)) ?> to <?= $no-1 ?> of <?= $pager->getTotal() ?></i>
							</div>
							<div class="float-right">
								<?= $pager->links('default', 'pagination') ?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<?php endif; ?>
	</section>
<?= $this->endSection() ?>