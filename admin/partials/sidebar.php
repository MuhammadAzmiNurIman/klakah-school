<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!-- partials/sidebar.php -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<div class="d-flex flex-column flex-shrink-0 p-3 bg-primary text-white" style="width: 250px; height: 100vh; position: fixed;">
  <a href="#" class="d-flex align-items-center mb-3 mb-md-0 text-white text-decoration-none">
    <span class="fs-4 fw-bold">Admin Panel</span>
  </a>
  <hr>
  <ul class="nav nav-pills flex-column mb-auto">

    <li class="nav-item">
      <a href="sekolah.php" class="nav-link <?= $current_page === 'sekolah.php' ? 'bg-light text-primary fw-bold' : 'text-white' ?>">
        <i class="bi bi-building me-2"></i> Data Sekolah
      </a>
    </li>

    <li>
      <a href="data_fisik.php" class="nav-link <?= $current_page === 'data_fisik.php' ? 'bg-light text-primary fw-bold' : 'text-white' ?>">
        <i class="bi bi-bricks me-2"></i> Data Fisik
      </a>
    </li>

    <li>
      <a href="foto_fasilitas.php" class="nav-link <?= $current_page === 'foto_fasilitas.php' ? 'bg-light text-primary fw-bold' : 'text-white' ?>">
        <i class="bi bi-camera-fill me-2"></i> Data Foto Fasilitas
      </a>
    </li>

    <li>
      <a href="data_non_fisik.php" class="nav-link <?= $current_page === 'data_non_fisik.php' ? 'bg-light text-primary fw-bold' : 'text-white' ?>">
        <i class="bi bi-file-earmark-text me-2"></i> Data Non Fisik
      </a>
    </li>

    <li>
      <a href="ekstrakurikuler.php" class="nav-link <?= $current_page === 'ekstrakurikuler.php' ? 'bg-light text-primary fw-bold' : 'text-white' ?>">
        <i class="bi bi-palette-fill me-2"></i> Ekstrakurikuler
      </a>
    </li>

  </ul>
  <hr>
  <div class="mb-3">
    <a href="logout.php" class="btn btn-danger w-100">
      <i class="bi bi-box-arrow-right me-1"></i> Logout
    </a>
  </div>
  <div class="text-white">
    <small>&copy; <?= date('Y') ?> Admin Sekolah</small>
  </div>
</div>