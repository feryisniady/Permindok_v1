<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title><?= $title;?></title>

  <link rel="shortcut icon" href="<?= base_url();?>dist/assets/img/logo/trunojoyo.png" type="image/x-icon">

  <!-- General CSS Files -->
  <link rel="stylesheet" href="<?= base_url();?>dist/assets/modules/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?= base_url();?>dist/assets/modules/fontawesome/css/all.min.css">

  <link rel="stylesheet" href="<?= base_url();?>dist/assets/modules/jqvmap/dist/jqvmap.min.css">
  <link rel="stylesheet" href="<?= base_url();?>dist/assets/modules/summernote/summernote-bs4.css">
  <link rel="stylesheet" href="<?= base_url();?>dist/assets/modules/owlcarousel2/dist/assets/owl.carousel.min.css">
  <link rel="stylesheet" href="<?= base_url();?>dist/assets/modules/owlcarousel2/dist/assets/owl.theme.default.min.css">

  <!-- Template CSS -->
  <link rel="stylesheet" href="<?= base_url();?>dist/assets/css/style.css">
  <link rel="stylesheet" href="<?= base_url();?>dist/assets/css/components.css">

  <!-- Bootstrap & DataTables CSS -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
  <!-- DataTables FixedHeader CSS -->
  <link rel="stylesheet" href="https://cdn.datatables.net/fixedheader/3.2.2/css/fixedHeader.bootstrap5.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.bootstrap5.min.css">

  <!-- jQuery UI untuk Autocomplete -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css">

</style>

</head>

