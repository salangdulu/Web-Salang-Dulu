<?php
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $no_telepon = $_POST['no_telepon'];
    $alamat = $_POST['alamat'];
    $tanggal = $_POST['tanggal'];
    $cart = $_SESSION['cart'];

    $harga_produk = [
        "produk1" => 46,
        "produk2" => 47.8,
        "produk3" => 42,
        "produk4" => 15,
        "produk5" => 8
    ];

    foreach ($cart as $produk => $jumlah) { //Ambil semua isi keranjang, dan untuk tiap produk, proses data produk dan jumlahnya satu per satu
        $harga = $harga_produk[$produk];
        $total = $harga * $jumlah;

        mysqli_query($koneksi, "INSERT INTO pemesanan (nama, email, no_telepon, produk, jumlah, alamat, total_harga, tanggal)
        VALUES ('$nama', '$email', '$no_telepon', '$produk', $jumlah, '$alamat', $total , '$tanggal')");
    }

    unset($_SESSION['cart']);
    echo "<script>alert('Pesanan berhasil dikirim!'); window.location='../index.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5">
    <div class="container">
        <h2 class="mb-4">Form Checkout</h2>
        <form method="POST">
            <div class="mb-3">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>No. Telepon</label>
                <input type="tel" name="no_telepon" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Alamat Pengiriman</label>
                <textarea name="alamat" class="form-control" rows="3" required></textarea>
            </div>
            <div class="mb-3">
                <label>Tanggal Pemesanan</label>
                <input type="date" name="tanggal" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-success w-100">Kirim Pesanan</button>
        </form>
    </div>
</body>
</html>
