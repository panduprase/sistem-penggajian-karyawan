<?php
require __DIR__ . '/includes/init.php';
crud([
    'table' => 'jabatan', 'title' => 'Data Jabatan',
    'fields' => [
        'nama' => ['label' => 'Nama Jabatan', 'required' => true],
        'gaji_pokok' => ['label' => 'Gaji Pokok (Rp)', 'type' => 'number', 'required' => true, 'min' => 0, 'fmt' => 'rupiah'],
        'tunj_jabatan' => ['label' => 'Tunjangan Jabatan (Rp)', 'type' => 'number', 'required' => true, 'min' => 0, 'fmt' => 'rupiah'],
    ],
    'search' => ['nama'], 'order' => 'nama ASC',
]);
