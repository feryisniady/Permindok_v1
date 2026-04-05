<div class="card shadow-sm">
  <div class="card-header">
    <i class="fa fa-bars">
      <strong> Filter Rekap MCSP KPK Per Tanggal</strong>
    </i>
  </div>
  <div class="card-body">
    <div class="row mb-3">
      <div class="col-md-4">
        <input type="text" id="filter_range" class="form-control daterange" placeholder="Pilih Rentang Tanggal">
      </div>

      <div class="col-md-4">
        <select id="filter_jenis_area" class="form-control select2">
          <option value="">Semua Area</option>
          <?php foreach ($area_list as $a): ?>
            <option value="<?= $a['id_area']; ?>"><?= $a['nama_area']; ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-3">
        <button id="filterBtn" class="btn btn-primary w-100 mb-2">
          <i class="fas fa-filter"></i> Terapkan Filter
        </button>
        <button id="exportPdfBtn" class="btn btn-danger w-100">
          <i class="fas fa-file-pdf"></i> Export PDF
        </button>
      </div>

    </div>

    <div id="rekap_result" class="table-responsive"></div>
  </div>
</div>
