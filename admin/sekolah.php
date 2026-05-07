<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

// Koneksi ke database
include '../config.php';

// Tambah data sekolah
if (isset($_POST['tambah'])) {
    $fotoName = $_FILES['foto_sekolah']['name'];
    $fotoTmp = $_FILES['foto_sekolah']['tmp_name'];
    if ($fotoName) move_uploaded_file($fotoTmp, "foto_sekolah/" . $fotoName);

    $stmt = $conn->prepare("INSERT INTO sekolah (nama_sekolah, akreditasi, npsn, status, bentuk_pendidikan, jalan, kecamatan, kota, koordinat_sekolah, foto_sekolah)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssssss",
        $_POST['nama_sekolah'], $_POST['akreditasi'], $_POST['npsn'], $_POST['status'], $_POST['bentuk_pendidikan'],
        $_POST['jalan'], $_POST['kecamatan'], $_POST['kota'],
        $_POST['koordinat_sekolah'], $fotoName
    );
    $stmt->execute();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Hapus data
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $conn->query("DELETE FROM sekolah WHERE id=$id");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Ambil data untuk diedit
$editData = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $result = $conn->query("SELECT * FROM sekolah WHERE id=$id");
    $editData = $result->fetch_assoc();
}

// Update data sekolah
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $fotoName = $_FILES['foto_sekolah']['name'];
    $fotoTmp = $_FILES['foto_sekolah']['tmp_name'];

    if ($fotoName) {
        move_uploaded_file($fotoTmp, "foto_sekolah/" . $fotoName);
    } else {
        $fotoName = $_POST['foto_lama'];
    }

    $stmt = $conn->prepare("UPDATE sekolah SET nama_sekolah=?, akreditasi=?, npsn=?, status=?, bentuk_pendidikan=?, jalan=?, kecamatan=?, kota=?, koordinat_sekolah=?, foto_sekolah=? WHERE id=?");
    $stmt->bind_param("sssssssssss",
        $_POST['nama_sekolah'], $_POST['akreditasi'], $_POST['npsn'], $_POST['status'], $_POST['bentuk_pendidikan'],
        $_POST['jalan'], $_POST['kecamatan'], $_POST['kota'],
        $_POST['koordinat_sekolah'], $fotoName, $id
    );
    $stmt->execute();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Admin Panel | Data Sekolah</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="d-flex">
    <?php include 'partials/sidebar.php'; ?>

    <div class="container-fluid" style="margin-left: 250px;">
      <div class="py-4">
        <h2 class="mb-4">Data Sekolah</h2>

        <form method="POST" enctype="multipart/form-data" class="row g-3 mb-4">
          <input type="hidden" name="id" value="<?= $editData['id'] ?? '' ?>">
          <input type="hidden" name="foto_lama" value="<?= $editData['foto_sekolah'] ?? '' ?>">

          <div class="col-md-4">
            <label class="form-label">Nama Sekolah</label>
            <input type="text" name="nama_sekolah" class="form-control" required value="<?= $editData['nama_sekolah'] ?? '' ?>">
          </div>
          <div class="col-md-2">
            <label class="form-label">Akreditasi</label>
            <input type="text" name="akreditasi" class="form-control" value="<?= $editData['akreditasi'] ?? '' ?>">
          </div>
          <div class="col-md-2">
            <label class="form-label">NPSN</label>
            <input type="text" name="npsn" class="form-control" value="<?= $editData['npsn'] ?? '' ?>">
          </div>
          <div class="col-md-2">
            <label class="form-label">Status</label>
            <select name="status" class="form-select" required>
              <option value="" disabled <?= !isset($editData) ? 'selected' : '' ?>>Pilih Status</option>
              <option value="Swasta" <?= (isset($editData) && $editData['status'] == 'Swasta') ? 'selected' : '' ?>>Swasta</option>
              <option value="Negeri" <?= (isset($editData) && $editData['status'] == 'Negeri') ? 'selected' : '' ?>>Negeri</option>
            </select>
          </div>
          <div class="col-md-2">
            <label class="form-label">Bentuk Pendidikan</label>
            <input type="text" name="bentuk_pendidikan" class="form-control" value="<?= $editData['bentuk_pendidikan'] ?? '' ?>">
          </div>

          <div class="col-md-4">
            <label class="form-label">Jalan</label>
            <input type="text" name="jalan" class="form-control" value="<?= $editData['jalan'] ?? '' ?>">
          </div>
          <div class="col-md-4">
            <label class="form-label">Kecamatan</label>
            <input type="text" name="kecamatan" class="form-control" value="<?= $editData['kecamatan'] ?? '' ?>">
          </div>
          <div class="col-md-4">
            <label class="form-label">Kota</label>
            <input type="text" name="kota" class="form-control" value="<?= $editData['kota'] ?? '' ?>">
          </div>
          <div class="col-md-6">
            <label class="form-label">Koordinat Sekolah</label>
            <input type="text" name="koordinat_sekolah" class="form-control" value="<?= $editData['koordinat_sekolah'] ?? '' ?>">
          </div>
          <div class="col-md-6">
            <label class="form-label">Foto Sekolah</label>
            <input type="file" name="foto_sekolah" class="form-control">
          </div>
          <div class="col-md-2 d-flex align-items-end">
            <button type="submit" name="<?= isset($editData) ? 'update' : 'tambah' ?>" class="btn btn-<?= isset($editData) ? 'warning' : 'primary' ?> w-100">
              <?= isset($editData) ? 'Update' : 'Tambah' ?>
            </button>
          </div>
        </form>

        <table class="table table-bordered table-hover bg-white shadow-sm">
          <thead class="table-primary">
            <tr>
              <th>ID</th>
              <th>Nama</th>
              <th>Akreditasi</th>
              <th>NPSN</th>
              <th>Status</th>
              <th>Bentuk</th>
              <th>Alamat</th>
              <th>Koordinat</th>
              <th>Foto</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $result = $conn->query("SELECT * FROM sekolah");
            while ($row = $result->fetch_assoc()): ?>
              <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['nama_sekolah'] ?></td>
                <td>
                    <?php
                        $akreditasi = $row['akreditasi'];
                        $badgeClass = match ($akreditasi) {
                        'A' => 'bg-success',
                        'B' => 'bg-warning',
                        'C' => 'bg-danger',
                        'Belum Terakreditasi', 'Tidak Terakreditasi' => 'bg-secondary',
                        default => 'bg-light text-dark'
                        };
                    ?>
                    <span class="badge <?= $badgeClass ?>"><?= $akreditasi ?: 'N/A' ?></span>
                </td>
                <td><?= $row['npsn'] ?></td>
                <td><?= $row['status'] ?></td>
                <td><?= $row['bentuk_pendidikan'] ?></td>
                <td><?= $row['jalan'] ?>, <?= $row['kecamatan'] ?>, <?= $row['kota'] ?></td>
                <td><?= $row['koordinat_sekolah'] ?></td>
                <td>
                  <?php if ($row['foto_sekolah']): ?>
                    <img src="foto_sekolah/<?= $row['foto_sekolah'] ?>" width="70" class="img-thumbnail">
                  <?php endif; ?>
                </td>
                <td>
                  <a href="?edit=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                  <a href="?hapus=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data ini?')">Hapus</a>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</body>
</html>