<div class="modal-header bg-primary text-white">
  <h5 class="modal-title">📂 Dokumen Belum Diunggah - <?= $area; ?></h5>
  <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
</div>

<div class="modal-dialog modal-lg">
  <div class="modal-content">
    <div class="modal-header bg-primary text-white">
      <h5 class="modal-title">📂 Dokumen Belum Diunggah - <?= $area; ?></h5>
      <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
    </div>

    <div class="modal-body">
      <?php if (!empty($list)): ?>
        <div class="table-responsive">
          <table class="table table-bordered table-striped">
            <thead class="bg-light text-center">
              <tr>
                <th width="5%">No</th>
                <th>Nama Dokumen</th>
                <th>Penilaian</th>
                <th>Indikator</th>
                <th>Sasaran</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1; foreach ($list as $r): ?>
              <tr>
                <td class="text-center"><?= $no++; ?></td>
                <td><?= $r['nama_dokumen']; ?></td>
                <td><?= $r['nama_penilaian']; ?></td>
                <td><?= $r['nama_indikator']; ?></td>
                <td><?= $r['nama_sasaran']; ?></td>
                <td class="text-center text-danger fw-bold"><?= $r['status']; ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="alert alert-success text-center">
        Semua dokumen sudah diunggah 🎉
      </div>
    <?php endif; ?>
  </div>
</div>
</div>


<div class="modal-footer">
  <button class="btn btn-secondary" data-dismiss="modal">Tutup</button>
</div>
