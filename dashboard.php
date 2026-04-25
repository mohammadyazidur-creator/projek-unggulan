<?php
require 'koneksi.php';

// Query untuk menghitung total siswa
 $result_siswa = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM siswa");
 $data_siswa = mysqli_fetch_assoc($result_siswa);
 $total_siswa = $data_siswa['total'];

// Query untuk menghitung total kelas
 $result_kelas = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM kelas");
 $data_kelas = mysqli_fetch_assoc($result_kelas);
 $total_kelas = $data_kelas['total'];

// Query untuk menghitung total jadwal
 $result_jadwal = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM jadwal_piket");
 $data_jadwal = mysqli_fetch_assoc($result_jadwal);
 $total_jadwal = $data_jadwal['total'];
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - PiketKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
    :root {
        --primary-blue: #2563eb;
        --secondary-blue: #3b82f6;
        --light-blue: #dbeafe;
        --accent-blue: #1e40af;
        --dark-blue: #1e3a8a;
        --white: #ffffff;
        --gray-light: #f8fafc;
        --gray-medium: #64748b;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
        font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
        color: #1e293b;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        line-height: 1.6;
    }

    .navbar {
        background: var(--primary-blue);
        backdrop-filter: blur(10px);
        box-shadow: 0 4px 20px rgba(37, 99, 235, 0.15);
        padding: 1rem 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .navbar-brand {
        font-weight: 700;
        font-size: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .navbar-brand i {
        background: rgba(255, 255, 255, 0.2);
        padding: 0.5rem;
        border-radius: 12px;
    }

    .nav-link {
        font-weight: 500;
        padding: 0.5rem 1rem !important;
        border-radius: 8px;
        margin: 0 0.25rem;
        transition: all 0.3s ease;
    }

    .nav-link:hover,
    .nav-link.active {
        background: rgba(255, 255, 255, 0.15);
        transform: translateY(-2px);
    }

    .main-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 2rem 1.5rem;
        width: 100%;
        flex: 1;
    }

    .page-header {
        text-align: center;
        margin-bottom: 3rem;
    }

    .page-title {
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--dark-blue);
        margin-bottom: 0.5rem;
        position: relative;
        display: inline-block;
    }

    .page-title:after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 4px;
        background: var(--primary-blue);
        border-radius: 2px;
    }

    .page-subtitle {
        font-size: 1.1rem;
        color: var(--gray-medium);
        max-width: 600px;
        margin: 1rem auto 0;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.5rem;
        margin-bottom: 3rem;
    }

    .stat-card {
        background: var(--white);
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(226, 232, 240, 0.8);
    }

    .stat-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    }

    .stat-card:before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 5px;
        background: var(--primary-blue);
    }

    .stat-icon {
        width: 70px;
        height: 70px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.5rem;
        background: var(--light-blue);
        color: var(--primary-blue);
        font-size: 1.8rem;
    }

    .stat-content h3 {
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--dark-blue);
        margin-bottom: 0.5rem;
        line-height: 1;
    }

    .stat-content p {
        color: var(--gray-medium);
        font-weight: 500;
        margin-bottom: 0;
    }

    .info-card {
        background: var(--white);
        border-radius: 20px;
        padding: 2.5rem;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        margin-bottom: 2rem;
        border: 1px solid rgba(226, 232, 240, 0.8);
    }

    .info-card h3 {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--dark-blue);
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .info-card h3 i {
        color: var(--primary-blue);
    }

    .info-card p {
        color: var(--gray-medium);
        margin-bottom: 1.5rem;
        font-size: 1.05rem;
    }

    .info-card code {
        background: var(--light-blue);
        color: var(--primary-blue);
        padding: 0.25rem 0.5rem;
        border-radius: 6px;
        font-weight: 500;
    }

    .btn-primary {
        background: var(--primary-blue);
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        background: var(--accent-blue);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(37, 99, 235, 0.3);
    }

    .btn-outline {
        background: transparent;
        border: 2px solid var(--primary-blue);
        color: var(--primary-blue);
        padding: 0.75rem 1.5rem;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-outline:hover {
        background: var(--primary-blue);
        color: white;
        transform: translateY(-2px);
    }

    .floating-shape {
        position: fixed;
        z-index: -1;
        opacity: 0.05;
    }

    .shape-1 {
        top: 10%;
        left: 5%;
        width: 200px;
        height: 200px;
        background: var(--primary-blue);
        border-radius: 50%;
    }

    .shape-2 {
        bottom: 15%;
        right: 8%;
        width: 150px;
        height: 150px;
        background: var(--primary-blue);
        border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
    }

    /* Sticky footer */
    .content-wrapper {
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .footer {
        background: var(--dark-blue);
        color: white;
        padding: 2rem 0;
        margin-top: auto;
    }

    @media (max-width: 768px) {
        .page-title {
            font-size: 2rem;
        }

        .main-container {
            padding: 1rem;
        }

        .navbar-brand {
            font-size: 1.2rem;
        }

        .navbar-brand i {
            padding: 0.4rem;
            font-size: 0.9rem;
        }

        .nav-link {
            padding: 0.4rem 0.8rem !important;
            font-size: 0.9rem;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }

        .info-card {
            padding: 1.5rem;
        }
    }

    /* Responsif untuk tablet */
    @media (min-width: 769px) and (max-width: 1024px) {
        .main-container {
            padding: 1.5rem;
        }
    }

    .badge-new {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        margin-left: 0.5rem;
    }

    .stat-number {
        animation: countUp 1.5s ease-out;
    }

    @keyframes countUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .floating-shape {
        animation: float 6s ease-in-out infinite;
    }

    .shape-2 {
        animation-delay: 3s;
    }

    @keyframes float {
        0% {
            transform: translateY(0px);
        }
        50% {
            transform: translateY(-20px);
        }
        100% {
            transform: translateY(0px);
        }
    }
    </style>
</head>

<body>
    <!-- Floating Background Shapes -->
    <div class="floating-shape shape-1"></div>
    <div class="floating-shape shape-2"></div>

    <!-- Header/Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-school"></i>
                Jadwal Piket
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

    <!-- Main Content -->
    <div class="content-wrapper">
        <div class="main-container">
            <div class="page-header">
                <h1 class="page-title">Dashboard Sistem Piket</h1>
                <p class="page-subtitle">Kelola jadwal piket sekolah dengan antarmuka yang intuitif dan efisien</p>
            </div>

            <!-- Statistik Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number"><?php echo $total_siswa; ?></h3>
                        <p>Total Siswa Terdaftar</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-door-open"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number"><?php echo $total_kelas; ?></h3>
                        <p>Kelas Aktif</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number"><?php echo $total_jadwal; ?></h3>
                        <p>Jadwal Piket Aktif</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <p class="mb-0">&copy; 2025 Sistem Piket Sekolah by M.Yazidur Rizky and Bariur Roif Aflah.</p>
                    <small>Dibuat dengan <i class="fas fa-heart" style="color: #f87171;"></i> untuk pendidikan yang lebih baik</small>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Animasi counter untuk statistik
        document.addEventListener('DOMContentLoaded', function() {
            const counters = document.querySelectorAll('.stat-number');
            const speed = 200;
            
            counters.forEach(counter => {
                const animate = () => {
                    const value = +counter.getAttribute('data-count');
                    const data = +counter.innerText;
                    const time = value / speed;
                    
                    if (data < value) {
                        counter.innerText = Math.ceil(data + time);
                        setTimeout(animate, 1);
                    } else {
                        counter.innerText = value;
                    }
                }
                
                // Simpan nilai asli untuk animasi
                counter.setAttribute('data-count', counter.innerText);
                // Reset ke 0 untuk animasi
                counter.innerText = 0;
                
                // Mulai animasi setelah delay singkat
                setTimeout(animate, 300);
            });
        });
    </script>
</body>

</html>