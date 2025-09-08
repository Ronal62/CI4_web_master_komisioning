<?= $this->extend('layout/template') ?>

<?= $this->section('title') ?>
	<title>Data Rekap Absen | Web Komisioning</title>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
	<section class="section">
		<div class="section-header">
			<h1>Data Rekap Absensi</h1>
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

		<?php	if ($absensi == []) : ?>
			<div class="card">
				<div class="card-header">
					<h4>Tidak Ada Data Absensi</h4>
				</div>
				<div class="card-body">
				<div class="card">
						<div class="card-header">
							<div class="card-header-form">
								<form action="" method="get" autocomplete="off">
									<div class="">
										<div class="d-flex input-group">
											<label for="start" class="font-weight-bold">Dari Tanggal : </label>
											<input class="form-control mx-2" type="date" name="start" id="start">
											<label for="start" class="font-weight-bold">Sampai Tanggal : </label>
											<input class="form-control mx-2" type="date" name="end" id="end">
										</div>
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

		<?php	if ($absensi !== []) : ?>
			<div class="section-body">
			<div class="card">
				<div class="card-header">
					<h4>Data Rekap Absen</h4>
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
							<div class="card-header-form">
								<a href="<?=site_url('exportpdf/absen'.$param)?>" target="_blank" class="btn btn-danger"><i class="fas fa-file-pdf"></i> Export PDF</a>
								<a href="<?=site_url('exportexcel/absen'.$param)?>" target="_blank" class="btn btn-success"><i class="fas fa-file-excel"></i> Export Excel</a>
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
										<th>Waktu</th>
										<th>Nama Pegawai</th>
										<th>Jenis Absen</th>
										<th>Keterangan</th>
									</tr>
								</thead>
								<tbody>
								<?php
									$page = isset($_GET['page']) ? $_GET['page'] : 1;
									$no = 1 + (20 * ($page - 1));
									foreach ($absensi as $key => $value) : 
								?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= date("l, d-m-Y", strtotime($value->tgl_absen)) ?></td>
                                        <td><?= date(" H:i:s", strtotime($value->tgl_absen)) ?></td>
                                        <td><?= $value->nama_absen ?></td>
                                        <td><?= $value->jenis_masuk ?></td>
                                        <td>
											<?php
											$jam = $value->tgl_absen;
											$jenis = $value->id_absen;
											$t = date ("H:i:s", strtotime($jam));
											$in = strtotime("07:31");
											$infri = strtotime("07:00");
											$out =strtotime("16:00");
											$day =date("l", strtotime($jam));

											$w = strtotime(($t));

											$diff  = $w - $in;
											$jam1   = floor($diff / (60 * 60));
											$menit = $diff - $jam1 * (60 * 60);

											$diffo  = $w - $out;
											$jam2   = floor($diffo / (60 * 60));
											$menito = $diffo - $jam2 * (60 * 60);

											$diffo1  = $w - $out;
											$jamo1   = floor($diffo1 / (60 * 60));
											$menito1 = $diffo1 - $jamo1 * (60 * 60);

											$diffi  = $in - $w;
											$jami   = floor($diffi / (60 * 60));
											$meniti = $diffi - $jami * (60 * 60);

											if ($jenis<"2" and $t > "07:31" )  {
												echo 'Datang terlambat ( ' . $jam1 .  ' jam, ' . floor( $menit / 60 ) . ' menit  )  ' ;
											} elseif ($jenis>"1" and $t < "16:00"){
												echo 'Pulang lebih awal ( ' . $jam2 .  ' jam, ' . floor( $menito / 60 ) . ' menit )';
											} elseif ($jenis>"1" and $t >"16:01"){
												echo 'Pulang lebih lama ( ' . $jamo1 .  ' jam, ' . floor( $menito1 / 60 ) . ' menit )';
											} elseif ($jenis<"2" and $t < "07:29"){
												echo 'Datang lebih awal ( ' . $jami .  ' jam, ' . floor( $meniti / 60 ) . ' menit )';
											}
											else {
												echo "Tepat waktu";
											}
											?>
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