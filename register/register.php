<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $no_telepon = $_POST['no_telepon'];
    $kelas = $_POST['kelas'];
    $tanggal = $_POST['tanggal'];

    // Harga satuan tiap produk
    $harga_kelas = [
        "kelas1" => 50,
        "kelas2" => 25,
    ];

    $harga_satuan = $harga_kelas[$kelas];
    $total_harga = $harga_satuan; // tidak dikalikan jumlah

    // Simpan ke database
    mysqli_query($koneksi, "INSERT INTO register (nama, email, no_telepon, kelas , tanggal, total_harga)
    VALUES ('$nama', '$email', '$no_telepon', '$kelas', '$tanggal', '$total_harga')");

    echo "<script>
    alert('Register berhasil!');
    window.location.href = '../index.php';
    </script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title> Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: linen;
        }
        .container {
            max-width: 600px;
            margin-top: 50px;
            padding: 20px;
            background-color: #836953;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.62);
            color: white;
        }
        .total-harga {
            font-weight: bold;
            font-size: 1.2em;
        }
        .btn-custom {
            background-color: black;
            color: white;
        }
    </style>
</head>
<body>
<div class="container">
    <h1 class="text-center mb-4">Form Register</h1>
    <form method="POST" id="order-form">
        <div class="mb-3">
            <label for="nama" class="form-label">Nama Lengkap</label>
            <input type="text" class="form-control" id="nama" name="nama" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
        </div>
        <div class="mb-3">
            <label for="no_telepon" class="form-label">No. Telepon</label>
            <input type="tel" class="form-control" id="no_telepon" name="no_telepon" required>
        </div>
        <div class="mb-3">
            <label for="kelas" class="form-label">Pilih kelas workshop</label>
            <select class="form-select" id="kelas" name="kelas" required>
                <option value="kelas1">private - $50</option>
                <option value="kelas2">group - $25</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="tanggal" class="form-label">Tanggal Pemesanan</label>
            <input type="date" class="form-control" id="tanggal" name="tanggal" required>
        </div>

        <div class="mb-3 total-harga" id="total-harga">
            Total Harga: $<span id="total-harga-value">50</span>
        </div>

        <button type="submit" class="btn btn-custom w-100">Kirim Pesanan</button>
    </form>
</div>


<script>
    const produkSelect = document.getElementById('kelas');
    const totalHargaValue = document.getElementById('total-harga-value');

    function updateTotalHarga() {
        const hargakelas = {
            "kelas1": 50,
            "kelas2": 25,
        };

        const selectedkelas = produkSelect.value;
        const hargaSatuan = hargakelas[selectedkelas];
        totalHargaValue.textContent = hargaSatuan.toFixed(2);
    }

    produkSelect.addEventListener('change', updateTotalHarga);
    window.addEventListener('DOMContentLoaded', updateTotalHarga);
</script>

</body>
</html>
