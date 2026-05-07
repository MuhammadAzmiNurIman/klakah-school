<?php
  include 'config.php';

  // Cek koneksi
  if ($conn->connect_error) {
      die("Koneksi gagal: " . $conn->connect_error);
  }

  // Hitung jumlah sekolah
  $result_sekolah = $conn->query("SELECT COUNT(*) as total FROM sekolah");
  $jumlah_sekolah = ($result_sekolah) ? $result_sekolah->fetch_assoc()['total'] : 0;

  // Hitung jumlah siswa
  $result_siswa = $conn->query("SELECT SUM(jumlah_siswa_laki + jumlah_siswa_perempuan) as total FROM data_non_fisik");
  $jumlah_siswa = ($result_siswa) ? $result_siswa->fetch_assoc()['total'] : 0;

  // Hitung jumlah guru
  $result_guru = $conn->query("SELECT SUM(jumlah_guru) as total FROM data_non_fisik");
  $jumlah_guru = ($result_guru) ? $result_guru->fetch_assoc()['total'] : 0;

  $conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- primary meta tag -->
  <title>Beranda | Klakah School</title>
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
            <a href="index.php" class="navbar-link" data-nav-link>Beranda</a>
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

  <main>
    <article>
      <!-- HERO -->
      <section class="section hero has-bg-image" id="home" style="background-image: url('./assets/images/hero-bg.svg')">
        <div class="container">

          <div class="hero-content">
            <h1 class="h1 section-title"><span class="span">KLAKAH</span> SCHOOL</h1>
            <p class="hero-text">
              <b>Klakah School</b> ialah Sistem Informasi Geografis berbasis Web yang menyajikan informasi mengenai fasilitas-fasilitas yang terdapat di Sekolah Dasar Kecaatan Klakah Kabupaten Lumajang.
            </p>
          </div>

          <figure class="hero-banner">
            <div class="img-holder one" style="--width: 270; --height: 300;">
              <img src="./assets/images/img-20221209-075429-639287724addee1dc47ab3f2.jpg" width="270" height="300" alt="hero banner" class="img-cover">
            </div>
            <div class="img-holder two" style="--width: 240; --height: 370;">
              <img src="./assets/images/OIP.jpg" width="240" height="370" alt="hero banner" class="img-cover">
            </div>
            <img src="./assets/images/hero-shape-2.png" width="622" height="551" alt="" class="shape hero-shape-2">
          </figure>

        </div>
      </section>

      <!-- INFORMASI -->
      <section class="section category">
        <div class="container">
          <p class="section-subtitle" data-aos="fade-down" data-aos-duration="1000">Informasi</p>
          <h2 class="h2 section-title" style="margin-bottom: 30px;" data-aos="zoom-in" data-aos-duration="1000">Informasi <span class="span">Klakah</span> School</h2>

          <ul class="grid-list">

            <li data-aos="fade-right" data-aos-duration="1000">
              <div class="category-card" style="--color: 170, 75%, 41%">
                <div class="card-icon">
                  <img src="./assets/images/category-1.svg" width="40" height="40" loading="lazy"
                    alt="Online Degree Programs" class="img">
                </div>
                <h3 class="h3">
                  <a href="#" class="card-title">Data Fisik</a>
                </h3>
                <p class="card-text">
                  Data fisik meliputi fasilitas seperti ruang kelas, tempat ibadah, kamar mandi, dan lain-lain.
                </p>
              </div>
            </li>

            <li data-aos="fade-right" data-aos-duration="1000">
              <div class="category-card" style="--color: 351, 83%, 61%">
                <div class="card-icon">
                  <img src="./assets/images/category-2.svg" width="40" height="40" loading="lazy"
                    alt="Non-Degree Programs" class="img">
                </div>
                <h3 class="h3">
                  <a href="#" class="card-title">Data Non Fisik</a>
                </h3>
                <p class="card-text">
                  Data non fisik meliputi jumlah guru, jumlah siswa, ekstrakurikuler, dan lain-lain.
                </p>
              </div>
            </li>

            <li data-aos="fade-left" data-aos-duration="1000">
              <div class="category-card" style="--color: 229, 75%, 58%">
                <div class="card-icon">
                  <img src="./assets/images/category-3.svg" width="40" height="40" loading="lazy"
                    alt="Off-Campus Programs" class="img">
                </div>
                <h3 class="h3">
                  <a href="#" class="card-title">Peta Persebaran</a>
                </h3>
                <p class="card-text">
                  Peta persebaran menyajikan peta persebaran sekolah dasar disertai informasi umum sekolah.
                </p>
              </div>
            </li>

            <li data-aos="fade-left" data-aos-duration="1000">
              <div class="category-card" style="--color: 42, 94%, 55%">
                <div class="card-icon">
                  <img src="./assets/images/category-4.svg" width="40" height="40" loading="lazy"
                    alt="Hybrid Distance Programs" class="img">
                </div>
                <h3 class="h3">
                  <a href="#" class="card-title">Dokumentasi Fasilitas</a>
                </h3>
                <p class="card-text">
                  Dokumentasi fasilitas menyajikan visualisasi fasilitas fisik dan non fisik.
                </p>
              </div>
            </li>

          </ul>

        </div>
      </section>

      <!-- KEUNGGULAN -->
      <section class="section blog has-bg-image" id="blog" style="background-image: url('./assets/images/blog-bg.svg')">
        <div class="container">
          <p class="section-subtitle" data-aos="fade-down" data-aos-duration="1000">Keunggulan</p>
          <h2 class="h2 section-title" style="margin-bottom: 30px;" data-aos="zoom-in" data-aos-duration="1000">
            Keunggulan <span class="span">Klakah</span> School
          </h2>
      
          <div class="timeline">
      
            <div class="text-box-container left-container">
              <img src="assets/images/icons8-school-48.png">
              <div class="text-box">
                <p>Membantu Pemangku Kebijakan mendukung SDGs goal ke-4 tentang pendidikan yang berkualitas di Kecamatan Klakah.</p>
                <span class="left-container-arrow"></span>
              </div>
            </div>
            
            <div class="text-box-container right-container">
              <img src="assets/images/icons8-school-48.png">
              <div class="text-box">
                <p>Sebagai media promosi sekolah dasar agar dikenal lebih luas oleh masyarakat dan dapat menjangkau siswa secara efektif.</p>
                <span class="right-container-arrow"></span>
              </div>
            </div>
            
            <div class="text-box-container left-container">
              <img src="assets/images/icons8-school-48.png">
              <div class="text-box">
                <p>Sebagai media inventarisasi lengkap fasilitas dan kebutuhan sekolah dasar di wilayah Kecamatan Klakah secara berkala.</p>
                <span class="left-container-arrow"></span>
              </div>
            </div>            
      
          </div>
      
          <img src="./assets/images/blog-shape.png" width="186" height="186" loading="lazy" alt="" class="shape blog-shape">
          <img src="./assets/images/video-shape-2.png" width="158" height="174" loading="lazy" alt="" class="shape video-shape-2">
        </div>
      </section>      

      <!-- DATA -->
      <section class="section stats" style="margin-top: 8rem;">
        <div class="container">
          <p class="section-subtitle" data-aos="fade-down" data-aos-duration="1000">Data</p>
          <h2 class="h2 section-title" style="margin-bottom: 30px;" data-aos="zoom-in" data-aos-duration="1000">
            Data Sekolah <span class="span">Klakah</span> School
          </h2>

          <ul class="grid-list">
            <li data-aos="fade-right" data-aos-duration="1000">
              <div class="stats-card" style="--color: 170, 75%, 41%">
                <div class="card-icon">
                  <img src="./assets/images/icons8-school-48.png" alt="School Icon">
                </div>
                <h3 class="card-title" data-count="<?= $jumlah_sekolah ?>">0</h3>
                <p class="card-text">Sekolah</p>
              </div>
            </li>

            <li data-aos="fade-up" data-aos-duration="1000">
              <div class="stats-card" style="--color: 351, 83%, 61%">
                <div class="card-icon">
                  <img src="./assets/images/icons8-student-48.png" alt="Student Icon">
                </div>
                <h3 class="card-title" data-count="<?= $jumlah_siswa ?>">0</h3>
                <p class="card-text">Siswa</p>
              </div>
            </li>

            <li data-aos="fade-left" data-aos-duration="1000">
              <div class="stats-card" style="--color: 260, 100%, 67%">
                <div class="card-icon">
                  <img src="./assets/images/icons8-teacher-48.png" alt="Teacher Icon">
                </div>
                <h3 class="card-title" data-count="<?= $jumlah_guru ?>">0</h3>
                <p class="card-text">Guru</p>
              </div>
            </li>
          </ul>
        </div>
      </section>

    </article>
  </main>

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