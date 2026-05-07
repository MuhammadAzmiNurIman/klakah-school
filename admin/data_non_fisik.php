<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

// Koneksi ke database
include '../config.php';

// Tambah data
if (isset($_POST['tambah'])) {
    $sekolah_id = $_POST['sekolah_id'];
    $jumlah_siswa_laki = $_POST['jumlah_siswa_laki'];
    $jumlah_siswa_perempuan = $_POST['jumlah_siswa_perempuan'];
    $jumlah_guru = $_POST['jumlah_guru'];
    $conn->query("INSERT INTO data_non_fisik (sekolah_id, jumlah_siswa_laki, jumlah_siswa_perempuan, jumlah_guru) VALUES ('$sekolah_id', '$jumlah_siswa_laki', '$jumlah_siswa_perempuan', '$jumlah_guru')");
    header("Location: data_non_fisik.php");
}

// Edit data
if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $sekolah_id = $_POST['sekolah_id'];
    $jumlah_siswa_laki = $_POST['jumlah_siswa_laki'];
    $jumlah_siswa_perempuan = $_POST['jumlah_siswa_perempuan'];
    $jumlah_guru = $_POST['jumlah_guru'];
    $conn->query("UPDATE data_non_fisik SET sekolah_id='$sekolah_id', jumlah_siswa_laki='$jumlah_siswa_laki', jumlah_siswa_perempuan='$jumlah_siswa_perempuan', jumlah_guru='$jumlah_guru' WHERE id=$id");
    header("Location: data_non_fisik.php");
}

// Hapus data
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $conn->query("DELETE FROM data_non_fisik WHERE id=$id");
    header("Location: data_non_fisik.php");
}

// Ambil data sekolah untuk dropdown
$sekolah = $conn->query("SELECT id, nama_sekolah FROM sekolah");
$sekolah_options = [];
while ($row = $sekolah->fetch_assoc()) {
    $sekolah_options[] = $row;
}

// Ambil semua data fasilitas
$data = $conn->query("SELECT d.*, s.nama_sekolah FROM data_non_fisik d LEFT JOIN sekolah s ON d.sekolah_id = s.id");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Admin Panel | Data Non Fisik</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="d-flex">
    <?php include 'partials/sidebar.php'; ?>

    <div class="container-fluid" style="margin-left: 250px;">
      <div class="py-4">
        <h2 class="mb-4">Data Non Fisik</h2>

        <form method="POST" class="row g-3 mb-4">
          <input type="hidden" name="id" id="id">
          <div class="col-md-4">
            <label for="sekolah_id" class="form-label">Sekolah</label>
            <select class="form-select" name="sekolah_id" id="sekolah_id" required>
              <option value="" disabled <?= !isset($editData) ? 'selected' : '' ?>>Pilih Sekolah</option>
              <?php foreach ($sekolah_options as $opt): ?>
                <option value="<?= $opt['id'] ?>"><?= $opt['id'] . " - " . $opt['nama_sekolah'] ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-4">
            <label for="jumlah_siswa_laki" class="form-label">Jumlah Siswa Laki-Laki</label>
            <input type="text" class="form-control" name="jumlah_siswa_laki" id="jumlah_siswa_laki" required>
          </div>
          <div class="col-md-4">
            <label for="jumlah_siswa_perempuan" class="form-label">Jumlah Siswa Perempuan</label>
            <input type="text" class="form-control" name="jumlah_siswa_perempuan" id="jumlah_siswa_perempuan" required>
          </div>
          <div class="col-md-4">
            <label for="jumlah_guru" class="form-label">Jumlah Guru</label>
            <input type="text" class="form-control" name="jumlah_guru" id="jumlah_guru" required>
          </div>
          <div class="col-md-2 d-flex align-items-end">
            <button type="submit" name="tambah" id="btn-submit" class="btn btn-primary w-100">Tambah</button>
          </div>
        </form>

        <table class="table table-bordered table-hover bg-white shadow-sm">
          <thead class="table-primary">
            <tr>
              <th>ID</th>
              <th>ID Sekolah - Nama Sekolah</th>
              <th>Jumlah Siswa Laki-Laki</th>
              <th>Jumlah Siswa Perempuan</th>
              <th>Jumlah Guru</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $data->fetch_assoc()): ?>
              <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['sekolah_id'] . " - " . $row['nama_sekolah'] ?></td>
                <td><?= $row['jumlah_siswa_laki'] ?></td>
                <td><?= $row['jumlah_siswa_perempuan'] ?></td>
                <td><?= $row['jumlah_guru'] ?></td>
                <td>
                  <button class="btn btn-sm btn-warning" onclick='edit(<?= json_encode($row) ?>)'>Edit</button>
                  <a href="?hapus=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin hapus?')">Hapus</a>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

<script>
function edit(data) {
  document.getElementById('id').value = data.id;
  document.getElementById('sekolah_id').value = data.sekolah_id;
  document.getElementById('jumlah_siswa_laki').value = data.jumlah_siswa_laki;
  document.getElementById('jumlah_siswa_perempuan').value = data.jumlah_siswa_perempuan;
  document.getElementById('jumlah_guru').value = data.jumlah_guru;
  document.getElementById('btn-submit').innerText = "Update";
  document.getElementById('btn-submit').name = "edit";
}
</script>
</body>
</html>
