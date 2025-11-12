<?php
include 'koneksi.php';
$kode = $_GET['kode_brg'];
$data = mysqli_query($conn, "SELECT * FROM barang WHERE kode_brg='$kode'");
$row = mysqli_fetch_assoc($data);
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Edit Barang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
  <h3 class="mb-3">✏️ Edit Barang</h3>

  <form method="POST">
    <div class="mb-3">
      <label class="form-label">Kode Barang</label>
      <input type="text" name="kode_brg" value="<?= $row['kode_brg'] ?>" class="form-control" readonly>
    </div>
    <div class="mb-3">
      <label class="form-label">Nama Barang</label>
      <input type="text" name="nama_brg" value="<?= $row['nama_brg'] ?>" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Harga Barang</label>
      <input type="number" name="harga_brg" value="<?= $row['harga_brg'] ?>" class="form-control" required>
    </div>
    <button type="submit" name="update" class="btn btn-primary">Update</button>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
  </form>

  <?php
  if (isset($_POST['update'])) {
      $nama = $_POST['nama_brg'];
      $harga = $_POST['harga_brg'];

      $update = mysqli_query($conn, "UPDATE barang SET nama_brg='$nama', harga_brg='$harga' WHERE kode_brg='$kode'");
      if ($update) {
          echo "<script>alert('Data berhasil diupdate!'); window.location='index.php';</script>";
      } else {
          echo "<div class='alert alert-danger mt-3'>Gagal update data: " . mysqli_error($conn) . "</div>";
      }
  }
  ?>
</div>

</body>
</html>
