<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>salangdulu.</title>
    <!--link to css-->
    <link rel="stylesheet" href="desain.css">
    <!-- Box Icons -->
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css">
</head>
    <body>
    <!--navbar-->
    <header>
        <a href="#" class="logo">salangdulu<span>.com</span></a>
        
        <div id="menu-icon">
            <i class='bx bx-menu'></i>
        </div>
        
        <ul class="navbar">
            <li><a href="#home">Home</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#shop">Shop</a></li>
            <li><a href="#How">How To Rent</a></li>
            <li><a href="#footer">Contact</a></li>
        </ul>
    </header>
    <!--home-->
    <section class="home" id="home">
        <div class="home-text">
            <h1>Ngapain Beli <br> <span>Mending Sewa</span></h1>
            <p>Ngapain beli kalau bisa sewa?<br> Yuk temukan barang yang kamu butuhin dengan cara lebih hemat!</p>
            <a href="katalog.html" class="btn">Lihat Katalog</a>
        </div>
    </section>
    <!--about-->
    <section class="about" id="about">
        <div class="about-img">
            <img src="image/s1.png" alt="">
        </div>
        <div class="about-text">
            <span>SalangDulu.</span>
            <h2>Ngapain Beli, Mending Sewa.</h2> 
            <span>Solusi sewa barang praktis untuk kebutuhan Anda di Sumatera Barat.</span>
            <p><span style="color: #644117;">SalangDulu</span> adalah platform penyewaan barang yang menyediakan berbagai
             kebutuhan harian dan perlengkapan acara secara mudah, cepat, dan terjangkau di wilayah Sumatera Barat. Mulai dari peralatan acara hingga kebutuhan lainnya dapat disewa tanpa harus membeli, dengan kualitas barang yang terjamin.</p>
        </div>
    </section>
    <!--shop-->
    <section class="shop" id="shop">
        <div class="heading">
            <h2>Rent Now</h2>
        </div>
        <!--content-->
        <div class="shop-container">
            <!--box 1 -->
            <div class="box">
                <div class="box-img">
                    <img src="image/tas1.jpg" alt="">
                </div>
                <div class="title-price">
                    <h3>Mini Bag Bostanten</h3>
                </div>
                <span>Rp. 22.000/hari</span>
                <div class="product-desc">
                    <p>Warna : Beige</p>
                    <p>Kondisi barang : Bersih, no lecet, like new</p>
                </div>
            </div>
             <!--box 2 -->
             <div class="box">
                <div class="box-img">
                    <img src="image/tas2.jpg" alt="">
                </div>
                <div class="title-price">
                    <h3>Sling Bag Mossdomm</h3>
                </div>
                <span>Rp. 22.000/hari</span>
                <div class="product-desc">
                    <p>Warna : beige</p>
                    <p>Kondisi barang : Bersih, No lecet, Like new</p>
                </div>
            </div>
            <!--box 3 -->
             <div class="box">
                <div class="box-img">
                    <img src="image/settenda.jpg" alt="">
                </div>
                <div class="title-price">
                    <h3>All-in Camping Set</h3>
                </div>
                <span>Rp. 200.000/hari</span>
                <div class="product-desc">
                    <p>Nama Produk : Set perlengkapan Glamping (Tenda, Pemanas Ruangan, Meja Lipat, Kursi Lipat, Rak Kayu)</p>
                    <p>Warna : Earth Tone</p>
                    <p>Kondisi barang : Lengkap, Aman, Bersih, No lecet, Jarang dipakai</p>
                </div>
            </div>
            <!--box 4 -->
             <div class="box">
                <div class="box-img">
                    <img src="image/spt2.jpg" alt="">
                </div>
                <div class="title-price">
                    <h3>Hiking Boots</h3>
                </div>
                <span>Rp. 55.000/hari</span>
                <div class="product-desc">
                    <p>Warna : Beige dan merah muda</p>
                    <p>Kondisi barang : Bersih, no lecet, jarang dipakai</p>
                </div>
            </div>
        </div>
        <br>
        <center>
        <a href="katalog.html" class="btn2">More Product</a>
        </center>
    </section>
   
    <!--How to Rent-->
<section class="How" id="How">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<style>

/* KHUSUS SECTION INI (biar ga rusak web lain) */
.How {
    font-family: 'Poppins', sans-serif;
    background: #F5F0E6;
    padding: 50px 0;
    overflow: hidden;
}

/* Container */
.How .container {
    max-width: 1200px;
    margin: auto;
    padding: 0 20px;
}

/* Title */
.How .title {
    font-size: 28px;
    font-weight: 600;
    color: #5b493a;
}

.How .title span{
    color:#9f8170;
}

.How .subtitle {
    color: #9f8170;
    margin-bottom: 20px;
}

/* Wrapper scroll */
.How .flow-wrapper {
    width: 100%;
    overflow-x: auto;
    padding-bottom: 10px;
}

/* Scrollbar biar clean */
.How .flow-wrapper::-webkit-scrollbar {
    height: 6px;
}

.How .flow-wrapper::-webkit-scrollbar-thumb {
    background: #9f8170;
    border-radius: 10px;
}

