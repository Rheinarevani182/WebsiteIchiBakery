<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sosial Media</title>
<link rel="stylesheet" href="style.css">

<style>

/* khusus konten sosial */
.social-container {
  max-width: 500px;
  margin: auto;
}

/*social box*/
.social-box {
  background: rgba(255,255,255,0.7);
  backdrop-filter: blur(12px);
  padding: 20px;
  border-radius: 20px;
  box-shadow: 0 10px 30px rgba(185, 50, 90, 0.2);
}

/*sosial item*/
.social-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 14px 18px;
  margin: 12px 0;
  border-radius: 14px;
  text-decoration: none;
  font-weight: 500;
  color: #4a3a3a;
  background: #fff;
  border: 1px solid #f1d5dc;
  transition: all 0.3s ease;
}

.social-item b {
  color: #b8325a;
}

.social-item span {
  font-size: 13px;
  color: #999;
}

.social-item:hover {
  transform: translateY(-3px);
  border-color: #e8a6b6;
  box-shadow: 0 8px 20px rgba(185, 50, 90, 0.2);
  background: linear-gradient(135deg, #fff, #fff5f7);
}

.social-item::after {
  content: "›";
  font-size: 18px;
  color: #d17b8f;
}

</style>

</head>

<body>

<!-- 🔥 HEADER SAMA -->
<header>Ichi Bakery 🍞</header>

<!-- 🔥 LANDING SAMA -->
<div class="landing">

<h2>📱 Sosial Media</h2>

<div class="back-container">
  <a href="index.php" class="back-btn">⬅ Kembali ke Beranda</a>
</div>

<!-- 🔥 KONTEN SOSIAL (DESAIN ASLI KAMU) -->
<div class="social-container">
  <div class="social-box">

    <a href="https://www.instagram.com/ichi.bakehouse?utm_source=qr&igsh=ZjNseGUxY2pwN2J5" target="_blank" class="social-item">
      <div><b>Instagram</b></div>
      <span>@ichi.bakehouse</span>
    </a>

    <a href="https://www.tiktok.com/@ichi.bakehouse?_r=1&_t=ZS-94PZ0f5moXS" target="_blank" class="social-item">
      <div><b>TikTok</b></div>
      <span>@ichi.bakehouse</span>
    </a>

    <a href="https://wa.me/6285645451810" target="_blank" class="social-item">
      <div><b>WhatsApp</b></div>
      <span>Chat sekarang</span>
    </a>

  </div>
</div>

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