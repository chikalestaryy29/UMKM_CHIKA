<?php
session_start();
include 'config.php';

// Cek apakah user login & role = 2(pelanggan)
if (!isset($_SESSION['username']) || $_SESSION['role_id'] != 2) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];

// Ambil riwayat pesanan user
$query = "SELECT waktu, produk, total, metode_pembayaran 
          FROM riwayat_pesanan 
          WHERE username = ? 
          ORDER BY waktu DESC";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Riwayat Pesanan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 0;
            margin: 0;
            background-color: #f4f4f4;
            color: #333;
        }

        .navbar {
            background-color: #fff;
            overflow: hidden;
            padding: 14px 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            border-bottom: 1px solid #ddd;
        }

        .navbar a {
            float: left;
            color: #333;
            text-decoration: none;
            font-weight: bold;
            margin-right: 20px;
            transition: color 0.3s ease;
        }

        .navbar a:hover {
            color: #25D366;
            text-decoration: underline;
        }

        .navbar a.active {
            color: #25D366;
            text-decoration: underline;
        }

        .container {
            max-width: 900px;
            margin: 30px auto;
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        h2 {
            margin-top: 0;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ccc;
            text-align: left;
        }

        th {
            background-color: #000;
            color: #fff;
        }

        pre {
            margin: 0;
            font-family: inherit;
            white-space: pre-wrap;
        }

        @media screen and (max-width: 600px) {
            .navbar a {
                float: none;
                display: block;
                margin: 10px 0;
            }
            .container {
                margin: 10px;
                padding: 10px;
            }
            table, thead, tbody, th, td, tr {
                display: block;
            }
            thead tr {
                display: none;
            }
            tr {
                margin-bottom: 15px;
                border: 1px solid #ddd;
                border-radius: 8px;
                padding: 10px;
                background: #fff;
            }
            td {
                padding-left: 50%;
                position: relative;
                text-align: left;
                border: none;
                border-bottom: 1px solid #eee;
            }
            td::before {
                content: attr(data-label);
                position: absolute;
                left: 15px;
                font-weight: 600;
                color: #555;
                white-space: nowrap;
            }
        }
    </style>
</head>
<body>

    <div class="navbar">
        <a href="index.php">🏠 Beranda</a>
        <a href="cart1.php">🛒 Keranjang</a>
        <a href="riwayat.php" class="active">📜 Riwayat</a>
        <a href="logout.php">🚪 Logout</a>
    </div>

    <div class="container">
        <h2>📜 Riwayat Pesanan Anda</h2>
        <p>Menampilkan pesanan untuk user: <strong><?= htmlspecialchars($username); ?></strong></p>

        <?php if ($result && mysqli_num_rows($result) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Produk</th>
                    <th>Total</th>
                    <th>Metode</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td data-label="Waktu"><?= htmlspecialchars($row['waktu']); ?></td>
                    <td data-label="Produk"><pre><?= htmlspecialchars($row['produk']); ?></pre></td>
                    <td data-label="Total">Rp <?= number_format($row['total'], 0, ',', '.'); ?></td>
                    <td data-label="Metode"><?= htmlspecialchars($row['metode_pembayaran']); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
            <p>Belum ada riwayat pesanan.</p>
        <?php endif; ?>
    </div>

</body>
</html>
