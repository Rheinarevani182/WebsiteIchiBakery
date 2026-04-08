<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lokasi</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<header>Ichi Bakery 🍞</header>

<div class="landing">

<h2>📍 Lokasi Toko</h2>

<div class="back-container">
  <a href="index.php" class="back-btn">⬅ Kembali ke Beranda</a>
</div>

<div class="map-box">
  <iframe 
    src="https://maps.google.com/maps?q=Jl.%20Pulo%20Wonokromo%20No.273%20A,%20Surabaya&t=&z=15&ie=UTF8&iwloc=&output=embed">
  </iframe>
</div>

<p class="map-info">
  Jl. Pulo Wonokromo No.273 A, Surabaya
</p>

</div>
<!-- 🔥 FOOTER -->
<footer>
  <div class="footer-container">

    <div class="footer-item">
      <h3>🕒 Jam Operasional</h3>
      <p>Senin - Jumat : 08.00 - 20.00</p>
      <p>Sabtu - Minggu : 08.00 - 22.00</p>
    </div>

  </div>

  <p class="footer-copy">© 2026 Ichi Bakery • Fresh Every Day 🍞</p>
</footer>
<script src="script.js"></script>
</body>
</html>