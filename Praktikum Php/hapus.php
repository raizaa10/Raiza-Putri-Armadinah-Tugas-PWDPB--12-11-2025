<?php
include 'koneksi.php';
$kode = $_GET['kode_brg'];
mysqli_query($conn, "DELETE FROM barang WHERE kode_brg='$kode'");
header("Location: index.php");
?>