<body>
    <div id="app">
        <div class="main-wrapper main-wrapper-1">
            <div class="navbar-bg"></div>
            <nav class="navbar navbar-expand-lg main-navbar">
                <form class="form-inline mr-auto">
                    <ul class="navbar-nav mr-3">
                        <li><a href="#" data-toggle="sidebar" class="nav-link nav-link-lg"><i class="fas fa-bars"></i></a></li>
                    </ul>
                </form>
                
            </nav>
            <div class="main-sidebar sidebar-style-2">
                <aside id="sidebar-wrapper">
                    <div class="sidebar-brand mt-4">
                        <a class="app-brand-link">
                            <span class="app-brand-logo">
                                <img src="<?= base_url();?>dist/assets/img/logo/trunojoyo.png" style="opacity: 0.9; width: 4rem">
                            </span>
                            <!-- <span class="app-brand-text menu-text fw-bolder ms-2"></span> -->
                        </a>
                    </div>
                    <div class="mt-4 mb-4 p-3 hide-sidebar-mini">
                        <button class="btn btn-block btn-icon btn-primary mb-4" id="btn-tambah-pelaporan" data-toggle="modal" data-target="#loginModal">
                            <i class="fas fa-sign-out-alt"></i> Silahkan LogIn
                        </button>
                    </div>
                </aside>
            </div>

            <div class="main-content">
                <section class="section">
                    <div class="card">
                        <div class="card-body">
                            <div class="mb-2">
                                <div class="d-flex align-items-center gap-2">
                                    <h6 class="text-uppercase mb-0 text-muted">Summary</h6>
                                    <div style="height:1px;background:#00b894;flex:1;"></div>
                                </div>
                                <h3 class="fw-bold mt-2">
                                    <img src="<?= base_url('dist/assets/img/logo/trunojoyo.png');?>" width="28" class="me-2">
                                    Permintaan Dokumen Interim
                                </h3>
                            </div>
                        </div>
                    </div>
                    <!-- Summary Cards -->
                    <div class="row g-3">
                        <div class="col-md-3">
                            <div class="card card-kpi shadow-sm">
                                <div class="card-body text-center">
                                    <div class="text-muted"><h6>Total Upload</h6></div>
                                    <h1 class="text-success" id="cUploaded">0</h1>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card card-kpi shadow-sm">
                                <div class="card-body text-center">
                                    <div class="text-muted"><h6>Total Belum Upload</h6></div>
                                    <h1 class="text-danger" id="cBelum">0</h1>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card card-kpi shadow-sm">
                                <div class="card-body text-center">
                                    <div class="text-muted"><h6>% Upload</h6></div>
                                    <h1 class="text-primary" id="cPctUpload">0%</h1>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card card-kpi shadow-sm">
                                <div class="card-body text-center">
                                    <div class="text-muted"><h6>% Belum Upload</h6></div>
                                    <h1 class="text-primary" id="cPctBelum">0%</h1>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TITLE + FILTER TAHUN -->
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center gap-2 mb-2">

                                <h3 class="fw-bold mb-0">
                                    <img src="<?= base_url('dist/assets/img/logo/trunojoyo.png');?>" width="28" class="me-2">
                                    Rekap Per Tahun <span id="lblTahun"><?= date('Y') ?></span>
                                </h3>

                                <div style="height:1px;background:#00b894;flex:1;"></div>
                                <select id="filterTahun" class="form-control" style="max-width:180px;">
                                    <option value="<?= date('Y') ?>"><?= date('Y') ?></option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Tabel -->
                    <div class="card mt-4 shadow-sm">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover mb-0" id="tblRekap" style="width:100%">
                                    <thead class="table-light">
                                        <tr class="text-center">
                                            <th>No</th>
                                            <th>Perangkat Daerah</th>
                                            <th>Total Diminta</th>
                                            <th>Terpenuhi</th>
                                            <th>Sisa Belum</th>
                                            <th>Progress</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="card mt-4 shadow-sm">
                        <div class="card-body mb-3">
                            <div class="mb-4">

                                <h5 class="fw-bold mt-2" id="monSummary">
                                    <img src="<?= base_url('dist/assets/img/logo/trunojoyo.png');?>" width="28" class="me-2">
                                    Monitoring upload ≤ 5 hari Tahun <span id="lblTahun2"><?= date('Y') ?></span>
                                </h5>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover mb-0" id="tblMonitoring" style="width:100%">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="5%">No</th>
                                            <th>Nama SKPD</th>
                                            <th width="25%">Upload Terakhir</th>
                                            <!-- <th width="20%">Selisih Waktu</th> -->
                                            <th width="10%">Upload ≤ 5 Hari</th>
                                            <th width="15%">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </section>
            </div>


            <div class="modal fade" id="modalSisa" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title"> SKPD : <small><span id="mNamaSkpd" class="text-primary"></span></small></h5>
                            <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                        </div>
                        <div class="modal-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered w-100" id="tblDetailSisa">
                                    <thead>
                                        <tr class="bg-light text-center">
                                            <th width="5%">No</th>
                                            <th width="15%">Kode</th>
                                            <th width="10%">Tahun</th>
                                            <th width="15%">Deadline</th>
                                            <th width="35%">Nama Dokumen</th>
                                            <th width="10%">Tipe</th>
                                            <th width="10%">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="loginModal" tabindex="-1" role="dialog" aria-labelledby="modalTambahLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-body">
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
                                        <span id="captcha-display" class="btn btn-success d-grid col-3 text-center input-group-text fw-bold" style="font-size: 18px; background-color: #6777ef"> 
                                            <?php echo $_key; ?>
                                        </span>
                                        <input type="text" name="captcha" class="form-control" id="captcha" />
                                    </div>
                                </div>

                                <p class="terms">Dengan login anda menyetujui
                                    <i><strong>persyaratan dan ketentuan</strong></i>.
                                    Jika anda belum punya akun silahkan hubungi <i><strong>Administrator.</strong></i> <!-- <a href="#" data-bs-toggle="modal" data-bs-target="#registerModal" id="switchToRegister"><strong>Daftar di sini</strong></a>. -->
                                </p>
                                
                                <!-- <div class="modal-footer">
                                    <button class="btn btn-block btn-primary fw-bold">
                                        Login Sekarang...!
                                    </button>
                                    <button type="button" class="btn btn-block btn-danger fw-bold" data-dismiss="modal">Tutup</button>
                                </div> -->
                                <div class="row sm-gutters">
                                    <div class="col-6">
                                        <button class="btn btn-block btn-primary text-white fw-bold">
                                            <span class="fa fa-sign-in"></span> Login sekarang
                                        </button>
                                    </div>
                                    <div class="col-6">
                                        <a class="btn btn-block btn-danger text-white fw-bold" data-dismiss="modal">
                                            <span class="fa fa-times"></span> Batal
                                        </a>                                
                                    </div>
                                </div>

                                <!-- <a href="#" data-bs-toggle="modal" data-bs-target="#modalLupaUsername">Lupa Username?</a> -->
                            </div>
                        </div>
                    </form>
                    <!-- <div class="text-center mt-4 mb-3">
                        <div class="text-job text-muted">Tombol Login</div>
                    </div> -->
                    
                </div>
            </div>
        </div>
    </div>



    <footer class="main-footer">
        <div class="footer-left">
            Copyright &copy; 2025 <div class="bullet"></div> Inspektorat Daerah <a href="https://inspektorat.sampangkab.go.id" target="_blank">Kabupaten Sampang</a>
        </div>
        <div class="footer-right"></div>
    </footer>
</div>
</div>

<!-- JQUERY HARUS DIMUAT DULU -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Bootstrap dan Plugin yang Bergantung pada jQuery -->
<script src="<?= base_url();?>dist/assets/modules/popper.js"></script>
<script src="<?= base_url();?>dist/assets/modules/bootstrap/js/bootstrap.min.js"></script>


<!-- Nicescroll dan Plugin Sidebar -->
<script src="<?= base_url();?>dist/assets/modules/nicescroll/jquery.nicescroll.min.js"></script>
<script src="<?= base_url();?>dist/assets/modules/moment.min.js"></script>
<script src="<?= base_url();?>dist/assets/js/stisla.js"></script>

<!-- PENTING: LOAD TEMPLATE JS FILE DARI STISLA -->
<script src="<?= base_url();?>dist/assets/js/scripts.js"></script>
<script src="<?= base_url();?>dist/assets/js/custom.js"></script>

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

<!-- CHART.JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.3.0/dist/chart.umd.min.js"></script>

<!-- SWEETALERT2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- jQuery UI untuk Autocomplete -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>

<!-- SCRIPT CUSTOM -->
<script type='text/javascript'>
    var baseURL= "<?php echo base_url();?>";
</script>

<script src="<?= base_url('dist/assets/js/epermenperin/ep_login.js') ?>"></script>
<script src="<?= base_url('dist/assets/js/epermenperin/rekap_matriks.js') ?>"></script>

</body>
</html>