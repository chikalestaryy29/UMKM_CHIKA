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
      cursor: pointer;
    }

    .cart-count {
      position: absolute;
      top: -10px;
      right: -10px;
      background-color: red;
      color: white;
      border-radius: 50%;
      font-size: 12px;
      padding: 2px 6px;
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

    .cart-popup {
      position: fixed;
      right: 20px;
      top: 80px;
      background-color: white;
      border: 1px solid #ccc;
      width: 300px;
      max-height: 400px;
      overflow-y: auto;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      padding: 20px;
      z-index: 999;
      border-radius: 8px;
      display: none;
    }

    .cart-popup h4 {
      margin-bottom: 15px;
    }

    .cart-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 10px;
    }

    .cart-item span {
      font-size: 14px;
    }

    .cart-item button {
      background-color: red;
      color: white;
      border: none;
      padding: 2px 6px;
      cursor: pointer;
      border-radius: 4px;
      font-size: 12px;
    }

    .cart-total {
      font-weight: bold;
      margin-top: 15px;
      text-align: right;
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
    <div class="cart" onclick="toggleCart()">
      🛒 <span class="cart-count" id="cart-count">0</span>
    </div>
  </header>

  <!-- Troli / Cart Popup -->
  <div class="cart-popup" id="cart-popup">
    <h4>🛍️ Keranjang Belanja</h4>
    <div id="cart-items"></div>
    <div class="cart-total">Total: Rp <span id="cart-total">0</span></div>
  </div>

  <!-- Konten -->
  <div class="container">
    <h2 class="section-title">👡 Koleksi Sandal Dior Terbaru</h2>

    <div class="products" id="product-list">

      <!-- Produk-produk di-generate otomatis oleh JavaScript -->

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

  <!-- JavaScript Cart -->
  <script>
    const products = [
      {
        name: "Dioract Sandal – Black Lambskin",
        price: 16500000,
        image: "uploads/sendalgue.jpeg"
      },
      {
        name: "Dway Slide – Embroidered Cotton",
        price: 14900000,
        image: "uploads/sendalheels.jpeg"
      },
      {
        name: "Dioriviera – Toile de Jouy",
        price: 13250000,
        image: "uploads/sendalku.jpeg"
      },
      {
        name: "Adiorable – Nude Leather",
        price: 12800000,
        image: "uploads/sendall.jpeg"
      },
      {
        name: "30 Montaigne – Metallic Gold",
        price: 15500000,
        image: "uploads/sendalmahal.jpeg"
      }
    ];

    const productList = document.getElementById('product-list');
    const cartPopup = document.getElementById('cart-popup');
    const cartItemsContainer = document.getElementById('cart-items');
    const cartTotalDisplay = document.getElementById('cart-total');
    const cartCountDisplay = document.getElementById('cart-count');

    let cart = [];

    // Tampilkan produk
    products.forEach((product, index) => {
      const card = document.createElement('div');
      card.className = 'product-card';
      card.innerHTML = `
        <img src="${product.image}" alt="${product.name}">
        <div class="product-details">
          <h3>${product.name}</h3>
          <p>Rp ${product.price.toLocaleString('id-ID')}</p>
          <button class="buy-btn" onclick="addToCart(${index})">🛒 Tambah ke Keranjang</button>
        </div>
      `;
      productList.appendChild(card);
    });

    function addToCart(index) {
      const selected = products[index];
      cart.push(selected);
      updateCart();
    }

    function updateCart() {
      cartItemsContainer.innerHTML = '';
      let total = 0;

      cart.forEach((item, i) => {
        total += item.price;
        const cartItem = document.createElement('div');
        cartItem.className = 'cart-item';
        cartItem.innerHTML = `
          <span>${item.name}</span>
          <button onclick="removeFromCart(${i})">Hapus</button>
        `;
        cartItemsContainer.appendChild(cartItem);
      });

      cartTotalDisplay.textContent = total.toLocaleString('id-ID');
      cartCountDisplay.textContent = cart.length;
    }

    function removeFromCart(index) {
      cart.splice(index, 1);
      updateCart();
    }

    function toggleCart() {
      cartPopup.style.display = cartPopup.style.display === 'block' ? 'none' : 'block';
    }

    // Klik di luar popup untuk menutup
    window.addEventListener('click', function(e) {
      if (!cartPopup.contains(e.target) && !e.target.closest('.cart')) {
        cartPopup.style.display = 'none';
      }
    });
  </script>

</body>
</html>
