<?php if (!empty($dokumen)): ?>
  <table class="table table-sm table-bordered mt-2 bg-light">
    <thead class="thead-light">
      <tr class="text-center">
        <th width="5%">No</th>
        <th>Nama Dokumen</th>
        <th width="25%">File</th>
        <th width="15%">Status</th>
        <th width="10%">Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php $no = 1; foreach ($dokumen as $d): ?>
        <tr>
          <td class="text-center"><?= $no++; ?></td>
          <td><?= $d['nama_dokumen']; ?></td>
          <td class="text-center">
            <?php if ($d['path_file']): ?>
              <a href="<?= base_url($d['path_file']); ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                <i class="fas fa-file"></i> Lihat
              </a>
            <?php else: ?>
              <span class="text-muted">Belum diunggah</span>
            <?php endif; ?>
          </td>
          <td class="text-center">
            <span class="badge <?= $d['status'] == 'Terverifikasi' ? 'badge-success' : ($d['status'] == 'Revisi' ? 'badge-danger' : 'badge-warning'); ?>">
              <?= $d['status'] ?: 'Belum Diupload'; ?>
            </span>
          </td>
          <td class="text-center">
            <button class="btn btn-sm btn-outline-success btnUploadDokumen"
                    data-id="<?= $d['id_dokumen']; ?>"
                    data-nama="<?= $d['nama_dokumen']; ?>">
              <i class="fas fa-upload"></i> Upload
            </button>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php else: ?>
  <div class="text-center text-muted py-2">Tidak ada dokumen pendukung.</div>
<?php endif; ?>
