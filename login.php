<?php
session_start();
include 'db.php';


if (isset($_SESSION['status_login']) && $_SESSION['status_login'] == true) {
    header("Location: dashboard.php");
    exit;
}

$error_msg = "";

if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE username = '$user'");
    
    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);
        // Verifikasi password hash
        if (password_verify($pass, $data['password'])) {
            $_SESSION['status_login'] = true;
            $_SESSION['user_global'] = $data;
            $_SESSION['id'] = $data['id'];
            header("Location: dashboard.php");
            exit;
        } else {
            $error_msg = "Password salah!";
        }
    } else {
        $error_msg = "Username tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Belajar Cyber Security</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .login-box { max-width: 400px; margin: 100px auto; padding: 30px; border-radius: 10px; box-shadow: 0 0 20px rgba(0,0,0,0.1); }
    </style>
</head>
<body id="body">
    <div class="container">
        <div class="card login-box">
            <h3 class="text-center mb-4">Login Admin</h3>
            
            <?php if($error_msg != ""): ?>
                <div class="alert alert-danger" role="alert">
                    <?= $error_msg ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required placeholder="admin">
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required placeholder="admin123">
                </div>
                <button type="submit" name="login" class="btn btn-primary w-100">Masuk</button>
            </form>
            <div class="text-center mt-3">
                <a href="index.php">Kembali ke Home</a>
            </div>
        </div>
    </div>
    
    <div style="display:none">
        <input type="checkbox" id="darkModeToggle">
    </div>
    
    <script src="js/script.js"></script>
</body>
</html>