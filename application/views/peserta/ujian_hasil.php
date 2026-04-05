<div class="section-body">
  <div class="card">
    <div class="card-header">
      <h4>📊 Hasil Ujian Anda</h4>
      <div class="card-header-action">
        <a href="<?= base_url('peserta/ujian/cetak_hasil') ?>" class="btn btn-outline-primary mt-3" target="_blank">
          <i class="fa fa-print"></i> Cetak Hasil Ujian
        </a>
      </div>
    </div>
    <div class="card-body text-center">
      <h4 class="fw-bold <?= $status == 'LULUS 🎉' ? 'text-success' : 'text-danger' ?>">
        STATUS : <?= $status ?>
      </h4>

      <?php if (!empty($reason)): ?>
        <p class="text-danger mb-0"> Gagal di kategori: <strong><?= $reason ?></strong></p>
      <?php endif; ?>
    </div>

    <div class="card-body table-responsive">
      <table class="table table-bordered" style="width: 100%;">
        <thead class="table-light">
          <tr class="text-center">
            <th>Kategori</th>
            <th>Nilai Skor</th>
            <th>Ambang Lulus</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($nilai_kategori as $nk): ?>
            <?php
            $lulus    = $nk['nilai'] >= $nk['bobot'];
            $rowClass = $lulus ? '' : 'table-danger';
            ?>
            <tr class="<?= $rowClass ?>">
              <td class="text-center"><?= $nk['kategori'] ?></td>
              <td class="text-center fw-bold"><?= $nk['nilai'] ?></td>
              <td class="text-center"><?= $nk['bobot'] ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
        <tfoot class="table-light">
          <tr>
            <th colspan="2" class="text-center"><h5>Total Skor</h5></th>
            <th class="text-center"><h5><?= $nilai_total ?></h5></th>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>
</div>
