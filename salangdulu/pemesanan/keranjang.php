<?php
session_start();
include 'koneksi.php';

// Inisialisasi keranjang jika belum ada
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Data produk dengan gambar
$produk_data = [
    "produk1" => ["nama" => "Oarellia Set", "harga" => 46, "gambar" => "../image/set1.jpg"],
    "produk2" => ["nama" => "Paccifia Set", "harga" => 47.8, "gambar" => "../image/set2.jpg"],
    "produk3" => ["nama" => "Ceffina Set", "harga" => 42, "gambar" => "../image/set3.jpg"],
    "produk4" => ["nama" => "Bread Plate", "harga" => 15, "gambar" => "../image/set4.jpg"],
    "produk5" => ["nama" => "Blure Placemat", "harga" => 8, "gambar" => "../image/set5.jpg"]
];

// Tambah ke keranjang
if (isset($_POST['add_to_cart'])) {
    $produk = $_POST['produk']; //Mengambil nama/kode produk dari form yang dikirim.
    $jumlah = intval($_POST['jumlah']); //Mengambil jumlah produk yang diminta dan memastikan tipenya integer

    if (isset($_SESSION['cart'][$produk])) { //array yang menyimpan keranjang belanja.
        $_SESSION['cart'][$produk] += $jumlah; //jika produk sudah ada,maka tertambah ke sebelumnya
    } else {
        $_SESSION['cart'][$produk] = $jumlah; //jika blm,masukan produk dan jumlah ke keranjang
    }

    echo "<script>alert('Produk ditambahkan ke keranjang'); window.location='keranjang.php';</script>";
    exit;
}

// Hapus item
if (isset($_POST['hapus_item'])) { //cek tombol hapus ditekan
    $hapus_id = $_POST['produk_hapus']; //ambil id produk yg mau di hapus
    unset($_SESSION['cart'][$hapus_id]); //unset=hapus elemen array
    echo "<script>window.location='keranjang.php';</script>";
    exit;
}

// Update jumlah item
if (isset($_POST['update_item'])) {
    $produk_id = $_POST['produk_edit'];//ambil produk
    $jumlah_baru = intval($_POST['jumlah_edit']);//ambil jumlah baru ke inter
    if ($jumlah_baru > 0) { //hanya memperbaharui jumlah jika lebih dr 0
        $_SESSION['cart'][$produk_id] = $jumlah_baru; //update jumlah baru
    }
    echo "<script>window.location='keranjang.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Keranjang Belanja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        img { width: 80px; border-radius: 10px; }
        th, td { vertical-align: middle !important; }
    </style>
</head>
<body class="p-5">
<div class="container">
    <h2 class="mb-4">Tambah Produk ke Keranjang</h2>
    <form method="POST" class="row g-3 mb-4">
        <div class="col-md-6">
            <select name="produk" class="form-select" required>
                <option value="produk1">Oarellia Set - $46</option>
                <option value="produk2">Paccifia Set - $47.8</option>
                <option value="produk3">Ceffina Set - $42</option>
                <option value="produk4">Bread Plate - $15</option>
                <option value="produk5">Blure Placemat - $8</option>
            </select>
        </div>
        <div class="col-md-4">
            <input type="number" name="jumlah" class="form-control" min="1" value="1" required>
        </div>
        <div class="col-md-2">
            <button type="submit" name="add_to_cart" class="btn btn-primary w-100">Tambah</button>
        </div>
    </form>

    <h4>Isi Keranjang</h4>
    <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th>Gambar</th>
                <th>Produk</th>
                <th>Jumlah</th>
                <th>Harga Satuan</th>
                <th>Total</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $grand_total = 0; //Inisialisasi total keseluruhan belanjaan.
        if (!empty($_SESSION['cart'])) { //cek keranjang belanja,kosong gada total
            foreach ($_SESSION['cart'] as $produk_id => $jumlah): //Melakukan perulangan untuk setiap item yang ada di dalam keranjang.
                $produk = $produk_data[$produk_id]; //ambil data lengkap produk
                $harga = $produk['harga']; //ambil harga produk
                $total = $harga * $jumlah; //total jumlah dan harg item
                $grand_total += $total; //total keseluruhan
        ?>
        <tr>
            <td><img src="<?= $produk['gambar'] ?>" alt="<?= $produk['nama'] ?>"></td>
            <td><?= $produk['nama'] ?></td>
            <td>
                <form method="POST" class="d-flex">
                    <input type="hidden" name="produk_edit" value="<?= $produk_id ?>">
                    <input type="number" name="jumlah_edit" value="<?= $jumlah ?>" min="1" class="form-control me-2" style="width: 80px;">
                    <button type="submit" name="update_item" class="btn btn-sm btn-warning">Update</button>
                </form>
            </td>
            <td>$<?= number_format($harga, 2) ?></td>
            <td>$<?= number_format($total, 2) ?></td>
            <td>
                <form method="POST" onsubmit="return confirm('Yakin ingin menghapus item ini?')">
                    <input type="hidden" name="produk_hapus" value="<?= $produk_id ?>">
                    <button type="submit" name="hapus_item" class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        <?php
            endforeach;
        } else {
            echo '<tr><td colspan="6" class="text-center">Keranjang kosong.</td></tr>';
        }
        ?>
        </tbody>
        <tfoot>
        <tr>
            <td colspan="4" class="text-end"><strong>Total Keseluruhan</strong></td>
            <td colspan="2"><strong>$<?= number_format($grand_total, 2) ?></strong></td>
        </tr>
        </tfoot>
    </table>
    
    <?php if (!empty($_SESSION['cart'])): ?> 
        <a href="checkout.php" class="btn btn-success mt-3">Lanjut ke Checkout</a>
    <?php endif; ?>
</div>
</body>
</html>
