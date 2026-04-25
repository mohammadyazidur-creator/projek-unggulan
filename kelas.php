<?php
// Aktifkan semua pelaporan error untuk debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'koneksi.php'; // Cek apakah file ini ada dan tidak error

// --- HANDLER AJAX ---
if (isset($_GET['action']) && $_GET['action'] === 'get_siswa') {
    // Set header untuk JSON
    header('Content-Type: application/json');

    // Cek apakah koneksi benar-benar ada
    if (!isset($koneksi) || !$koneksi) {
        http_response_code(500);
        die(json_encode(['error' => 'Koneksi database gagal atau variabel $koneksi tidak ada. Periksa file koneksi.php']));
    }
    
    $kelas_id = isset($_GET['kelas_id']) ? intval($_GET['kelas_id']) : 0;
    if ($kelas_id === 0) {
        http_response_code(400); // Bad Request
        die(json_encode(['error' => 'Parameter kelas_id tidak valid.']));
    }

    // Query yang sangat sederhana untuk mengurangi kemungkinan error
    $query = "SELECT id, nama, nis FROM siswa WHERE kelas_id = $kelas_id ORDER BY nama ASC";
    
    $siswa_result = mysqli_query($koneksi, $query);

    if (!$siswa_result) {
        http_response_code(500);
        die(json_encode(['error' => 'Query SQL gagal: ' . mysqli_error($koneksi), 'query' => $query]));
    }

    $siswa_list = [];
    while ($s = mysqli_fetch_assoc($siswa_result)) {
        $siswa_list[] = [
            'id'   => $s['id'],
            'nama' => htmlspecialchars($s['nama']),
            'nis'  => htmlspecialchars($s['nis'])
        ];
    }
    
    // Menghentikan script dengan benar
    die(json_encode($siswa_list));
}

// --- HANDLER FORM ---
 $action = $_GET['action'] ?? '';

// Proses form submit (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    
    if ($_POST['mode'] === 'add') {
        mysqli_query($koneksi, "INSERT INTO kelas (nama) VALUES ('$nama')");
    } elseif ($_POST['mode'] === 'edit') {
        $id = intval($_POST['id']);
        mysqli_query($koneksi, "UPDATE kelas SET nama='$nama' WHERE id=$id");
    }
    
    // Redirect setelah proses
    header('Location: kelas.php');
    exit;
}

// Proses delete
if ($action === 'delete') {
    $id = intval($_GET['id']);
    mysqli_query($koneksi, "DELETE FROM kelas WHERE id=$id");
    
    // Redirect setelah proses
    header('Location: kelas.php');
    exit;
}

