<?php
include 'db.php';

$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : '';

$query = mysqli_query($conn, "SELECT * FROM materi WHERE kategori = '$kategori' ORDER BY id DESC LIMIT 1");
$data = mysqli_fetch_array($query);

if(!$data){
    echo "<div style='text-align:center; margin-top:50px;'>
            <h3>Materi belum tersedia</h3>
            <p>Admin belum mengupload materi untuk kategori: <b>$kategori</b></p>
            <a href='index.php'>Kembali</a>
          </div>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $data['judul'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .materi-img {
            max-height: 400px;
            object-fit: cover;
            width: 100%;
            border-radius: 10px;
        }
        .content-body {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #333;
        }
        /* Style untuk dark mode support di konten */
        body.dark-mode .content-body {
            color: #e0e0e0;
        }
        .cke_notification_warning {
        display: none !important;
        }
    </style>
</head>
<body id="body">
    
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-lg fixed-top">
      <div class="container">
        <a class="navbar-brand" href="index.php">Belajar Cyber Security</a>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
           <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
           </ul>
        </div>
        <div class="ms-3">
             <input type="checkbox" id="darkModeToggle"> Dark Mode
        </div>
      </div>
    </nav>

    <div class="container" style="margin-top: 100px; margin-bottom: 100px;">
        <div class="row justify-content-center">
            <div class="col-md-9">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= strtoupper($kategori) ?></li>
                  </ol>
                </nav>

                <h1 class="fw-bold mb-3"><?= $data['judul'] ?></h1>
                
                <img src="uploads/<?= $data['gambar'] ?>" class="materi-img mb-4 shadow" alt="<?= $data['judul'] ?>">
                
                <div class="content-body">
                    <?= $data['isi_materi'] ?>
                </div>

                <hr class="mt-5">
                <a href="index.php" class="btn btn-outline-primary">&larr; Kembali ke Daftar Materi</a>
            </div>
        </div>
    </div>

    <script src="js/script.js"></script>
</body>
</html>