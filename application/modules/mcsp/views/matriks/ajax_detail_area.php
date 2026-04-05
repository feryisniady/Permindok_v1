<?php if (!empty($detail)): ?>
  <style>
    .accordion .card { border: none; border-radius: 10px; overflow: hidden; }
    .accordion .card-header { cursor: pointer; transition: all 0.3s ease; }
    .accordion .card-header:hover { background-color: #5a67d8 !important; }
    .accordion .card-body { text-align: left !important; background-color: #fff; border-top: 1px solid #e2e8f0; }
    .accordion .card-body ul { padding-left: 25px; margin-bottom: 0; }
    .accordion .card-header.active { background-color: #fff !important; color: #4a5568 !important; border-bottom: 1px solid #e2e8f0; }
    .accordion .btn-link { text-decoration: none; color: inherit; width: 100%; text-align: left; }
    .accordion .fas { transition: transform 0.3s ease; }
    .accordion .rotate { transform: rotate(180deg); }
    .badge-status { padding: 5px 8px; border-radius: 6px; font-size: 12px; }

    #previewModal .modal-body {
      padding: 0;
      background-color: #f8f9fa;
    }
    #previewModal .modal-header {
      background-color: #007bff;
      color: white;
      border-bottom: 1px solid #0056b3;
    }
    #previewModal .modal-content {
      border-radius: 8px;
      overflow: hidden;
    }

  </style>

  <div class="accordion" id="accordionAspek">
    <?php $i = 1; foreach ($detail as $id_aspek => $aspek): ?>
    <div class="card shadow-sm mb-3">
      <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center"
      id="heading<?= $i ?>" data-toggle="collapse"
      data-target="#collapse<?= $i ?>" aria-expanded="<?= $i == 1 ? 'true' : 'false' ?>">
      <h6 class="mb-0"><strong><?= $i ?>. <?= $aspek['nama_aspek']; ?></strong></h6>
      <i class="fas fa-chevron-down"></i>
    </div>

    <div id="collapse<?= $i ?>" class="collapse <?= $i == 1 ? '' : '' ?>" data-parent="#accordionAspek">
      <div class="card-body">
        <?php foreach ($aspek['sasaran'] as $sasaran): ?>
          <div class="mb-3">
            <h6 class="text-dark fw-bold mb-2">Sasaran : <?= $sasaran['nama_sasaran']; ?></h6>
            <?php foreach ($sasaran['indikator'] as $indikator): ?>
              <div class="ml-3 mb-2">
                <p class="mb-1">
                  <strong><?= $indikator['kode_indikator']; ?></strong> 
                  — <?= $indikator['nama_indikator']; ?>
                </p>
                <ul class="small text-muted mb-0">
                  <?php foreach ($indikator['penilaian'] as $p): ?>
                    <div class="ml-4 mt-2">
                      <p><strong><?= $p['kode_penilaian']; ?></strong> — <?= $p['nama_penilaian']; ?></p>
                      <p class="text-muted"><?= $p['kriteria_penilaian']; ?></p>
                      <div class="card border-light mb-3">
                        <div class="card-body table-responsive">
                          <strong>📂 Dokumen Pendukung</strong>
                          <table class="table table-bordered mt-2">
                            <thead class="thead-light">
                              <tr class="text-center">
                                <th width="5%">No</th>
                                <th>Nama Dokumen</th>
                                <th width="8%">Tipe</th>
                                <th width="20%">Status</th>
                                <th width="30%">Aksi</th>
                              </tr>
                            </thead>
                            <tbody>
                              <?php
                              $dokumen = $this->mcsp->get_dokumen_status(
                                $p['id_penilaian'],
                                get_login_skpd(),
                                get_login_role()
                              );

                              if (!empty($dokumen)):
                                $no = 1;
                                foreach ($dokumen as $d):
                                // === STATUS BADGE ===
                                  $status_label = '<span class="badge-status bg-secondary text-white">Belum Upload</span>';
                                  if ($d['status'] == '0') $status_label = '<span class="badge-status bg-warning text-dark">Menunggu Verifikasi</span>';
                                  if ($d['status'] == '1') $status_label = '<span class="badge-status bg-success text-white">Diterima</span>';
                                  if ($d['status'] == '2') $status_label = '<span class="badge-status bg-danger text-white">Ditolak</span>';
                                  ?>
                                  <tr>
                                    <td class="text-center"><?= $no++; ?></td>
                                    <td><?= $d['nama_dokumen']; ?></td>
                                    <td class="text-center">
                                      <?= $d['nama_file'] ? pathinfo($d['nama_file'], PATHINFO_EXTENSION) : '-' ?>
                                    </td>
                                    <td class="text-center">
                                      <?= $status_label; ?>
                                      <?php if ($d['status'] == '2'): ?>
                                        <button class="btn btn-sm btn-outline-info btnLihatCatatan"
                                        data-idupload="<?= $d['id_upload'] ?>"
                                        data-iddokumen="<?= $d['id_dokumen'] ?>">
                                        <i class="fas fa-comment-dots"></i> Lihat Catatan
                                      </button>
                                    <?php endif; ?>
                                  </td>

                                  <td class="text-center">
                                    <!-- Tombol Preview -->
                                    <?php if (!empty($d['path_file'])): ?>
                                      <button class="btn btn-sm btn-info btnPreview"
                                      data-file="<?= base_url($d['path_file']); ?>"
                                      title="Lihat File">
                                      <i class="fas fa-eye"></i>
                                    </button>
                                  <?php endif; ?>

                                  <!-- Tombol Verifikasi (khusus admin) -->
                                  <?php if (can_verify() && $d['status'] == '0'): ?>
                                    <button class="btn btn-sm btn-success verif-btn"
                                    data-idupload="<?= $d['id_upload'] ?>"
                                    data-iddokumen="<?= $d['id_dokumen'] ?>"
                                    data-status="1"
                                    title="Terima Dokumen">
                                    <i class="fas fa-check"></i>
                                  </button>

                                  <button class="btn btn-sm btn-danger verif-btn"
                                  data-idupload="<?= $d['id_upload'] ?>"
                                  data-iddokumen="<?= $d['id_dokumen'] ?>"
                                  data-status="2"
                                  title="Tolak Dokumen">
                                  <i class="fas fa-times"></i>
                                </button>
                              <?php endif; ?>

                              <!-- Form Upload (muncul untuk semua role: SKPD + Admin) -->
                              <?php if ($d['status'] == '2' || !$d['nama_file'] || can_verify()): ?>
                                <form class="uploadForm d-inline-flex align-items-center justify-content-center mt-1" enctype="multipart/form-data">
                                  <input type="hidden" name="id_dokumen" value="<?= $d['id_dokumen']; ?>">
                                  <input type="hidden" name="id_opd" value="<?= $d['id_opd']; ?>">

                                  <div class="position-relative me-2">
                                    <input type="file" name="nama_file"
                                    accept=".pdf,.jpg,.png"
                                    class="form-control form-control-sm file-input"
                                    style="width:180px; opacity:0; position:absolute; z-index:2; cursor:pointer;"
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
                            <?php endif; ?>
                          </td>
                        </tr>
                        <?php
                      endforeach;
                    else: ?>
                      <tr>
                        <td colspan="5" class="text-center text-muted">Belum ada dokumen pendukung.</td>
                      </tr>
                    <?php endif; ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endforeach; ?>
