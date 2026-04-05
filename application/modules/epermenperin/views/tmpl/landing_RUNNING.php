<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<!-- ... header kamu tetap ... -->

<section id="infografis" class="features section">
    <div class="container">

        <!-- TITLE + FILTER TAHUN -->
        <div class="d-flex align-items-center gap-2 mb-2">
            <h5 class="fw-bold text-primary mb-0 text-uppercase">
            Rekap SKPD Per Tahun <span id="lblTahun"><?= date('Y') ?></span>
        </h5>
        <div style="height:1px;background:#00b894;flex:1;"></div>
        <select id="filterTahun" class="form-control" style="max-width:180px;">
            <option value="<?= date('Y') ?>"><?= date('Y') ?></option>
        </select>
    </div>

    <!-- SUMMARY CARDS -->
    <div class="row g-3 mb-4">
      <div class="col-md-2">
        <div class="card shadow-sm"><div class="card-body text-center">
          <h6>Total Dokumen</h6><h3 id="cTotal" class="text-primary">0</h3>
      </div></div>
  </div>
  <div class="col-md-2">
    <div class="card shadow-sm"><div class="card-body text-center">
      <h6>% Upload</h6><h3 id="cPctUpload" class="text-primary">0%</h3>
  </div></div>
</div>
<div class="col-md-2">
    <div class="card shadow-sm"><div class="card-body text-center">
      <h6>% Belum Upload</h6><h3 id="cPctBelum" class="text-success">0%</h3>
  </div></div>
</div>
<div class="col-md-3">
    <div class="card shadow-sm"><div class="card-body text-center">
      <h6>Total Upload</h6><h3 id="cUploaded" class="text-danger">0</h3>
  </div></div>
</div>
<div class="col-md-3">
    <div class="card shadow-sm"><div class="card-body text-center">
      <h6>Total Belum Upload</h6><h3 id="cBelum" class="text-info">0</h3>
  </div></div>
</div>
</div>

<!-- TABLE REKAP -->
<div class="card shadow-sm mb-5">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h4 style="margin:0;"><?= htmlspecialchars($title ?? 'Rekap Matriks Pemenuhan Dokumen') ?></h4>
    <div class="text-muted small">Urut otomatis progress tertinggi</div>
</div>
<div class="card-body table-responsive">
    <table class="table table-bordered table-hover" id="tblRekap" style="width:100%">
      <thead>
        <tr class="text-center">
          <th width="40">No</th>
          <th>Perangkat Daerah</th>
          <th width="160">Total Diminta</th>
          <th width="160">Terpenuhi</th>
          <th width="180">Sisa Belum</th>
          <th width="170">Progress</th>
      </tr>
  </thead>
  <tbody></tbody>
</table>
</div>
</div>

<!-- MONITORING UPLOAD -->
<div class="card shadow-sm">
  <div class="card-header d-flex justify-content-between align-items-center">
    <div>
      <h4 style="margin:0;">Monitoring Aktivitas Upload Tahun <span id="lblTahun2"><?= date('Y') ?></span></h4>
      <div class="text-muted small" id="monSummary">Monitoring upload ≤ 5 hari (seperti MCSP KPK)</div>
  </div>
</div>

<div class="card-body table-responsive">
    <table class="table table-bordered table-striped" id="tblMonitoring" style="width:100%">
      <thead class="table-light text-center align-middle">
        <tr>
          <th width="5%">No</th>
          <th>Nama SKPD</th>
          <th width="25%">Upload Terakhir</th>
          <th width="20%">Selisih Waktu</th>
          <th width="10%">Upload ≤ 5 Hari</th>
          <th width="15%">Status</th>
      </tr>
  </thead>
  <tbody></tbody>
</table>
</div>
</div>

</div>
</section>

<!-- MODAL DETAIL SISA -->
<div class="modal fade" id="modalSisa" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-xl" role="document">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Detail Dokumen Belum Terpenuhi - <span id="mNamaSkpd"></span></h5>
        <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
    </div>

    <div class="modal-body">
        <div class="table-responsive">
          <table class="table table-bordered" id="tblDetailSisa" style="width:100%">
            <thead>
              <tr class="text-center">
                <th width="40">No</th>
                <th width="140">Kode</th>
                <th>Judul Permintaan</th>
                <th width="80">Tahun</th>
                <th width="120">Deadline</th>
                <th>Dokumen</th>
                <th width="110">Tipe</th>
                <th width="110">Status</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>

<div id="sisaEmpty" class="text-muted" style="display:none;">Tidak ada sisa. (Sudah lengkap)</div>
</div>

<div class="modal-footer">
    <button type="button" class="btn btn-light" data-dismiss="modal">Tutup</button>
</div>
</div>
</div>
</div>

<script type="text/javascript">
  var baseURL = "<?= base_url(); ?>";
</script>
<script src="<?= base_url('dist/assets/js/epermenperin/rekap_matriks.js') ?>"></script>