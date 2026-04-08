<?php
$conn = mysqli_connect(
    "sql105.infinityfree.com",
    "if0_41605931",
    "IchiBakery",
    "if0_41605931_ichibakerydatabase"
);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>