<?php
$conn = new mysqli('localhost', 'root', '', 'jadwal_piket_ringan');

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Create kelompok table
$sql1 = 'CREATE TABLE IF NOT EXISTS kelompok (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4';

// Create kelompok_siswa table
$sql2 = 'CREATE TABLE IF NOT EXISTS kelompok_siswa (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kelompok_id INT NOT NULL,
  siswa_id INT NOT NULL,
  FOREIGN KEY (kelompok_id) REFERENCES kelompok(id) ON DELETE CASCADE,
  FOREIGN KEY (siswa_id) REFERENCES siswa(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4';

if ($conn->query($sql1) === TRUE && $conn->query($sql2) === TRUE) {
    echo 'Tabel kelompok dan kelompok_siswa berhasil dibuat!';
} else {
    echo 'Error: ' . $conn->error;
}

$conn->close();
?>
