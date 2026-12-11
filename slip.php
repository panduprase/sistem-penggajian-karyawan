<?php
require __DIR__ . '/includes/init.php';
$id = (int)($_GET['id'] ?? 0);
$g = row("SELECT g.*, k.nik, k.nama, j.nama jabatan FROM gaji g JOIN karyawan k ON k.id=g.karyawan_id JOIN jabatan j ON j.id=k.jabatan_id WHERE g.id=?", [$id]);
if (!$g) { http_response_code(404); die('Slip gaji tidak ditemukan.'); }
$bulan = ['01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April', '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus', '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'];
list($th, $bl) = explode('-', $g['periode']);
page_header('Slip Gaji ' . $g['no_slip']);
?>
<div class="nota">
  <div class="head"><h2>SLIP GAJI KARYAWAN</h2><div class="muted">Periode <?= e($bulan[$bl] . ' ' . $th) ?></div></div>
  <div class="meta"><div>No. Slip: <b><?= e($g['no_slip']) ?></b></div><div>Tgl Bayar: <?= tgl($g['tgl_bayar']) ?></div><div>Nama: <b><?= e($g['nama']) ?></b></div><div>NIK: <?= e($g['nik']) ?></div><div>Jabatan: <?= e($g['jabatan']) ?></div></div>
  <table class="tbl"><thead><tr><th>Penghasilan</th><th class="r">Jumlah</th></tr></thead><tbody>
    <tr><td>Gaji pokok</td><td class="r"><?= rupiah($g['gaji_pokok']) ?></td></tr>
    <tr><td>Tunjangan jabatan</td><td class="r"><?= rupiah($g['tunj_jabatan']) ?></td></tr>
    <tr><td>Tunjangan lain</td><td class="r"><?= rupiah($g['tunj_lain']) ?></td></tr>
    <tr><td>Upah lembur (<?= e($g['lembur_jam']) ?> jam)</td><td class="r"><?= rupiah($g['upah_lembur']) ?></td></tr>
  </tbody><thead><tr><th>Potongan</th><th class="r">Jumlah</th></tr></thead><tbody>
    <tr><td>BPJS</td><td class="r">- <?= rupiah($g['potongan_bpjs']) ?></td></tr>
    <tr><td>Potongan lain</td><td class="r">- <?= rupiah($g['potongan_lain']) ?></td></tr>
  </tbody><tfoot><tr><td>GAJI BERSIH DITERIMA</td><td class="r"><?= rupiah($g['gaji_bersih']) ?></td></tr></tfoot></table>
  <?php if ($g['catatan']): ?><p class="muted">Catatan: <?= e($g['catatan']) ?></p><?php endif; ?>
  <div class="meta" style="margin-top:30px;text-align:center"><div>Penerima<br><br><br>( <?= e($g['nama']) ?> )</div><div>Bagian Keuangan<br><br><br>( <?= e($_SESSION['user']['nama']) ?> )</div></div>
</div>
<div class="actions noprint" style="justify-content:center"><button class="btn" onclick="window.print()">Cetak Slip</button><a class="btn ghost" href="daftar.php?periode=<?= e($g['periode']) ?>">Kembali</a></div>
<?php page_footer();
