<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Akses Ditolak</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fc;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
      flex-direction: column;
      font-family: 'Segoe UI', sans-serif;
    }
    .icon-lock {
      font-size: 80px;
      color: #e74a3b;
    }
    .card {
      border: none;
      padding: 2rem;
      max-width: 500px;
    }
  </style>
</head>
<body>

  <div class="card shadow text-center">
    <div class="icon-lock mb-3">
      <i class="fas fa-lock"></i>
    </div>
    <h4 class="text-danger">403 - Akses Ditolak</h4>
    <p class="text-muted">Anda tidak memiliki akses ke halaman ini. Silakan hubungi admin jika menurut Anda ini kesalahan.</p>
    <a href="<?= base_url() ?>" class="btn btn-primary mt-3">
      <i class="fas fa-home"></i> Kembali ke Beranda
    </a>
  </div>

  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</body>
</html>
