<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="./vendor/bs/bs.min.css" />
    <title>Galeri SMKN 4 Tasikmalaya</title>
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
    <!-- Galeri SMKN 4 Tasikmalaya -->
    <div class="container my-5 text-center">
      <h2
        class="fw-bold text-success d-inline-block mb-4"
        style="border-bottom: 2px solid #198754"
      >
        Galeri
      </h2>
      <div class="row g-4">
        <div class="col-sm-6 col-md-4 col-lg-3">
          <img
            src="./img/smkn4.png"
            class="img-fluid rounded shadow-sm"
            alt="Galeri 1"
          />
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3">
          <img
            src="./img/smkn4.png"
            class="img-fluid rounded shadow-sm"
            alt="Galeri 2"
          />
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3">
          <img
            src="./img/smkn4.png"
            class="img-fluid rounded shadow-sm"
            alt="Galeri 3"
          />
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3">
          <img
            src="./img/smkn4.png"
            class="img-fluid rounded shadow-sm"
            alt="Galeri 4"
          />
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3">
          <img
            src="img/smkn4.png"
            class="img-fluid rounded shadow-sm"
            alt="Galeri 5"
          />
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3">
          <img
            src="img/smkn4.png"
            class="img-fluid rounded shadow-sm"
            alt="Galeri 6"
          />
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3">
          <img
            src="img/smkn4.png"
            class="img-fluid rounded shadow-sm"
            alt="Galeri 7"
          />
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3">
          <img
            src="img/smkn4.png"
            class="img-fluid rounded shadow-sm"
            alt="Galeri 8"
          />
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3">
          <img
            src="img/smkn4.png"
            class="img-fluid rounded shadow-sm"
            alt="Galeri 8"
          />
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3">
          <img
            src="img/smkn4.png"
            class="img-fluid rounded shadow-sm"
            alt="Galeri 8"
          />
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3">
          <img
            src="img/smkn4.png"
            class="img-fluid rounded shadow-sm"
            alt="Galeri 8"
          />
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3">
          <img
            src="img/smkn4.png"
            class="img-fluid rounded shadow-sm"
            alt="Galeri 8"
          />
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3">
          <img
            src="img/smkn4.png"
            class="img-fluid rounded shadow-sm"
            alt="Galeri 8"
          />
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3">
          <img
            src="img/smkn4.png"
            class="img-fluid rounded shadow-sm"
            alt="Galeri 8"
          />
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3">
          <img
            src="img/smkn4.png"
            class="img-fluid rounded shadow-sm"
            alt="Galeri 8"
          />
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3">
          <img
            src="img/smkn4.png"
            class="img-fluid rounded shadow-sm"
            alt="Galeri 8"
          />
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3">
          <img
            src="img/smkn4.png"
            class="img-fluid rounded shadow-sm"
            alt="Galeri 8"
          />
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3">
          <img
            src="img/smkn4.png"
            class="img-fluid rounded shadow-sm"
            alt="Galeri 8"
          />
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3">
          <img
            src="img/smkn4.png"
            class="img-fluid rounded shadow-sm"
            alt="Galeri 8"
          />
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3">
          <img
            src="img/smkn4.png"
            class="img-fluid rounded shadow-sm"
            alt="Galeri 8"
          />
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3">
          <img
            src="img/smkn4.png"
            class="img-fluid rounded shadow-sm"
            alt="Galeri 8"
          />
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3">
          <img
            src="img/smkn4.png"
            class="img-fluid rounded shadow-sm"
            alt="Galeri 8"
          />
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3">
          <img
            src="img/smkn4.png"
            class="img-fluid rounded shadow-sm"
            alt="Galeri 8"
          />
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3">
          <img
            src="img/smkn4.png"
            class="img-fluid rounded shadow-sm"
            alt="Galeri 8"
          />
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3">
          <img
            src="img/smkn4.png"
            class="img-fluid rounded shadow-sm"
            alt="Galeri 8"
          />
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3">
          <img
            src="img/smkn4.png"
            class="img-fluid rounded shadow-sm"
            alt="Galeri 8"
          />
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3">
          <img
            src="img/smkn4.png"
            class="img-fluid rounded shadow-sm"
            alt="Galeri 8"
          />
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3">
          <img
            src="img/smkn4.png"
            class="img-fluid rounded shadow-sm"
            alt="Galeri 8"
          />
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3">
          <img
            src="img/smkn4.png"
            class="img-fluid rounded shadow-sm"
            alt="Galeri 8"
          />
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3">
          <img
            src="img/smkn4.png"
            class="img-fluid rounded shadow-sm"
            alt="Galeri 8"
          />
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3">
          <img
            src="img/smkn4.png"
            class="img-fluid rounded shadow-sm"
            alt="Galeri 8"
          />
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3">
          <img
            src="img/smkn4.png"
            class="img-fluid rounded shadow-sm"
            alt="Galeri 8"
          />
        </div>
      </div>
    </div>
  </body>
</html>
