<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <!-- Primary Meta Tags -->
  <title><?= $title;?></title>
  <meta name="title" content="SiMonja'iM" />
  <meta name="description" content="Sistem Monitoring Kinerja Indikator MCSP" />

  <!-- Open Graph / Facebook -->
  <meta property="og:type" content="website" />
  <meta property="og:url" content="<?= base_url();?>" />
  <meta property="og:title" content="SiMonja'iM" />
  <meta property="og:description" content="Sistem Monitoring Kinerja Indikator MCSP" />
  <meta property="og:image" content="<?= base_url();?>dist/assets/img/logo/trunojoyo.png" />

  <!-- Twitter -->
  <meta property="twitter:card" content="summary_large_image" />
  <meta property="twitter:url" content="<?= base_url();?>" />
  <meta property="twitter:title" content="SiMonja'iM" />
  <meta property="twitter:description" content="Sistem Monitoring Kinerja Indikator MCSP" />
  <meta property="twitter:image" content="<?= base_url();?>dist/assets/img/logo/trunojoyo.png" />

  <!-- Meta Tags Generated with https://metatags.io -->

  <!-- Favicons -->
  <link rel="shortcut icon" href="<?= base_url();?>dist/assets/img/logo/trunojoyo.png" type="image/x-icon">
  <link href="<?= base_url();?>dist/beranda/assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="<?= base_url();?>dist/beranda/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= base_url();?>dist/beranda/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="<?= base_url();?>dist/beranda/assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="<?= base_url();?>dist/beranda/assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="<?= base_url();?>dist/beranda/assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Bootstrap & DataTables CSS -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
  <!-- DataTables FixedHeader CSS -->
  <link rel="stylesheet" href="https://cdn.datatables.net/fixedheader/3.2.2/css/fixedHeader.bootstrap5.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.bootstrap5.min.css">

  <link href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" rel="stylesheet">
  <!-- Main CSS File -->
  <link href="<?= base_url();?>dist/beranda/assets/css/main.css" rel="stylesheet">

  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

  <style type="text/css">
    tr.naik {
      background-color: #d4edda !important; /* hijau muda */
      transition: background-color 0.5s;
    }
    tr.turun {
      background-color: #f8d7da !important; /* merah muda */
      transition: background-color 0.5s;
    }

  </style>

  <style>
    .hover-shadow:hover {
      transform: translateY(-2px);
      box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15);
    }
    .transition {
      transition: all .2s ease-in-out;
    }
  </style>


  
</head>

