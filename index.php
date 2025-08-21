<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="./vendor/bs/bs.min.css" />
  <title>Website resmi SMKN 4 Tasikmalaya</title>
</head>
<body class="bg-light">
  
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm sticky-top">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center" href="index.html">
        <img src="./img/logo.png" alt="Logo" width="45" height="50" class="me-2" />
        <span class="fw-bold">SMKN 4 Tasikmalaya</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
        data-bs-target="#navbarNav" aria-controls="navbarNav"
        aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <?php
              $menu = [
                ["title" => "Beranda", "link" => "index.php"],
                ["title" => "Profil Sekolah", "link" => "profil.php"],
                ["title" => "Ekstrakurikuler", "link" => "eskul.php"],
                ["title" => "Galeri", "link" => "galeri.php"],
              ];
              $current_page = basename($_SERVER['PHP_SELF']);
          ?>
          
          <ul class="navbar-nav">
            <?php foreach ($menu as $item): ?>
              <div class="nav-item">
                <?php if ($current_page == $item['link']): ?>
                  <a class="nav-link active" aria-current="page" href="<?= $item['link']; ?>">
                    <?= $item['title']; ?>
                </a>
            <?php else: ?>
                <a class="nav-link" href="<?= $item['link']; ?>">
                    <?= $item['title']; ?>
                </a>
            <?php endif; ?>
            </div>
    <?php endforeach; ?>
</ul>
      </div>
    </div>
  </nav>
  <!-- End Navbar -->

  <div class="container my-5">

    <!-- Berita -->
    <section id="berita">
      <div class="text-center mb-4">
        <h2 class="fw-bold text-success d-inline-block" style="border-bottom: 2px solid #198754;">Berita</h2>
      </div>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="card shadow-sm h-100 text-center">
            <img src="https://img.icons8.com/plasticine/100/graduation-scroll.png" class="mt-3 mx-auto" width="100" />
            <div class="card-body">
              <h5 class="card-title fw-bold">Kelulusan</h5>
              <p class="card-text text-muted">2020-2025</p>
              <a href="#" class="btn btn-success btn-sm">Lihat Data Kelulusan</a>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card shadow-sm h-100 text-center">
            <img src="https://img.icons8.com/ios/50/student-center.png" class="mt-3 mx-auto" width="100" />
            <div class="card-body">
              <h5 class="card-title fw-bold">Penerimaan</h5>
              <p class="card-text text-muted">2020-2025</p>
              <a href="#" class="btn btn-success btn-sm">Lihat Data Penerimaan</a>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card shadow-sm h-100 text-center">
            <img src="https://img.icons8.com/ios/100/student-female.png" class="mt-3 mx-auto" width="100" />
            <div class="card-body">
              <h5 class="card-title fw-bold">Kelulusan</h5>
              <p class="card-text text-muted">2015-2019</p>
              <a href="#" class="btn btn-success btn-sm">Lihat Data Kelulusan</a>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- End Berita -->

    <!-- Galeri -->
    <section id="galeri" class="mt-5">
      <div class="text-center mb-4">
        <h2 class="fw-bold text-success d-inline-block" style="border-bottom: 2px solid #198754;">Galeri</h2>
      </div>
      <div class="row g-3">
        <div class="col-6 col-md-3">
          <div class="card shadow-sm">
            <img src="./img/gunung.png" class="card-img-top rounded" alt="..." />
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="card shadow-sm">
            <img src="./img/lava.png" class="card-img-top rounded" alt="..." />
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="card shadow-sm">
            <img src="./img/gunung.png" class="card-img-top rounded" alt="..." />
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="card shadow-sm">
            <img src="./img/lava.png" class="card-img-top rounded" alt="..." />
          </div>
        </div>
      </div>
      <div class="text-center mt-4">
        <a href="galeri.html" class="btn btn-outline-success">Lihat Lebih Banyak</a>
      </div>
    </section>
    <!-- End Galeri -->

    <!-- Statistik -->
    <section id="statistik" class="mt-5">
      <div class="text-center mb-4">
        <h2 class="fw-bold text-success d-inline-block" style="border-bottom: 2px solid #198754;">Data Statistik</h2>
      </div>
      <div class="row g-3 text-center">
        <div class="col-6 col-md-3">
          <div class="card shadow-sm p-3">
            <h2 class="fw-bold text-success">1500</h2>
            <p class="mb-0">Siswa</p>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="card shadow-sm p-3">
            <h2 class="fw-bold text-success">100</h2>
            <p class="mb-0">Guru</p>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="card shadow-sm p-3">
            <h2 class="fw-bold text-success">45</h2>
            <p class="mb-0">Rombel</p>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="card shadow-sm p-3">
            <h2 class="fw-bold text-success">5</h2>
            <p class="mb-0">Program Keahlian</p>
          </div>
        </div>
      </div>
    </section>
    <!-- End Statistik -->

  </div>

  <!-- Footer -->
  <footer class="bg-dark text-light pt-4 mt-5">
    <div class="container">
      <div class="row text-center text-md-start">
        <div class="col-md-3 mb-3">
          <h6 class="fw-bold">Alamat</h6>
          <p>Jl. Depok, Sukamenak, Kec. Purbaratu, Kab. Tasikmalaya, Jawa Barat 46196</p>
        </div>
        <div class="col-md-3 mb-3">
          <h6 class="fw-bold">Lokasi</h6>
          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.307587677971!2d108.2111444!3d-7.319304100000001!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f5734db69fcf5%3A0x70703545ec9ec64e!2sSMK%20Yayasan%20Islam%20Tasikmalaya!5e0!3m2!1sen!2sid!4v1755654172389!5m2!1sen!2sid" width="200" height="150" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
        <div class="col-md-3 mb-3">
          <h6 class="fw-bold">Media Sosial</h6>
          <p>Facebook | Instagram | YouTube</p>
        </div>
        <div class="col-md-3 mb-3">
          <h6 class="fw-bold">Link Eksternal</h6>
          <p>Disdik Jabar | Kemendikbud</p>
        </div>
      <div class="text-center mt-3 border-top pt-1">
        <small>&copy; 2025 Dyaa. All Rights Reserved.</small>
      </div>
    </div>
  </footer>
  <!-- End Footer -->

  <script src="./vendor/bs/bs.bundle.min.js"></script>
</body>
</html>
