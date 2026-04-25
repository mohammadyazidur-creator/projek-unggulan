<?php
require 'koneksi.php';


 $action = $_GET['action'] ?? '';

// Jumlah maksimal siswa yang bisa diinput
 $max_siswa_input = 50;

// Tangani aksi hapus
if ($action === 'delete') {
    $id = intval($_GET['id']);
    mysqli_query($koneksi, "DELETE FROM jadwal_piket WHERE id=$id");
    header('Location: jadwal.php');
    exit;
}

// Periksa kolom yang ada di database
 $existing_columns = [];
 $result_columns = mysqli_query($koneksi, "SHOW COLUMNS FROM jadwal_piket");
while ($row = mysqli_fetch_assoc($result_columns)) {
    $existing_columns[] = $row['Field'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hari = mysqli_real_escape_string($koneksi, $_POST['hari']);
    $jumlah_siswa = intval($_POST['jumlah_siswa']);
    
    // Siapkan array untuk menyimpan nama siswa
    $siswa_list = [];
    for ($i = 1; $i <= $jumlah_siswa; $i++) {
        $nama = mysqli_real_escape_string($koneksi, $_POST["nama_siswa$i"]);
        $siswa_list[] = $nama;
    }
    
    // Konversi ke JSON
    $siswa_json = json_encode($siswa_list);
    
    if ($_POST['mode'] === 'add') {
        // Periksa apakah kolom siswa_list ada, jika tidak tambahkan
        if (!in_array('siswa_list', $existing_columns)) {
            mysqli_query($koneksi, "ALTER TABLE jadwal_piket ADD COLUMN siswa_list TEXT NULL");
        }
        
        // Simpan data
        mysqli_query($koneksi, "INSERT INTO jadwal_piket (hari, siswa_list) VALUES ('$hari', '$siswa_json')");
        
    } elseif ($_POST['mode'] === 'edit') {
        $id = intval($_POST['id']);
        
        // Periksa apakah kolom siswa_list ada, jika tidak tambahkan
        if (!in_array('siswa_list', $existing_columns)) {
            mysqli_query($koneksi, "ALTER TABLE jadwal_piket ADD COLUMN siswa_list TEXT NULL");
        }
        
        // Update data
        mysqli_query($koneksi, "UPDATE jadwal_piket SET hari='$hari', siswa_list='$siswa_json' WHERE id=$id");
    }
    
    header('Location: jadwal.php');
    exit;
}

 $result = mysqli_query($koneksi, "SELECT * FROM jadwal_piket ORDER BY FIELD(hari, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu')");

// Periksa apakah kolom siswa_list ada, jika tidak tambahkan
if (!in_array('siswa_list', $existing_columns)) {
    mysqli_query($koneksi, "ALTER TABLE jadwal_piket ADD COLUMN siswa_list TEXT NULL");
}

// Simpan data jadwal ke session untuk digunakan di halaman cetak_jadwal.php
 $jadwalData = [];
while($row=mysqli_fetch_assoc($result)){
    $jadwalData[] = $row;
}
 $_SESSION['jadwal_piket_data'] = $jadwalData;

// Reset pointer result untuk digunakan lagi di bawah
mysqli_data_seek($result, 0);

// Ambil data untuk form edit jika diperlukan
 $edit_data = null;
if ($action === 'edit') {
    $id = intval($_GET['id']);
    $edit_data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM jadwal_piket WHERE id=$id"));
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Piket - PiketKu</title>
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
    
    /* Tampilan Grid untuk Siswa */
    .grid-view {
        display: none;
        margin-bottom: 20px;
    }

    .grid-view.active {
        display: block;
    }

    .day-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
    }

    .day-card {
        background-color: #f8f9fa;
        border-radius: 8px;
        padding: 15px;
        border-left: 4px solid #007bff;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .day-title {
        font-weight: bold;
        margin-bottom: 10px;
        color: #007bff;
        font-size: 1.1rem;
    }

    .student-list {
        margin: 0;
        padding: 0;
        list-style-type: none;
    }

    .student-list li {
        padding: 8px 0;
        border-bottom: 1px solid #e9ecef;
    }

    .student-list li:last-child {
        border-bottom: none;
    }

    .view-toggle {
        margin-bottom: 15px;
    }

    .jumlah-info {
        background-color: #f8f9fa;
        padding: 10px;
        border-radius:5px;
        margin-bottom: 15px;
    }

    @media print {
        .no-print {
            display: none !important;
        }
        
        .grid-view {
            display: block !important;
        }
        
        .table-view {
            display: none !important;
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
                        <a class="nav-link" href="kelas.php">
                            <i class="fas fa-door-open me-1"></i> Kelas
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="jadwal.php">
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
                    <h1 class="page-title">Manajemen Jadwal Piket</h1>
                    <div>
                        <a href="cetak_jadwal.php" class="btn btn-success me-2">
                            <i class="fas fa-print me-2"></i> Cetak Jadwal
                        </a>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#jadwalModal" onclick="resetForm()">
                            <i class="fas fa-plus me-2"></i> Tambah Jadwal
                        </button>
                    </div>
                </div>
            </div>

            <div class="view-toggle no-print">
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-outline-primary active" id="table-view-btn">
                        <i class="fas fa-table"></i> Tabel Data
                    </button>
                    <button type="button" class="btn btn-outline-primary" id="grid-view-btn">
                        <i class="fas fa-th"></i> Tampilan siswa
                    </button>
                </div>
            </div>

            <div class="card table-view">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Hari</th>
                                    <th>Jumlah Siswa</th>
                                    <th class="no-print">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $nomor=1; while($row=mysqli_fetch_assoc($result)): ?>
                                    <tr>
                                        <td><?php echo $nomor++; ?></td>
                                        <td><?php echo htmlspecialchars($row['hari']); ?></td>
                                        <td>
                                            <?php 
                                                $jumlah = 0;
                                                if (!empty($row['siswa_list'])) {
                                                    $siswa_list = json_decode($row['siswa_list'], true);
                                                    if (is_array($siswa_list)) {
                                                        $jumlah = count($siswa_list);
                                                    }
                                                }
                                                echo "<span class='badge bg-primary badge-siswa'><i class='fas fa-users'></i> " . $jumlah . " siswa</span>";
                                            ?>
                                        </td>
                                        <td class="no-print">
                                            <div class="action-buttons">
                                                <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#jadwalModal" onclick="editJadwal(<?php echo $row['id']; ?>)">
                                                    <i class="fas fa-edit"></i> Edit
                                                </button>
                                                <a class="btn btn-sm btn-danger" href="jadwal.php?action=delete&id=<?php echo $row['id']; ?>" onclick="return confirm('Hapus data?')">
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

            <div class="grid-view" id="grid-view">
                <div class="day-grid">
                    <?php 
                    // Reset pointer hasil
                    mysqli_data_seek($result, 0);
                    while($row=mysqli_fetch_assoc($result)): 
                    ?>
                        <div class="day-card">
                            <div class="day-title"><?php echo htmlspecialchars($row['hari']); ?></div>
                            <ul class="student-list">
                                <?php
                                    if (!empty($row['siswa_list'])) {
                                        $siswa_list = json_decode($row['siswa_list'], true);
                                        if (is_array($siswa_list)) {
                                            foreach ($siswa_list as $siswa) {
                                                if (!empty($siswa)) {
                                                    echo "<li>" . htmlspecialchars($siswa) . "</li>";
                                                }
                                            }
                                        }
                                    }
                                ?>
                            </ul>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah/Edit Jadwal -->
    <div class="modal fade" id="jadwalModal" tabindex="-1" aria-labelledby="jadwalModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="jadwalModalLabel">Tambah Jadwal Piket</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="post">
                    <div class="modal-body">
                        <input type="hidden" name="mode" value="add" id="formMode">
                        <input type="hidden" name="id" value="" id="formId">
                        <input type="hidden" id="jumlah-siswa" name="jumlah_siswa" value="6">
                        
                        <div class="mb-3">
                            <label class="form-label">Hari</label>
                            <select name="hari" class="form-select" required id="formHari">
                                <?php
                                    $hari_hari = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'];
                                    foreach($hari_hari as $h){
                                        echo "<option value='$h'>$h</option>";
                                    }
                                ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Daftar Siswa Piket</label>
                            <div class="jumlah-info" id="jumlah-info">
                                Jumlah siswa: 6
                            </div>
                            <div class="mb-2">
                                <button type="button" id="add-siswa" class="btn btn-sm btn-success">
                                    <i class="fas fa-plus me-1"></i> Tambah Siswa
                                </button>
                                <button type="button" id="remove-siswa" class="btn btn-sm btn-danger">
                                    <i class="fas fa-minus me-1"></i> Kurangi Siswa
                                </button>
                            </div>
                            <div id="siswa-container" class="row">
                                <!-- Input siswa akan ditambahkan di sini dengan JavaScript -->
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-2"></i> Batal
                        </button>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save me-2"></i> Simpan
                        </button>
                    </div>
                </form>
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
    document.addEventListener('DOMContentLoaded', function() {
        // Alihkan antara tampilan tabel dan grid
        const tableViewBtn = document.getElementById('table-view-btn');
        const gridViewBtn = document.getElementById('grid-view-btn');
        const tableView = document.querySelector('.table-view');
        const gridView = document.getElementById('grid-view');
        
        tableViewBtn.addEventListener('click', function() {
            tableViewBtn.classList.add('active');
            gridViewBtn.classList.remove('active');
            tableView.style.display = 'block';
            gridView.classList.remove('active');
            gridView.style.display = 'none';
        });
        
        gridViewBtn.addEventListener('click', function() {
            gridViewBtn.classList.add('active');
            tableViewBtn.classList.remove('active');
            gridView.classList.add('active');
            gridView.style.display = 'block';
            tableView.style.display = 'none';
        });
        
        // Fungsi untuk form tambah/edit jadwal
        const container = document.getElementById('siswa-container');
        const addButton = document.getElementById('add-siswa');
        const removeButton = document.getElementById('remove-siswa');
        const jumlahSiswaInput = document.getElementById('jumlah-siswa');
        const jumlahInfo = document.getElementById('jumlah-info');
        
        let jumlahSiswa = 6;
        const maxSiswaInput = <?php echo $max_siswa_input; ?>;
        
        // Fungsi untuk memperbarui tampilan kolom siswa
        function updateSiswaFields() {
            container.innerHTML = '';
            
            for (let i = 1; i <= jumlahSiswa; i++) {
                const div = document.createElement('div');
                div.className = 'col-md-6 mb-2';
                
                div.innerHTML = `
                    <label class="form-label">Nama Siswa ${i}</label>
                    <input type="text" class="form-control" name="nama_siswa${i}" value="" placeholder="Nama Siswa ${i}">
                `;
                container.appendChild(div);
            }
            
            // Perbarui input tersembunyi dan info
            jumlahSiswaInput.value = jumlahSiswa;
            jumlahInfo.textContent = `Jumlah siswa: ${jumlahSiswa}`;
        }
        
        // Event listener untuk tombol tambah
        addButton.addEventListener('click', function() {
            if (jumlahSiswa < maxSiswaInput) {
                jumlahSiswa++;
                updateSiswaFields();
            } else {
                alert(`Jumlah maksimal siswa adalah ${maxSiswaInput}`);
            }
        });
        
        // Event listener untuk tombol hapus
        removeButton.addEventListener('click', function() {
            if (jumlahSiswa > 1) {
                jumlahSiswa--;
                updateSiswaFields();
            } else {
                alert('Minimal harus ada 1 siswa');
            }
        });
        
        // Inisialisasi tampilan
        updateSiswaFields();
    });
    
    // Fungsi untuk reset form (mode tambah)
    function resetForm() {
        document.getElementById('formMode').value = 'add';
        document.getElementById('formId').value = '';
        document.getElementById('formHari').value = 'Senin';
        
        // Reset jumlah siswa ke default
        jumlahSiswa = 6;
        updateSiswaFields();
        
        // Update modal title
        document.getElementById('jadwalModalLabel').textContent = 'Tambah Jadwal Piket';
    }
    
    // Fungsi untuk edit jadwal
    function editJadwal(id) {
        // Fetch data jadwal via AJAX
        fetch(`get_jadwal_data.php?id=${id}`)
            .then(response => response.json())
            .then(data => {
                // Set form values
                document.getElementById('formMode').value = 'edit';
                document.getElementById('formId').value = data.id;
                document.getElementById('formHari').value = data.hari;
                
                // Parse siswa list
                let siswaList = [];
                if (data.siswa_list) {
                    siswaList = JSON.parse(data.siswa_list);
                }
                
                // Set jumlah siswa
                jumlahSiswa = Math.max(siswaList.length, 6);
                updateSiswaFields();
                
                // Set nilai untuk setiap input siswa
                for (let i = 0; i < siswaList.length; i++) {
                    const input = document.querySelector(`input[name="nama_siswa${i+1}"]`);
                    if (input) {
                        input.value = siswaList[i];
                    }
                }
                
                // Update modal title
                document.getElementById('jadwalModalLabel').textContent = 'Edit Jadwal Piket';
            })
            .catch(error => console.error('Error:', error));
    }
    </script>
</body>

</html>