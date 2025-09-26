<?php
session_start();
include 'config.php'; // Koneksi ke database

// Jika belum login atau bukan user
if (!isset($_SESSION['username']) || $_SESSION['role_id'] != 2) {
    header("Location: login.php");
    exit;
}

// Inisialisasi keranjang jika belum ada
if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

// Menambahkan produk ke keranjang
if (isset($_POST['add_to_cart'])) {
    $id_produk = $_POST['id_produk'];
    $jumlah = isset($_POST['jumlah']) ? (int)$_POST['jumlah'] : 1;

    if (isset($_SESSION['keranjang'][$id_produk])) {
        $_SESSION['keranjang'][$id_produk] += $jumlah;
    } else {
        $_SESSION['keranjang'][$id_produk] = $jumlah;
    }
}

// Ambil kategori dari URL jika ada
$kategori = $_GET['kategori'] ?? 'all';
// Ambil keyword dari pencarian
$keyword = $_POST['keyword'] ?? '';

// Query produk
if ($kategori == 'all') {
    $sql = !empty($keyword)
        ? "SELECT * FROM tb_produk WHERE nama_produk LIKE '%$keyword%'"
        : "SELECT * FROM tb_produk";
} else {
    $sql = !empty($keyword)
        ? "SELECT * FROM tb_produk WHERE jenis = '$kategori' AND nama_produk LIKE '%$keyword%'"
        : "SELECT * FROM tb_produk WHERE jenis = '$kategori'";
}