/* Flow */
.How .flow {
    display: flex;
    align-items: center;
    gap: 15px;
    width: max-content; /* 🔥 ini kunci utama */
    padding-left: 40px;
}

/* Step Box */
.How .step {
    min-width: 200px;
    flex-shrink: 0;
    background: #fff;
    border: 2px solid #9f8170;
    border-radius: 15px;
    padding: 15px;
    text-align: center;
    box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    transition: 0.3s;
}

/* Hover biar keliatan premium */
.How .step:hover {
    transform: translateY(-5px);
}

/* Text */
.How .step span {
    font-size: 22px;
}

.How .step h4 {
    margin: 10px 0 5px;
    font-size: 14px;
}

.How .step p {
    font-size: 12px;
    color: #555;
}

/* Arrow */
.How .arrow {
    font-size: 20px;
    color: #5b493a;
    flex-shrink: 0;
}

/* Important box */
.How .note-important {
    background: #9f8170;
    color: white;
    padding: 8px;
    border-radius: 8px;
    font-size: 11px;
    margin-top: 8px;
}

.footer-note{
    font-size: 12px;
    color: #9f8170;
}

/* Mobile fix */
@media (max-width: 768px) {
    .How .title {
        font-size: 22px;
    }

    .How .step {
        min-width: 160px;
    }
}

</style>

<div class="container">

    <!-- Title -->
    <div class="title"><center>Cara Sewa di <span>SalangDulu.</span>com</div>
    <div class="subtitle">Mudah • Aman • Praktis</div>

    <!-- Flow Steps -->
    <div class="flow-wrapper">
        <div class="flow">

            <div class="step">
                <span>📦</span>
                <h4>1. Pilih Barang</h4>
                <p>Cari barang yang kamu butuhkan</p>
            </div>

            <div class="arrow">→</div>

            <div class="step">
                <span>🔍</span>
                <h4>2. Lihat Detail</h4>
                <p>Cek harga, kondisi & lokasi</p>
            </div>

            <div class="arrow">→</div>

            <div class="step">
                <span>🛒</span>
                <h4>3. Keranjang</h4>
                <p>Tambahkan ke keranjang</p>
            </div>

            <div class="arrow">→</div>

            <div class="step">
                <span>📅</span>
                <h4>4. Durasi</h4>
                <p>Tentukan tanggal sewa</p>
            </div>

            <div class="arrow">→</div>

            <div class="step">
                <span>📜</span>
                <h4>5. S&K</h4>
                <p>Setujui syarat & ketentuan</p>
            </div>

            <div class="arrow">→</div>

            <div class="step">
                <span>💳</span>
                <h4>6. Pembayaran</h4>
                <p>Lakukan pembayaran</p>
            </div>

            <div class="arrow">→</div>

            <div class="step">
                <span>👩‍💻</span>
                <h4>7. Verifikasi</h4>
                <p>Admin konfirmasi pesanan</p>
            </div>

            <div class="arrow">→</div>

            <div class="step">
                <span>📦</span>
                <h4>8. Ambil Barang</h4>
                <p>Ambil & tanda tangan</p>
                <div class="note-important">
                    Wajib bawa KTP/SIM/Kartu Pelajar
                </div>
            </div>

            <div class="arrow">→</div>

            <div class="step">
                <span>🔁</span>
                <h4>9. Pengembalian</h4>
                <p>Kembalikan sesuai jadwal</p>
            </div>

        </div>
    </div>

</div>

</section>

    <!-- Footer Note -->
    <div class="footer-note">
       <center> <b>Catatan:</b> Jaga barang dengan baik selama masa sewa. 
        Keterlambatan atau kerusakan akan dikenakan biaya sesuai ketentuan.
    </div>

</div>


     <!--footer-->
     <section class="footer" id="footer">
        <div class="footer-box">
            <h2>SalangDulu.<span>com</span></h2>
            <h3>Ngapain Beli Mending Sewa</h3>
            <div class="social">
                <a href="https://wa.me/628971390287" target="_blank"><i class='bx bxl-whatsapp'></i></a>
                <a href="https://www.instagram.com/salangdulu.com_ofc?igsh=Z2h6dGZqajRoOWdi" target="_blank"><i class='bx bxl-instagram'></i></a>
                <a href="mailto:salangdaa@gmail.com" target="_blank"><i class='bx bxl-gmail'></i></a>
            </div>
        </div>
        <div class="footer-box">
            <h3>Services</h3>
            <li><a href="#about">About SalangDulu</a></li>
            <li><a href="#shop">Product</a></li>
            <li><a href="#How">How To Order</a></li>
            
        </div>
 
        <div class="footer-box contact-info">
            <h3>Contact</h3>
            <span>Padang, Indonesia</span>
            <span>+628971390287 </span>
            <span>salangdaa@gmail.com</span>
        </div>
    </section>
    <div class="copyright">
        <center>
      <p>&#169; SalangDulu.</p>
        </center>
    </div>
    <!--link to js-->
    <script src="java.js"></script>
</body>
</html>