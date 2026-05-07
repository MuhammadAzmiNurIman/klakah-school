<?php
  include 'config.php';

  // Tangkap dan decode ID
  $encodedId = $_GET['id'] ?? '';
  $id = (int)base64_decode($encodedId);
  
  // Validasi ID
  if ($id <= 0) {
      die("ID sekolah tidak valid.");
  }
  
  // Query detail sekolah dengan prepared statement
  $sekolah_stmt = $conn->prepare("SELECT * FROM sekolah WHERE id = ?");
  $sekolah_stmt->bind_param("i", $id);
  $sekolah_stmt->execute();
  $sekolah_result = $sekolah_stmt->get_result();
  
  if ($sekolah_result->num_rows == 0) {
      die("Data sekolah tidak ditemukan.");
  }
  
  $sekolah = $sekolah_result->fetch_assoc();
  
  // Ambil koordinat
  $koordinat = explode(",", $sekolah['koordinat_sekolah']);
  $latitude = isset($koordinat[0]) ? trim($koordinat[0]) : '-';
  $longitude = isset($koordinat[1]) ? trim($koordinat[1]) : '-';

  // Ambil data fisik berdasarkan sekolah_id
  $data_fisik_stmt = $conn->prepare("SELECT data_fisik, keterangan FROM data_fisik WHERE sekolah_id = ?");
  $data_fisik_stmt->bind_param("i", $id);
  $data_fisik_stmt->execute();
  $data_fisik = $data_fisik_stmt->get_result();

  // Ambil data dari data_non_fisik
  $data_non_fisik_stmt = $conn->prepare("SELECT jumlah_siswa_laki, jumlah_siswa_perempuan, jumlah_guru FROM data_non_fisik WHERE sekolah_id = ?");
  $data_non_fisik_stmt->bind_param("i", $id);
  $data_non_fisik_stmt->execute();
  $data_non_fisik = $data_non_fisik_stmt->get_result();

  $siswa = $guru = 0;
  if ($data_non_fisik_row = $data_non_fisik->fetch_assoc()) {
      $siswa = (int)$data_non_fisik_row['jumlah_siswa_laki'] + (int)$data_non_fisik_row['jumlah_siswa_perempuan'];
      $guru = (int)$data_non_fisik_row['jumlah_guru'];
  }

  // Hitung jumlah ekstrakurikuler
  $ekstrakulikuler_stmt = $conn->prepare("SELECT COUNT(*) as total_ekstra FROM ekstrakurikuler WHERE sekolah_id = ?");
  $ekstrakulikuler_stmt->bind_param("i", $id);
  $ekstrakulikuler_stmt->execute();
  $ekstrakulikuler = $ekstrakulikuler_stmt->get_result();

  $ekstra = 0;
  if ($ekstrakulikuler_row = $ekstrakulikuler->fetch_assoc()) {
      $ekstra = (int)$ekstrakulikuler_row['total_ekstra'];
  }

  // Ambil data ekstrakurikuler
  $ekstrakulikuler_stmt = $conn->prepare("SELECT nama_ekskul FROM ekstrakurikuler WHERE sekolah_id = ?");
  $ekstrakulikuler_stmt->bind_param("i", $id);
  $ekstrakulikuler_stmt->execute();
  $ekstrakulikuler = $ekstrakulikuler_stmt->get_result();

  $ekskulList = [];
  while ($row = $ekstrakulikuler->fetch_assoc()) {
      $ekskulList[] = $row['nama_ekskul'];
  }
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- primary meta tag -->
  <title>Detail Sekolah | Klakah School</title>
  <meta name="title" content="Klakah School">
  <meta name="description" content="Klakah School adalah sebuah Website berbasis Sistem Informasi Geografis yang memberikan informasi tentang fasilitas-fasilitas yang terdapat di Sekolah Dasar (SD) yang ada di Kelurahan Klakah, Lumajang">

  <!-- favicon -->
  <link rel="shortcut icon" href="./assets/images/Lambang-UM.png" type="image/svg+xml">

  <!-- custom css link -->
  <link rel="stylesheet" href="./assets/css/style.css">

  <!-- aos -->
  <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

  <!-- google font link -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@400;500;600;700;800&family=Poppins:wght@400;500&display=swap" rel="stylesheet">

  <!-- preload images -->
  <link rel="preload" as="image" href="./assets/images/hero-bg.svg">
  <link rel="preload" as="image" href="./assets/images/hero-banner-1.jpg">
  <link rel="preload" as="image" href="./assets/images/hero-banner-2.jpg">
  <link rel="preload" as="image" href="./assets/images/hero-shape-1.svg">
  <link rel="preload" as="image" href="./assets/images/hero-shape-2.png">

