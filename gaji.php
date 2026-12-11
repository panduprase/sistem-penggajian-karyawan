<?php
require __DIR__ . '/includes/init.php';
$kar = rows("SELECT k.id, k.nik, k.nama, j.nama jabatan, j.gaji_pokok, j.tunj_jabatan FROM karyawan k JOIN jabatan j ON j.id=k.jabatan_id WHERE k.status='Aktif' ORDER BY k.nama");
$err = [];
$in = ['karyawan_id' => '', 'periode' => date('Y-m'), 'tgl_bayar' => date('Y-m-d'), 'tunj_lain' => 0, 'lembur_jam' => 0, 'potongan_lain' => 0, 'catatan' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($in as $k => $v) { $in[$k] = post($k, (string)$v); }
    $k = row("SELECT k.id, j.gaji_pokok, j.tunj_jabatan FROM karyawan k JOIN jabatan j ON j.id=k.jabatan_id WHERE k.id=? AND k.status='Aktif'", [(int)$in['karyawan_id']]);
    if (!$k) { $err[] = 'Pilih karyawan aktif.'; }
    if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $in['periode'])) { $err[] = 'Periode tidak valid.'; }
    if (!strtotime($in['tgl_bayar'])) { $err[] = 'Tanggal bayar tidak valid.'; }
    foreach (['tunj_lain', 'lembur_jam', 'potongan_lain'] as $f) {
        if (!is_numeric($in[$f]) || $in[$f] < 0) { $err[] = 'Nilai ' . str_replace('_', ' ', $f) . ' harus angka 0 atau lebih.'; }
    }
    if (!$err && val("SELECT id FROM gaji WHERE karyawan_id=? AND periode=?", [$k['id'], $in['periode']])) { $err[] = 'Gaji karyawan ini untuk periode tersebut sudah pernah diproses.'; }
    if (!$err) {
        $lembur = round($in['lembur_jam'] * TARIF_LEMBUR_PER_JAM);
        $bpjs = round($k['gaji_pokok'] * BPJS_PERSEN / 100);
        $bersih = $k['gaji_pokok'] + $k['tunj_jabatan'] + $in['tunj_lain'] + $lembur - $bpjs - $in['potongan_lain'];
        if ($bersih < 0) { $err[] = 'Potongan melebihi total penghasilan.'; }
        else {
            try {
                $no = next_no('SLIP', 'gaji', 'no_slip');
                q("INSERT INTO gaji (no_slip, karyawan_id, periode, gaji_pokok, tunj_jabatan, tunj_lain, lembur_jam, upah_lembur, potongan_bpjs, potongan_lain, gaji_bersih, tgl_bayar, catatan, user_id) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
                  [$no, $k['id'], $in['periode'], $k['gaji_pokok'], $k['tunj_jabatan'], $in['tunj_lain'], $in['lembur_jam'], $lembur, $bpjs, $in['potongan_lain'], $bersih, $in['tgl_bayar'], $in['catatan'] ?: null, $_SESSION['user']['id']]);
                flash('Gaji berhasil diproses (' . $no . ').');
                redirect('slip.php?id=' . (int)$pdo->lastInsertId());
            } catch (PDOException $e) { $err[] = 'Gaji gagal disimpan. Coba lagi.'; }
        }
    }
}
page_header('Proses Gaji');
if ($err) { echo '<div class="alert err">' . implode('<br>', array_map('e', $err)) . '</div>'; }
?>
<form method="post" class="card form"><?= csrf_field() ?>
<div class="grid2">
  <div><label>Karyawan *</label><select name="karyawan_id" id="kar" required onchange="calc()"><option value="">- pilih karyawan -</option>
    <?php foreach ($kar as $r): ?><option value="<?= (int)$r['id'] ?>" data-gp="<?= (float)$r['gaji_pokok'] ?>" data-tj="<?= (float)$r['tunj_jabatan'] ?>"<?= (string)$in['karyawan_id'] === (string)$r['id'] ? ' selected' : '' ?>><?= e($r['nik'] . ' - ' . $r['nama'] . ' (' . $r['jabatan'] . ')') ?></option><?php endforeach; ?></select></div>
  <div><label>Periode *</label><input type="month" name="periode" value="<?= e($in['periode']) ?>" required></div>
  <div><label>Tanggal Bayar *</label><input type="date" name="tgl_bayar" value="<?= e($in['tgl_bayar']) ?>" required></div>
  <div><label>Tunjangan Lain (Rp)</label><input type="number" min="0" step="any" name="tunj_lain" id="tl" value="<?= e($in['tunj_lain']) ?>" oninput="calc()"></div>
  <div><label>Lembur (jam) &mdash; <?= rupiah(TARIF_LEMBUR_PER_JAM) ?>/jam</label><input type="number" min="0" step="0.5" name="lembur_jam" id="lj" value="<?= e($in['lembur_jam']) ?>" oninput="calc()"></div>
  <div><label>Potongan Lain (Rp)</label><input type="number" min="0" step="any" name="potongan_lain" id="pl" value="<?= e($in['potongan_lain']) ?>" oninput="calc()"></div>
</div>
<label>Catatan</label><input name="catatan" maxlength="255" value="<?= e($in['catatan']) ?>">
<h3>Rincian Perhitungan</h3>
<table class="tbl"><tbody>
<tr><td>Gaji pokok</td><td class="r" id="r_gp">-</td></tr>
<tr><td>Tunjangan jabatan</td><td class="r" id="r_tj">-</td></tr>
<tr><td>Tunjangan lain</td><td class="r" id="r_tl">-</td></tr>
<tr><td>Upah lembur</td><td class="r" id="r_lb">-</td></tr>
<tr><td>Potongan BPJS (<?= (int)BPJS_PERSEN ?>% gaji pokok)</td><td class="r" id="r_bp">-</td></tr>
<tr><td>Potongan lain</td><td class="r" id="r_pl">-</td></tr>
</tbody><tfoot><tr><td>Gaji bersih</td><td class="r" id="r_nt">Rp 0</td></tr></tfoot></table>
<div class="actions"><button class="btn">Proses &amp; Buat Slip</button></div>
</form>
<script>
var TL = <?= (float)TARIF_LEMBUR_PER_JAM ?>, BP = <?= (float)BPJS_PERSEN ?>;
function calc() {
  var s = document.getElementById('kar'), o = s.options[s.selectedIndex];
  var gp = parseFloat(o.getAttribute('data-gp')) || 0, tj = parseFloat(o.getAttribute('data-tj')) || 0;
  var tl = parseFloat(document.getElementById('tl').value) || 0, lj = parseFloat(document.getElementById('lj').value) || 0, pl = parseFloat(document.getElementById('pl').value) || 0;
  var lb = Math.round(lj * TL), bp = Math.round(gp * BP / 100);
  document.getElementById('r_gp').textContent = rp(gp); document.getElementById('r_tj').textContent = rp(tj);
  document.getElementById('r_tl').textContent = rp(tl); document.getElementById('r_lb').textContent = rp(lb);
  document.getElementById('r_bp').textContent = '- ' + rp(bp); document.getElementById('r_pl').textContent = '- ' + rp(pl);
  document.getElementById('r_nt').textContent = rp(gp + tj + tl + lb - bp - pl);
}
calc();
</script>
<?php page_footer();
