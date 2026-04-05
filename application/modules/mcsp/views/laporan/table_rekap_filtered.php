<div class="card shadow-sm">
  <div class="card-header">
    <strong>📊 Rekapitulasi Dokumen MCSP Per Tanggal <?= $this->input->post('range'); ?></strong>
  </div>
  <div class="card-body table-responsive">
    <table class="table table-bordered table-striped text-center">
      <thead class="thead-light">
        <tr>
          <th width="5%">No</th>
          <th>Area</th>
          <th width="12%">Total Dokumen</th>
          <th width="12%">Diunggah</th>
          <th width="12%">Belum Diunggah</th>
          <th width="12%">Diterima</th>
          <th width="12%">Ditolak</th>
          <th width="12%">Belum Diverifikasi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($rekap)): $no=1; foreach ($rekap as $r): ?>
          <tr>
            <td><?= $no++; ?></td>
            <td><?= $r['nama_area']; ?></td>
            <td><?= $r['total_dokumen']; ?></td>
            <td class="text-success"><?= $r['diunggah']; ?></td>
            <td class="text-danger"><?= $r['belum_diunggah']; ?></td>
            <td><?= $r['diterima']; ?></td>
            <td><?= $r['ditolak']; ?></td>
            <td><?= $r['belum_diverifikasi']; ?></td>
          </tr>
          <?php endforeach; else: ?>
          <tr>
            <td colspan="9" class="text-muted">Tidak ada data dalam rentang ini.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>


