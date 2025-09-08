<?= $this->extend('layout/template') ?>

<?= $this->section('title') ?>
	<title>Dashboard | Web Komisioning</title>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
	<section class="section">
		<div class="section-header">
			<h1>Dashboard</h1>
		</div>

		<div class="section-body">
			<div class="card">
				<div class="card-header">
					<h4>Comissioning Result On <?=date('F')?> <?=date('Y')?></h4>
				</div>
				<div class="card-body">
					<div class="card">
						<div class="row">
							<div class="col-12" style="height: 530px;">
								<canvas id="chartAll"></canvas>
							</div>
							<div class="col-lg-6 col-md-6 col-sm-6 col-12">
								<div class="card card-statistic-1">
									<div class="card-icon bg-primary">
										<img src="<?=base_url('pole.png')?>" style="width: 48px">
									</div>
									<div class="card-wrap">
										<div class="card-header">
											<h4>Keypoint</h4>
										</div>
									<div class="card-body">
										<div class="d-flex justify-content-around">
											<div>
												<h6><?=countDataDaily('tb_formkp', 'tgl_komisioning')?> on <?=date('l')?></h6>
												<form action="<?=site_url('keypoint')?>" method="get">
													<input type="hidden" name="start" value="<?=date('Y-m-d')?>">
													<input type="hidden" name="end" value="<?=date('Y-m-d')?>">
													<button type="submit" class="btn btn-light">Detail per Hari</button>
												</form>
											</div>
											<div>
												<h6><?=countDataMonthly('tb_formkp', 'tgl_komisioning')?> on <?=date('F')?></h6>
												<form action="<?=site_url('keypoint')?>" method="get">
													<input type="hidden" name="start" value="<?=date('Y-m-01')?>">
													<input type="hidden" name="end" value="<?=date('Y-m-t', strtotime(date('Y-m-01')))?>">
													<button type="submit" class="btn btn-primary">Detail per Bulan</button>
												</form>
											</div>
										</div>
									</div>
									</div>
								</div>
							</div>
							<div class="col-lg-6 col-md-6 col-sm-6 col-12">
								<div class="card card-statistic-1">
									<div class="card-icon bg-success">
										<img src="<?=base_url('power-plant.png')?>" style="width: 48px">
									</div>
									<div class="card-wrap">
										<div class="card-header">
											<h4>Feeder & Inc</h4>
										</div>
									<div class="card-body py-2">
										<div class="d-flex justify-content-around">
											<div>
												<h6><?=countDataDaily('tb_formpeny', 'tgl_kom')?> on <?=date('l')?></h6>
												<form action="<?=site_url('penyulang')?>" method="get">
													<input type="hidden" name="start" value="<?=date('Y-m-d')?>">
													<input type="hidden" name="end" value="<?=date('Y-m-d')?>">
													<button type="submit" class="btn btn-light">Detail per Hari</button>
												</form>
											</div>
											<div>
												<h6><?=countDataMonthly('tb_formpeny', 'tgl_kom')?> on <?=date('F')?></h6>
												<form action="<?=site_url('penyulang')?>" method="get">
													<input type="hidden" name="start" value="<?=date('Y-m-01')?>">
													<input type="hidden" name="end" value="<?=date('Y-m-t', strtotime(date('Y-m-01')))?>">
													<button type="submit" class="btn btn-success">Detail per Bulan</button>
												</form>
											</div>
										</div>
									</div>
									</div>
								</div>
							</div>  
          				</div>
						<div class="row">
							<div class="col-12">
								<div class="card">
									<div class="card-header">
										<h4>Keypoint</h4>
									</div>
									<div class="row">
										<div class="col-12" style="height: 530px;">
											<canvas id="chartKeypoint"></canvas>
										</div>
										<div class="col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="card card-statistic-1">
												<div class="card-wrap">
													<div class="card-header">
														<h4>DCC METROPOLIS</h4>
													</div>
												<div class="card-body">
													<div class="d-flex justify-content-around">
														<div>
															<h6><?=countKDMDaily()?> on <?=date('l')?></h6>
															<form action="<?=site_url('keypoint')?>" method="get">
																<input type="hidden" name="start" value="<?=date('Y-m-d')?>">
																<input type="hidden" name="end" value="<?=date('Y-m-d')?>">
																<input type="hidden" name="keyword" value="METROPOLIS">
																<button type="submit" class="btn btn-light">Detail per Hari</button>
															</form>
														</div>
														<div>
															<h6><?=countKDMMonthly()?> on <?=date('F')?></h6>
															<form action="<?=site_url('keypoint')?>" method="get">
																<input type="hidden" name="start" value="<?=date('Y-m-01')?>">
																<input type="hidden" name="end" value="<?=date('Y-m-t', strtotime(date('Y-m-01')))?>">
																<input type="hidden" name="keyword" value="METROPOLIS">
																<button type="submit" class="btn btn-primary">Detail per Bulan</button>
															</form>
														</div>
													</div>
												</div>
												</div>
											</div>
										</div>
										<div class="col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="card card-statistic-1">
												<div class="card-wrap">
													<div class="card-header">
														<h4>DCC BARAT</h4>
													</div>
												<div class="card-body">
													<div class="d-flex justify-content-around">
														<div>
															<h6><?=countKDBDaily()?> on <?=date('l')?></h6>
															<form action="<?=site_url('keypoint')?>" method="get">
																<input type="hidden" name="start" value="<?=date('Y-m-d')?>">
																<input type="hidden" name="end" value="<?=date('Y-m-d')?>">
																<input type="hidden" name="keyword" value="BARAT">
																<button type="submit" class="btn btn-light">Detail per Hari</button>
															</form>
														</div>
														<div>
															<h6><?=countKDBMonthly()?> on <?=date('F')?></h6>
															<form action="<?=site_url('keypoint')?>" method="get">
																<input type="hidden" name="start" value="<?=date('Y-m-01')?>">
																<input type="hidden" name="end" value="<?=date('Y-m-t', strtotime(date('Y-m-01')))?>">
																<input type="hidden" name="keyword" value="BARAT">
																<button type="submit" class="btn btn-primary">Detail per Bulan</button>
															</form>
														</div>
													</div>
												</div>
												</div>
											</div>
										</div>
										<div class="col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="card card-statistic-1">
												<div class="card-wrap">
													<div class="card-header">
														<h4>DCC TIMUR</h4>
													</div>
												<div class="card-body py-2">
													<div class="d-flex justify-content-around">
														<div>
															<h6><?=countKDTDaily()?> on <?=date('l')?></h6>
															<form action="<?=site_url('keypoint')?>" method="get">
																<input type="hidden" name="start" value="<?=date('Y-m-d')?>">
																<input type="hidden" name="end" value="<?=date('Y-m-d')?>">
																<input type="hidden" name="keyword" value="TIMUR">
																<button type="submit" class="btn btn-light">Detail per Hari</button>
															</form>
														</div>
														<div>
															<h6><?=countKDTMonthly()?> on <?=date('F')?></h6>
															<form action="<?=site_url('keypoint')?>" method="get">
																<input type="hidden" name="start" value="<?=date('Y-m-01')?>">
																<input type="hidden" name="end" value="<?=date('Y-m-t', strtotime(date('Y-m-01')))?>">
																<input type="hidden" name="keyword" value="TIMUR">
																<button type="submit" class="btn btn-primary">Detail per Bulan</button>
															</form>
														</div>
													</div>
												</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>  
          				</div>
						<div class="row">
							<div class="col-12">
								<div class="card">
									<div class="card-header">
										<h4 class="text-success">Feeder and Inc</h4>
									</div>
									<div class="row">
										<div class="col-12" style="height: 530px;">
											<canvas id="chartFeeder"></canvas>
										</div>
										<div class="col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="card card-statistic-1">
												<div class="card-wrap">
													<div class="card-header">
														<h4>DCC METROPOLIS</h4>
													</div>
												<div class="card-body">
													<div class="d-flex justify-content-around">
														<div>
															<h6><?=countFDMDaily()?> on <?=date('l')?></h6>
															<form action="<?=site_url('penyulang')?>" method="get">
																<input type="hidden" name="start" value="<?=date('Y-m-d')?>">
																<input type="hidden" name="end" value="<?=date('Y-m-d')?>">
																<input type="hidden" name="keyword" value="METROPOLIS">
																<button type="submit" class="btn btn-light">Detail per Hari</button>
															</form>
														</div>
														<div>
															<h6><?=countFDMMonthly()?> on <?=date('F')?></h6>
															<form action="<?=site_url('penyulang')?>" method="get">
																<input type="hidden" name="start" value="<?=date('Y-m-01')?>">
																<input type="hidden" name="end" value="<?=date('Y-m-t', strtotime(date('Y-m-01')))?>">
																<input type="hidden" name="keyword" value="METROPOLIS">
																<button type="submit" class="btn btn-success">Detail per Bulan</button>
															</form>
														</div>
													</div>
												</div>
												</div>
											</div>
										</div>
										<div class="col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="card card-statistic-1">
												<div class="card-wrap">
													<div class="card-header">
														<h4>DCC BARAT</h4>
													</div>
												<div class="card-body">
													<div class="d-flex justify-content-around">
														<div>
															<h6><?=countFDBDaily()?> on <?=date('l')?></h6>
															<form action="<?=site_url('penyulang')?>" method="get">
																<input type="hidden" name="start" value="<?=date('Y-m-d')?>">
																<input type="hidden" name="end" value="<?=date('Y-m-d')?>">
																<input type="hidden" name="keyword" value="BARAT">
																<button type="submit" class="btn btn-light">Detail per Hari</button>
															</form>
														</div>
														<div>
															<h6><?=countFDBMonthly()?> on <?=date('F')?></h6>
															<form action="<?=site_url('penyulang')?>" method="get">
																<input type="hidden" name="start" value="<?=date('Y-m-01')?>">
																<input type="hidden" name="end" value="<?=date('Y-m-t', strtotime(date('Y-m-01')))?>">
																<input type="hidden" name="keyword" value="BARAT">
																<button type="submit" class="btn btn-success">Detail per Bulan</button>
															</form>
														</div>
													</div>
												</div>
												</div>
											</div>
										</div>
										<div class="col-lg-4 col-md-4 col-sm-4 col-12">
											<div class="card card-statistic-1">
												<div class="card-wrap">
													<div class="card-header">
														<h4>DCC TIMUR</h4>
													</div>
												<div class="card-body py-2">
													<div class="d-flex justify-content-around">
														<div>
															<h6><?=countFDTDaily()?> on <?=date('l')?></h6>
															<form action="<?=site_url('penyulang')?>" method="get">
																<input type="hidden" name="start" value="<?=date('Y-m-d')?>">
																<input type="hidden" name="end" value="<?=date('Y-m-d')?>">
																<input type="hidden" name="keyword" value="TIMUR">
																<button type="submit" class="btn btn-light">Detail per Hari</button>
															</form>
														</div>
														<div>
															<h6><?=countFDTMonthly()?> on <?=date('F')?></h6>
															<form action="<?=site_url('penyulang')?>" method="get">
																<input type="hidden" name="start" value="<?=date('Y-m-01')?>">
																<input type="hidden" name="end" value="<?=date('Y-m-t', strtotime(date('Y-m-01')))?>">
																<input type="hidden" name="keyword" value="TIMUR">
																<button type="submit" class="btn btn-success">Detail per Bulan</button>
															</form>
														</div>
													</div>
												</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>  
          				</div>
					</div>
				</div>
			</div>
		</div>
	</section>
