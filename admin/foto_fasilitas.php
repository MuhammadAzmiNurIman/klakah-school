<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include '../config.php';

// Fungsi validasi tipe file gambar
function isValidImage($fileType) {
    $allowed_types = ['image/jpeg', 'image/png', 'image/jpg'];
    return in_array($fileType, $allowed_types);
}

// Tambah data
if (isset($_POST['tambah'])) {
    $sekolah_id = $_POST['sekolah_id'];
    $nama_fasilitas = $_POST['nama_fasilitas'];

    if (!empty($_FILES['foto_fasilitas']['tmp_name'])) {
        if (!isValidImage($_FILES['foto_fasilitas']['type'])) {
            die("Format file tidak didukung. Hanya JPG dan PNG yang diperbolehkan.");
        }

        $foto_tmp = $_FILES['foto_fasilitas']['tmp_name'];
        $foto_data = file_get_contents($foto_tmp);

        $stmt = $conn->prepare("INSERT INTO foto_fasilitas (sekolah_id, nama_fasilitas, foto_fasilitas) VALUES (?, ?, ?)");
        $null = NULL;
        $stmt->bind_param("iss", $sekolah_id, $nama_fasilitas, $null);
        $stmt->send_long_data(2, $foto_data);
        if (!$stmt->execute()) {
            die("Gagal tambah data: " . $stmt->error);
        }
        $stmt->close();
    } else {
        die("Foto fasilitas wajib diunggah.");
    }

    header("Location: foto_fasilitas.php");
    exit();
}

// Edit data
if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $sekolah_id = $_POST['sekolah_id'];
    $nama_fasilitas = $_POST['nama_fasilitas'];

    if (!empty($_FILES['foto_fasilitas']['tmp_name'])) {
        if (!isValidImage($_FILES['foto_fasilitas']['type'])) {
            die("Format file tidak didukung. Hanya JPG dan PNG yang diperbolehkan.");
        }

        $foto_tmp = $_FILES['foto_fasilitas']['tmp_name'];
        $foto_data = file_get_contents($foto_tmp);

        $stmt = $conn->prepare("UPDATE foto_fasilitas SET sekolah_id=?, nama_fasilitas=?, foto_fasilitas=? WHERE id=?");
        $null = NULL;
        $stmt->bind_param("issi", $sekolah_id, $nama_fasilitas, $null, $id);
        $stmt->send_long_data(2, $foto_data);
        if (!$stmt->execute()) {
            die("Gagal update data: " . $stmt->error);
        }
        $stmt->close();
    } else {
        $stmt = $conn->prepare("UPDATE foto_fasilitas SET sekolah_id=?, nama_fasilitas=? WHERE id=?");
        $stmt->bind_param("isi", $sekolah_id, $nama_fasilitas, $id);
        if (!$stmt->execute()) {
            die("Gagal update data: " . $stmt->error);
        }
        $stmt->close();
    }

    header("Location: foto_fasilitas.php");
    exit();
}

// Hapus data
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $stmt = $conn->prepare("DELETE FROM foto_fasilitas WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: foto_fasilitas.php");
    exit();
}

// Ambil data sekolah
$sekolah = $conn->query("SELECT id, nama_sekolah FROM sekolah");
$sekolah_options = [];
while ($row = $sekolah->fetch_assoc()) {
    $sekolah_options[] = $row;
}

// Ambil data fasilitas
$data = $conn->query("SELECT f.*, s.nama_sekolah FROM foto_fasilitas f LEFT JOIN sekolah s ON f.sekolah_id = s.id");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Admin Panel | Data Foto Fasilitas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="d-flex">
    <?php include 'partials/sidebar.php'; ?>

    <div class="container-fluid" style="margin-left: 250px;">
      <div class="py-4">
        <h2 class="mb-4">Data Foto Fasilitas</h2>

        <form method="POST" enctype="multipart/form-data" id="form-fasilitas" class="row g-3 mb-4">
          <input type="hidden" name="id" id="id">
          <div class="col-md-3">
            <label for="sekolah_id" class="form-label">Sekolah</label>
            <select class="form-select" name="sekolah_id" id="sekolah_id" required>
              <option value="" disabled selected>Pilih Sekolah</option>
              <?php foreach ($sekolah_options as $opt): ?>
                <option value="<?= $opt['id'] ?>"><?= $opt['id'] . " - " . $opt['nama_sekolah'] ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-3">
            <label for="nama_fasilitas" class="form-label">Nama Fasilitas</label>
            <input type="text" class="form-control" name="nama_fasilitas" id="nama_fasilitas" required>
          </div>
          <div class="col-md-4">
            <label for="foto_fasilitas" class="form-label">Foto Fasilitas</label>
            <input type="file" name="foto_fasilitas" id="foto_fasilitas" class="form-control">
          </div>
          <div class="col-md-1 d-flex align-items-end">
            <button type="submit" name="tambah" id="btn-submit" class="btn btn-primary w-100">Tambah</button>
          </div>
          <div class="col-md-1 d-flex align-items-end">
            <button type="button" onclick="resetForm()" class="btn btn-secondary w-100">Batal</button>
          </div>
        </form>

        <table class="table table-bordered table-hover bg-white shadow-sm">
          <thead class="table-primary">
            <tr>
              <th>ID</th>
              <th>ID Sekolah - Nama Sekolah</th>
              <th>Nama Fasilitas</th>
              <th>Foto Fasilitas</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $data->fetch_assoc()): ?>
              <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['sekolah_id'] . " - " . $row['nama_sekolah'] ?></td>
                <td><?= $row['nama_fasilitas'] ?></td>
                <td>
                  <?php if (!empty($row['foto_fasilitas'])): ?>
                    <?php $img_src = 'data:image/jpeg;base64,' . base64_encode($row['foto_fasilitas']); ?>
                    <img src="<?= $img_src ?>" width="80">
                  <?php else: ?>
                    <em>Tidak ada</em>
                  <?php endif; ?>
                </td>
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
  document.getElementById('nama_fasilitas').value = data.nama_fasilitas;

  const btn = document.getElementById('btn-submit');
  btn.innerText = "Update";
  btn.name = "edit";
}

function resetForm() {
  document.getElementById('form-fasilitas').reset();
  document.getElementById('id').value = "";
  const btn = document.getElementById('btn-submit');
  btn.innerText = "Tambah";
  btn.name = "tambah";
}
</script>
</body>
</html>