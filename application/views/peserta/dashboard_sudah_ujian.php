<?php if ($sudah_ujian): ?>
  <div class="container mt-4">
    <div class="card">
      <div class="card-body text-center">
        <h3 class="mb-3">📊 Hasil Ujian Anda</h3>
        <h1 class="display-4 text-<?= $sudah_ujian->nilai >= 70 ? 'success' : 'danger' ?>">
          <?= number_format($sudah_ujian->nilai, 2) ?>
        </h1>
        <p class="lead fw-bold mt-2">
          <?= $sudah_ujian->nilai >= 70 ? '🎉 <span class="text-success">LULUS</span>' : '😔 <span class="text-danger">BELUM LULUS</span>' ?>
        </p>

        <hr>
        <a href="<?= base_url('dashboard') ?>" class="btn btn-outline-primary">
          <i class="fa fa-arrow-left"></i> Kembali ke Dashboard
        </a>
        <!-- Optional -->
        <!-- <a href="<?= base_url('peserta/ujian/cetak_hasil') ?>" class="btn btn-outline-success">
          <i class="fa fa-print"></i> Cetak Bukti Hasil
        </a> -->
      </div>
    </div>
  </div>

<?php else: ?>
  <!-- tampilkan countdown dan tombol mulai ujian di sini -->
<?php endif; ?>