<body class="index-page">

  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center justify-content-between">

      <div class="logo d-flex align-items-center">
        <img class="img-fluid" src="<?= base_url();?>dist/assets/img/logo/trunojoyo.png" alt="">
        <span>Inpektorat Daerah Kabupaten Sampang</span>
      </div>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a class="nav-link active" href="#hero">Beranda</a></li>
          <li><a class="nav-link" href="#infografis">Infografis</a></li>
        </ul>
        
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

    </div>
  </header>

  <main class="main">
    <section id="hero" class="hero section dark-background">
      <div class="container">
        <div class="row gy-4 justify-content-between">
          <div class="col-lg-4 order-lg-last hero-img" data-aos="zoom-out" data-aos-delay="100">
            <img src="<?= base_url()?>dist/assets/img/logo/header-image.png" class="img-fluid animated rounded-circle" alt="">
          </div>
          <div class="col-lg-6 d-flex flex-column justify-content-center" data-aos="fade-in">
            <div data-aos="zoom-out">
              <h1><span>`SiMonja'iM`</span></h1>
              <h5>"Sistem Monitoring Kinerja Indikator MCSP"</h5>
              <div class="text-center text-lg-start">
                <button class="btn btn-warning scrollto mt-3" data-bs-toggle="modal" data-bs-target="#loginModal">
                  <strong>Silahkan Login</strong>
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <svg class="hero-waves" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 24 150 28 " preserveAspectRatio="none">
        <defs>
          <path id="wave-path" d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z"></path>
        </defs>
        <g class="wave1">
          <use xlink:href="#wave-path" x="50" y="3"></use>
        </g>
        <g class="wave2">
          <use xlink:href="#wave-path" x="50" y="0"></use>
        </g>
        <g class="wave3">
          <use xlink:href="#wave-path" x="50" y="9"></use>
        </g>
      </svg>

    </section>

    <!-- Features Section -->
    <section id="infografis" class="features section">
      <div class="container">
        <div class="row gy-3">
          <!-- Filter Section -->
          <div class="container py-4">
            <div class="mb-3">
              <div class="d-flex align-items-center gap-2">
                <h6 class="text-uppercase mb-0 text-muted">Dashboard</h6>
                <div style="height:1px;background:#00b894;flex:1;"></div>
              </div>
              <h3 class="fw-bold mt-2">
                <img src="<?= base_url('dist/assets/img/logo/trunojoyo.png');?>" width="28" class="me-2">
                Rekap Area MCSP Tahun <?= date('Y'); ?>
              </h3>
            </div>
            <div class="card shadow-sm">
              <div class="card-body table-responsive">
                <table class="table table-bordered">
                  <thead class="bg-light text-center">
                    <tr>
                      <th width="5%">No</th>
                      <th>Area</th>
                      <th width="12%">Total Dokumen</th>
                      <th width="12%">Diupload</th>
                      <th width="12%">Belum Diupload</th>
                      <th width="12%">Diterima</th>
                      <th width="12%">Ditolak</th>
                      <th width="12%">Belum Diverifikasi</th>
                    </tr>
                  </thead>

                  <tbody>
                    <?php 
                    $no = 1;
                    $grand = ['total'=>0,'up'=>0,'blm'=>0,'ok'=>0,'tolak'=>0,'verif'=>0, 'progress'=>0];
                    foreach ($rekap as $r): ?>
                      <tr>
                        <td class="text-center"><?= $no++; ?></td>
                        <td class="fw-bold"><?= $r['nama_area']; ?></td>
                        <td class="text-center fw-bold"><?= $r['total_dokumen']; ?></td>
                        <td class="text-center text-success fw-bold"><?= $r['diunggah']; ?></td>
                        <td class="text-center text-danger fw-bold">
                          <?= $r['belum_diunggah']; ?>                    
                        </td>
                        <td class="text-center text-success fw-bold"><?= $r['diterima']; ?></td>
                        <td class="text-center text-danger fw-bold"><?= $r['ditolak']; ?></td>
                        <td class="text-center text-info fw-bold"><?= $r['belum_diverifikasi']; ?></td>

                      </tr>
                      <?php 
                      $grand['total'] += $r['total_dokumen'];
                      $grand['up'] += $r['diunggah'];
                      $grand['blm'] += $r['belum_diunggah'];
                      $grand['ok'] += $r['diterima'];
                      $grand['tolak'] += $r['ditolak'];
                      $grand['verif'] += $r['belum_diverifikasi'];
                      ?>
                    <?php endforeach; ?>
                  </tbody>
                  <tfoot class="text-center fw-bold">
                    <tr class="bg-light">
                      <td colspan="2">TOTAL</td>
                      <td><?= $grand['total']; ?></td>
                      <td class="text-success"><?= $grand['up']; ?></td>
                      <td class="text-danger"><?= $grand['blm']; ?></td>
                      <td class="text-success"><?= $grand['ok']; ?></td>
                      <td class="text-danger"><?= $grand['tolak']; ?></td>
                      <td class="text-info"><?= $grand['verif']; ?></td>
                    </tr>
                  </tfoot>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Infografis Group SKPD -->
  <section id="infografis" class="features section py-4">
    <div class="container">

      <!-- 🔹 Header -->
      <div class="mb-4">
        <div class="d-flex align-items-center gap-2 mb-2">
          <h6 class="text-uppercase text-muted mb-0">Dashboard</h6>
          <div class="flex-grow-1" style="height:1px;background:#00b894;"></div>
        </div>
        <h3 class="fw-bold">
          <img src="<?= base_url('dist/assets/img/logo/trunojoyo.png'); ?>" width="28" class="me-2 align-middle">
          Rekapitulasi SKPD MCSP Tahun <?= date('Y'); ?>
        </h3>
      </div>

      <!-- 🔹 Statistik Kartu Ringkas -->
      <div class="row g-3">
        <?php 
        $cards = [
          ['Total Dokumen', 'total', 'text-primary'],
          ['% Upload', 'persen_upload', 'text-primary'],
          ['% Diterima', 'persen_diterima', 'text-success'],
          ['% Ditolak', 'persen_ditolak', 'text-danger'],
          ['% Sudah Diverifikasi', 'persen_verifikasi', 'text-info'],
          ['% Belum Diverifikasi', 'belum_diverifikasi', 'text-warning']
        ];
        foreach ($cards as $c): 
          ?>
          <div class="col-6 col-md-2">
            <div class="card border-0 shadow-sm h-100 hover-shadow transition">
              <div class="card-body text-center py-3">
                <h6 class="fw-semibold small text-muted"><?= $c[0]; ?></h6>
                <h3 id="<?= $c[1]; ?>" class="<?= $c[2]; ?> fw-bold mb-0">0%</h3>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- 🔹 Tabel Rekap -->
      <div class="card mt-4 border-0 shadow-sm">
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-sm table-bordered align-middle" id="tRekap">
              <thead class="table-light align-middle">
                <tr class="text-center">
                  <th>Nama SKPD / Area</th>
                  <th>Total Dokumen</th>
                  <th>Diupload</th>
                  <th>Belum Upload</th>
                  <th>Diterima</th>
                  <th>Ditolak</th>
                  <th>Belum Diverifikasi</th>
                  <th>Progress (%)</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td colspan="8" class="text-muted py-3">Memuat data...</td>
                </tr>
              </tbody>
              <tfoot class="table-light fw-bold text-center">
                <tr>
                  <td>TOTAL</td>
                  <td id="tot_total">0</td>
                  <td id="tot_upload">0</td>
                  <td id="tot_belum">0</td>
                  <td id="tot_ok">0</td>
                  <td id="tot_no">0</td>
                  <td id="tot_wait">0</td>
                  <td>-</td>
                </tr>
              </tfoot>
            </table>
          </div>
        </div>
      </div>

    </div>
  </section>



