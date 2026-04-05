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
        <span>Inspektorat Daerah Kabupaten Sampang</span>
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

    <!-- Infografis Group SKPD -->
    <section id="infografis" class="features section"> 
      <div class="container"> 
        <div class="row gy-3"> 
          <div class="container py-4"> 
            <div class="mb-3"> 
              <div class="d-flex align-items-center gap-2"> 
                <h5 class="fw-bold text-primary mb-0 text-uppercase">Tren Rekap Per Tahun</h5> 
                <div style="height:1px;background:#00b894;flex:1;"></div>
                <select id="filterTahunGrouped" class="form-select" style="width:120px;">
                  <?php for($y = date('Y'); $y >= 2023; $y--): ?>
                    <option value="<?= $y ?>"><?= $y ?></option>
                  <?php endfor; ?>
                </select>
              </div> 
              <h3 class="fw-bold mt-2"> 
                <img src="<?= base_url('dist/assets/img/logo/trunojoyo.png');?>" width="28" class="me-2"> Rekap SKPD MCSP Tahun <?= date('Y'); ?> 
              </h3> 
            </div> 
            <div class="row g-3"> 
              <div class="col-md-2"> 
                <div class="card shadow-sm"> 
                  <div class="card-body text-center"> 
                    <h6>Total Dokumen</h6> 
                    <h3 id="total" class="text-primary">0</h3> 
                  </div> </div> </div> <div class="col-md-2"> 
                    <div class="card shadow-sm"> 
                      <div class="card-body text-center"> 
                        <h6>% Upload</h6> 
                        <h3 id="persen_upload" class="text-primary">0%</h3>
                      </div> </div> </div> <div class="col-md-2"> 
                        <div class="card shadow-sm"> 
                          <div class="card-body text-center"> 
                            <h6>% Diterima</h6> 
                            <h3 id="persen_diterima" class="text-success">0%</h3> 
                          </div> 
                        </div> 
                      </div> 
                      <div class="col-md-2"> 
                        <div class="card shadow-sm"> 
                          <div class="card-body text-center"> 
                            <h6>% Ditolak</h6> 
                            <h3 id="persen_ditolak" class="text-danger">0%</h3> 
                          </div> 
                        </div> 
                      </div> 
                      <div class="col-md-2"> 
                        <div class="card shadow-sm"> 
                          <div class="card-body text-center"> 
                            <h6>% Sudah Diverifikasi</h6> 
                            <h3 id="persen_verifikasi" class="text-info">0%</h3> 
                          </div> 
                        </div> 
                      </div> 
                      <div class="col-md-2"> 
                        <div class="card shadow-sm"> 
                          <div class="card-body text-center"> 
                            <h6>% Belum Diverifikasi</h6> 
                            <h3 id="belum_diverifikasi" class="text-info">0%</h3> 
                          </div> 
                        </div> 
                      </div> 
                    </div> 
                    <div class="card mt-4 shadow-sm"> 
                      <div class="card-body"> 
                        <div class="table-responsive"> 
                          <table class="table table-bordered" id="tRekap"> 
                            <thead class="table-light"> 
                              <tr class="text-center"> 
                                <th>Nama SKPD / Area</th> 
                                <th>Total Dokumen</th> 
                                <th>Diupload</th> 
                                <th>Belum Upload</th> 
                                <th>Diterima</th> 
                                <th>Ditolak</th> 
                                <th>Belum Diverifikasi</th> 
                                <th>Progress <sup>%</sup></th> 
                              </tr> 
                            </thead> 
                            <tbody>
                            </tbody> 
                            <tfoot class="table-light fw-bold"> 
                              <tr> 
                                <td class="text-center">TOTAL</td> 
                                <td class="text-center" id="tot_total">0</td>
                                <td class="text-center" id="tot_upload">0</td> 
                                <td class="text-center" id="tot_blm_upload">0</td> 
                                <td class="text-center" id="tot_ok">0</td> 
                                <td class="text-center" id="tot_no">0</td> 
                                <td class="text-center" id="tot_wait">0</td> 
                                <td class="text-center">-</td> 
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
                        Monitoring Aktivitas Upload MCSP Tahun <?= date('Y'); ?>
                      </h3>
                      <h6 class="mb-0 text-muted" id="summary_status">Memuat ringkasan...</h6>
                    </div>
                    <div class="card-body table-responsive">
                      <table class="table table-bordered table-striped" id="tblMonitoring">
                        <thead class="table-light text-center align-middle">
                          <tr>
                            <th width="5%">No</th>
                            <th>Nama SKPD</th>
                            <th width="25%">Upload Terakhir</th>
                            <th width="20%">Selisih Waktu</th>
                            <th width="10%">Upload ≤ 5 Hari</th>
                            <th width="15%">Status</th>
                          </tr>
                        </thead>
                        <tbody></tbody>
                        <tfoot class="table-light text-center fw-bold">
                          <tr>
                            <td colspan="4">TOTAL</td>
                            <td id="tot_5hari">0</td>
                            <td id="tot_status">-</td>
                          </tr>
                        </tfoot>
                      </table>
                      <div id="summary_status" class="mt-3 text-end text-muted small"></div>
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