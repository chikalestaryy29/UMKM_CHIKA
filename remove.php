<?php
session_start();

if (isset($_GET['remove'])) {
  $id = (int) $_GET['remove'];
  
  if (isset($_SESSION['cart'][$id])) {
    $_SESSION['cart'][$id]--;

    // Jika jumlah jadi 0, hapus dari keranjang
    if ($_SESSION['cart'][$id] <= 0) {
      unset($_SESSION['cart'][$id]);
    }
  }

  header('Location: cart1.php');
  exit;
}

?>
