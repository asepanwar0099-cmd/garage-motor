CREATE DATABASE IF NOT EXISTS garage_motor CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE garage_motor;

SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS tukar_tambah, detail_penjualan, penjualan, detail_barang_masuk, barang_masuk, booking_unit, foto_unit_motor, unit_motor, supplier, kategori, pengaturan_showroom, users;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE users (
  id_user INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_lengkap VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('owner','admin_penjualan','admin_gudang') NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE kategori (
  id_kategori INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_kategori VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE supplier (
  id_supplier INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_supplier VARCHAR(100) NOT NULL,
  jenis_supplier ENUM('Main Dealer','Perorangan/Tukar Tambah','Vendor Part') NOT NULL,
  no_hp VARCHAR(20),
  alamat TEXT
) ENGINE=InnoDB;

CREATE TABLE unit_motor (
  id_unit INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  kode_unit VARCHAR(30) NOT NULL UNIQUE,
  id_kategori INT UNSIGNED NOT NULL,
  merk VARCHAR(50) NOT NULL,
  model VARCHAR(100) NOT NULL,
  tahun_rakit YEAR NOT NULL,
  warna VARCHAR(50),
  kondisi ENUM('Baru','Bekas Mulus','Modif Supermoto') NOT NULL,
  tipe_velg ENUM('Trail Ori 21-18','Supermoto 17-17') NOT NULL,
  odometer_km INT UNSIGNED DEFAULT 0,
  no_rangka VARCHAR(50) NOT NULL UNIQUE,
  no_mesin VARCHAR(50) NOT NULL UNIQUE,
  no_polisi VARCHAR(30),
  kelengkapan_surat ENUM('STNK & BPKB Lengkap','STNK Only','Faktur Baru') NOT NULL,
  status_pajak ENUM('Pajak Hidup','Pajak Mati') NOT NULL,
  masa_berlaku_stnk DATE,
  harga_beli DECIMAL(15,2) NOT NULL DEFAULT 0,
  biaya_rekondisi DECIMAL(15,2) NOT NULL DEFAULT 0,
  harga_jual DECIMAL(15,2) NOT NULL,
  status_unit ENUM('Tersedia','Rekondisi','Booking','Terjual') NOT NULL DEFAULT 'Tersedia',
  link_video_mesin VARCHAR(255),
  deskripsi TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori)
) ENGINE=InnoDB;

CREATE TABLE foto_unit_motor (
  id_foto INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_unit INT UNSIGNED NOT NULL,
  file_foto VARCHAR(255) NOT NULL,
  keterangan_sudut VARCHAR(100),
  is_utama TINYINT(1) NOT NULL DEFAULT 0,
  FOREIGN KEY (id_unit) REFERENCES unit_motor(id_unit) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE barang_masuk (
  id_barang_masuk INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  no_faktur_masuk VARCHAR(50) NOT NULL UNIQUE,
  tanggal_masuk DATE NOT NULL,
  id_supplier INT UNSIGNED NOT NULL,
  id_user INT UNSIGNED NOT NULL,
  total_modal DECIMAL(15,2) NOT NULL DEFAULT 0,
  keterangan TEXT,
  FOREIGN KEY (id_supplier) REFERENCES supplier(id_supplier),
  FOREIGN KEY (id_user) REFERENCES users(id_user)
) ENGINE=InnoDB;

CREATE TABLE detail_barang_masuk (
  id_detail_masuk INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_barang_masuk INT UNSIGNED NOT NULL,
  id_unit INT UNSIGNED NOT NULL,
  harga_modal DECIMAL(15,2) NOT NULL,
  biaya_tambahan DECIMAL(15,2) NOT NULL DEFAULT 0,
  FOREIGN KEY (id_barang_masuk) REFERENCES barang_masuk(id_barang_masuk) ON DELETE CASCADE,
  FOREIGN KEY (id_unit) REFERENCES unit_motor(id_unit)
) ENGINE=InnoDB;

CREATE TABLE booking_unit (
  id_booking INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  kode_booking VARCHAR(50) NOT NULL UNIQUE,
  id_unit INT UNSIGNED NOT NULL,
  nama_pemesan VARCHAR(100) NOT NULL,
  no_wa VARCHAR(20),
  nominal_dp DECIMAL(15,2) NOT NULL,
  tanggal_booking DATE NOT NULL,
  batas_pelunasan DATE NOT NULL,
  status_booking ENUM('Aktif','Selesai/Lunas','Batal/Hangus') NOT NULL DEFAULT 'Aktif',
  FOREIGN KEY (id_unit) REFERENCES unit_motor(id_unit)
) ENGINE=InnoDB;

CREATE TABLE penjualan (
  id_penjualan INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  no_invoice VARCHAR(50) NOT NULL UNIQUE,
  tanggal_jual DATE NOT NULL,
  nama_pembeli VARCHAR(100) NOT NULL,
  nik_ktp VARCHAR(20),
  no_wa_pembeli VARCHAR(20),
  alamat_pembeli TEXT,
  metode_pembayaran ENUM('Cash Tunai','Transfer Bank','Kredit Leasing') NOT NULL,
  nama_leasing ENUM('Cash','FIF','Adira','WOM') DEFAULT 'Cash',
  uang_muka_dp DECIMAL(15,2) DEFAULT 0,
  tenor_bulan SMALLINT DEFAULT 0,
  is_tukar_tambah TINYINT(1) DEFAULT 0,
  potongan_tukar_tambah DECIMAL(15,2) DEFAULT 0,
  total_harga_jual DECIMAL(15,2) NOT NULL,
  total_bayar_akhir DECIMAL(15,2) NOT NULL,
  laba_bersih DECIMAL(15,2) NOT NULL DEFAULT 0,
  id_user INT UNSIGNED NOT NULL,
  FOREIGN KEY (id_user) REFERENCES users(id_user)
) ENGINE=InnoDB;

CREATE TABLE detail_penjualan (
  id_detail_penjualan INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_penjualan INT UNSIGNED NOT NULL,
  id_unit INT UNSIGNED NOT NULL,
  harga_satuan DECIMAL(15,2) NOT NULL,
  FOREIGN KEY (id_penjualan) REFERENCES penjualan(id_penjualan) ON DELETE CASCADE,
  FOREIGN KEY (id_unit) REFERENCES unit_motor(id_unit)
) ENGINE=InnoDB;

CREATE TABLE tukar_tambah (
  id_tradein INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_penjualan INT UNSIGNED NOT NULL,
  id_unit_masuk_baru INT UNSIGNED NOT NULL,
  merk_motor_lama VARCHAR(50),
  model_motor_lama VARCHAR(100),
  tahun_motor_lama YEAR,
  no_polisi_lama VARCHAR(30),
  no_rangka_lama VARCHAR(50) UNIQUE,
  no_mesin_lama VARCHAR(50) UNIQUE,
  harga_taksiran DECIMAL(15,2),
  FOREIGN KEY (id_penjualan) REFERENCES penjualan(id_penjualan) ON DELETE CASCADE,
  FOREIGN KEY (id_unit_masuk_baru) REFERENCES unit_motor(id_unit)
) ENGINE=InnoDB;

CREATE TABLE pengaturan_showroom (
  id_setting INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_showroom VARCHAR(100) NOT NULL,
  alamat_lengkap TEXT,
  no_wa_admin VARCHAR(20),
  nama_bank VARCHAR(50),
  no_rekening VARCHAR(50),
  atas_nama_rekening VARCHAR(100),
  jam_operasional VARCHAR(100),
  embed_google_maps TEXT
) ENGINE=InnoDB;

INSERT INTO users (nama_lengkap, username, password, role) VALUES
('Owner Garage Motor','owner','$2y$12$0q2dbkoAatyQHBIjTen84eE20TuM4h1MByDJ5Shb3Ew1aYjSHD.qy','owner'),
('Admin Penjualan','sales','$2y$12$diS5yXUwTOvzvdjNr7goqOJFpTawTFwUMT.uQ8582dVGvjfMJkqgG','admin_penjualan'),
('Admin Gudang','gudang','$2y$12$GJ5I9/AO3V9NLbwuOSrMKu7rkheSNiNTz6yNLQF6irHityfwyYxLe','admin_gudang');

INSERT INTO kategori (nama_kategori) VALUES
('Trail 150cc'),('Trail 230cc+'),('Supermoto Modif'),('Sparepart & Decal');

INSERT INTO supplier (nama_supplier,jenis_supplier,no_hp,alamat) VALUES
('Main Dealer Lampung','Main Dealer','081100000001','Jl. Raya Pringsewu'),
('Bengkel Stock Perorangan','Perorangan/Tukar Tambah','081100000002','Kalirejo'),
('Aksesoris Trail Lampung','Vendor Part','081100000003','Pringsewu');

INSERT INTO pengaturan_showroom (nama_showroom,alamat_lengkap,no_wa_admin,nama_bank,no_rekening,atas_nama_rekening,jam_operasional,embed_google_maps) VALUES
('Garage Motor','Kalirejo, Pringsewu, Lampung','6281234567890','BCA','1234567890','GARAGE MOTOR','Senin-Sabtu 08.00-17.00','<iframe src="https://www.google.com/maps?q=Kalirejo%2C%20Pringsewu%2C%20Lampung&amp;output=embed" width="100%" height="220" style="border:0" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>');

INSERT INTO unit_motor (kode_unit,id_kategori,merk,model,tahun_rakit,warna,kondisi,tipe_velg,odometer_km,no_rangka,no_mesin,no_polisi,kelengkapan_surat,status_pajak,masa_berlaku_stnk,harga_beli,biaya_rekondisi,harga_jual,status_unit,deskripsi) VALUES
('GM-CRF-001',1,'Honda','CRF150L',2024,'Extreme Red','Baru','Trail Ori 21-18',12,'MH1KCA11124CRF001','KCA10E1124CRF001','BE 4521 UK','STNK & BPKB Lengkap','Pajak Hidup','2026-12-31',32500000,750000,34500000,'Tersedia','Siap pakai untuk trail dan harian.'),
('GM-KLX-001',1,'Kawasaki','KLX 150 BF SE',2023,'Lime Green','Bekas Mulus','Trail Ori 21-18',4200,'MH4LX150B23KLX001','LX150E23KLX001','BE 7712 KL','STNK & BPKB Lengkap','Pajak Hidup','2026-10-31',27000000,1250000,29500000,'Tersedia','Perawatan terawat, mesin halus.'),
('GM-WR-001',1,'Yamaha','WR155R',2024,'Blue Navy','Baru','Trail Ori 21-18',8,'MH3RG46124WR001','RG46E124WR001','BE 8899 WR','Faktur Baru','Pajak Hidup','2027-01-31',34000000,500000,37000000,'Rekondisi','Unit baru dengan prep service showroom.');