</head>

<body id="top">

  <!-- HEADER -->
  <header class="header" data-header>
    <div class="container">

      <a href="#" class="logo">
        <img src="./assets/images/Lambang-UM.png" width="50" height="50" alt="EduWeb logo">
        <span class="logo-text">KLAKAH SCHOOL</span>
        </a>

      <nav class="navbar" data-navbar>
        <div class="wrapper">
          <a href="#" class="logo">
            <img src="./assets/images/Lambang-UM.png" width="50" height="50" alt="EduWeb logo">
            <span class="logo-text">KLAKAH SCHOOL</span>
          </a>
        </div>

        <button class="nav-close-btn" aria-label="close menu" data-nav-toggler>
          <ion-icon name="close-outline" aria-hidden="true"></ion-icon>
        </button>
        
        <ul class="navbar-list">
          <li class="navbar-item">
            <a href="index.html" class="navbar-link" data-nav-link>Beranda</a>
          </li>
          <li class="navbar-item">
            <a href="tentang-kami.html" class="navbar-link" data-nav-link>Tentang Kami</a>
          </li>
          <li class="navbar-item">
            <a href="peta.php" class="navbar-link" data-nav-link>Peta Webgis</a>
          </li>
        </ul>
      </nav>

      <button class="nav-open-btn" aria-label="open menu" data-nav-toggler>
        <ion-icon name="menu-outline" aria-hidden="true"></ion-icon>
      </button>      

      <div class="overlay" data-nav-toggler data-overlay></div>

    </div>
  </header>

  <section class="section hero-detail" style="background-color: #F5EEDC; position: relative; height: 50vh; width: 90%; border-radius:12px; display: flex; justify-content: center; align-items: center; ">
    <div class="container" style="height: 100%; display: flex; justify-content: center; align-items: center; position: relative; overflow: hidden;">
      
      <!-- Hero Content dengan ukuran lebar dan tinggi yang disesuaikan -->
      <div class="hero-content" style="width: 80%; max-width: 800px; padding: 2rem; text-align: center; z-index: 1;">
        <h1 class="h1 section-title" style="margin: 0;">
          <?= htmlspecialchars($sekolah['nama_sekolah']) ?>
        </h1>
      </div>

      <!-- Blog shape: kiri atas -->
      <img src="./assets/images/blog-shape.png"
          width="186" height="186" loading="lazy" alt=""
          class="shape blog-shape"
          style="position: absolute; top: 0; left: -10px; z-index: 2;">

      <!-- Video shape: kanan atas -->
      <img src="./assets/images/video-shape-2.png"
          width="158" height="174" loading="lazy" alt=""
          class="shape video-shape-2"
          style="position: absolute; top: 0; right: 0; z-index: 1;">

    </div>
  </section>
  
  <div class="school-container">
    
    <div class="fasilitas-header" data-aos="fade-down" data-aos-duration="1000">
      <p class="section-subtitle" data-aos="fade-down" data-aos-duration="1000">Data Fisik</p>
      <h2 class="h2 section-title" data-aos="zoom-in" data-aos-duration="1000">Data Fasilitas <span class="span">Klakah</span> School</h2>
    </div>    
    
    <!-- Profil Sekolah -->
    <div class="profil-sekolah">
      <img src="admin/foto_sekolah/<?= htmlspecialchars($sekolah['foto_sekolah']) ?>" alt="<?= htmlspecialchars($sekolah['nama_sekolah']) ?>">
      <h3>Profil Sekolah</h3>
      <ul>
        <li><b>Nama Sekolah:</b> <?= htmlspecialchars($sekolah['nama_sekolah']) ?> </li>
        <li><b>Koordinat:</b> <?= $latitude ?> ; <?= $longitude ?> </li>
        <li><b>Akreditasi:</b> <?= htmlspecialchars($sekolah['akreditasi']) ?> </li>
        <li><b>Status:</b> <?= htmlspecialchars($sekolah['status']) ?> </li>
        <li><b>Bentuk Pendidikan:</b> <?= htmlspecialchars($sekolah['bentuk_pendidikan']) ?></li>
      </ul>

      <h3>Alamat Sekolah</h3>
      <ul>
        <li><b>Jalan:</b> <?= htmlspecialchars($sekolah['jalan']) ?> </li>
        <li><b>Kecamatan:</b> <?= htmlspecialchars($sekolah['kecamatan']) ?> </li>
        <li><b>Kota:</b> <?= htmlspecialchars($sekolah['kota']) ?> </li>
      </ul>
    </div>

    <!-- Data Fasilitas Sekolah -->
    <div class="data-fasilitas">
        <div id="fisik" class="tabcontent">
            <table>
            <thead>
                <tr>
                <th>No</th>
                <th>Data Fisik</th>
                <th>Keterangan</th>
                </tr>
            </thead>
              <tbody>
                <?php
                $no = 1;
                if ($data_fisik->num_rows > 0):
                    while ($row = $data_fisik->fetch_assoc()):
                ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td ><?= htmlspecialchars($row['data_fisik']) ?></td>
                  <td><?= htmlspecialchars($row['keterangan']) ?></td>
                </tr>
                <?php endwhile; else: ?>
                <tr>
                  <td colspan="3">Tidak ada data fasilitas fisik.</td>
                </tr>
                <?php endif; ?>
              </tbody>
            </table>
        </div>

        </div>

    </div>


    <!-- DAFTAR -->
    <section class="section daftar">
      <div class="container">
        <p class="section-subtitle" data-aos="fade-down" data-aos-duration="1000">Data Fisik</p>
        <h2 class="h2 section-title" style="margin-bottom: 30px;" data-aos="zoom-in" data-aos-duration="1000">Foto Fasilitas <span class="span">Klakah</span> School</h2>
    
        <div class="daftar-container" id="daftarContainer" data-aos="zoom-out" data-aos-duration="1000">
    
        <article class="daftar-article">
          <img class="daftar-img" src="assets/images/pexels-anastasia-shuraeva-4406813.jpg" alt="">
          <div class="daftar-data">
            <span class="daftar-description"><?= htmlspecialchars($sekolah['nama_sekolah']) ?></span>
            <h2 class="daftar-title">Kamar Mandi</h2>
          </div>
        </article>
  
        <article class="daftar-article">
          <img class="daftar-img" src="assets/images/sekolah/sekolah.jpg" alt="">
          <div class="daftar-data">
            <span class="daftar-description"><?= htmlspecialchars($sekolah['nama_sekolah']) ?></span>
            <h2 class="daftar-title">Kantin</h2>
          </div>
        </article>
  
        <article class="daftar-article">
          <img class="daftar-img" src="assets/images/sekolah/sekolah.jpg" alt="">
          <div class="daftar-data">
            <span class="daftar-description"><?= htmlspecialchars($sekolah['nama_sekolah']) ?></span>
            <h2 class="daftar-title">Ruang Kelas</h2>
          </div>
        </article>
    
        <article class="daftar-article">
          <img class="daftar-img" src="assets/images/sekolah/sd.jpeg" alt="">
          <div class="daftar-data">
            <span class="daftar-description"><?= htmlspecialchars($sekolah['nama_sekolah']) ?></span>
            <h2 class="daftar-title">Meja</h2>
          </div>
        </article>

        <article class="daftar-article">
          <img class="daftar-img" src="assets/images/sekolah/sd.jpeg" alt="">
          <div class="daftar-data">
            <span class="daftar-description"><?= htmlspecialchars($sekolah['nama_sekolah']) ?></span>
            <h2 class="daftar-title">Kursi</h2>
          </div>
        </article>
      </div>
    
        <div class="navigation-buttons">
          <button class="prev-btn" onclick="prevSlide()">&#x276E;</button>
          <button class="next-btn" onclick="nextSlide()">&#x276F;</button>
        </div>
      </div>
    </section>

    <!-- DATA -->
    <section class="section stats" id="data-nonfisik">
      <div class="container">
        <p class="section-subtitle" data-aos="fade-down" data-aos-duration="1000">Data Non-Fisik</p>
        <h2 class="h2 section-title" style="margin-bottom: 30px;" data-aos="zoom-in" data-aos-duration="1000">Data Non-Fisik <span class="span">Klakah</span> School</h2>

        <ul class="grid-list">

          <li data-aos="fade-right" data-aos-duration="1000">
            <div class="stats-card" style="background-color: #F5EEDC;">
              <div class="card-icon" style="background-color: hsl(350, 70%, 60%);">
                <img src="./assets/images/icons8-student-48.png" alt="Teacher Icon">
              </div>
              <h3 class="card-title" data-count="<?= $siswa ?>" style="color: hsl(350, 70%, 60%);"><?= $siswa ?></h3>

              <p class="card-text" style="color: hsl(350, 70%, 60%);">Siswa</p>
            </div>
          </li>

          <li data-aos="fade-up" data-aos-duration="1000">
            <div class="stats-card" style="background-color: #F5EEDC;">
              <div class="card-icon" style="background-color: hsl(350, 70%, 60%);">
                <img src="./assets/images/icons8-teacher-48.png" alt="Teacher Icon">
              </div>
              <h3 class="card-title" data-count="<?= $guru ?>" style="color: hsl(350, 70%, 60%);"><?= $guru ?></h3>

              <p class="card-text" style="color: hsl(350, 70%, 60%);">Guru</p>
            </div>
          </li>

          <li data-aos="fade-left" data-aos-duration="1000">
            <div class="stats-card" style="background-color: #F5EEDC;">
              <div class="card-icon" style="background-color: hsl(350, 70%, 60%);">
                <img src="./assets/images/icons8-ball-94.png" alt="Teacher Icon">
              </div>
                <h3 class="card-title" data-count="<?= $ekstra ?>" style="color: hsl(350, 70%, 60%);"><?= $ekstra ?></h3>
              <p class="card-text" style="color: hsl(350, 70%, 60%);">Ekstrakulikuler</p>
            </div>
          </li>

        </ul>

      </div>
    </section>

    <!-- datachart -->
    <!-- <section class="data-container">
        <div class="chart">
            <h2>Grafik Perbandingan Jumlah Guru</h2>
            <div class="legend">
                <span class="box laki-laki"></span> Laki-Laki
                <span class="box perempuan"></span> Perempuan
            </div>
            <div class="data">
                <div class="row"><span>2019</span><div class="bar"><div class="laki" style="width: 40%;">10</div><div class="perempuan" style="width: 60%;">14</div></div></div>
                <div class="row"><span>2020</span><div class="bar"><div class="laki" style="width: 40%;">10</div><div class="perempuan" style="width: 60%;">14</div></div></div>
                <div class="row"><span>2021</span><div class="bar"><div class="laki" style="width: 48%;">10</div><div class="perempuan" style="width: 52%;">11</div></div></div>
                <div class="row"><span>2022</span><div class="bar"><div class="laki" style="width: 43%;">10</div><div class="perempuan" style="width: 57%;">13</div></div></div>
                <div class="row"><span>2023</span><div class="bar"><div class="laki" style="width: 39%;">9</div><div class="perempuan" style="width: 61%;">14</div></div></div>
            </div>
        </div>

        <div class="chart">
            <h2>Grafik Perbandingan Jumlah Siswa</h2>
            <div class="legend">
                <span class="box laki-laki"></span> Laki-Laki
                <span class="box perempuan"></span> Perempuan
            </div>
            <div class="data">
                <div class="row"><span>2019</span><div class="bar"><div class="laki" style="width: 52%;">343</div><div class="perempuan" style="width: 48%;">316</div></div></div>
                <div class="row"><span>2020</span><div class="bar"><div class="laki" style="width: 50%;">262</div><div class="perempuan" style="width: 50%;">263</div></div></div>
                <div class="row"><span>2021</span><div class="bar"><div class="laki" style="width: 48%;">290</div><div class="perempuan" style="width: 52%;">310</div></div></div>
                <div class="row"><span>2022</span><div class="bar"><div class="laki" style="width: 47%;">268</div><div class="perempuan" style="width: 53%;">296</div></div></div>
                <div class="row"><span>2023</span><div class="bar"><div class="laki" style="width: 47%;">257</div><div class="perempuan" style="width: 53%;">286</div></div></div>
            </div>
        </div>
    </section> -->

    <!-- ekstrakurikuler -->
    <section class="ekskul-section">
      <p class="section-subtitle" data-aos="fade-down" data-aos-duration="1000">Data Ekstrakulikuler</p>
      <h2 class="h2 section-title" style="margin-bottom: 30px;" data-aos="zoom-in" data-aos-duration="1000">Data <span class="span">Ekstrakulikuler</span> </h2>
      <div class="ekskul-container">
        <?php foreach ($ekskulList as $namaEkskul): ?>
          <div class="ekskul-item">
            <span class="icon">✔</span>
            <p><?= htmlspecialchars($namaEkskul) ?></p>
          </div>
        <?php endforeach; ?>
        
        <?php if (empty($ekskulList)): ?>
          <div class="ekskul-item">
            <span class="icon">✖</span>
            <p>Tidak ada data ekstrakurikuler</p>
          </div>
        <?php endif; ?>
      </div>
  </section> 
  
  <!-- FOOTER -->
  <footer class="footer" style="background-image: url('./assets/images/footer-bg.png')">
    <div class="container footer-container">
      
      <!-- Brand & Deskripsi -->
      <div class="footer-brand">
        <a href="#" class="logo" style="margin-bottom: 20px;">
          <img src="./assets/images/Lambang-UM.png" width="50" height="50" alt="EduWeb logo">
          <span class="logo-text" style="color: white;">KLAKAH SCHOOL</span>
          </a>
        <p class="footer-brand-text">
          Klakah School ialah Sistem Informasi Geografis berbasis Web yang menyajikan informasi mengenai fasilitas-fasilitas yang terdapat di Sekolah Dasar Kecaatan Klakah Kabupaten Lumajang.
        </p>
      </div>

      <!-- Navigasi -->
      <ul class="footer-list">
        <li><p class="footer-list-title">Navigasi</p></li>
        <li><a href="#" class="footer-link">Beranda</a></li>
        <li><a href="#" class="footer-link">Tentang Kami</a></li>
        <li><a href="#" class="footer-link">Peta WebGIS</a></li>
      </ul>
      
      <!-- Sosial Media -->
      <div class="footer-list">
        <p class="footer-list-title">Sosial Media</p>
        <div class="social-list">
          <a href="#" class="social-link"><ion-icon name="logo-facebook"></ion-icon></a>
          <a href="#" class="social-link"><ion-icon name="logo-twitter"></ion-icon></a>
          <a href="#" class="social-link"><ion-icon name="logo-instagram"></ion-icon></a>
          <a href="mailto:info@eduweb.com" class="social-link"><ion-icon name="mail-outline"></ion-icon></a>
        </div>
      </div>
      
      <!-- Kontak & Bantuan -->
      <div class="footer-contact">
        <h3 class="footer-list-title">📞 Kontak & Bantuan</h3>
        <p><strong>Telepon:</strong> <a href="tel:+62123456789">+62 123-456-789</a></p>
        <p><strong>Email:</strong> <a href="mailto:support@eduweb.com">support@eduweb.com</a></p>
        <p><strong>Bantuan:</strong> <a href="/faq">Lihat FAQ</a></p>
      </div>
    </div>
    
    <!-- Footer Bottom -->
    <div class="footer-bottom">
      <div class="container">
        <p class="copyright">&copy; 2025 All Rights Reserved by <a href="#" class="copyright-link">Solveit</a></p>
      </div>
    </div>
  </footer>

  <!-- BACK TO TOP -->
  <a href="#top" class="back-top-btn" aria-label="back top top" data-back-top-btn>
      <ion-icon name="chevron-up" aria-hidden="true"></ion-icon>
  </a>

  <!-- custom js link -->
  <script src="./assets/js/script.js" defer></script>

  <!-- ionicon link -->
  <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
  <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

  <!-- aos -->
  <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
  <script>
      AOS.init();
  </script>

  <script>
    document.addEventListener("DOMContentLoaded", function () {
      // Cek apakah layar sempit (misal: HP)
      const isMobile = window.innerWidth < 768;

      if (isMobile) {
        document.querySelectorAll("[data-aos]").forEach(function (el) {
          const aos = el.getAttribute("data-aos");

          // Ganti fade-left/right jadi fade-up untuk layar kecil
          if (aos === "fade-left" || aos === "fade-right") {
            el.setAttribute("data-aos", "fade-up");
          }
        });
      }
    });
  </script>

</body>
</html>