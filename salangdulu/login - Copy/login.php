<?php
session_start(); //memulai session php, menympan data login
include 'koneksi.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim(strtolower($_POST['username'])); //menghapus spasi dan jadi huruf kecil
    $password = mysqli_real_escape_string($koneksi, $_POST['password']); //mencegah karakter aneh /serangan

    $query = "SELECT * FROM login WHERE username='$username'"; //Cek apakah username yang dimasukkan ada di tabel login.
    $result = mysqli_query($koneksi, $query); //menjalankan query SQL ke database menggunakan koneksi yang sudah dibuat, dan menyimpan hasilnya ke variabel

    if (mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result); //Jika username ditemukan, ambil data user dalam bentuk array asosiatif
        
        // Cek password dengan hash
        if (password_verify($password, $user['password'])) {
            $_SESSION['username'] = $username; //membandingkan password yang diketik dengan hash password di database.
            header("Location: /salangdulu/pemesanan/keranjang.php");
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: linen;
        }
        .login-box {
            margin: 80px auto;
            max-width: 400px;
            padding: 30px;
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
        }
        h2 {
            color: #333;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="login-box">
        <h2 class="text-center mb-4">Login</h2>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-dark w-100">Login</button>
            <p class="text-center mt-3">Belum punya akun? <a href="daftar.php">Daftar di sini</a></p>
        </form>
    </div>
</div>
</body>
</html>
