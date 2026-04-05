<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="section-body">
  <div class="card">
    <div class="card-header">
      <h4><?= htmlspecialchars($title ?? 'Monitoring Dokumen') ?></h4>
    </div>

    <div class="card-body table-responsive">
      <table class="table table-bordered table-hover" id="tblDokumen" style="width:100%">
        <thead>
          <tr class="text-center">
            <th width="40">No</th>
            <th>Nama Dokumen</th>
            <th width="360">Info (Total Dok/SKPD)</th>
            <th width="120">Aksi</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
      <small class="text-muted">
        * Urut otomatis dari progress tertinggi.
      </small>
    </div>
  </div>
</div>

<script src="<?= base_url('dist/assets/js/epermenperin/tim_bpk.js') ?>"></script>