// Ambil data kelas untuk ditampilkan
 $result = mysqli_query($koneksi, "
    SELECT k.*, 
           COUNT(s.id) as jumlah_siswa 
    FROM kelas k 
    LEFT JOIN siswa s ON k.id = s.kelas_id
    GROUP BY k.id 
    ORDER BY k.id DESC
");

// Siapkan data untuk form edit
 $row = ['id'=>'','nama'=>''];
if ($action === 'edit') {
    $id = intval($_GET['id']);
    $r = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM kelas WHERE id=$id"));
    if ($r) $row = $r;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelas - PiketKu</title>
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
        margin-bottom: 2rem;
    }

    .page-title {
        font-size: 2rem;
        font-weight: 700;
        color: var(--dark-blue);
        margin-bottom: 0.5rem;
    }

    .card {
        background: var(--white);
        border-radius: 16px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        border: 1px solid rgba(226, 232, 240, 0.8);
        margin-bottom: 1.5rem;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
    }

    .card-header {
        background: transparent;
        border-bottom: 1px solid rgba(226, 232, 240, 0.8);
        padding: 1.25rem;
    }

    .card-body {
        padding: 1.25rem;
    }

    .btn {
        border-radius: 8px;
        font-weight: 500;
        padding: 0.5rem 1rem;
        transition: all 0.3s ease;
    }

    .btn-primary {
        background: var(--primary-blue);
        border: none;
    }

    .btn-primary:hover {
        background: var(--accent-blue);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(37, 99, 235, 0.3);
    }

    .btn-success {
        background: #10b981;
        border: none;
    }

    .btn-warning {
        background: #f59e0b;
        border: none;
    }

    .btn-danger {
        background: #ef4444;
        border: none;
    }

    .btn-info {
        background: #3b82f6;
        border: none;
    }

    .table {
        margin-bottom: 0;
    }

    .table thead th {
        border-bottom: 2px solid #dee2e6;
        font-weight: 600;
        color: var(--dark-blue);
    }

    .badge {
        padding: 0.5rem 0.75rem;
        font-weight: 500;
    }

    .modal-content {
        border-radius: 16px;
        border: none;
    }

    .modal-header {
        border-bottom: 1px solid rgba(226, 232, 240, 0.8);
        padding: 1.25rem;
    }

    .modal-footer {
        border-top: 1px solid rgba(226, 232, 240, 0.8);
        padding: 1.25rem;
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

    /* Responsif untuk mobile */
    @media (max-width: 768px) {
        .page-title {
            font-size: 1.75rem;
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

        .btn {
            padding: 0.4rem 0.8rem;
            font-size: 0.9rem;
        }

        .card {
            margin-bottom: 1rem;
        }

        .table-responsive {
            font-size: 0.9rem;
        }

        .d-flex.justify-content-between {
            flex-direction: column;
            gap: 1rem;
        }

        .d-flex.justify-content-between .btn {
            width: 100%;
        }
    }

    /* Responsif untuk tablet */
    @media (min-width: 769px) and (max-width: 1024px) {
        .main-container {
            padding: 1.5rem;
        }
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

    /* Animasi untuk baris tabel */
    .table tbody tr {
        transition: all 0.2s ease;
    }

    .table tbody tr:hover {
        background-color: rgba(37, 99, 235, 0.05);
        transform: scale(1.01);
    }

    /* Style untuk badge siswa */
    .badge-siswa {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    /* Style untuk tombol aksi */
    .action-buttons {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    /* Loading spinner */
    .spinner-container {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 200px;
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
                        <a class="nav-link" href="dashboard.php">
                            <i class="fas fa-home me-1"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="siswa.php">
                            <i class="fas fa-users me-1"></i> Siswa
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="kelas.php">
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
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <h1 class="page-title">Manajemen Kelas</h1>
                    <a href="kelas.php?action=add" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i> Tambah Kelas
                    </a>
                </div>
            </div>

            <?php if ($action === 'add' || $action === 'edit'): ?>
            <div class="card">
                <div class="card-body">
                    <form method="post">
                        <input type="hidden" name="mode" value="<?php echo $action === 'add' ? 'add' : 'edit'; ?>">
                        <?php if ($action === 'edit'): ?><input type="hidden" name="id"
                            value="<?php echo $row['id']; ?>"><?php endif; ?>
                        <div class="mb-3">
                            <label class="form-label">Nama Kelas</label>
                            <input class="form-control" name="nama"
                                value="<?php echo htmlspecialchars($row['nama']); ?>" required>
                        </div>

                        <div class="d-flex gap-2 flex-wrap">
                            <button class="btn btn-success">
                                <i class="fas fa-save me-2"></i> Simpan
                            </button>
                            <a href="kelas.php" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nama Kelas</th>
                                    <th>Jumlah Siswa</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i=1; while($row=mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                    <td>
                                        <span class="badge bg-primary badge-siswa">
                                            <i class="fas fa-users"></i> <?php echo $row['jumlah_siswa']; ?> siswa
                                        </span>
                                        <?php if ($row['jumlah_siswa'] > 0): ?>
                                        <button type="button" class="btn btn-sm btn-info ms-2" data-bs-toggle="modal"
                                            data-bs-target="#siswaModal"
                                            onclick="tampilkanSiswa(<?php echo $row['id']; ?>, '<?php echo htmlspecialchars($row['nama']); ?>')">
                                            <i class="fas fa-eye"></i> Lihat
                                        </button>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a class="btn btn-sm btn-warning"
                                                href="kelas.php?action=edit&id=<?php echo $row['id']; ?>">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <a class="btn btn-sm btn-danger"
                                                href="kelas.php?action=delete&id=<?php echo $row['id']; ?>"
                                                onclick="return confirm('Hapus data?')">
                                                <i class="fas fa-trash"></i> Hapus
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Modal untuk menampilkan daftar siswa -->
            <div class="modal fade" id="siswaModal" tabindex="-1" aria-labelledby="siswaModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="siswaModalLabel">Daftar Siswa</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div id="siswa-list-container">
                                <div class="spinner-container">
                                    <div class="spinner-border" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                <i class="fas fa-times me-2"></i> Tutup
                            </button>
                        </div>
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
                    <small>Dibuat dengan <i class="fas fa-heart" style="color: #f87171;"></i> untuk pendidikan yang
                        lebih baik</small>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    function tampilkanSiswa(kelasId, namaKelas) {
        document.getElementById('siswaModalLabel').innerText = 'Daftar Siswa Kelas ' + namaKelas;

        document.getElementById('siswa-list-container').innerHTML = `
            <div class="spinner-container">
                <div class="spinner-border" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
        `;

        // Tambahkan timeout untuk mencegah loading selamanya
        const controller = new AbortController();
        const timeoutId = setTimeout(() => controller.abort(), 10000); // Batasi 10 detik

        fetch(`kelas.php?action=get_siswa&kelas_id=${kelasId}`, {
                signal: controller.signal
            })
            .then(response => {
                clearTimeout(timeoutId); // Hapus timeout jika berhasil
                if (!response.ok) {
                    return response.text().then(text => {
                        throw new Error(
                            `Server error: ${response.status}. Response: ${text.substring(0, 200)}`);
                    });
                }
                return response.json();
            })
            .then(data => {
                let html = '';
                if (data.error) {
                    throw new Error(data.error);
                }
                if (data.length > 0) {
                    html =
                        '<div class="table-responsive"><table class="table table-striped"><thead><tr><th>#</th><th>NIS</th><th>Nama Siswa</th></tr></thead><tbody>';
                    data.forEach((siswa, index) => {
                        html += `<tr><td>${index + 1}</td><td>${siswa.nis}</td><td>${siswa.nama}</td></tr>`;
                    });
                    html += '</tbody></table></div>';
                } else {
                    html = '<div class="alert alert-info">Tidak ada siswa di kelas ini.</div>';
                }
                document.getElementById('siswa-list-container').innerHTML = html;
            })
            .catch(error => {
                clearTimeout(timeoutId); // Hapus timeout jika error
                console.error('Error fetching siswa:', error);
                let errorMessage = 'Gagal memuat data siswa.';
                if (error.name === 'AbortError') {
                    errorMessage = 'Request terlalu lama, tidak ada respon dari server.';
                } else {
                    errorMessage += ` Detail: ${error.message}`;
                }
                document.getElementById('siswa-list-container').innerHTML = `
                    <div class="alert alert-danger">
                        <strong>Error!</strong><br>
                        ${errorMessage}
                    </div>`;
            });
    }
    </script>
</body>

</html>