<?php
require __DIR__ . '/includes/init.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['_act'] ?? '') === 'delete') {
    q("DELETE FROM gaji WHERE id=?", [(int)($_POST['id'] ?? 0)]);
    flash('Data gaji dihapus. Anda dapat memprosesnya ulang.');
    redirect('daftar.php?periode=' . urlencode($_POST['periode'] ?? ''));
}
$per = $_GET['periode'] ?? date('Y-m');
$data = rows("SELECT g.*, k.nik, k.nama FROM gaji g JOIN karyawan k ON k.id=g.karyawan_id WHERE g.periode=? ORDER BY k.nama", [$per]);
page_header('Daftar Gaji');
?>
<div class="toolbar"><form method="get">Periode <input class="in" type="month" name="periode" value="<?= e($per) ?>"><button class="btn ghost">Tampilkan</button></form><a class="btn" href="gaji.php">+ Proses Gaji</a></div>
<div class="tblwrap"><table class="tbl"><thead><tr><th>No. Slip</th><th>NIK</th><th>Nama</th><th class="r">Gaji Bersih</th><th>Tgl Bayar</th><th class="r">Aksi</th></tr></thead><tbody>
<?php $sum = 0; foreach ($data as $r): $sum += $r['gaji_bersih']; ?>
<tr><td><?= e($r['no_slip']) ?></td><td><?= e($r['nik']) ?></td><td><?= e($r['nama']) ?></td><td class="r"><?= rupiah($r['gaji_bersih']) ?></td><td><?= tgl($r['tgl_bayar']) ?></td>
<td class="r"><a class="btn sm ghost" href="slip.php?id=<?= (int)$r['id'] ?>">Slip</a>
<form method="post" style="display:inline" data-confirm="Hapus data gaji ini?"><?= csrf_field() ?><input type="hidden" name="_act" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><input type="hidden" name="periode" value="<?= e($per) ?>"><button class="btn sm danger">Hapus</button></form></td></tr>
<?php endforeach; ?>
<?php if (!$data): ?><tr><td colspan="6">Belum ada gaji yang diproses pada periode ini.</td></tr><?php endif; ?>
</tbody><tfoot><tr><td colspan="3" class="r">Total</td><td class="r"><?= rupiah($sum) ?></td><td colspan="2"></td></tr></tfoot></table></div>
<?php page_footer();
