<?php
session_start();
include 'config.php'; // Koneksi ke database

// Menghapus item dari keranjang
if (isset($_POST['remove_from_cart'])) {
    $id_produk = $_POST['id_produk'];

    if (isset($_SESSION['keranjang'][$id_produk])) {
        $jumlah_produk = $_SESSION['keranjang'][$id_produk];
        unset($_SESSION['keranjang'][$id_produk]);

        if ($jumlah_produk == 1) {
            header("Location: cart1.php"); // Sesuaikan nama file jika diganti
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Sendal Dior</title>

    <!-- Style dan Bootstrap -->
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/home.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
</head>

<body>
<div class="wrapper-hero">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top shadow-sm p-2 mb-5">
        <div class="container-fluid">
            <a class="navbar-brand" href="#"><h2>Sendal Dior</h2></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup">
               <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
               <div class="navbar-nav">
                 <a class="nav-link" href="home.php">Home</a>
                 <a class="nav-link" href="produk.php">Produk</a>
                 <li class="nav-item dropdown akun">
                    <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" data-bs-toggle="dropdown">
                        <?php echo htmlspecialchars($_SESSION['username']); ?>
                    </a>
                    <ul class="dropdown-menu text-center">
                        <a class="dropdown-item" href="history.php">Riwayat</a>
                        <li><hr class="dropdown-divider" /></li>
                        <a class="dropdown-item" href="logout.php">Logout</a>
                    </ul>
                 </li>
               </div>
            </div>
        </div>
    </nav>

    <!-- Section Keranjang -->
    <div class="container py-5">
        <h3><b>Keranjang Sendal Dior</b></h3>
        <table class="table table-bordered table-striped mt-3">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Jumlah</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    $no = 1;
                    $total_keranjang = 0;
                    foreach ($_SESSION['keranjang'] as $id_produk => $jumlah): 
                        // Ambil data produk dari database
                        $stmt = $conn->prepare("SELECT nama_produk, harga FROM tb_produk WHERE id_produk = ? AND nama_produk = 'Sendal Dior'");
                        $stmt->bind_param("i", $id_produk);
                        $stmt->execute();
                        $result_produk = $stmt->get_result();

                        if ($result_produk->num_rows > 0) {
                            $produk = $result_produk->fetch_assoc();
                            $subtotal = $produk['harga'] * $jumlah;
                            $total_keranjang += $subtotal;
                        } else {
                            continue;
                        }
                ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($produk['nama_produk']); ?></td>
                        <td><?= $jumlah; ?></td>
                        <td>Rp. <?= number_format($subtotal, 0, ',', '.'); ?></td>
                        <td>
                            <form method="post">
                                <input type="hidden" name="id_produk" value="<?= htmlspecialchars($id_produk); ?>">
                                <button type="submit" name="remove_from_cart" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="3"><strong>Total Keseluruhan:</strong></td>
                    <td colspan="2"><strong>Rp. <?= number_format($total_keranjang, 0, ',', '.'); ?></strong></td>
                </tr>
            </tbody>
        </table>

        <?php $_SESSION['total_harga'] = $total_keranjang; ?>

        <div class="text-end">
            <a class="btn btn-secondary" href="produk.php">Lanjut Belanja</a>
            <a class="btn btn-primary" href="pembayaran.php">Pembayaran</a>
        </div>
    </div>
</div>

<script src="assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
