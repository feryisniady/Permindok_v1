<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="section-body">
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-start">
      <div>
        <h4><?= htmlspecialchars($title ?? 'Detail Pemenuhan') ?></h4>
        <div class="text-muted small">
          <div><b>Dokumen</b>: <?= htmlspecialchars($dokumen['nama_dokumen'] ?? '-') ?></div>
          <div><b>Tipe Data</b>: <?= htmlspecialchars($dokumen['tipe_data'] ?? '-') ?></div>
        </div>
      </div>

      <a href="<?= base_url('epermenperin/tim_bpk') ?>" class="btn btn-light">
        <i class="fa fa-arrow-left"></i> Kembali
      </a>
    </div>

    <div class="card-body table-responsive">
      <table class="table table-bordered table-hover" id="tblDetail" style="width:100%">
        <thead>
          <tr class="text-center">
            <th width="40">No</th>
            <th>SKPD</th>
            <th>Nama File</th>
            <th width="70">Ext</th>
            <th width="110">Ukuran</th>
            <th width="170">Uploaded</th>
            <th width="110">Flag</th>
            <th width="120">Status</th>
            <th width="170">Aksi</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
      <small class="text-muted">
        * Open memakai <b>nc_public_url</b>. Tombol Files menampilkan histori file (termasuk susulan).
      </small>
    </div>
  </div>
</div>

<!-- Modal Files -->
<div class="modal fade" id="modalFiles" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header bg-info text-white">
        <h5 class="modal-title">Histori File</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body table-responsive">
        <table class="table table-bordered" id="tblFiles" style="width:100%">
          <thead>
            <tr class="text-center">
              <th width="40">No</th>
              <th>Nama File</th>
              <th width="80">Ext</th>
              <th width="120">Ukuran</th>
              <th width="170">Uploaded</th>
              <th width="110">Flag</th>
              <th width="110">Aksi</th>
            </tr>
          </thead>
          <tbody></tbody>
        </table>
        <div id="filesEmpty" class="text-muted" style="display:none;">Belum ada file.</div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<script>
  window.DOKUMEN_ID = <?= (int)$id_dokumen ?>;
</script>
<script src="<?= base_url('dist/assets/js/epermenperin/tim_bpk_detail.js') ?>"></script>
