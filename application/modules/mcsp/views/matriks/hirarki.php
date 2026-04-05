<table id="tblArea" class="table table-bordered table-hover">
  <thead class="bg-light">
    <tr>
      <th>No</th>
      <th>Nama Area</th>
      <th>Σ Dokumen</th>
      <th>Diunggah</th>
      <th>Belum Diunggah</th>
      <th>Diterima</th>
      <th>Ditolak</th>
      <th>Belum Diverifikasi</th>
    </tr>
  </thead>
  <tbody>
    <?php $no=1; foreach($area as $a): ?>
      <tr data-id="<?= $a['id_area']; ?>" class="row-area" style="cursor:pointer;">
        <td><?= $no++; ?></td>
        <td><b><?= $a['nama_area']; ?></b></td>
        <td><?= $a['total_dokumen']; ?></td>
        <td><?= $a['unggah']; ?></td>
        <td><?= $a['belum']; ?></td>
        <td><?= $a['terima']; ?></td>
        <td><?= $a['tolak']; ?></td>
        <td><?= $a['belum_verif']; ?></td>
      </tr>
      <tr class="collapse-row" id="collapse-<?= $a['id_area']; ?>" style="display:none;">
        <td colspan="8" class="p-0 bg-white">
          <div class="p-3" id="detail-<?= $a['id_area']; ?>">Loading...</div>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
