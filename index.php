<?php
require __DIR__ . '/includes/init.php';
$per = date('Y-m');
$aktif = (int)val("SELECT COUNT(*) FROM karyawan WHERE status='Aktif'");
$sudah = (int)val("SELECT COUNT(*) FROM gaji WHERE periode=?", [$per]);
$total = val("SELECT COALESCE(SUM(gaji_bersih),0) FROM gaji WHERE periode=?", [$per]);
$belum = rows("SELECT k.nik, k.nama, j.nama jabatan FROM karyawan k JOIN jabatan j ON j.id=k.jabatan_id WHERE k.status='Aktif' AND k.id NOT IN (SELECT karyawan_id FROM gaji WHERE periode=?) ORDER BY k.nama", [$per]);
page_header('Dashboard');
echo '<div class="stats">';
stat_box('Karyawan aktif', $aktif);
stat_box('Sudah digaji (' . $per . ')', $sudah);
stat_box('Belum digaji', count($belum));
stat_box('Total gaji bulan ini', rupiah($total));
echo '</div><h3>Belum Diproses Bulan Ini</h3><div class="tblwrap"><table class="tbl"><thead><tr><th>NIK</th><th>Nama</th><th>Jabatan</th></tr></thead><tbody>';
foreach ($belum as $r) { echo '<tr><td>' . e($r['nik']) . '</td><td>' . e($r['nama']) . '</td><td>' . e($r['jabatan']) . '</td></tr>'; }
if (!$belum) { echo '<tr><td colspan="3">Semua karyawan aktif sudah diproses gajinya.</td></tr>'; }
echo '</tbody></table></div>';
page_footer();
