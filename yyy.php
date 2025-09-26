<a class="cart1.php" href="cart1.php" id="cartIcon"> 🛒 Keranjang </a>

<?php
session_start();

// Simulasi ulang data produk
$produk = [
  1 => ["nama" => "Dioract Sandal – Black Lambskin", "harga" => 16500000],
  2 => ["nama" => "Dway Slide – Embroidered Cotton", "harga" => 14900000],
  3 => ["nama" => "Dioriviera – Toile de Jouy", "harga" => 13250000],
  4 => ["nama" => "Adiorable – Nude Leather", "harga" => 12800000],
  5 => ["nama" => "30 Montaigne – Metallic Gold", "harga" => 15500000],
];

// Hapus item dari keranjang
if (isset($_GET['remove'])) {
  $id = (int)$_GET['remove'];
  unset($_SESSION['cart'][$id]);
  header('Location: cart1.php');
  exit;
}

// Hapus semua
if (isset($_GET['clear'])) {
  unset($_SESSION['cart']);
  header('Location: cart1.php');
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Keranjang Belanja</title>
  <style>
    table {
      width: 90%;
      border-collapse: collapse;
      margin: 20px auto;
    }

    th, td {
      border: 1px solid #ddd;
      padding: 12px;
      text-align: center;
    }

    th {
      background-color: #f2f2f2;
    }

    .actions a {
      color: red;
      text-decoration: none;
    }

    .btn {
      padding: 8px 14px;
      margin-top: 20px;
      display: inline-block;
      background-color: #333;
      color: white;
      text-decoration: none;
      border-radius: 4px;
    }
  </style>
</head>
<body>

<h2 style="text-align:center;">🛍️ Keranjang Belanja Anda</h2>

<?php
 if (!empty($_SESSION['cart'])): ?>
  <table>
    <thead>
      <tr>
        <th>Produk</th>
        <th>Harga</th>
        <th>Jumlah</th>
        <th>Total</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $total = 0;
      foreach ($_SESSION['cart'] as $id => $jumlah):
        $item = $produk[$id];
        $subtotal = $item['harga'] * $jumlah;
        $total += $subtotal;
      ?>
        <tr>
          <td><?= $item['nama']; ?></td>
          <td>Rp <?= number_format($item['harga'], 0, ',', '.'); ?></td>
          <td><?= $jumlah; ?></td>
          <td>Rp <?= number_format($subtotal, 0, ',', '.'); ?></td>
          <td class="actions"><a href="cart1.php?remove=<?= $id; ?>">Hapus</a></td>
        </tr>
      <?php endforeach; ?>
      <tr>
        <th colspan="3">Total</th>
        <th colspan="2">Rp <?= number_format($total, 0, ',', '.'); ?></th>
      </tr>
    </tbody>
  </table>
  <div style="text-align:center;">
    <a href="cart1.php?clear=1" class="btn">🗑️ Kosongkan Keranjang</a>
    <a href="index.php" class="btn">⬅️ Lanjut Belanja</a>
  </div>
<?php else: ?>
  <p style="text-align:center;">Keranjang Anda kosong. <a href="index.php">Belanja Sekarang</a></p>
<?php endif; ?>

</body>
</html>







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
  <title>Sandal Dior Elegance</title>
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
    footer h4 { margin-bottom: 15px; }
    footer p { font-size: 14px; line-height: 1.6; }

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
  <div class="logo">Dior Elegance</div>
  <nav class="nav-links">
    <a href="index.php">🏠 Beranda</a>
    <a href="cart1.php" id="cartIcon">🛒 Keranjang
      <?php if ($total_produk > 0): ?>
        <span class="jumlah-produk"><?= $total_produk; ?></span>
      <?php endif; ?>
    </a>
    <a href="logout.php" onclick="return confirm('Yakin ingin logout?')">🚪 Logout</a>
    <a class="whatsapp" href="https://wa.me/6281234567890" target="_blank">
      <i class="fab fa-whatsapp"></i> WhatsApp Penjual
    </a>
  </nav>
</header>

<!-- Judul -->
<h2 style="text-align: center; margin: 30px 0;">👡 Koleksi Sandal Dior</h2>

<!-- Daftar Produk -->
<div class="products">
  <?php while ($row = $result->fetch_assoc()): ?>
    <div class="product-card">
      <img src="<?= htmlspecialchars($row['gambar']); ?>" alt="<?= htmlspecialchars($row['nama_produk']); ?>">
      <h3><?= htmlspecialchars($row['nama_produk']); ?></h3>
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
    $link_wa = "https://wa.me/6281234567890?text=" . $pesan_wa;
  ?>
  <a href="<?= $link_wa; ?>" target="_blank" class="checkout-btn">💬 Checkout via WhatsApp</a>
<?php endif; ?>

<!-- Footer -->
<footer>
  <h4>Tentang Kami</h4>
  <p>
    Dior Elegance adalah toko online yang menyediakan koleksi sandal mewah dan elegan dari brand ternama Dior.
    Kami berkomitmen untuk memberikan pengalaman belanja yang nyaman, aman, dan berkualitas tinggi kepada pelanggan kami.
  </p>
  <p style="margin-top: 10px;">&copy; <?= date("Y"); ?> Dior Elegance. All rights reserved.</p>
</footer>

</body>
</html>

$metode_pembayaran = $conn->real_escape_string($metode_pembayaran);
  $metode_pembayaran = $_POST['metode_pembayaran'];
  $pesan_wa .= "Metode Pembayaran: $metode_pembayaran";

<select name="metode_pembayaran" id="metode_pembayaran" required>
            <option value="Bayar via WhatsApp" selected>Bayar via WhatsApp</option>
        </select>



         footer h4 { margin-bottom: 15px; }
    footer p { font-size: 14px; line-height: 1.6; }
