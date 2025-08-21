<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="./vendor/bs/bs.min.css" />
    <title>Ekstrakurikuler SMKN 4 Tasikmalaya</title>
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
<div class="text-center mb-4 mt-4">
        <h2 class="fw-bold text-success d-inline-block" style="border-bottom: 2px solid #198754;">Ekstrakurikuler   </h2>
      </div>
    <div class="row text-center">
    <div class="col-sm-6 col-md-3 mb-4">
      <div class="card h-100 shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Pramuka</h5>
          <p class="card-text">Mengembangkan karakter, keterampilan, dan rasa tanggung jawab.</p>
        </div>
      </div>
    </div>

    <div class="col-sm-6 col-md-3 mb-4">
      <div class="card h-100 shadow-sm">
        <div class="card-body">
          <h5 class="card-title">PKS</h5>
          <p class="card-text">Patroli Keamanan Sekolah, menanamkan kedisiplinan dan kepedulian lingkungan.</p>
        </div>
      </div>
    </div>

    <div class="col-sm-6 col-md-3 mb-4">
      <div class="card h-100 shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Paskibra</h5>
          <p class="card-text">Melatih baris-berbaris, kedisiplinan, dan nasionalisme.</p>
        </div>
      </div>
    </div>

    <div class="col-sm-6 col-md-3 mb-4">
      <div class="card h-100 shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Sepak Bola</h5>
          <p class="card-text">Sportivitas dan kerja sama tim melalui olahraga.</p>
        </div>
      </div>
    </div>

    <div class="col-sm-6 col-md-3 mb-4">
      <div class="card h-100 shadow-sm">
        <div class="card-body">
          <h5 class="card-title">English Club</h5>
          <p class="card-text">Meningkatkan kemampuan bahasa Inggris lewat diskusi dan debat.</p>
        </div>
      </div>
    </div>

    <div class="col-sm-6 col-md-3 mb-4">
      <div class="card h-100 shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Perisai Diri</h5>
          <p class="card-text">Melatih seni bela diri tradisional untuk fisik dan karakter siswa.</p>
        </div>
      </div>
    </div>

    <div class="col-sm-6 col-md-3 mb-4">
      <div class="card h-100 shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Bulu Tangkis</h5>
          <p class="card-text">Kesehatan dan sportivitas lewat olahraga raket cepat dan lincah.</p>
        </div>
      </div>
    </div>

    <div class="col-sm-6 col-md-3 mb-4">
      <div class="card h-100 shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Futsal</h5>
          <p class="card-text">Kerja sama dan strategi lewat sepak bola lapangan kecil.</p>
        </div>
      </div>
    </div>

    <div class="col-sm-6 col-md-3 mb-4">
      <div class="card h-100 shadow-sm">
        <div class="card-body">
          <h5 class="card-title">PMR</h5>
          <p class="card-text">Pertolongan pertama dan empati sosial sebagai Palang Merah Remaja.</p>
        </div>
      </div>
    </div>


    <div class="col-sm-6 col-md-3 mb-4">
      <div class="card h-100 shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Seni</h5>
          <p class="card-text">Wadah kreativitas: tari, teater, dan musik sebagai bentuk ekspresi seni.</p>
        </div>
      </div>
    </div>

    <div class="col-sm-6 col-md-3 mb-4">
      <div class="card h-100 shadow-sm">
        <div class="card-body">
          <h5 class="card-title">PLH</h5>
          <p class="card-text">Pecinta Lingkungan Hidup, edukasi dan aksi ramah lingkungan sekolah.</p>
        </div>
      </div>
    </div>

    <div class="col-sm-6 col-md-3 mb-4">
      <div class="card h-100 shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Laskar Pustaka</h5>
          <p class="card-text">Meningkatkan minat baca dan pengelolaan perpustakaan sekolah.</p>
        </div>
      </div>
    </div>

    <div class="col-sm-6 col-md-3 mb-4">
      <div class="card h-100 shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Voli</h5>
          <p class="card-text">Melatih kerja sama dan ketangkasan di lapangan voli.</p>
        </div>
      </div>
    </div>

    <div class="col-sm-6 col-md-3 mb-4">
      <div class="card h-100 shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Basket</h5>
          <p class="card-text">Mengasah teknik bola basket dan sportivitas.</p>
        </div>
      </div>
    </div>

    <div class="col-sm-6 col-md-3 mb-4">
      <div class="card h-100 shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Rohis</h5>
          <p class="card-text">Kajian dan aktivitas keagamaan Islam untuk iman dan akhlak yang lebih baik.</p>
        </div>
      </div>
    </div>

    <div class="col-sm-6 col-md-3 mb-4">
      <div class="card h-100 shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Boxing</h5>
          <p class="card-text">Latihan tinju untuk kebugaran, kepercayaan diri, dan pengendalian diri.</p>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
