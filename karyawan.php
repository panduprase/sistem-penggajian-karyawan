<?php
require __DIR__ . '/includes/init.php';
crud([
    'table' => 'karyawan', 'title' => 'Data Karyawan',
    'fields' => [
        'nik' => ['label' => 'NIK / ID Karyawan', 'required' => true],
        'nama' => ['label' => 'Nama Lengkap', 'required' => true],
        'jabatan_id' => ['label' => 'Jabatan', 'type' => 'select', 'required' => true, 'options_sql' => 'SELECT id, nama FROM jabatan ORDER BY nama'],
        'tgl_masuk' => ['label' => 'Tanggal Masuk', 'type' => 'date'],
        'telepon' => ['label' => 'Telepon'],
        'status' => ['label' => 'Status', 'type' => 'select', 'required' => true, 'options' => ['Aktif' => 'Aktif', 'Nonaktif' => 'Nonaktif']],
    ],
    'list' => ['nik', 'nama', 'jabatan_id', 'tgl_masuk', 'status'], 'search' => ['nik', 'nama'], 'order' => 'nama ASC',
]);
