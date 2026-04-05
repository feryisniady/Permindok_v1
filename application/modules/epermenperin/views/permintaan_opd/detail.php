<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="section-body">
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-start">
      <div>
        <h4><?= htmlspecialchars($title ?? 'Pemenuhan Dokumen') ?></h4>
        <div class="text-muted small">
          <div><b>Kode</b>: <?= htmlspecialchars($permintaan['kode_permintaan'] ?? '-') ?></div>
          <div><b>Judul</b>: <?= htmlspecialchars($permintaan['judul'] ?? '-') ?></div>
          <div><b>Tahun</b>: <?= htmlspecialchars($permintaan['tahun'] ?? '-') ?></div>
          <div><b>Deadline</b>: <?= htmlspecialchars($permintaan['tgl_deadline'] ?? '-') ?></div>
          <div><b>Status</b>: <?= htmlspecialchars($permintaan['status'] ?? '-') ?></div>
        </div>
      </div>

      <a href="<?= base_url('epermenperin/permintaan_opd') ?>" class="btn btn-light">
        <i class="fa fa-arrow-left"></i> Kembali
      </a>
    </div>

    <div class="card-body table-responsive">
      <table class="table table-bordered table-hover" id="tblPemenuhan" style="width:100%">
        <thead>
          <tr class="text-center">
            <th width="40">No</th>
            <th>Dokumen</th>
            <th width="120">Status</th>
            <th width="160">Terakhir Submit</th>
            <th width="180">Aksi</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>

      <small class="text-muted">
        * Tombol Upload hanya muncul jika role OPD punya izin <b>tambah</b> pada menu ini.
      </small>
    </div>
  </div>
</div>

<!-- Modal Upload -->
<div class="modal fade" id="modalUpload" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Upload Dokumen</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <form id="formUpload" enctype="multipart/form-data">
        <div class="modal-body">
          <input type="hidden" name="id_pemenuhan" id="up_id_pemenuhan">

          <div class="form-group">
            <label>File (boleh multiple)</label>
            <input type="file" name="files[]" id="up_files" class="form-control" multiple required>
            <small class="text-muted" id="allowedInfo">Allowed: -</small>

            <div class="custom-control custom-checkbox mt-2">
              <input type="checkbox" class="custom-control-input" id="up_is_susulan" name="is_susulan" value="1">
              <label class="custom-control-label" for="up_is_susulan">Tandai sebagai Susulan</label>
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">
            <i class="fa fa-upload"></i> Upload
          </button>
        </div>
      </form>

    </div>
  </div>
</div>

<!-- Modal Files -->
<div class="modal fade" id="modalFiles" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header bg-info text-white">
        <h5 class="modal-title">Daftar File Terupload</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">
        <div class="table-responsive">
          <table class="table table-bordered" id="tblFiles" style="width:100%">
            <thead>
              <tr class="text-center">
                <th width="40">No</th>
                <th>Nama File</th>
                <th width="90">Ext</th>
                <th width="140">Ukuran</th>
                <th width="170">Uploaded</th>
                <th width="170">Status</th>
                <th width="110">Lihat File</th>
                <th width="110">Hapus File</th>
              </tr>
            </thead>
            <tbody></tbody>
          </table>
        </div>
        <div id="filesEmpty" class="text-muted" style="display:none;">Belum ada file.</div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<script>
  window.PERMINTAAN_ID = <?= (int)$id_permintaan ?>;
</script>
<script src="<?= base_url('dist/assets/js/epermenperin/permintaan_pemenuhan.js') ?>"></script>
