<!DOCTYPE html>
    <html>
        <head>
            <title>Data Komisioning Keypoint</title>
        </head>
        <body>
            <img alt="Gambar PLN" src="https://upload.wikimedia.org/wikipedia/commons/thumb/9/97/Logo_PLN.png/438px-Logo_PLN.png" width="100" />
            <div align="center">
                <h2 align="center">HASIL REKAP ABSEN</h2>

                <table cellspacing="0" cellpadding="1" border="1" align="center" nobr="true">
                    <thead>
                        <tr>
							<th colspan="1">#</th>
							<th colspan="3">Tanggal</th>
							<th colspan="2">Waktu</th>
							<th colspan="2">Nama Pegawai</th>
							<th colspan="2">Jenis Absen</th>
							<th colspan="4">Keterangan</th>  
                        </tr>
                    </thead>
                    <tbody>
					<?php foreach ($absensi as $key => $value) : ?>
						<tr>
							<td colspan="1"><?= $key+1 ?></td>
							<td colspan="3"><?= date("l, d-m-Y", strtotime($value->tgl_absen)) ?></td>
							<td colspan="2"><?= date(" H:i:s", strtotime($value->tgl_absen)) ?></td>
							<td colspan="2"><?= $value->nama_absen ?></td>
							<td colspan="2"><?= $value->jenis_masuk ?></td>
							<td colspan="4">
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
            </div>
			
		</body>
    </html>