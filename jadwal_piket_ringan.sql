-- Database: jadwal_piket_ringan
CREATE DATABASE IF NOT EXISTS jadwal_piket_ringan DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE jadwal_piket_ringan;

-- tabel siswa
CREATE TABLE IF NOT EXISTS siswa (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(255) NOT NULL,
  nis VARCHAR(50),
  kelas_id INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- tabel kelas
CREATE TABLE IF NOT EXISTS kelas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- tabel jadwal_piket
CREATE TABLE IF NOT EXISTS jadwal_piket (
  id INT AUTO_INCREMENT PRIMARY KEY,
  hari VARCHAR(50) NOT NULL,
  nama_siswa1 VARCHAR(255),
  nama_siswa2 VARCHAR(255),
  nama_siswa3 VARCHAR(255),
  nama_siswa4 VARCHAR(255)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- tabel kelompok
CREATE TABLE IF NOT EXISTS kelompok (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- tabel kelompok_siswa
CREATE TABLE IF NOT EXISTS kelompok_siswa (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kelompok_id INT NOT NULL,
  siswa_id INT NOT NULL,
  FOREIGN KEY (kelompok_id) REFERENCES kelompok(id) ON DELETE CASCADE,
  FOREIGN KEY (siswa_id) REFERENCES siswa(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- contoh data
INSERT INTO kelas (nama) VALUES ('X-1'),('X-2'),('XI-1');
INSERT INTO siswa (nama, nis, kelas_id) VALUES 
('Ani','1001',1),
('Budi','1002',1),
('Cici','1003',2),
('Dedi','1004',3);

INSERT INTO jadwal_piket (hari, nama_siswa1, nama_siswa2, nama_siswa3, nama_siswa4) VALUES
('Senin','Ani','Budi','Cici','Dedi'),
('Selasa','','','',''),
('Rabu','','','','');
