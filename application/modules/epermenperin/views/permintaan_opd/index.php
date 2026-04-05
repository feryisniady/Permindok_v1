<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="section-body">
  <div class="card">
    <div class="card-header">
      <h4><?= htmlspecialchars($title ?? 'List Permintaan Dokumen (OPD)') ?></h4>
    </div>
    <div class="card-body table-responsive">
      <table class="table table-bordered table-hover" id="tblPermintaan" style="width:100%">
        <thead>
          <tr class="text-center">
            <th width="40">No</th>
            <th>Judul</th>
            <th width="80">Tahun</th>
            <th width="130">Tanggal Permintaan</th>
            <th width="130">Deadline</th>
            <th width="120">Status</th>
            <th width="220">Progress</th>
            <th width="100">Aksi</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>
  </div>
</div>

<script src="<?= base_url('dist/assets/js/epermenperin/permintaan_opd.js') ?>"></script>