$result = $conn->query($sql);
$total_produk = array_sum($_SESSION['keranjang']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Sandal Dior Wanita/Pria Elegance</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Segoe UI', sans-serif; background-color: #f9f9f9; color: #333; }
    header {
      background-color: #fff;
      padding: 20px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      position: sticky;
      top: 0;
      z-index: 100;
    }
    .logo { font-size: 24px; font-weight: bold; }
    .nav-links a {
      margin-left: 20px;
      text-decoration: none;
      color: #333;
      font-weight: 500;
    }
    .nav-links a:hover { color: #000; }
    .nav-links .whatsapp { color: #25D366; }

    .products {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 30px;
      padding: 40px;
      max-width: 1200px;
      margin: auto;
    }
    .product-card {
      background-color: #fff;
      padding: 15px;
      border-radius: 10px;
      text-align: center;
      box-shadow: 0 4px 10px rgba(0,0,0,0.05);
      transition: transform 0.3s ease;
    }
    .product-card:hover { transform: translateY(-5px); }
    .product-card img {
      width: 100%; height: 200px; object-fit: cover; border-radius: 8px;
    }
    .product-card h3 { margin: 15px 0 10px; font-size: 18px; }
    .product-card p { font-size: 14px; color: #777; margin-bottom: 15px; }
    .buy-btn {
      background-color: #000;
      color: white;
      padding: 10px 15px;
      text-decoration: none;
      font-size: 14px;
      border-radius: 4px;
      display: inline-block;
    }
    .buy-btn:hover { background-color: #333; }

    footer {
      background-color: #222;
      color: white;
      padding: 30px 20px;
      text-align: center;
      margin-top: 50px;
    }
   

    footer {
  background: linear-gradient(to right, #2c23238a, #2c2c2c);
  color: #f0f0f0;
  padding: 50px 20px;
  text-align: center;
  margin-top: 60px;
  font-family: 'Segoe UI', sans-serif;
  border-top: 5px solid #ccc;
}

footer h4 {
  font-size: 26px;
  font-weight: 600;
  margin-bottom: 20px;
  letter-spacing: 1.2px;
  color: #ffffff;
  text-transform: uppercase;
}

footer p {
  font-size: 15px;
  line-height: 1.8;
  max-width: 700px;
  margin: 0 auto;
  color: #ddd;
}

footer p:last-child {
  font-size: 14px;
  color: #aaa;
  margin-top: 25px;
  border-top: 1px solid black
  padding-top: 15px;
}

    .jumlah-produk {
      background-color: red;
      color: white;
      padding: 3px 7px;
      font-size: 12px;
      border-radius: 50%;
      margin-left: 5px;
    }

    @media (max-width: 600px) {
      .nav-links { display: none; }
    }

    .checkout-btn {
      display: block;
      width: fit-content;
      margin: 30px auto;
      background-color: #25D366;
      color: white;
      padding: 12px 25px;
      text-decoration: none;
      font-size: 16px;
      border-radius: 5px;
    }
    .checkout-btn:hover { background-color: #1ebe5d; }
  </style>
</head>
<body>

<!-- Navbar -->
<header>
  <div class="logo">Toko Sendal</div>
  <nav class="nav-links">
    <a href="index.php">🏠 Beranda</a>
    <a href="cart1.php" id="cartIcon">🛒 Keranjang
      <?php if ($total_produk > 0): ?>
        <span class="jumlah-produk"><?= $total_produk; ?></span>
      <?php endif; ?>
    </a>
    <a href="logout.php" onclick="return confirm('Yakin ingin logout?')">🚪 Logout</a>
    <a href="riwayat.php">📜 Riwayat</a>

      
    </a>
  </nav>
</header>

<!-- Judul -->
<h2 style="text-align: center; margin: 30px 0;">Koleksi Sendal Wanita/Pria</h2>

<!-- Daftar Produk -->
<div class="products">
  <?php while ($row = $result->fetch_assoc()): ?>
    <div class="product-card">
      <img src="<?= htmlspecialchars($row['gambar']); ?>" alt="<?= htmlspecialchars($row['nama_produk']); ?>">
      <h3><?= htmlspecialchars($row['nama_produk']); ?></h3>
      <p><?= htmlspecialchars($row['deskripsi']); ?></p>
      <p>Rp. <?= number_format($row['harga'], 0, ',', '.'); ?></p>
      <form action="" method="post">
        <input type="hidden" name="id_produk" value="<?= $row['id_produk']; ?>">
        <input type="hidden" name="jumlah" value="1">
        <button type="submit" name="add_to_cart" class="buy-btn">🛒 Tambah ke Keranjang</button>
      </form>
    </div>
  <?php endwhile; ?>
</div>

<!-- Tombol Checkout WA -->
<?php if (!empty($_SESSION['keranjang'])): ?>
  <?php
    // Ambil produk dari database lagi
    $produk_sql = "SELECT id_produk, nama_produk, harga FROM tb_produk";
    $produk_result = $conn->query($produk_sql);
    $produk_data = [];
    while ($p = $produk_result->fetch_assoc()) {
      $produk_data[$p['id_produk']] = $p;
    }

    // Buat isi pesan WA
    $pesan_wa = "Halo, saya ingin memesan produk berikut:%0A";
    $total = 0;
    foreach ($_SESSION['keranjang'] as $id => $qty) {
      if (isset($produk_data[$id])) {
        $nama = $produk_data[$id]['nama_produk'];
        $harga = $produk_data[$id]['harga'];
        $subtotal = $harga * $qty;
        $total += $subtotal;
        $pesan_wa .= "- $nama x $qty = Rp " . number_format($subtotal, 0, ',', '.') . "%0A";
      }
    }
    $pesan_wa .= "Total: Rp " . number_format($total, 0, ',', '.');
    $link_wa = "https://wa.me/+6283117195501?text=" . $pesan_wa;
  ?>
<?php endif; ?>

<!-- Footer -->
<footer>
  <h4>Tentang Kami</h4>
  <p>
    Kami percaya bahwa kenyamanan bisa dimulai dari langkah pertama. Karena itu, toko kami hadir untuk
     menyediakan sandal berkualitas bagi wanita dan pria, dengan desain yang stylish, bahan yang nyaman, dan 
     harga yang bersahabat. Terima kasih telah mempercayakan langkah Anda bersama kami — kami siap
     menemani setiap perjalanan Anda, satu pasang sandal pada satu waktu.
  </p>
  <p style="margin-top: 10px;">&copy; <?= date("Y"); ?> Dior Elegance. All rights reserved.</p>
</footer>

</body>
</html>