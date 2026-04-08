<?php include 'config.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Admin Ichi Bakery</title>

<style>
* {
  box-sizing: border-box;
  font-family: 'Poppins', sans-serif;
}

body {
  margin: 0;
  background: linear-gradient(135deg, #fff1f5, #ffe4ec);
}

/* HEADER */
header {
  background: linear-gradient(135deg, #ff6f91, #c93a63);
  color: white;
  text-align: center;
  padding: 25px;
  font-size: 28px;
  font-weight: bold;
}

/* CONTAINER */
.container {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 25px;
  padding: 30px;
}

/* CARD */
.card {
  background: white;
  padding: 20px;
  border-radius: 20px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.08);
}

/* FULL */
.full {
  grid-column: span 2;
}

/* TITLE */
.card h3 {
  color: #c93a63;
  margin-bottom: 10px;
}

/* INPUT */
input, textarea {
  width: 100%;
  padding: 10px;
  margin: 8px 0;
  border-radius: 10px;
  border: 1px solid #ddd;
}

/* BUTTON */
button {
  width: 100%;
  padding: 10px;
  border: none;
  border-radius: 20px;
  background: linear-gradient(135deg, #ff6f91, #c93a63);
  color: white;
  font-weight: bold;
  cursor: pointer;
}

/* LIST GRID */
.list-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 25px;
}

/* ITEM */
.item {
  display: flex;
  gap: 12px;
  align-items: center;
  background: #fafafa;
  padding: 10px;
  border-radius: 15px;
  margin-bottom: 10px;
}

.item img {
  width: 70px;
  height: 70px;
  object-fit: cover;
  border-radius: 12px;
}

.item-info {
  flex: 1;
}

.item-info small {
  color: #777;
}

/* ACTION */
.action a {
  margin-left: 5px;
  padding: 5px 10px;
  border-radius: 10px;
  text-decoration: none;
  color: white;
  font-size: 12px;
}

.hapus { background: red; }
.edit { background: orange; }

/* SCROLL */
.scroll-box {
  max-height: 400px;
  overflow-y: auto;
}

.scroll-box::-webkit-scrollbar {
  width: 6px;
}
.scroll-box::-webkit-scrollbar-thumb {
  background: #ff6f91;
  border-radius: 10px;
}

/* 🔥 BANNER KECIL */
.banner-thumb {
  width: 100px;
  height: 60px;
  object-fit: cover;
  border-radius: 10px;
  border: 2px solid #ffd1dc;
  transition: 0.3s;
}

.banner-thumb:hover {
  transform: scale(1.1);
}
</style>

</head>

<body>

<header>Ichi Bakery 🍞 Admin</header>

<div class="container">

<!-- ================= TAMBAH / EDIT PRODUK ================= -->
<div class="card">
<h3><?php echo isset($_GET['edit']) ? "Edit Produk" : "Tambah Produk"; ?></h3>

<?php
$editData = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $q = mysqli_query($conn, "SELECT * FROM produk WHERE id=$id");
    $editData = mysqli_fetch_assoc($q);
}
?>

<form method="POST" enctype="multipart/form-data">
<input type="text" name="nama" placeholder="Nama Produk" required 
value="<?php echo $editData['nama'] ?? ''; ?>">

<input type="number" name="harga" placeholder="Harga" required
value="<?php echo $editData['harga'] ?? ''; ?>">

<textarea name="deskripsi" placeholder="Deskripsi Produk" required><?php echo $editData['deskripsi'] ?? ''; ?></textarea>

<input type="file" name="gambar">

<button name="<?php echo isset($_GET['edit']) ? 'update' : 'tambah'; ?>">
<?php echo isset($_GET['edit']) ? 'Update' : 'Simpan'; ?>
</button>
</form>

