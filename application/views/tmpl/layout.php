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

  <link rel="stylesheet" href="<?= base_url();?>dist/assets/modules/bootstrap-daterangepicker/daterangepicker.css">

  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <!-- Selectric (untuk dropdown default Stisla) -->
  <link rel="stylesheet" href="<?= base_url(); ?>dist/assets/modules/jquery-selectric/selectric.css">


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
</head>
<body>
  <div id="app">
    <div class="main-wrapper main-wrapper-1">
      <div class="navbar-bg"></div>
      <nav class="navbar navbar-expand-lg main-navbar">
        <ul class="navbar-nav mr-3 mr-auto">
          <li><a href="#" data-toggle="sidebar" class="nav-link nav-link-lg"><i class="fas fa-bars"></i></a></li>
        </ul>
        <ul class="navbar-nav navbar-right">
          <li class="dropdown">
            <a class="nav-link nav-link-user">
              <img alt="image" src="<?= base_url()?>dist/assets/img/avatar/avatar-1.png" class="rounded-circle mr-1">
              <div class="d-sm-none d-lg-inline-block">
                <?php $login = $this->session->userdata('login_session');
                echo 'Halo, ' . $login['nama']
                ?>
              </div>
            </a>
          </li>
        </ul>
      </nav>
      <div class="main-sidebar sidebar-style-2">
        <aside id="sidebar-wrapper">
          <div class="sidebar-brand">
            <a class="app-brand-link">
              <span class="app-brand-logo">
                <img src="<?= base_url();?>dist/assets/img/logo/trunojoyo.png" style="opacity: 0.9; width: 2.4rem">
              </span>
              <!-- <span class="app-brand-text menu-text fw-bolder ms-2"></span> -->
            </a>
          </div>
          <ul class="sidebar-menu">
            <?php
            $id_roles = $this->session->userdata('login_session')['id_roles'];
            echo get_sidebar_menu($id_roles);
            ?>
          </ul>

          <div class="mt-4 mb-4 p-3 hide-sidebar-mini">
            <a class="btn btn-primary btn-lg btn-block btn-icon-split text-white fw-bold" id="logout-btn">
              <i class="fas fa-sign-out-alt"></i> Logout
            </a>
          </div>
        </aside>
      </div>
      <!-- Main Content -->
      <div class="main-content">
        <?= $contents;?>
      </div>
      <footer class="main-footer">
        <div class="footer-left">
          Copyright &copy; 2025 <div class="bullet"></div> Inspektorat Daerah
          <a href="https://sampangkab.go.id/inspektorat" target="_blank">Kabupaten Sampang</a>
        </div>
        <div class="footer-right"></div>
      </footer>
    </div>
  </div>

  <!-- JQUERY HARUS DIMUAT DULU -->
  <!-- jQuery CDN -->
  <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

  <!-- Inputmask CDN -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.15/jquery.mask.min.js"></script>

  <!-- Bootstrap dan Plugin yang Bergantung pada jQuery -->
  <script src="<?= base_url();?>dist/assets/modules/popper.js"></script>
  <script src="<?= base_url();?>dist/assets/modules/bootstrap/js/bootstrap.min.js"></script>

  <!-- JS Libraies -->
  <script src="<?= base_url();?>dist/assets/modules/summernote/summernote-bs4.js"></script>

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


  <!-- Moment.js (wajib untuk daterangepicker) -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>
  <script src="<?= base_url();?>dist/assets/modules/bootstrap-daterangepicker/daterangepicker.js"></script>

  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  <script src="<?= base_url(); ?>dist/assets/modules/jquery-selectric/jquery.selectric.min.js"></script>

  <!-- CHART.JS -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.3.0/dist/chart.umd.min.js"></script>

  <!-- SWEETALERT2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- jQuery UI untuk Autocomplete -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>


  <script type='text/javascript'>
    var baseURL= "<?= base_url();?>";
  </script>

  <!-- SCRIPT CUSTOM -->
  <script src="<?= base_url('dist/assets/js/nextcloud/nc.js');?>"></script>

  <script src="<?= base_url(); ?>dist/assets/js/spm_aklap/login.js"></script>
  <script src="<?= base_url(); ?>dist/assets/js/spm_aklap/role_management.js"></script>
  <script src="<?= base_url(); ?>dist/assets/js/spm_aklap/menu.js"></script>
  <script src="<?= base_url(); ?>dist/assets/js/spm_aklap/spm.js"></script>
  <script src="<?= base_url(); ?>dist/assets/js/spm_aklap/pengguna.js"></script>
  <script src="<?= base_url(); ?>dist/assets/js/spm_aklap/group.js"></script>
  <script src="<?= base_url(); ?>dist/assets/js/spm_aklap/api_endpoint.js"></script>
  <script src="<?= base_url(); ?>dist/assets/js/spm_aklap/api_endpoint_external.js"></script>
  <script src="<?= base_url(); ?>dist/assets/js/spm_aklap/skpd.js"></script>
  
  <!-- SIP -->
  <script src="<?= base_url(); ?>dist/assets/js/sip/pkpt.js"></script>

  <!-- SCRIPT CUSTOM -->
  <?php if ($this->uri->segment(1) == 'dashboard') : ?>
    <script src="<?= base_url(); ?>dist/assets/js/spm_aklap/spm_chart.js"></script>
  <?php endif; ?>


  <script type="text/javascript">
    $(document).ready( function (){
      $('#myTable').DataTable();
      $('.select2').select2({
        placeholder: "Pilih Data",
        width: '100%'
      });
    });
  </script>


</body>
</html>