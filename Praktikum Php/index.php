<?php include 'koneksi.php'; ?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Data Barang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
  <h2 class="mb-3 text-center">📦 Data Barang</h2>

  <form class="d-flex mb-3" method="GET">
    <input type="text" name="cari" class="form-control me-2" placeholder="Cari barang..." value="<?php echo isset($_GET['cari']) ? $_GET['cari'] : ''; ?>">
    <button class="btn btn-primary" type="submit">Cari</button>
  </form>

  <a href="tambah.php" class="btn btn-success mb-3">➕ Tambah Barang</a>

  <table class="table table-bordered table-striped">
    <thead class="table-dark text-center">
      <tr>
        <th>Kode Barang</th>
        <th>Nama Barang</th>
        <th>Harga Barang</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $where = "";
      if (isset($_GET['cari']) && $_GET['cari'] != '') {
          $cari = mysqli_real_escape_string($conn, $_GET['cari']);
          $where = "WHERE kode_brg LIKE '%$cari%' OR nama_brg LIKE '%$cari%'";
      }

      $query = "SELECT * FROM barang $where ORDER BY kode_brg ASC";
      $result = mysqli_query($conn, $query);

      if (mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
              echo "<tr>
                      <td>{$row['kode_brg']}</td>
                      <td>{$row['nama_brg']}</td>
                      <td>Rp " . number_format($row['harga_brg'], 0, ',', '.') . "</td>
                      <td class='text-center'>
                        <a href='edit.php?kode_brg={$row['kode_brg']}' class='btn btn-warning btn-sm'>✏️ Edit</a>
                        <a href='hapus.php?kode_brg={$row['kode_brg']}' class='btn btn-danger btn-sm' onclick=\"return confirm('Yakin ingin menghapus?')\">🗑️ Hapus</a>
                      </td>
                    </tr>";
          }
      } else {
          echo "<tr><td colspan='4' class='text-center text-muted'>Tidak ada data</td></tr>";
      }
      ?>
    </tbody>
  </table>
</div>

</body>
</html>
