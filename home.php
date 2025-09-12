<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sandal Dior Elegance</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f9f9f9;
      color: #333;
    }

    header {
      background-color: white;
      padding: 20px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      position: sticky;
      top: 0;
      z-index: 100;
    }

    .logo {
      font-size: 24px;
      font-weight: bold;
    }

    nav a {
      margin-left: 25px;
      text-decoration: none;
      color: #333;
      font-weight: 500;
    }

    .cart {
      font-size: 22px;
      position: relative;
    }

    .container {
      max-width: 1200px;
      margin: 40px auto;
      padding: 20px;
    }

    .section-title {
      text-align: center;
      font-size: 28px;
      margin-bottom: 30px;
    }

    .products {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 30px;
    }

    .product-card {
      background: white;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
      transition: transform 0.3s ease;
    }

    .product-card:hover {
      transform: scale(1.02);
    }

    .product-card img {
      width: 100%;
      height: 220px;
      object-fit: cover;
    }

    .product-details {
      padding: 15px;
    }

    .product-details h3 {
      margin-bottom: 10px;
      font-size: 18px;
    }

    .product-details p {
      font-size: 14px;
      margin-bottom: 10px;
      color: #777;
    }

    .buy-btn {
      background-color: #000;
      color: white;
      padding: 10px 15px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      font-size: 14px;
    }

    .buy-btn:hover {
      background-color: #333;
    }

    .contact {
      background: #fff;
      padding: 30px;
      margin-top: 60px;
      text-align: center;
      border-top: 1px solid #ddd;
    }

    .contact h3 {
      margin-bottom: 20px;
    }

    .contact p {
      margin: 10px 0;
    }

    .contact a {
      color: #333;
      text-decoration: none;
      font-weight: bold;
    }

    .footer {
      background-color: #f0f0f0;
      padding: 20px;
      text-align: center;
      font-style: italic;
      color: #555;
    }

    @media (max-width: 600px) {
      nav {
        display: none;
      }
    }
  </style>
</head>
<body>

  <!-- Header -->
  <header>
    <div class="logo">Dior Elegance</div>
    <nav>
      <a href="#">Beranda</a>
      <a href="#">Produk</a>
      <a href="#">Kontak</a>
    </nav>
    <div class="cart" title="Keranjang Belanja">
      🛒
    </div>
  </header>

  <!-- Konten -->
  <div class="container">
    <h2 class="section-title">👡 Koleksi Sandal Dior Terbaru</h2>

    <div class="products">

      <!-- Produk 1 -->
      <div class="product-card">
        <img src="uploads/sendalgue.jpeg" alt="Dior Sandal 1">
        <div class="product-details">
          <h3>Dioract Sandal – Black Lambskin</h3>
          <p>Rp 16.500.000</p>
          <button class="buy-btn">🛒 Tambah ke Keranjang</button>
        </div>
      </div>

      <!-- Produk 2 -->
      <div class="product-card">
        <img src="uploads/sendalheels.jpeg" alt="Dior Sandal 2">
        <div class="product-details">
          <h3>Dway Slide – Embroidered Cotton</h3>
          <p>Rp 14.900.000</p>
          <button class="buy-btn">🛒 Tambah ke Keranjang</button>
        </div>
      </div>

      <!-- Produk 3 -->
      <div class="product-card">
        <img src="uploads/sendalku.jpeg" alt="Dior Sandal 3">
        <div class="product-details">
          <h3>Dioriviera – Toile de Jouy</h3>
          <p>Rp 13.250.000</p>
          <button class="buy-btn">🛒 Tambah ke Keranjang</button>
        </div>
      </div>

      <!-- Produk 4 -->
      <div class="product-card">
        <img src="uploads/sendall.jpeg" alt="Dior Sandal 4">
        <div class="product-details">
          <h3>Adiorable – Nude Leather</h3>
          <p>Rp 12.800.000</p>
          <button class="buy-btn">🛒 Tambah ke Keranjang</button>
        </div>
      </div>

      <!-- Produk 5 -->
      <div class="product-card">
        <img src="uploads/sendalmahal.jpeg" alt="Dior Sandal 5">
        <div class="product-details">
          <h3>30 Montaigne – Metallic Gold</h3>
          <p>Rp 15.500.000</p>
          <button class="buy-btn">🛒 Tambah ke Keranjang</button>
        </div>
      </div>

    </div>
  </div>

  <!-- Kontak -->
  <div class="contact">
    <h3>Hubungi Kami</h3>
    <p><i class="fab fa-whatsapp" style="color: #25D366;"></i> WhatsApp: <a href="https://wa.me/6281234567890" target="_blank">0812-3456-7890</a></p>
    <p><i class="fas fa-map-marker-alt" style="color: #FF5733;"></i> Alamat: <a href="https://maps.google.com?q=Jakarta Selatan" target="_blank">Jakarta Selatan</a></p>
    <p><i class="fas fa-clock" style="color: #333;"></i> Buka: Senin - Sabtu, 10.00 - 19.00 WIB</p>
  </div>

  <!-- Footer -->
  <div class="footer">
    “Langkah kecil dengan sandal mewah bisa membuka pintu menuju gaya besar.” — Dior Elegance
  </div>

</body>
</html>


