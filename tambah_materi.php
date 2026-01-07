<?php
session_start();
include 'db.php';

if ($_SESSION['status_login'] != true) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['simpan'])) {
    $kategori = $_POST['kategori'];
    $judul    = $_POST['judul'];
    $isi      = $_POST['isi_materi'];
    
    // Upload Gambar
    $filename = $_FILES['gambar']['name'];
    $tmp_name = $_FILES['gambar']['tmp_name'];
    $new_filename = 'materi_'.time().'.jpg'; 
    

    move_uploaded_file($tmp_name, './uploads/'.$new_filename);


    $insert = mysqli_query($conn, "INSERT INTO materi (kategori, judul, isi_materi, gambar) VALUES ('$kategori', '$judul', '$isi', '$new_filename')");

    if ($insert) {
        echo '<script>alert("Berhasil upload materi untuk '.$kategori.'");window.location="dashboard.php"</script>';
    } else {
        echo 'Gagal simpan '.mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Kelola Materi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
</head>
<body class="bg-light">
    <div class="container mt-5 mb-5">
        <div class="card shadow">
            <div class="card-header bg-dark text-white">
                <h3>Tambah / Update Materi</h3>
            </div>
            <div class="card-body">
                <form action="" method="POST" enctype="multipart/form-data">
                    
                    <div class="mb-3">
                        <label class="fw-bold">Pilih Kategori Materi</label>
                        <select name="kategori" class="form-select" required>
                            <option value="">-- Pilih Materi Mana yang Mau Diisi --</option>
                            <option value="sql-injection">SQL Injection</option>
                            <option value="xss">Cross-Site Scripting (XSS)</option>
                            <option value="ddos">DDoS Attack</option>
                            <option value="idor">IDOR</option>
                            <option value="phishing">Phishing</option>
                            <option value="ransomware">Ransomware</option>
                        </select>
                        <small class="text-muted">Pilih topik yang sesuai dengan kartu di halaman depan.</small>
                    </div>

                    <div class="mb-3">
                        <label>Judul Lengkap</label>
                        <input type="text" name="judul" class="form-control" placeholder="Contoh: Pengenalan SQL Injection untuk Pemula" required>
                    </div>
                    
                    <div class="mb-3">
                        <label>Gambar Utama</label>
                        <input type="file" name="gambar" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Isi Penjelasan</label>
                        <textarea name="isi_materi" class="form-control" rows="10" required></textarea>
                    </div>

                    <button type="submit" name="simpan" class="btn btn-primary">Simpan / Publish</button>
                    <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
    <script>
        CKEDITOR.replace( 'isi_materi' );
    </script>
</body>
</html>