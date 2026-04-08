<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $no_telepon = $_POST['no_telepon'];
    $produk = $_POST['produk'];
    $jumlah = $_POST['jumlah'];
    $alamat = $_POST['alamat'];
    $tanggal = $_POST['tanggal'];

    // Harga satuan tiap produk
    $harga_produk = [
        "produk1" => 46,
        "produk2" => 47.8,
        "produk3" => 42,
        "produk4" => 15,
        "produk5" => 8
    ];

    $harga_satuan = $harga_produk[$produk];
    $total_harga = $harga_satuan * $jumlah;
    
    mysqli_query($koneksi, "INSERT INTO pemesanan (nama, email, no_telepon, produk, jumlah, alamat, total_harga, tanggal)
    VALUES ('$nama', '$email', '$no_telepon', '$produk', $jumlah, '$alamat', $total_harga , '$tanggal')");

    echo "<script>
    alert('Pesanan berhasil dikirim!');
    window.location.href = '../index.html';
    </script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pemesanan Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            max-width: 600px;
            margin-top: 50px;
            padding: 20px;
            background-color: #644117; /* Mengubah warna latar belakang form */
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            color: white; /* Mengubah warna teks menjadi putih agar kontras */
        }
        .total-harga {
            font-weight: bold;
            font-size: 1.2em;
        }
    </style>
</head>
<body>
<div class="container">
    <h1 class="text-center mb-4">Form Pemesanan</h1>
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
            <label for="produk" class="form-label">Pilih Produk</label>
            <select class="form-select" id="produk" name="produk" required>
                <option value="produk1">oarellia set - $46</option>
                <option value="produk2">paccifia set - $47.8</option>
                <option value="produk3">ceffina set - $42</option>
                <option value="produk4">bread plate - $15</option>
                <option value="produk5">blure placemat - $8</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="jumlah" class="form-label">Jumlah</label>
            <input type="number" class="form-control" id="jumlah" name="jumlah" min="1" required>
        </div>
        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat Pengiriman</label>
            <textarea class="form-control" id="alamat" name="alamat" rows="3" required></textarea>
        </div>
        
        <div class="mb-3">
            <label for="tanggal" class="form-label">Tanggal Pemesanan</label>
            <input type="date" class="form-control" id="tanggal" name="tanggal" required>
        </div>

        <div class="mb-3 total-harga" id="total-harga">
            Total Harga: $<span id="total-harga-value">0</span>
        </div>

        <button type="submit" class="btn btn-custom w-100">Kirim Pesanan</button>
        <style>
            .btn-custom{
                background-color:rgb(0, 0, 0); color: white;
            }
        </style>


    </form>
</div>

<script>
    const produkSelect = document.getElementById('produk');
    const jumlahInput = document.getElementById('jumlah');
    const totalHargaValue = document.getElementById('total-harga-value');

    function updateTotalHarga() {
        const hargaProduk = {
            "produk1": 46,
            "produk2": 47.8,
            "produk3": 42,
            "produk4": 15,
            "produk5": 8
        };

        const selectedProduk = produkSelect.value;
        const jumlah = jumlahInput.value;
        const hargaSatuan = hargaProduk[selectedProduk];
        const totalHarga = hargaSatuan * jumlah;

        totalHargaValue.textContent = totalHarga.toFixed(2);
    }

    produkSelect.addEventListener('change', updateTotalHarga);
    jumlahInput.addEventListener('input', updateTotalHarga);
</script>

</body>
</html>
