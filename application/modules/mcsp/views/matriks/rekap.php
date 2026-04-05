<div class="card shadow-sm">
  <div class="card-header">
    <strong>📊 Rekapitulasi Dokumen MCSP Tahun <?= date('Y'); ?> per Area</strong>
  </div>

  <div class="card-body table-responsive">
    <table class="table table-bordered table-striped">
      <thead class="bg-light text-center">
        <tr>
          <th width="5%">No</th>
          <th>Area</th>
          <th width="12%">Total Dokumen</th>
          <th width="12%">Diunggah</th>
          <th width="12%">Belum Diunggah</th>
          <th width="12%">Diterima</th>
          <th width="12%">Ditolak</th>
          <th width="12%">Belum Diverifikasi</th>
          <th>Progress <sup>(%)</sup></th>
        </tr>
      </thead>

      <tbody>
        <?php 
        $no = 1;
        $grand = ['total'=>0,'up'=>0,'blm'=>0,'ok'=>0,'tolak'=>0,'verif'=>0, 'progress'=>0];
        foreach ($rekap as $r): ?>
          <tr>
            <td class="text-center"><?= $no++; ?></td>
            <td><?= $r['nama_area']; ?></td>
            <td class="text-center"><?= $r['total_dokumen']; ?></td>
            <td class="text-center text-success fw-bold"><?= $r['diunggah']; ?></td>
            <td class="text-center text-danger fw-bold">
              <a href="<?= base_url('mcsp/matriks/belum_upload_page/'.$r['id_area'].'/'.$r['id_skpd']); ?>" target="_blank"
               class="text-danger">
               <?= $r['belum_diunggah']; ?>
             </a>
           </td>
           <td class="text-center text-primary"><?= $r['diterima']; ?></td>
           <td class="text-center text-warning"><?= $r['ditolak']; ?></td>
           <td class="text-center text-muted"><?= $r['belum_diverifikasi']; ?></td>
           <td class="text-center">
            <div class="progress fw-bold" style="height: 18px;">
              <div class="progress-bar fw-bold
              <?= ($r['progress_upload'] < 50 ? 'bg-danger' : ($r['progress_upload'] < 80 ? 'bg-warning' : 'bg-success')) ?>"
              role="progressbar" 
              style="width: <?= $r['progress_upload']; ?>%;color: #090808;">
              <?= $r['progress_upload']; ?>%
            </div>
          </div>
        </td>
      </tr>
      <?php 
      $grand['total'] += $r['total_dokumen'];
      $grand['up'] += $r['diunggah'];
      $grand['blm'] += $r['belum_diunggah'];
      $grand['ok'] += $r['diterima'];
      $grand['tolak'] += $r['ditolak'];
      $grand['verif'] += $r['belum_diverifikasi'];
      $grand['progress'] = ROUND(($grand['up'] / $grand['total']) * 100, 2);
      ?>
    <?php endforeach; ?>
  </tbody>


  <tfoot class="bg-light text-center">
    <tr>
      <td colspan="2">TOTAL</td>
      <td><?= $grand['total']; ?></td>
      <td><?= $grand['up']; ?></td>
      <td><?= $grand['blm']; ?></td>
      <td><?= $grand['ok']; ?></td>
      <td><?= $grand['tolak']; ?></td>
      <td><?= $grand['verif']; ?></td>
      <td class="text-center">
        <div class="progress fw-bold" style="height: 18px;">
          <div class="progress-bar fw-bold
          <?= ($grand['progress'] < 50 ? 'bg-danger' : ($grand['progress'] < 80 ? 'bg-warning' : 'bg-success')) ?>"
          role="progressbar" 
          style="width: <?= $grand['progress']; ?>%;color: #090808;">
          <?= $grand['progress']; ?>%
        </div>
      </div>
    </td>
  </tr>
</tfoot>
</table>
</div>
</div>