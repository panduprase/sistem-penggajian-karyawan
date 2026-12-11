CREATE DATABASE IF NOT EXISTS db_penggajian CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_penggajian;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL,
  password VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE jabatan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(80) NOT NULL UNIQUE,
  gaji_pokok DECIMAL(12,0) NOT NULL DEFAULT 0,
  tunj_jabatan DECIMAL(12,0) NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE karyawan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nik VARCHAR(20) NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL,
  jabatan_id INT NOT NULL,
  tgl_masuk DATE NULL,
  telepon VARCHAR(20) NULL,
  status ENUM('Aktif','Nonaktif') NOT NULL DEFAULT 'Aktif',
  FOREIGN KEY (jabatan_id) REFERENCES jabatan(id)
) ENGINE=InnoDB;

CREATE TABLE gaji (
  id INT AUTO_INCREMENT PRIMARY KEY,
  no_slip VARCHAR(30) NOT NULL UNIQUE,
  karyawan_id INT NOT NULL,
  periode CHAR(7) NOT NULL,
  gaji_pokok DECIMAL(12,0) NOT NULL,
  tunj_jabatan DECIMAL(12,0) NOT NULL,
  tunj_lain DECIMAL(12,0) NOT NULL DEFAULT 0,
  lembur_jam DECIMAL(5,1) NOT NULL DEFAULT 0,
  upah_lembur DECIMAL(12,0) NOT NULL DEFAULT 0,
  potongan_bpjs DECIMAL(12,0) NOT NULL DEFAULT 0,
  potongan_lain DECIMAL(12,0) NOT NULL DEFAULT 0,
  gaji_bersih DECIMAL(14,0) NOT NULL,
  tgl_bayar DATE NOT NULL,
  catatan VARCHAR(255) NULL,
  user_id INT NOT NULL,
  UNIQUE KEY uq_karyawan_periode (karyawan_id, periode),
  FOREIGN KEY (karyawan_id) REFERENCES karyawan(id)
) ENGINE=InnoDB;

INSERT INTO users (username, nama, password) VALUES ('admin', 'Administrator', '$2y$12$K3fseJRORIbCmvkGsPugkeajWo2z97LnDRSee6jMM6/g7TYmyspba');
INSERT INTO jabatan (nama, gaji_pokok, tunj_jabatan) VALUES
('Manager', 8000000, 2000000), ('Supervisor', 6000000, 1000000), ('Staff Administrasi', 4500000, 500000), ('Operator', 4000000, 300000);
INSERT INTO karyawan (nik, nama, jabatan_id, tgl_masuk, telepon, status) VALUES
('K-001', 'Rudi Hartono', 1, '2020-01-10', '081111111111', 'Aktif'),
('K-002', 'Sari Wulandari', 2, '2021-03-15', '081222222222', 'Aktif'),
('K-003', 'Dimas Prakoso', 3, '2022-07-01', '081333333333', 'Aktif'),
('K-004', 'Lina Marlina', 4, '2023-02-20', '081444444444', 'Aktif');
