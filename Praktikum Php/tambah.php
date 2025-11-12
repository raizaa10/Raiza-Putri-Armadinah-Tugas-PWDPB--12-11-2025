<?php include 'koneksi.php'; ?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Tambah Barang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
  <h3 class="mb-3">➕ Tambah Barang</h3>

  <form method="POST">
    <div class="mb-3">
      <label class="form-label">Kode Barang</label>
      <input type="text" name="kode_brg" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Nama Barang</label>
      <input type="text" name="nama_brg" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Harga Barang</label>
      <input type="number" name="harga_brg" class="form-control" required>
    </div>
    <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
  </form>

  <?php
  if (isset($_POST['simpan'])) {
      $kode = $_POST['kode_brg'];
      $nama = $_POST['nama_brg'];
      $harga = $_POST['harga_brg'];

      $query = "INSERT INTO barang (kode_brg, nama_brg, harga_brg) VALUES ('$kode', '$nama', '$harga')";
      if (mysqli_query($conn, $query)) {
          echo "<script>alert('Data berhasil disimpan!'); window.location='index.php';</script>";
      } else {
          echo "<div class='alert alert-danger mt-3'>Gagal: " . mysqli_error($conn) . "</div>";
      }
  }
  ?>
</div>

</body>
</html>
