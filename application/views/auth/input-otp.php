<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>404</title>

  <link rel="shortcut icon" href="<?= base_url();?>dist/assets/img/logo/trunojoyo.png" type="image/x-icon">

  <!-- General CSS Files -->
  <link rel="stylesheet" href="<?= base_url();?>dist/assets/modules/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?= base_url();?>dist/assets/modules/fontawesome/css/all.min.css">

  <!-- Template CSS -->
  <link rel="stylesheet" href="<?= base_url();?>dist/assets/css/style.css">
  <link rel="stylesheet" href="<?= base_url();?>dist/assets/css/components.css">

</head>
<body>
  <div>
    <section class="section">
      <div class="container mt-5">
        <div class="page-error">
          <div class="page-inner">
            <div class="page-description">
              <h3>Masukkan Kode OTP Anda...!</h3>
            </div>
            <div class="page-search">
              <form method="post" action="<?= base_url('input_otp'); ?>">
                <div class="form-group floating-addon floating-addon-not-append">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <div class="input-group-text">                          
                        <i class="fas fa-search"></i>
                      </div>
                    </div>
                    <input type="text" name="kode_otp" class="form-control" required>
                    <div class="input-group-append">
                      <input type="hidden" name="id_users" value="<?= $id_users; ?>">
                      <button type="submit" class="btn btn-primary btn-lg">
                        Verifikasi & Masuk
                      </button>
                    </div>
                  </div>
                </div>
              </form>
              <div class="mt-3">
                <a href="<?php echo base_url(); ?>">Kembali Ke Halaman Depan</a>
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