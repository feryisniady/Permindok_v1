<div class="card-body table-responsive">
  <table class="table table-bordered table-hover" id="myTable" style="width:100%">
    <thead class="thead-light text-center">
      <tr>
        <th>No.</th>
        <th>Tanggal</th>
        <th>Aksi</th>
        <th>Catatan</th>
        <th>Checklist</th>
        <th>Verifikator</th>
      </tr>
    </thead>
    <tbody>
      <?php 
      $no = 1;
      foreach ($log as $row):
        $catatan = strip_tags($row['catatan']);
        $isLong = strlen($catatan) > 40; 
        $aksi_badge = $row['aksi'] === 'verifikasi' 
        ? '<span class="badge badge-success"><i class="fas fa-check-circle"></i> Verifikasi</span>'
        : '<span class="badge badge-danger"><i class="fas fa-times-circle"></i> Tolak</span>';
        $tooltip = strlen($row['catatan']) > 30 
        ? '<span data-toggle="tooltip" title="'.htmlspecialchars($row['catatan']).'"><i class="fa fa-file-alt"></i> Lihat</span>'
        : $row['catatan'];
        ?>
        <tr>
          <td class="text-center"><?= $no++;?></td>
          <td><?= IndonesiaTgl($row['tgl_log']) ?></td>
          <td class="text-center"><?= $aksi_badge ?></td>
          <td>
            <?php if ($isLong): ?>
              <span data-toggle="tooltip" title="<?= htmlspecialchars($catatan) ?>">
                <i class="fa fa-comment-dots text-info"></i> <em>Lihat Catatan</em>
              </span>
            <?php else: ?>
              <?= $catatan ?>
            <?php endif; ?>
          </td>
          <td>
            <?php if ($row['jurnal_tbp']): ?>
              <span class="btn btn-primary btn-sm btn-icon icon-left">
                <i class="fas fa-check-circle"></i> TBP
              </span>
              <!-- <span class="btn btn-primary btn-icon icon-left"><i class="fas fa-check-circle"></i> TBP</span> -->
            <?php endif; ?>
            <?php if ($row['jurnal_sp2d']): ?>
              <span class="btn btn-primary btn-sm btn-icon icon-left">
                <i class="fas fa-check-circle"></i> SP2D
              </span>
              <!-- <span class="badge badge-pill badge-success">SP2D</span> -->
            <?php endif; ?>
            <?php if ($row['jurnal_pengembalian']): ?>
              <span class="btn btn-primary btn-sm btn-icon icon-left">
                <i class="fas fa-check-circle"></i> Pengembalian
              </span>
            <?php endif; ?>
            <?php if ($row['jurnal_umum']): ?>
              <span class="btn btn-primary btn-sm btn-icon icon-left">
                <i class="fas fa-check-circle"></i> Umum
              </span>
            <?php endif; ?>
            <?php if ($row['jurnal_tna']): ?>
              <span class="btn btn-primary btn-sm btn-icon icon-left">
                <i class="fas fa-check-circle"></i> TNA
              </span>
            <?php endif; ?>
            <?php if ($row['jurnal_penerimaan']): ?>
              <span class="btn btn-primary btn-sm btn-icon icon-left">
                <i class="fas fa-check-circle"></i> Penerimaan
              </span>
            <?php endif; ?>
            <?php if ($row['jurnal_setoran']): ?>
              <span class="btn btn-primary btn-sm btn-icon icon-left">
                <i class="fas fa-check-circle"></i> Setoran
              </span>
            <?php endif; ?>
          </td>
          <td><?= $row['verifikator'] ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <div class="modal-footer">
    <button type="button" class="btn btn-block btn-primary" data-dismiss="modal">Tutup</button>
  </div>
</div>