<?= $this->endSection() ?>

<?= $this->section('script') ?>
	<script>
		const chartAll = document.getElementById('chartAll').getContext('2d');
		let keypointMonthly = <?=countDataMonthly('tb_formkp', 'tgl_komisioning')?>;
		let keypointDaily = <?=countDataDaily('tb_formkp', 'tgl_komisioning')?>;
		let feederMonthly = <?=countDataMonthly('tb_formpeny', 'tgl_kom')?>;
		let feederDaily = <?=countDataDaily('tb_formpeny', 'tgl_kom')?>;
		
		const chartKeypoint = document.getElementById('chartKeypoint').getContext('2d');
		let kDMMonthly = <?=countKDMMonthly()?>;
		let kDMDaily = <?=countKDMDaily()?>;
		let kDBMonthly = <?=countKDBMonthly()?>;
		let kDBDaily = <?=countKDBDaily()?>;
		let kDTMonthly = <?=countKDTMonthly()?>;
		let kDTDaily = <?=countKDTDaily()?>;
		
		const chartFeeder = document.getElementById('chartFeeder').getContext('2d');
		let fDMMonthly = <?=countFDMMonthly()?>;
		let fDMDaily = <?=countFDMDaily()?>;
		let fDBMonthly = <?=countFDBMonthly()?>;
		let fDBDaily = <?=countFDBDaily()?>;
		let fDTMonthly = <?=countFDTMonthly()?>;
		let fDTDaily = <?=countFDTDaily()?>;

		$(document).ready(function() {
    		setInterval(function() {
        		location.reload(); // Refresh halaman secara otomatis
    		}, 60000); // Refresh setiap 60 detik (60000 milidetik)
		});
	
		let createChartAll = new Chart(chartAll, {
			type: 'bar',
			data: {
				labels: ["Keypoint Bulanan", "Keypoint Harian", "Feeder & Inc Bulanan", "Feeder & Inc Harian"],
				datasets: [{
					label: '',
					data: [keypointMonthly, keypointDaily, feederMonthly, feederDaily],
					borderWidth: 2,
					backgroundColor: ['#6777EF', '#1E2347', '#63ED7A', '#1D4724'],
					borderColor: '#E3EAEF',
					borderWidth: 1,
					pointBackgroundColor: '#ffffff',
					pointRadius: 4
				}]
			},
			options: {
				legend: {
					display: false
				},
				maintainAspectRatio: false,
				scales: {
					yAxes: [{
						gridLines: {
							drawBorder: false,
							color: '#f2f2f2',
						},
						ticks: {
							beginAtZero: true,
							stepSize: 100
						}
					}],
					xAxes: [{
						ticks: {
							display: true
						},
						gridLines: {
							display: false
					}
					}]
				},
			}
		});

		let createChartKeypoint = new Chart(chartKeypoint, {
			type: 'bar',
			data: {
				labels: ["DCC Metropolis Bulanan", "DCC Metropolis Harian", "DCC Barat Bulanan", "DCC Barat Harian", "DCC Timur Bulanan", "DCC Timur Harian"],
				datasets: [{
					label: '',
					data: [kDMMonthly, kDMDaily, kDBMonthly, kDBDaily, kDTMonthly, kDTDaily],
					borderWidth: 2,
					backgroundColor: ['#6777EF', '#1E2347', '#5C6BD7', '#14172F', '#525FBF', '#0A0B17'],
					borderColor: '#E3EAEF',
					borderWidth: 1,
					pointBackgroundColor: '#ffffff',
					pointRadius: 4
				}]
			},
			options: {
				legend: {
					display: false
				},
				maintainAspectRatio: false,
				scales: {
					yAxes: [{
						gridLines: {
							drawBorder: false,
							color: '#f2f2f2',
						},
						ticks: {
							beginAtZero: true,
							stepSize: 100
						}
					}],
					xAxes: [{
						ticks: {
							display: true
						},
						gridLines: {
							display: false
						}
					}]
				},
			}
		});
		
		let createChartFeeder = new Chart(chartFeeder, {
			type: 'bar',
			data: {
				labels: ["DCC Metropolis Bulanan", "DCC Metropolis Harian", "DCC Barat Bulanan", "DCC Barat Harian", "DCC Timur Bulanan", "DCC Timur Harian"],
				datasets: [{
					label: '',
					data: [fDMMonthly, fDMDaily, fDBMonthly, fDBDaily, fDTMonthly, fDTDaily],
					borderWidth: 2,
					backgroundColor: ['#63ED7A', '#1D4724', '#59D56D', '#132F18', '#4FBD61', '#09170C'],
					borderColor: '#E3EAEF',
					borderWidth: 1,
					pointBackgroundColor: '#ffffff',
					pointRadius: 4
				}]
			},
			options: {
				legend: {
					display: false
				},
				maintainAspectRatio: false,
				scales: {
					yAxes: [{
						gridLines: {
							drawBorder: false,
							color: '#f2f2f2',
						},
						ticks: {
							beginAtZero: true,
							stepSize: 100
						}
					}],
					xAxes: [{
						ticks: {
							display: true
						},
						gridLines: {
							display: false
						}
					}]
				},
			}
		});
		
	</script>
<?= $this->endSection() ?>