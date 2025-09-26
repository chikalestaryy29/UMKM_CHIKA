<?php
session_start();
include 'config.php'; // koneksi DB

// Cek login & role user
if (!isset($_SESSION['username']) || $_SESSION['role_id'] != 2) {
    header("Location: login.php");
    exit;
}

// Proses hapus produk dari keranjang
if (isset($_GET['hapus'])) {
    $id_hapus = $_GET['hapus'];
    if (isset($_SESSION['keranjang'][$id_hapus])) {
        unset($_SESSION['keranjang'][$id_hapus]);
    }
    // Redirect biar URL bersih dan supaya tidak reload hapus lagi
    header("Location: cart1.php");
    exit;
}

// Jika keranjang kosong redirect ke halaman utama
if (empty($_SESSION['keranjang'])) {
    echo "<script>alert('Keranjangmu kosong!'); window.location='index.php';</script>";
    exit;
}

// Ambil data produk dari DB
$produk_sql = "SELECT id_produk, nama_produk, harga FROM tb_produk";
$produk_result = $conn->query($produk_sql);
$produk_data = [];
while ($p = $produk_result->fetch_assoc()) {
    $produk_data[$p['id_produk']] = $p;
}

// Inisialisasi total
$total = 0;

// Proses form submit metode pembayaran
$link_wa = '';
if (isset($_POST['checkout'])) {
   
    // Buat isi pesan WA
    $pesan_wa = "Halo, saya ingin memesan produk berikut:%0A";
    foreach ($_SESSION['keranjang'] as $id => $qty) {
        if (isset($produk_data[$id])) {
            $nama = $produk_data[$id]['nama_produk'];
            $harga = $produk_data[$id]['harga'];
            $subtotal = $harga * $qty;
            $total += $subtotal;
            $pesan_wa .= "- $nama x $qty = Rp " . number_format($subtotal, 0, ',', '.') . "%0A";
        }
    }
    $pesan_wa .= "Total: Rp " . number_format($total, 0, ',', '.') . "%0A";
    
    // Link WA ke nomor penjual (ubah sesuai nomor WA kamu)
    $link_wa = "https://wa.me/+6283117195501?text=" . $pesan_wa;

    // Simpan riwayat pesanan ke database
$username = $_SESSION['username'];
$produk_riwayat = '';
$total = 0;

foreach ($_SESSION['keranjang'] as $id => $qty) {
    if (isset($produk_data[$id])) {
        $nama = $produk_data[$id]['nama_produk'];
        $harga = $produk_data[$id]['harga'];
        $subtotal = $harga * $qty;
        $total += $subtotal;
        $produk_riwayat .= "$nama x $qty = Rp " . number_format($subtotal, 0, ',', '.') . "\n";
    }
}

$produk_riwayat = $conn->real_escape_string($produk_riwayat);


$sql_simpan = "INSERT INTO riwayat_pesanan (username, waktu, produk, total,)
               VALUES ('$username', NOW(), '$produk_riwayat', $total')";

$conn->query($sql_simpan);

}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Keranjang Dior Elegance</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; padding: 20px; background: #f9f9f9; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: center; }
        th { background-color: #000; color: white; }
        .total { font-weight: bold; }
        .checkout-form { max-width: 400px; margin: auto; }
        select, button {
            padding: 10px;
            width: 100%;
            margin-top: 10px;
            font-size: 16px;
        }
        button {
            background-color: #25D366;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover { background-color: #1ebe5d; }
        .wa-link {
            display: block;
            background-color: #25D366;
            color: white;
            padding: 15px;
            text-align: center;
            font-weight: bold;
            border-radius: 8px;
            text-decoration: none;
            margin-top: 20px;
            max-width: 400px;
            margin-left: auto;
            margin-right: auto;
        }
        .wa-link:hover { background-color: #1ebe5d; }
        .hapus-btn {
            background-color: #ff4d4d;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }
        .hapus-btn:hover {
            background-color: #cc0000;
        }
    </style>
</head>
<body>

<h2 style="text-align:center; margin-bottom: 30px;">🛒 Keranjang Dior Elegance</h2>

<table>
    <thead>
        <tr>
            <th>Nama Produk</th>
            <th>Harga</th>
            <th>Jumlah</th>
            <th>Subtotal</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($_SESSION['keranjang'] as $id => $qty): ?>
        <?php if (isset($produk_data[$id])): ?>
            <?php 
                $harga = $produk_data[$id]['harga'];
                $subtotal = $harga * $qty;
                $total += $subtotal;
            ?>
            <tr>
                <td><?= htmlspecialchars($produk_data[$id]['nama_produk']); ?></td>
                <td>Rp <?= number_format($harga, 0, ',', '.'); ?></td>
                <td><?= $qty; ?></td>
                <td>Rp <?= number_format($subtotal, 0, ',', '.'); ?></td>
                <td>
                    <a href="?hapus=<?= $id; ?>" onclick="return confirm('Yakin ingin menghapus produk ini dari keranjang?');">
                        <button class="hapus-btn">Hapus</button>
                    </a>
                </td>
            </tr>
        <?php endif; ?>
    <?php endforeach; ?>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="3" class="total">Total</td>
            <td class="total">Rp <?= number_format($total, 0, ',', '.'); ?></td>
            <td></td>
        </tr>
    </tfoot>
</table>
 <!-- Navbar -->
    <div class="navbar">
        
        <a href="riwayat.php" class="active">📜 Riwayat</a>
        

<div class="checkout-form">
    <form method="post" action="">
    <label for="metode_pembayaran">Metode Pembayaran:</label>
      
    

        <button type="submit" name="checkout">Checkout via WhatsApp</button>
    </form>
</div>

<?php if ($link_wa): ?>
    <a href="<?= $link_wa; ?>" target="_blank" class="wa-link">
        💬 Klik di sini untuk chat & konfirmasi pesanan via WhatsApp
    </a>
       
<?php endif; ?>

</body>
</html>
