<div class="section-body">
  <div class="card">
    <div class="card-header">
      <h4>📂 Dokumen Belum Diupload - Area : <?= $area; ?></h4>
      <div class="card-header-action">
        <a href="<?= base_url('mcsp/matriks/rekap_grouped'); ?>" class="btn btn-primary">
          <i class="fa fa-arrow-left"></i> Kembali ke Rekap
        </a>
      </div>
    </div>

    <div class="card-body">
      <?php if (!empty($list)): ?>
        <div class="table-responsive">
          <table class="table table-bordered table-striped" id="tableBelumUpload">
            <thead class="bg-light text-center">
              <tr>
                <th width="5%">No</th>
                <th>Dokumen Pendukung</th>
                <th>Kriteria Penilaian</th>
                <th>Indikator Sasaran</th>
                <th>Nama Sasaran</th>
                <th>Upload File</th>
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
                <td class="text-center align-middle">
                  <form class="uploadForm d-inline-flex align-items-center justify-content-center" enctype="multipart/form-data">
                    <input type="hidden" name="id_dokumen" value="<?= $r['id_dokumen']; ?>">
                    <input type="hidden" name="id_opd" value="<?= $r['id_skpd']; ?>">
                    <div class="position-relative me-2">
                      <input type="file" name="nama_file"
                      accept=".pdf,.jpg,.png"
                      class="form-control form-control-sm file-input"
                      style="width: 180px; opacity:0; position:absolute; z-index:2; cursor:pointer;"
                      required>
                      <div class="fake-input border rounded bg-white px-2 py-1 text-start"
                      style="width:180px; font-size:13px; color:#555;">
                      <i class="fa fa-paperclip me-1 text-secondary"></i>
                      <span class="file-name text-muted">Pilih File...</span>
                    </div>
                  </div>

                  <button type="submit" class="btn btn-sm btn-success" title="Upload">
                    <i class="fa fa-upload"></i>
                  </button>
                </form>
              </td>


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

<style type="text/css">
  .uploadForm {
    gap: 6px;
  }

  .uploadForm input[type="file"] {
    height: 48px;
    line-height: 32px;
    padding: 3px 6px;
    font-size: 13px;
  }

  .uploadForm .btn-success {
    padding: 4px 10px;
    font-size: 13px;
  }


</style>