</div>
<hr>
<?php endforeach; ?>
</div>
</div>
</div>
<?php $i++; endforeach; ?>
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

<?php else: ?>
  <div class="alert alert-warning text-center">
    Tidak ada data untuk area ini.
  </div>
<?php endif; ?>

<!-- Modal Preview File -->
<div class="modal fade" id="previewModal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-xl modal-dialog-centered" role="document" style="max-width: 95%; height: 95%;">
    <div class="modal-content" style="height: 95vh;">
      <div class="modal-header bg-primary text-white">
        <h6 class="modal-title"><i class="fas fa-file-pdf"></i> Preview Dokumen</h6>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body text-center">
        <!-- <iframe id="filePreviewFrame"
        src=""
        width="100%"
        height="calc(95vh - 100px)"
        style="border:none; border-radius: 6px;">
      </iframe> -->
      <iframe id="filePreviewFrame" src="" width="100%" height="100%" style="border:none;"></iframe>

      <div id="fileDownloadFallback" class="mt-3" style="display:none;">
        <a id="fileDownloadLink" href="#" class="btn btn-outline-primary" target="_blank">
          <i class="fas fa-download"></i> Download File
        </a>
      </div>
    </div>
  </div>
</div>
</div>


<div class="modal fade" id="modalCatatan" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-info text-white">
        <h6 class="modal-title"><i class="fas fa-sticky-note"></i> Catatan & Rekomendasi</h6>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <div class="card border-light">
          <div class="table-responsive" id="catatanContent">
            <table class="table table-bordered table-striped">
              <thead class="thead-light">
                <tr>
                  <th width="10%">#</th>
                  <th>Catatan</th>
                  <th>Rekomendasi</th>
                  <th>Tanggal</th>
                </tr>
              </thead>
              <tbody></tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


