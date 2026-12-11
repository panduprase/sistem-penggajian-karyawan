<?php
// Konfigurasi koneksi database - sesuaikan dengan MySQL/XAMPP Anda
const DB_HOST = 'localhost';
const DB_NAME = 'db_penggajian';
const DB_USER = 'root';
const DB_PASS = '';
const APP_NAME = 'SIM Penggajian';
const TARIF_LEMBUR_PER_JAM = 25000;   // upah lembur per jam
const BPJS_PERSEN = 3;                  // potongan BPJS (% dari gaji pokok)
date_default_timezone_set('Asia/Jakarta');
$MENU = ['Utama' => ['index.php' => 'Dashboard'], 'Penggajian' => ['gaji.php' => 'Proses Gaji', 'daftar.php' => 'Daftar Gaji', 'laporan.php' => 'Laporan Bulanan'], 'Master Data' => ['karyawan.php' => 'Karyawan', 'jabatan.php' => 'Jabatan']];
