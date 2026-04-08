<?php include 'config.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Katalog</title>
<link rel="stylesheet" href="style.css">

<style>
.desc { font-size: 13px; color: #777; }
.price { color: #c93a63; font-weight: bold; }

.add-btn {
  margin-top: 8px;
  padding: 6px 12px;
  border-radius: 20px;
  background: #ff6f91;
  color: white;
  border: none;
  cursor: pointer;
}

.cart-box {
  position: fixed;
  bottom: 20px;
  right: 20px;
  background: white;
  padding: 15px;
  border-radius: 15px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.2);
  width: 250px;
}

.cart-box h4 {
  margin: 0 0 10px;
}

.cart-item {
  font-size: 12px;
  margin-bottom: 5px;
}

.wa-btn {
  width: 100%;
  margin-top: 10px;
  padding: 8px;
  border-radius: 20px;
  background: #25d366;
  color: white;
  border: none;
  cursor: pointer;
}
</style>

</head>

<body>

<header>Ichi Bakery 🍞</header>

<div class="landing">

<h2>📖Katalog Produk</h2>
<div class="back-container">
  <a href="index.php" class="back-btn">⬅ Kembali ke Beranda</a>
</div>

<div class="grid">

<?php
$q = mysqli_query($conn, "SELECT * FROM produk");

while ($d = mysqli_fetch_assoc($q)) {
?>

<div class="card">
<img src="upload/<?php echo $d['gambar']; ?>">
<h3><?php echo $d['nama']; ?></h3>

<p class="desc"><?php echo $d['deskripsi']; ?></p>
<p class="price">Rp <?php echo number_format($d['harga']); ?></p>

<button class="add-btn"
onclick="tambahKeranjang('<?php echo $d['nama']; ?>', <?php echo $d['harga']; ?>)">
➕ Tambah
</button>

</div>

<?php } ?>

</div>
</div>

<!-- 🔥 KERANJANG -->
<div class="cart-box">
<h4>🛒 Keranjang</h4>

<div id="cart-list"></div>

<b id="total">Total: Rp 0</b>

<button class="wa-btn" onclick="kirimWA()">Pesan via WhatsApp</button>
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

<script>
let keranjang = [];

function tambahKeranjang(nama, harga) {

  // cek apakah produk sudah ada
  let existing = keranjang.find(item => item.nama === nama);

  if (existing) {
    existing.qty += 1; // tambah jumlah
  } else {
    keranjang.push({nama, harga, qty: 1});
  }

  renderCart();
}

function renderCart() {
  let list = document.getElementById("cart-list");
  let total = 0;
  list.innerHTML = "";

  keranjang.forEach((item, i) => {
    let subtotal = item.harga * item.qty;
    total += subtotal;

    list.innerHTML += `
      <div class="cart-item">
        ${i+1}. ${item.nama} x${item.qty}
      </div>
    `;
  });

  document.getElementById("total").innerText =
    "Total: Rp " + total.toLocaleString();
}

function kirimWA() {
  if (keranjang.length === 0) {
    alert("Keranjang kosong!");
    return;
  }

  let text = "Halo, saya mau pesan:%0A%0A";
  let total = 0;

  keranjang.forEach((item, i) => {
    let subtotal = item.harga * item.qty;

    text += `${i+1}. ${item.nama} x${item.qty} - Rp ${subtotal.toLocaleString()}%0A`;

    total += subtotal;
  });

  text += `%0ATotal: Rp ${total.toLocaleString()}`;

  window.open("https://wa.me/6287773778198?text=" + text);
}
</script>

</body>
</html>