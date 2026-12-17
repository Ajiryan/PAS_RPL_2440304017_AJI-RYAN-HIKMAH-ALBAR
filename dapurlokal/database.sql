CREATE DATABASE IF NOT EXISTS dapurlokal;
USE dapurlokal;

DROP TABLE IF EXISTS riwayat_produksi;
DROP TABLE IF EXISTS pesanan;
DROP TABLE IF EXISTS resep;
DROP TABLE IF EXISTS produk;
DROP TABLE IF EXISTS bahan_baku;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('pelanggan','produksi','pemilik') NOT NULL
);

CREATE TABLE bahan_baku (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  kategori VARCHAR(50),
  satuan VARCHAR(10) NOT NULL,
  asal VARCHAR(100),
  harga INT NOT NULL,
  stok INT NOT NULL
);

CREATE TABLE pesanan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  pelanggan VARCHAR(100) NOT NULL,
  bahan_id INT NOT NULL,
  qty INT NOT NULL,
  catatan VARCHAR(200),
  total INT NOT NULL,
  status ENUM('Menunggu','Diproduksi','Selesai') NOT NULL DEFAULT 'Menunggu',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (bahan_id) REFERENCES bahan_baku(id) ON DELETE CASCADE
);

CREATE TABLE riwayat_produksi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pesanan_id INT NULL,
  bahan_id INT NULL,
  tahap VARCHAR(50) NOT NULL,
  jumlah INT NOT NULL,
  sisa INT NOT NULL,
  waktu TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (pesanan_id) REFERENCES pesanan(id) ON DELETE CASCADE,
  FOREIGN KEY (bahan_id) REFERENCES bahan_baku(id) ON DELETE CASCADE
);

-- Akun demo, password: demo123
INSERT INTO users (nama,username,password,role) VALUES ('Pelanggan','pelanggan','$2y$10$Ep51eC2ecl8HO1qHHbGYce1rJC9Iaeobqpw39G.5UB2etlbLWe.si','pelanggan');
INSERT INTO users (nama,username,password,role) VALUES ('Produksi','produksi','$2y$10$ptMxQvVOFRYffT3qHlBKde7tUQ0irzLzTHs2LhIC7lX8JjIOmgGw2','produksi');
INSERT INTO users (nama,username,password,role) VALUES ('Pemilik','pemilik','$2y$10$T0PexTjIkTHivLh1tdS7BOFRTWWm7Ty3hh96..c1aSJw/z7XY8yhq','pemilik');

-- Contoh bahan baku lokal awal
INSERT INTO bahan_baku (nama,kategori,satuan,asal,harga,stok) VALUES
  ('Ikan Tenggiri Giling', 'Hasil Laut', 'g', 'Nelayan pesisir lokal', 120, 5000),
  ('Udang Segar Tambak', 'Hasil Laut', 'g', 'Tambak pesisir lokal', 95, 4000),
  ('Tepung Tapioka Singkong', 'Tepung & Umbi', 'g', 'Sentra singkong desa', 25, 10000),
  ('Cabai Merah Keriting', 'Rempah & Cabai', 'g', 'Petani dataran tinggi', 65, 3000),
  ('Kelapa Parut Segar', 'Kelapa & Nira', 'g', 'Kebun kelapa rakyat', 30, 6000),
  ('Gula Aren Cetak', 'Kelapa & Nira', 'g', 'Pengrajin nira lokal', 45, 3500);
