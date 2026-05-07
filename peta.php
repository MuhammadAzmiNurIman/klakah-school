<?php
  // Koneksi ke database
  include 'config.php';

  // Gunakan prepared statement untuk keamanan tambahan saat ambil data detail nanti
  $query = "SELECT id, nama_sekolah, koordinat_sekolah, jalan, kota, foto_sekolah FROM sekolah";
  $result = $conn->query($query);

  $schoolData = [];
  while ($row = $result->fetch_assoc()) {
      // Validasi dan parsing koordinat
      $koordinat = explode(",", $row['koordinat_sekolah']);
      $lat = isset($koordinat[0]) ? (float)trim($koordinat[0]) : 0;
      $lng = isset($koordinat[1]) ? (float)trim($koordinat[1]) : 0;

      // Sanitasi ID untuk link (gunakan base64_encode agar tidak expose ID langsung)
      $encodedId = base64_encode($row['id']);

      $schoolData[] = [
          "id" => $row['id'],
          "name" => htmlspecialchars($row['nama_sekolah']),
          "coords" => [$lat, $lng],
          "address" => htmlspecialchars($row['jalan']) . ", " . htmlspecialchars($row['kota']),
          "image" => "./assets/images/sekolah/" . htmlspecialchars($row['foto_sekolah']),
          "link" => "detail-sekolah.php?id=" . urlencode($encodedId)
      ];
  }
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- primary meta tag -->
  <title>Peta Webgis | Klakah School</title>
  <meta name="title" content="Klakah School">
  <meta name="description" content="Klakah School adalah sebuah Website berbasis Sistem Informasi Geografis yang memberikan informasi tentang fasilitas-fasilitas yang terdapat di Sekolah Dasar (SD) yang ada di Kelurahan Klakah, Lumajang">

  <!-- favicon -->
  <link rel="shortcut icon" href="./assets/images/Lambang-UM.png" type="image/svg+xml">

  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css" />
  <script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>
  
  <!-- custom css link -->
  <link rel="stylesheet" href="./assets/css/style.css">
  <link rel="stylesheet" href="./assets/css/peta.css">

  <!-- aos -->
  <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
  
  <!-- google font link -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@400;500;600;700;800&family=Poppins:wght@400;500&display=swap" rel="stylesheet">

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

  <main>
    <article>
      <!-- HERO -->
      <section class="section hero has-bg-image" id="home" aria-label="home"
        style="background-image: url('./assets/images/hero-bg.svg')">
        <div class="container">

          <div class="hero-content">

            <h1 class="h1 section-title">
                SISTEM INFORMASI FASILITAS PENDIDIKAN
                KELURAHAN <span class="span">KLAKAH</span>
            </h1>

          </div>

          <figure class="hero-banner">

            <div class="img-holder one" style="--width: 270; --height: 300;">
              <img src="./assets/images/pexels-anastasia-shuraeva-4406813.jpg" width="270" height="300" alt="hero banner" class="img-cover">
            </div>

            <div class="img-holder two" style="--width: 240; --height: 370;">
              <img src="./assets/images/pexels-cottonbro-5302816.jpg" width="240" height="370" alt="hero banner" class="img-cover">
            </div>

            <img src="./assets/images/hero-shape-2.png" width="622" height="551" alt="" class="shape hero-shape-2">

          </figure>

        </div>
      </section>

    </article>

    <section class="section blog has-bg-image" id="blog" aria-label="blog">
      <p class="section-subtitle" data-aos="fade-down" data-aos-duration="1000">Peta</p>
      <h2 class="h2 section-title" style="margin-bottom: 25px;" data-aos="zoom-in" data-aos-duration="1000">Peta Sekolah <span class="span">Klakah</span> School</h2>

        <div class="main-container">
            <div class="sidebar">
              <h2 class="h2 section-title" data-aos="zoom-in" data-aos-duration="1000"><span class="span">Legenda</span></h2>
                <button>SD</button>
            </div>
            <div class="map-container">
                <div id="map"></div>
            </div>
        </div>
    </section>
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

  <!-- Tambahkan FontAwesome untuk ikon -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/js/all.min.js"></script>

  <script>
    var map = L.map('map').setView([-8.000, 113.250], 11);

    // Layer peta utama
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    var customIcon = L.icon({
        iconUrl: "https://dimasdwic406.github.io/Kelompok7Kemker/markers/SD_5.svg",
        iconSize: [30, 30],
        iconAnchor: [15, 30],
        popupAnchor: [0, -30]
    });

    // var schools = [
    //   { name: "SD Negeri Klakah 04", coords: [-7.999355, 113.259407], address: "Jl. Klakah No. 4, Klakah, Lumajang", image: "./assets/images/sekolah/sekolah.jpg", link: "detail-sd-klakah04.html"},
    //   { name: "SD Negeri Mlawang 03", coords: [-7.9995906, 113.2432381] },
    //   { name: "SD Negeri Kudus 01", coords: [-8.0252428, 113.2666894] },
    //   { name: "SD NEGERI SRUNI 02", coords: [-8.0029894, 113.2317497] },
    //   { name: "SD NEGERI TEGALRANDU 01", coords: [-7.9932273, 113.255614] },
    //   { name: "SD NEGERI KLAKAH 01", coords: [-7.995127, 113.2497844] },
    //   { name: "SD NEGERI TEGALCIUT 02", coords: [-7.9708533, 113.2258017] },
    //   { name: "SD NEGERI TEGALRANDU 02", coords: [-7.984855, 113.2656465] },
    //   { name: "SD NEGERI KLAKAH 03", coords: [-8.0156172, 113.2399631] },
    //   { name: "SD NEGERI MLAWANG 02", coords: [-7.991295081591857, 113.24285969080809] },
    //   { name: "SD NEGERI KLAKAH 02", coords: [-7.999680683608583, 113.2551364495884] },
    //   { name: "SD NEGERI MLAWANG 01", coords: [-7.9954626, 113.2417422] },
    //   { name: "SD NEGERI RANUPAKIS 02", coords: [-8.001479528749996, 113.26775282445882] },
    //   { name: "SD ISLAM TERPADU NURUL ISLAM KLAKAH", coords: [-7.9935712, 113.250273] },
    //   { name: "SD NEGERI SAWARAN LOR 04", coords: [-7.9935691, 113.2115568] },
    //   { name: "SD NEGERI KEBONAN 1", coords: [-8.0229772, 113.2471165] },
    //   { name: "SD NEGERI SUMBERWRINGIN 01", coords: [-7.985192853524935, 113.29942837093992] },
    //   { name: "SD NEGERI TEGALCIUT 01", coords: [-7.978755, 113.2327312] },
    //   { name: "SD NEGERI PAPRINGAN 02", coords: [-7.993064834395547, 113.28733944309752] },
    //   { name: "SD NEGERI DUREN 01", coords: [-8.0138558, 113.2637176] },
    //   { name: "SD NEGERI KEBONAN 2", coords: [-8.0380763, 113.2549721] },
    //   { name: "SD NEGERI SRUNI 01", coords: [-7.9934993, 113.2336266] },
    //   { name: "SD NEGERI SAWARAN LOR 02", coords: [-7.974599190406786, 113.20858186678606] },
    //   { name: "SD NEGERI SAWARAN LOR 01", coords: [-7.989109549733776, 113.225797620752] },
    //   { name: "SD NEGERI SUMBERWRINGIN 02", coords: [-8.005398257855997, 113.2957648263121] },
    //   { name: "SD NEGERI PAPRINGAN 01", coords: [-7.9920875, 113.2411334] },
    //   { name: "SD NEGERI SUMBERWRINGIN 03", coords: [-8.013777814542252, 113.30408613795043] },
    // ];

    // Data sekolah dari PHP
    var schools = <?php echo json_encode($schoolData); ?>;

    schools.forEach(function(school) {
      L.marker(school.coords, { icon: customIcon })
        .addTo(map)
        .bindPopup(`
          <div style="max-width: 250px; font-family: sans-serif;">
            <img src="${school.image}" alt="${school.name}" style="width:100%; border-radius:8px; margin-bottom:10px;">
            <table style="width:100%; font-size:14px; color:#333; border-spacing: 0 8px; border:0;">
              <tr>
                <td style="font-weight:bold; border:0;">Nama</td>
                <td style="border:0;">${school.name}</td>
              </tr>
              <tr>
                <td style="font-weight:bold; border:0;">Alamat</td>
                <td style="border:0;">${school.address}</td>
              </tr>
              <tr>
                <td style="font-weight:bold; border:0;">Link</td>
                <td style="border:0;"><a href="${school.link}" target="_blank" style="color:#007BFF;">Lihat Detail</a></td>
              </tr>
            </table>
          </div>
        `);
    });
      
    // Tambahkan Polygon
    var polygonCoords = [
      [-7.980893, 113.341019],
      [-7.983675, 113.339701],
      [-7.993177, 113.335932],
      [-7.996232, 113.335932],
      [-7.996910, 113.334561],
      [-8.000983, 113.332334],
      [-8.003019, 113.331991],
      [-8.005055, 113.330277],
      [-8.004715, 113.320854],
      [-8.006834, 113.319584],
      [-8.009127, 113.318969],
      [-8.014726, 113.319825],
      [-8.015587, 113.319648],
      [-8.015744, 113.316741],
      [-8.016592, 113.310744],
      [-8.018628, 113.306118],
      [-8.022701, 113.305604],
      [-8.025924, 113.304062],
      [-8.025585, 113.301320],
      [-8.024736, 113.300635],
      [-8.024058, 113.292925],
      [-8.026066, 113.290987],
      [-8.026066, 113.290096],
      [-8.026360, 113.290036],
      [-8.026419, 113.289442],
      [-8.027420, 113.289382],
      [-8.027420, 113.289620],
      [-8.029245, 113.289382],
      [-8.029245, 113.289204],
      [-8.030422, 113.288966],
      [-8.030304, 113.288431],
      [-8.031011, 113.288193],
      [-8.031187, 113.287777],
      [-8.032777, 113.287004],
      [-8.033012, 113.286351],
      [-8.033660, 113.285756],
      [-8.033130, 113.283675],
      [-8.033322, 113.283587],
      [-8.032712, 113.280771],
      [-8.033365, 113.280507],
      [-8.032922, 113.278273],
      [-8.033164, 113.278181],
      [-8.032529, 113.275951],
      [-8.032832, 113.275584],
      [-8.032892, 113.273965],
      [-8.032923, 113.273961],
      [-8.032711, 113.272983],
      [-8.032953, 113.269898],
      [-8.033876, 113.269777],
      [-8.034527, 113.270299],
      [-8.035395, 113.270232],
      [-8.035762, 113.270771],
      [-8.036146, 113.270771],
      [-8.036547, 113.270518],
      [-8.036981, 113.270704],
      [-8.037599, 113.270636],
      [-8.037749, 113.270316],
      [-8.037465, 113.269018],
      [-8.037465, 113.267012],
      [-8.038016, 113.266523],
      [-8.038200, 113.266101],
      [-8.038667, 113.266185],
      [-8.040333, 113.265865],
      [-8.043822, 113.264870],
      [-8.043788, 113.264466],
      [-8.047285, 113.263352],
      [-8.047763, 113.264271],
      [-8.048164, 113.264146],
      [-8.048010, 113.263227],
      [-8.049965, 113.262757],
      [-8.050119, 113.263053],
      [-8.051477, 113.262679],
      [-8.051461, 113.262165],
      [-8.052248, 113.261994],
      [-8.052433, 113.261791],
      [-8.054006, 113.261542],
      [-8.053868, 113.260965],
      [-8.053667, 113.260919],
      [-8.053562, 113.260597],
      [-8.053716, 113.260519],
      [-8.053639, 113.260005],
      [-8.052775, 113.260067],
      [-8.052559, 113.258914],
      [-8.053115, 113.258603],
      [-8.052440, 113.254334],
      [-8.052147, 113.254318],
      [-8.051731, 113.253446],
      [-8.052579, 113.251389],
      [-8.052610, 113.250579],
      [-8.052425, 113.250330],
      [-8.052564, 113.249909],
      [-8.052425, 113.249442],
      [-8.051341, 113.249355],
      [-8.048884, 113.249784],
      [-8.046568, 113.249516],
      [-8.045931, 113.249337],
      [-8.045136, 113.248784],
      [-8.043987, 113.248980],
      [-8.044033, 113.249300],
      [-8.043389, 113.249761],
      [-8.042820, 113.250518],
      [-8.036796, 113.250804],
      [-8.033655, 113.251454],
      [-8.033603, 113.251142],
      [-8.033912, 113.250830],
      [-8.033449, 113.247580],
      [-8.032630, 113.247522],
      [-8.031100, 113.246157],
      [-8.030386, 113.242601],
      [-8.030947, 113.242292],
      [-8.031406, 113.241699],
      [-8.031227, 113.240308],
      [-8.027402, 113.239710],
      [-8.026531, 113.239174],
      [-8.025915, 113.239067],
      [-8.025044, 113.239088],
      [-8.024470, 113.239753],
      [-8.024109, 113.239925],
      [-8.023238, 113.239732],
      [-8.022962, 113.238873],
      [-8.021687, 113.238938],
      [-8.020964, 113.239303],
      [-8.020561, 113.238702],
      [-8.019158, 113.239388],
      [-8.018414, 113.237972],
      [-8.018032, 113.236427],
      [-8.018967, 113.236084],
      [-8.018563, 113.234797],
      [-8.019392, 113.234389],
      [-8.020617, 113.233116],
      [-8.020987, 113.232476],
      [-8.020089, 113.232236],
      [-8.019112, 113.231596],
      [-8.017976, 113.231676],
      [-8.016999, 113.231943],
      [-8.015890, 113.231836],
      [-8.014252, 113.232103],
      [-8.013354, 113.231089],
      [-8.012407, 113.231014],
      [-8.012143, 113.229867],
      [-8.011139, 113.229280],
      [-8.010849, 113.228666],
      [-8.010330, 113.228800],
      [-8.010189, 113.228640],
      [-8.010259, 113.228285],
      [-8.010084, 113.228126],
      [-8.009205, 113.228516],
      [-8.008924, 113.227789],
      [-8.008502, 113.228108],
      [-8.007800, 113.227913],
      [-8.007431, 113.227079],
      [-8.006868, 113.227434],
      [-8.006535, 113.227363],
      [-8.006347, 113.227027],
      [-8.006347, 113.227009],
      [-8.005977, 113.227045],
      [-8.005589, 113.227294],
      [-8.005290, 113.227863],
      [-8.004973, 113.227454],
      [-8.004655, 113.227489],
      [-8.004603, 113.228148],
      [-8.004268, 113.228308],
      [-8.003611, 113.227743],
      [-8.002695, 113.227636],
      [-8.002160, 113.226809],
      [-8.001730, 113.226654],
      [-8.000877, 113.226965],
      [-8.000253, 113.226621],
      [-7.999685, 113.226916],
      [-7.998996, 113.226392],
      [-7.998185, 113.226989],
      [-7.997702, 113.227040],
      [-7.996885, 113.228275],
      [-7.996124, 113.228179],
      [-7.995354, 113.228726],
      [-7.995021, 113.228659],
      [-7.994789, 113.228207],
      [-7.993964, 113.227814],
      [-7.993516, 113.224659],
      [-7.993233, 113.224695],
      [-7.993092, 113.224088],
      [-7.992196, 113.224266],
      [-7.992078, 113.223885],
      [-7.991665, 113.223790],
      [-7.990429, 113.218824],
      [-7.990084, 113.218879],
      [-7.990006, 113.218627],
      [-7.989757, 113.218611],
      [-7.989617, 113.217998],
      [-7.990178, 113.217809],
      [-7.991923, 113.218297],
      [-7.994946, 113.217998],
      [-7.995881, 113.218375],
      [-7.996255, 113.218375],
      [-7.997174, 113.218879],
      [-7.998218, 113.219870],
      [-7.998561, 113.219933],
      [-7.999317, 113.220926],
      [-7.999597, 113.220957],
      [-7.999877, 113.220549],
      [-8.000064, 113.220533],
      [-8.000235, 113.221444],
      [-8.001013, 113.220926],
      [-8.001759, 113.221271],
      [-8.002397, 113.221004],
      [-8.002148, 113.220344],
      [-8.002273, 113.219936],
      [-8.002039, 113.219308],
      [-8.000951, 113.218679],
      [-8.000468, 113.217863],
      [-7.999644, 113.217061],
      [-7.999177, 113.216072],
      [-7.998042, 113.215663],
      [-7.997523, 113.215656],
      [-7.997259, 113.215043],
      [-7.996668, 113.214808],
      [-7.996372, 113.214446],
      [-7.996372, 113.214085],
      [-7.996668, 113.213300],
      [-7.996419, 113.212813],
      [-7.996497, 113.212059],
      [-7.995672, 113.212216],
      [-7.995314, 113.211980],
      [-7.994957, 113.212216],
      [-7.994770, 113.211242],
      [-7.993764, 113.211808],
      [-7.993051, 113.211720],
      [-7.992480, 113.210124],
      [-7.991889, 113.209766],
      [-7.991889, 113.209334],
      [-7.990967, 113.209001],
      [-7.990295, 113.209212],
      [-7.990239, 113.208602],
      [-7.989950, 113.208169],
      [-7.989913, 113.207107],
      [-7.990080, 113.206243],
      [-7.989057, 113.205294],
      [-7.988899, 113.204512],
      [-7.988229, 113.204192],
      [-7.987783, 113.203318],
      [-7.987085, 113.202388],
      [-7.986843, 113.201862],
      [-7.986425, 113.198339],
      [-7.984504, 113.196021],
      [-7.982084, 113.192346],
      [-7.980703, 113.189281],
      [-7.980145, 113.187270],
      [-7.980918, 113.185615],
      [-7.981411, 113.184948],
      [-7.981456, 113.181646],
      [-7.981186, 113.181024],
      [-7.980804, 113.180552],
      [-7.980081, 113.180230],
      [-7.979147, 113.179178],
      [-7.978679, 113.179135],
      [-7.977702, 113.178148],
      [-7.977532, 113.177226],
      [-7.976639, 113.176174],
      [-7.977149, 113.175380],
      [-7.977617, 113.175123],
      [-7.977744, 113.174758],
      [-7.977765, 113.173513],
      [-7.977425, 113.171947],
      [-7.977703, 113.171719],
      [-7.977895, 113.170925],
      [-7.977066, 113.169831],
      [-7.976896, 113.169037],
      [-7.976513, 113.168372],
      [-7.975833, 113.167728],
      [-7.975345, 113.166441],
      [-7.974686, 113.165990],
      [-7.973749, 113.164995],
      [-7.973239, 113.164737],
      [-7.973048, 113.164265],
      [-7.972644, 113.164608],
      [-7.972389, 113.164608],
      [-7.970689, 113.167012],
      [-7.970459, 113.168541],
      [-7.970197, 113.169009],
      [-7.970324, 113.169272],
      [-7.970065, 113.170087],
      [-7.970705, 113.173096],
      [-7.970506, 113.173384],
      [-7.970158, 113.173440],
      [-7.969950, 113.173665],
      [-7.970047, 113.174227],
      [-7.969574, 113.174999],
      [-7.970186, 113.176220],
      [-7.969991, 113.176865],
      [-7.969741, 113.177146],
      [-7.969686, 113.178213],
      [-7.969086, 113.178807],
      [-7.968377, 113.180169],
      [-7.968377, 113.181376],
      [-7.967932, 113.181923],
      [-7.967153, 113.182120],
      [-7.966973, 113.182372],
      [-7.966796, 113.183540],
      [-7.967130, 113.184214],
      [-7.966768, 113.185028],
      [-7.966699, 113.186151],
      [-7.965893, 113.187176],
      [-7.965253, 113.188963],
      [-7.965239, 113.189497],
      [-7.965461, 113.189890],
      [-7.965475, 113.190465],
      [-7.966198, 113.191111],
      [-7.967046, 113.192812],
      [-7.967157, 113.193472],
      [-7.968144, 113.194468],
      [-7.967644, 113.195058],
      [-7.967532, 113.196560],
      [-7.969207, 113.198898],
      [-7.968969, 113.199864],
      [-7.969206, 113.200258],
      [-7.968948, 113.200838],
      [-7.969018, 113.201630],
      [-7.968599, 113.202211],
      [-7.969297, 113.202704],
      [-7.969210, 113.203725],
      [-7.969698, 113.204394],
      [-7.969035, 113.205925],
      [-7.969358, 113.207339],
      [-7.969363, 113.208356],
      [-7.969601, 113.209010],
      [-7.970244, 113.209781],
      [-7.969908, 113.210417],
      [-7.970224, 113.210998],
      [-7.969943, 113.211590],
      [-7.970166, 113.211922],
      [-7.970447, 113.211650],
      [-7.970694, 113.211685],
      [-7.970776, 113.212266],
      [-7.971269, 113.212846],
      [-7.970741, 113.213024],
      [-7.970858, 113.213332],
      [-7.971762, 113.213865],
      [-7.971562, 113.214209],
      [-7.970637, 113.213946],
      [-7.970321, 113.214278],
      [-7.970239, 113.215273],
      [-7.970661, 113.215676],
      [-7.970520, 113.216244],
      [-7.970626, 113.216849],
      [-7.970473, 113.217180],
      [-7.970579, 113.217666],
      [-7.969847, 113.218513],
      [-7.969805, 113.218960],
      [-7.969460, 113.219693],
      [-7.969037, 113.220034],
      [-7.968699, 113.220063],
      [-7.968493, 113.220531],
      [-7.968487, 113.221116],
      [-7.968072, 113.221852],
      [-7.967663, 113.222019],
      [-7.967251, 113.221929],
      [-7.966858, 113.221339],
      [-7.966045, 113.221633],
      [-7.965663, 113.221970],
      [-7.965184, 113.221888],
      [-7.965008, 113.220985],
      [-7.964728, 113.220619],
      [-7.964664, 113.220212],
      [-7.964737, 113.219148],
      [-7.964147, 113.219077],
      [-7.963674, 113.219195],
      [-7.963229, 113.218973],
      [-7.962411, 113.219292],
      [-7.961645, 113.219203],
      [-7.961213, 113.219351],
      [-7.961359, 113.220421],
      [-7.960472, 113.220988],
      [-7.959319, 113.221202],
      [-7.958956, 113.221472],
      [-7.958803, 113.222380],
      [-7.958898, 113.222882],
      [-7.959357, 113.223288],
      [-7.959357, 113.225316],
      [-7.959663, 113.227015],
      [-7.959816, 113.227189],
      [-7.960409, 113.229777],
      [-7.961060, 113.230916],
      [-7.961614, 113.233253],
      [-7.962112, 113.233060],
      [-7.962183, 113.233168],
      [-7.963343, 113.232649],
      [-7.963352, 113.232490],
      [-7.964545, 113.232097],
      [-7.964636, 113.232331],
      [-7.966499, 113.231667],
      [-7.968689, 113.231174],
      [-7.968954, 113.231308],
      [-7.969360, 113.233233],
      [-7.970023, 113.233492],
      [-7.970236, 113.233980],
      [-7.970567, 113.233980],
      [-7.970957, 113.234901],
      [-7.970310, 113.235327],
      [-7.970460, 113.235838],
      [-7.970360, 113.235938],
      [-7.971425, 113.238118],
      [-7.971698, 113.239265],
      [-7.971508, 113.239398],
      [-7.971881, 113.240461],
      [-7.971748, 113.240520],
      [-7.973945, 113.246258],
      [-7.974613, 113.245958],
      [-7.975119, 113.245498],
      [-7.976138, 113.245364],
      [-7.976577, 113.245062],
      [-7.975881, 113.246209],
      [-7.976279, 113.247138],
      [-7.975559, 113.248647],
      [-7.975824, 113.252471],
      [-7.975791, 113.253057],
      [-7.975058, 113.253289],
      [-7.975349, 113.254829],
      [-7.973434, 113.255356],
      [-7.972978, 113.253983],
      [-7.973608, 113.253741],
      [-7.973202, 113.252812],
      [-7.971959, 113.253163],
      [-7.971951, 113.253816],
      [-7.972493, 113.256207],
      [-7.970651, 113.258673],
      [-7.969863, 113.259121],
      [-7.969460, 113.259620],
      [-7.968537, 113.260001],
      [-7.968368, 113.260473],
      [-7.967899, 113.260933],
      [-7.968107, 113.262076],
      [-7.968133, 113.263639],
      [-7.967522, 113.265740],
      [-7.968055, 113.267762],
      [-7.968730, 113.269434],
      [-7.968730, 113.271837],
      [-7.969445, 113.274319],
      [-7.969072, 113.276676],
      [-7.971478, 113.276466],
      [-7.974043, 113.275941],
      [-7.974212, 113.277031],
      [-7.973874, 113.277175],
      [-7.973653, 113.277976],
      [-7.974004, 113.279763],
      [-7.975389, 113.279784],
      [-7.975415, 113.280138],
      [-7.975961, 113.280178],
      [-7.978237, 113.279639],
      [-7.978575, 113.281583],
      [-7.982333, 113.280591],
      [-7.982294, 113.279343],
      [-7.982450, 113.279093],
      [-7.983036, 113.278791],
      [-7.983413, 113.278804],
      [-7.983764, 113.279067],
      [-7.988462, 113.279080],
      [-7.988839, 113.279212],
      [-7.989243, 113.280722],
      [-7.989872, 113.288183],
      [-7.989820, 113.288735],
      [-7.988987, 113.289812],
      [-7.988350, 113.291191],
      [-7.988493, 113.291427],
      [-7.988935, 113.291637],
      [-7.988584, 113.291782],
      [-7.988402, 113.292018],
      [-7.987830, 113.293542],
      [-7.988012, 113.294812],
      [-7.987913, 113.295558],
      [-7.988302, 113.296614],
      [-7.987886, 113.298293],
      [-7.987873, 113.299308],
      [-7.987554, 113.299909],
      [-7.987769, 113.300207],
      [-7.987958, 113.302006],
      [-7.987435, 113.303631],
      [-7.986539, 113.304151],
      [-7.987685, 113.309618],
      [-7.987835, 113.311697],
      [-7.988167, 113.325228],
      [-7.988046, 113.326501],
      [-7.987528, 113.328870],
      [-7.984560, 113.335079],
      [-7.980913, 113.341028]
    ];

    var polygon = L.polygon(polygonCoords, {
      color: 'red',
      fillColor: 'rgba(0,0,255,0.1)',
      fillOpacity: 0.5
    }).addTo(map);

    // Dapatkan bounds polygon
    var bounds = polygon.getBounds();

    // Tampilkan overlay satelit dalam bounds polygon
    // Ganti URL di bawah dengan file citra yang sesuai polygon kamu
    var imageUrl = '/assets/images/Untitled-1.png'; // contoh gambar satelit

    var imageOverlay = L.imageOverlay(imageUrl, bounds, {
      opacity: 2
    }).addTo(map);

    map.fitBounds(bounds);
  </script>

  <!-- custom js link -->
  <script src="./assets/js/script.js" defer></script>

  <!-- ionicon link -->
  <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
  <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

</body>
</html>
