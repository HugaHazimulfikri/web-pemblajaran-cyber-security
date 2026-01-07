<?php
session_start();
include 'db.php';

if ($_SESSION['status_login'] != true) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    
    $query_gambar = mysqli_query($conn, "SELECT gambar FROM materi WHERE id = '$id'");
    $data_gambar = mysqli_fetch_array($query_gambar);
    
    if ($data_gambar) {
        
        unlink('./uploads/' . $data_gambar['gambar']);
    }

    $delete = mysqli_query($conn, "DELETE FROM materi WHERE id = '$id'");
    
    if ($delete) {
        echo '<script>alert("Data berhasil dihapus"); window.location="dashboard.php";</script>';
    } else {
        echo '<script>alert("Gagal menghapus data"); window.location="dashboard.php";</script>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Cyber Security</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body id="body">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-lg">
      <div class="container">
        <a class="navbar-brand" href="#">Dashboard Admin</a>
        
        <div class="d-flex align-items-center">
            <div class="text-white me-3 d-none d-md-block">
                Halo, <?= isset($_SESSION['user_global']['nama_lengkap']) ? $_SESSION['user_global']['nama_lengkap'] : 'Admin' ?>
            </div>
            
            <div class="dark-mode-toggle me-3">
              <i class="fas fa-sun"></i>
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" id="darkModeToggle" />
              </div>
              <i class="fas fa-moon"></i>
            </div>

            <a href="logout.php" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin keluar?')">Logout</a>
        </div>
      </div>
    </nav>

    <div class="container mt-5 mb-5">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3>Kelola Materi Website</h3>
                <p class="text-muted">Upload materi untuk SQL Injection, XSS, dll di sini.</p>
            </div>
            <a href="tambah_materi.php" class="btn btn-success">
                <i class="fas fa-plus"></i> Tambah / Update Materi
            </a>
        </div>

        <div class="card shadow border-0">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Kategori</th>
                                <th>Gambar</th>
                                <th>Judul Materi</th>
                                <th>Terakhir Update</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $no = 1;
                                // Menampilkan data terbaru paling atas
                                $materi = mysqli_query($conn, "SELECT * FROM materi ORDER BY id DESC");
                                
                                if(mysqli_num_rows($materi) > 0) {
                                    while($row = mysqli_fetch_array($materi)){
                            ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <span class="badge bg-primary"><?= strtoupper($row['kategori']) ?></span>
                                </td>
                                <td>
                                    <img src="uploads/<?= $row['gambar'] ?>" width="80" class="rounded shadow-sm" alt="cover">
                                </td>
                                <td><?= $row['judul'] ?></td>
                                <td>
                                    <small class="text-muted">ID: <?= $row['id'] ?></small>
                                </td>
                                <td>
                                    <a href="materi.php?kategori=<?= $row['kategori'] ?>" target="_blank" class="btn btn-sm btn-info text-white" title="Lihat Tampilan">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    
                                    <a href="dashboard.php?hapus=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus materi ini?')" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php 
                                    } 
                                } else {
                            ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <h5 class="text-muted">Belum ada materi yang diupload</h5>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-12">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> <strong>Catatan:</strong> Jika Anda mengupload materi dengan kategori yang sama (misal: upload SQL Injection 2 kali), sistem akan menampilkan materi yang <b>paling baru</b> di halaman depan website.
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
</body>
</html>