<?php
// TAMBAH
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];

    if ($_FILES['gambar']['name']) {
        $gambar = time().'_'.$_FILES['gambar']['name'];

        if (!is_dir("upload")) mkdir("upload");

        move_uploaded_file($_FILES['gambar']['tmp_name'], "upload/".$gambar);

        mysqli_query($conn, "INSERT INTO produk (nama,harga,deskripsi,gambar) 
        VALUES ('$nama','$harga','$deskripsi','$gambar')");
    }

    echo "<script>window.location='admin.php'</script>";
}

// UPDATE
if (isset($_POST['update'])) {
    $id = $_GET['edit'];
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];

    if ($_FILES['gambar']['name']) {
        $gambar = time().'_'.$_FILES['gambar']['name'];
        move_uploaded_file($_FILES['gambar']['tmp_name'], "upload/".$gambar);

        mysqli_query($conn, "UPDATE produk SET 
        nama='$nama', harga='$harga', deskripsi='$deskripsi', gambar='$gambar'
        WHERE id=$id");
    } else {
        mysqli_query($conn, "UPDATE produk SET 
        nama='$nama', harga='$harga', deskripsi='$deskripsi'
        WHERE id=$id");
    }

    echo "<script>window.location='admin.php'</script>";
}
?>
</div>

<!-- ================= TAMBAH BANNER ================= -->
<div class="card">
<h3>Tambah Banner</h3>

<form method="POST" enctype="multipart/form-data">
<input type="file" name="banner" required>
<button name="upload_banner">Upload</button>
</form>

<?php
if (isset($_POST['upload_banner'])) {

    if ($_FILES['banner']['name']) {
        $gambar = time().'_'.$_FILES['banner']['name'];

        if (!is_dir("upload")) mkdir("upload");

        move_uploaded_file($_FILES['banner']['tmp_name'], "upload/".$gambar);

        mysqli_query($conn, "INSERT INTO banner (gambar) VALUES ('$gambar')");
    }

    echo "<script>window.location='admin.php'</script>";
}
?>
</div>

<!-- ================= LIST ================= -->
<div class="full list-grid">

<!-- PRODUK -->
<div class="card">
<h3>Daftar Produk</h3>

<div class="scroll-box">

<?php
if (isset($_GET['hapus'])) {
    mysqli_query($conn, "DELETE FROM produk WHERE id=".$_GET['hapus']);
    echo "<script>window.location='admin.php'</script>";
}

$q = mysqli_query($conn, "SELECT * FROM produk ORDER BY id DESC");

while ($d = mysqli_fetch_assoc($q)) {
?>

<div class="item">
<img src="upload/<?php echo $d['gambar']; ?>">

<div class="item-info">
<b><?php echo $d['nama']; ?></b><br>
Rp <?php echo number_format($d['harga']); ?><br>
<small><?php echo $d['deskripsi']; ?></small>
</div>

<div class="action">
<a href="?edit=<?php echo $d['id']; ?>" class="edit">Edit</a>
<a href="?hapus=<?php echo $d['id']; ?>" class="hapus">Hapus</a>
</div>
</div>

<?php } ?>

</div>
</div>

<!-- BANNER -->
<div class="card">
<h3>Daftar Banner</h3>

<div class="scroll-box">

<?php
if (isset($_GET['hapus_banner'])) {
    mysqli_query($conn, "DELETE FROM banner WHERE id=".$_GET['hapus_banner']);
    echo "<script>window.location='admin.php'</script>";
}

$q = mysqli_query($conn, "SELECT * FROM banner ORDER BY id DESC");

while ($b = mysqli_fetch_assoc($q)) {
?>

<div class="item">
<img src="upload/<?php echo $b['gambar']; ?>" class="banner-thumb">

<div class="item-info">
Banner ID: <?php echo $b['id']; ?>
</div>

<div class="action">
<a href="?hapus_banner=<?php echo $b['id']; ?>" class="hapus">Hapus</a>
</div>
</div>

<?php } ?>

</div>
</div>

</div>

</div>

</body>
</html>