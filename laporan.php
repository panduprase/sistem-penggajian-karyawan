<?php
require __DIR__ . '/includes/init.php';
$per = $_GET['periode'] ?? date('Y-m');
$data = rows("SELECT g.*, k.nik, k.nama, j.nama jabatan FROM gaji g JOIN karyawan k ON k.id=g.karyawan_id JOIN jabatan j ON j.id=k.jabatan_id WHERE g.periode=? ORDER BY j.nama, k.nama", [$per]);
$t = ['pokok' => 0, 'tunj' => 0, 'lembur' => 0, 'pot' => 0, 'bersih' => 0];
foreach ($data as $r) {
    $t['pokok'] += $r['gaji_pokok']; $t['tunj'] += $r['tunj_jabatan'] + $r['tunj_lain']; $t['lembur'] += $r['upah_lembur'];
    $t['pot'] += $r['potongan_bpjs'] + $r['potongan_lain']; $t['bersih'] += $r['gaji_bersih'];
}
page_header('Laporan Penggajian');
?>
<div class="toolbar"><form method="get">Periode <input class="in" type="month" name="periode" value="<?= e($per) ?>"><button class="btn">Tampilkan</button></form><button class="btn ghost" onclick="window.print()">Cetak</button></div>
<div class="stats"><?php stat_box('Jumlah karyawan digaji', count($data)); stat_box('Total penghasilan', rupiah($t['pokok'] + $t['tunj'] + $t['lembur'])); stat_box('Total potongan', rupiah($t['pot'])); stat_box('Total gaji bersih', rupiah($t['bersih'])); ?></div>
<div class="tblwrap"><table class="tbl"><thead><tr><th>NIK</th><th>Nama</th><th>Jabatan</th><th class="r">Gaji Pokok</th><th class="r">Tunjangan</th><th class="r">Lembur</th><th class="r">Potongan</th><th class="r">Bersih</th></tr></thead><tbody>
<?php foreach ($data as $r): ?><tr><td><?= e($r['nik']) ?></td><td><?= e($r['nama']) ?></td><td><?= e($r['jabatan']) ?></td><td class="r"><?= rupiah($r['gaji_pokok']) ?></td><td class="r"><?= rupiah($r['tunj_jabatan'] + $r['tunj_lain']) ?></td><td class="r"><?= rupiah($r['upah_lembur']) ?></td><td class="r"><?= rupiah($r['potongan_bpjs'] + $r['potongan_lain']) ?></td><td class="r"><?= rupiah($r['gaji_bersih']) ?></td></tr><?php endforeach; ?>
<?php if (!$data): ?><tr><td colspan="8">Belum ada data pada periode ini.</td></tr><?php endif; ?>
</tbody><tfoot><tr><td colspan="3" class="r">Total</td><td class="r"><?= rupiah($t['pokok']) ?></td><td class="r"><?= rupiah($t['tunj']) ?></td><td class="r"><?= rupiah($t['lembur']) ?></td><td class="r"><?= rupiah($t['pot']) ?></td><td class="r"><?= rupiah($t['bersih']) ?></td></tr></tfoot></table></div>
<?php page_footer();
