<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>404 Not Found</title>

  <link rel="shortcut icon" href="<?= base_url();?>dist/assets/img/logo/trunojoyo.png" type="image/x-icon">

  <!-- General CSS Files -->
  <link rel="stylesheet" href="<?= base_url();?>dist/assets/modules/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?= base_url();?>dist/assets/modules/fontawesome/css/all.min.css">

  <!-- Template CSS -->
  <link rel="stylesheet" href="<?= base_url();?>dist/assets/css/style.css">
  <link rel="stylesheet" href="<?= base_url();?>dist/assets/css/components.css">

</head>
<body>
  <div id="app">
    <section class="section">
      <div class="container mt-5">
        <div class="page-error">
          <div class="page-inner">
            <img src="<?= base_url();?>dist/assets/img/logo/trunojoyo.png" style="opacity: 0.5">
            <h1 class="mt-3">404</h1>
            <div class="page-description">
              Halaman yang Anda cari tidak ditemukan..
            </div>
            <div class="page-search">
              <div class="mt-3">
                <a href="<?= base_url('beranda');?>" class="btn btn-primary mb-4">
                  <i class="fa fa-reply fw-bold text-white fa-2x"> Halaman Utama</i> 
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="simple-footer mt-5">
          2025 <sup><strong>&copy;</strong></sup> <i><strong>#InspektoratDaerahKabupatenSampang</strong></i>
        </div>
      </div>
    </section>
  </div>


</body>
</html>