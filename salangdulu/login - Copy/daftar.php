<?php
include 'koneksi.php';//menghubungkan file dg koneksi yg berisi koneksi ke database

if ($_SERVER["REQUEST_METHOD"] == "POST") { //cek apakah form dikirm dengan metode post
    $username = strtolower(trim($_POST['username'])); //membersihkan dari spasi dan ubah ke huruf kecil
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); //tersimpan dalam bentuk plain text di db

    $cek = mysqli_query($koneksi, "SELECT * FROM login WHERE username = '$username'");//cek apakah db sudah ada di db
    if (mysqli_num_rows($cek) > 0) { //cek sudah ada apa blm, >0 lebih dari satu keluar notif
    echo "<script>alert('Username sudah digunakan.'); window.location='daftar.php';</script>"; // kalau ada balik ke daftar
    exit;
    }   


    $query = "INSERT INTO login (username, password) VALUES ('$username', '$password')"; //jika username blm di pake insert ke tabel login
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location='login.php';</script>";
    } else {
        // Tampilkan error jika gagal insert
        echo "Gagal register: " . mysqli_error($koneksi);
    }

    $error = ""; // menyiapkan string kosong di skrip awal php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST['username']) || empty($_POST['password'])) {
        $error = "Semua field harus diisi.";
    } else {
        // proses validasi lainnya
    }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: linen;
        }
        .register-box {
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
        <div class="register-box">
            <h2 class="text-center mb-4">Daftar</h2>
            <?php if (!empty($error)): ?> 
                <div class="alert alert-danger"><?= $error ?></div> 
            <?php endif; ?>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-dark w-100">daftar</button>
            </form>
        </div>
    </div>
</body>
</html>
