<?php
// common header for pages
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Jadwal Piket Ringan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
  </head>
  <body>
<!-- Header/Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">
            <i class="fas fa-school"></i>
            PiketKu
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="dashboard.php">
                        <i class="fas fa-home me-1"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="siswa.php">
                        <i class="fas fa-users me-1"></i> Siswa
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="kelas.php">
                        <i class="fas fa-door-open me-1"></i> Kelas
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="jadwal.php">
                        <i class="fas fa-calendar-alt me-1"></i> Jadwal
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="cetak_jadwal.php">
                        <i class="fas fa-print me-1"></i> Cetak Jadwal
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<script>// Navbar functionality (Bootstrap 5)
document.addEventListener('DOMContentLoaded', function() {
    // Bootstrap 5 components are initialized automatically
    // No additional JavaScript needed for basic navbar functionality
});</script>
  <div class="container my-4">
