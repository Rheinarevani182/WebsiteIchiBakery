<?php include 'config.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Ichi Bakery</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<header>
Ichi Bakery 🍞
</header>

<div class="landing">
<p>Fresh • Homemade • Enak Setiap Hari</p>

<div class="menu">
    <a href="katalog.php">KATALOG</a>
    <a href="sosial.php">SOSIAL MEDIA</a>
    <a href="maps.php">MAPS</a>
</div>

<!-- 🔥 SLIDER BANNER -->
<div class="slider">

<?php
$q = mysqli_query($conn, "SELECT * FROM banner ORDER BY id DESC");

$no = 0;
while ($data = mysqli_fetch_assoc($q)) {
?>

<img src="upload/<?php echo $data['gambar']; ?>" class="slide <?php echo $no == 0 ? 'active' : ''; ?>">

<?php $no++; } ?>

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