</main>
<!-- Start Login Modal -->
<div class="modal fade" id="loginModal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-body">
        <div class="container-fluid">
          <br>
          <div class="row">
            <div class="col-md-6 text-center mb-3">
              <img src="<?= base_url('dist/assets/'); ?>img/logo/alun_alun.jpg" class="img-fluid img-responsive" style="height: 100%;">
            </div>
            <div class="col-md-6">
              <div class="card">
                <div class="card-body">
                  <form id="login-form">
                    <div class="form-group mb-3">
                      <label for="username" class="form-label">Username</label>
                      <input type="text" class="form-control" id="username" name="username">
                    </div>
                    <div class="form-group mb-3">
                      <div class="d-block">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password">
                      </div>
                    </div>
                    <div class="form-group mb-3">
                      <label for="captcha" class="form-label">Kode Captcha</label>
                      <div class="input-group">
                        <span id="captcha-display" class="btn btn-success d-grid col-3 text-center input-group-text fw-bold" style="font-size: 18px; background-color: #4dbf1c"> 
                          <?php echo $_key; ?>
                        </span>
                        <input type="text" name="captcha" class="form-control" id="captcha" />
                      </div>
                    </div>

                    <p class="terms">Dengan login anda menyetujui
                      <i><strong>persyaratan dan ketentuan</strong></i>.
                      Jika anda belum punya akun silahkan hubungi <i><strong>Administrator.</strong></i> <!-- <a href="#" data-bs-toggle="modal" data-bs-target="#registerModal" id="switchToRegister"><strong>Daftar di sini</strong></a>. -->
                    </p>
                    <button class="btn btn-block fw-bold" style="background-color: #4dbf1c;color:white">
                      Login Sekarang...!
                    </button>
                    <button type="button" class="btn btn-danger btn-block font-weight-bold" data-bs-dismiss="modal">
                      Tutup
                    </button>
                    <!-- <a href="#" data-bs-toggle="modal" data-bs-target="#modalLupaUsername">Lupa Username?</a> -->
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- End Login Modal -->

<div class="modal fade" id="modalLupaUsername" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form id="form-lupa-username">
        <div class="modal-header"><h5>Lupa Username</h5></div>
        <div class="modal-body">
          <label>Nomor WhatsApp :</label>
          <input type="text" name="no_wa" class="form-control" placeholder="Contoh: 08xxxxx">
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Kirim Username</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        </div>
      </form>
    </div>
  </div>
</div>

<footer id="footer" class="footer">
  <div class="container copyright text-center">
    <p><sup>&copy; 2025</sup> <span><a class="fw-bold" href="https://inspektorat.sampangkab.go.id" target="_blank" style="color: #08005e;">Inspektorat Daerah Kabupaten Sampang</a></span> 
      <strong class="px-1 sitename"></strong>
    </p>
  </div>
</footer>

<!-- Scroll Top -->
<a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

<!-- Preloader -->
<div id="preloader"></div>

<script type='text/javascript'>
  var baseURL= "<?php echo base_url();?>";
</script>

<!-- JQUERY HARUS DIMUAT DULU -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- SWEETALERT2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Vendor JS Files -->
<script src="<?= base_url();?>dist/beranda/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url();?>dist/beranda/assets/vendor/php-email-form/validate.js"></script>
<script src="<?= base_url();?>dist/beranda/assets/vendor/aos/aos.js"></script>
<script src="<?= base_url();?>dist/beranda/assets/vendor/glightbox/js/glightbox.min.js"></script>
<script src="<?= base_url();?>dist/beranda/assets/vendor/purecounter/purecounter_vanilla.js"></script>
<script src="<?= base_url();?>dist/beranda/assets/vendor/swiper/swiper-bundle.min.js"></script>

<!-- DataTables -->
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<!-- DataTables FixedHeader JS -->
<script src="https://cdn.datatables.net/fixedheader/3.2.2/js/dataTables.fixedHeader.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

<!-- Main JS File -->
<script src="<?= base_url();?>dist/assets/js/mcsp/mcsp_main.js"></script>
<script src="<?= base_url(); ?>dist/assets/js/mcsp/mcsp_login.js"></script>
<script src="<?= base_url(); ?>dist/assets/js/mcsp/mcsp_dashboard.js"></script>
<script src="<?= base_url(); ?>dist/assets/js/mcsp/mcsp_publik.js"></script>


</body>
</html>