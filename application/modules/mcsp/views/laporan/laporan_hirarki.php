<section class="section">
  <div class="card">
    <div class="card-body">
      <div class="mb-2">
        <div class="d-flex align-items-center gap-2">
          <h6 class="text-uppercase mb-0 text-muted">Dashboard</h6>
          <div style="height:1px;background:#00b894;flex:1;"></div>
        </div>
        <h3 class="fw-bold mt-2">
          <img src="<?= base_url('dist/assets/img/logo/trunojoyo.png');?>" width="28" class="me-2">
          <?= $title;?>
        </h3>
      </div>
    </div>
  </div>

  <!-- Summary -->
  <div class="row mb-3">
    <div class="col-md-3">
      <div class="card card-summary">
        <div class="card-body text-center">
          <div>Total Dokumen</div>
          <h5 id="sumTotal">0</h5>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card card-summary">
        <div class="card-body text-center">
          <div>Sudah Upload</div>
          <h5 id="sumSudah">0</h5>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card card-summary">
        <div class="card-body text-center">
          <div>Belum Upload</div>
          <h5 id="sumBelum">0</h5>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card card-summary">
        <div class="card-body text-center">
          <div>Capaian</div>
          <h5 id="sumPersen">0%</h5>
        </div>
      </div>
    </div>
  </div>

  <div class="card mb-3">
    <div class="card-body">
      <div class="form-row">
        <div class="form-group col-md-2">
          <label>Tahun</label>
          <input type="number" id="tahun" class="form-control" value="<?= $tahun; ?>">
        </div>
        <div class="form-group col-md-2">
          <label>SKPD</label>
          <select id="id_skpd" class="form-control select2">
            <option value="">Semua SKPD</option>
            <?php foreach ($list_skpd as $s): ?>
              <option value="<?= $s['id_skpd'] ?>"><?= $s['nm_skpd'] ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group col-md-2">
          <label>Nama Area</label>
          <select id="id_area" class="form-control select2">
            <option value="">Semua Area</option>
            <?php foreach ($list_area as $a): ?>
              <option value="<?= $a['id_area'] ?>"><?= $a['nama_area'] ?></option>
            <?php endforeach ?>
          </select>
        </div>

        <div class="form-group col-md-2">
          <label>Status Dokumen</label>
          <select id="status" class="form-control">
            <option value="all">Semua</option>
            <option value="belum">Belum Upload</option>
            <option value="sudah">Sudah Upload</option>
            <!-- Tambahan -->
            <option value="sudah_verif">Sudah Diverifikasi</option>
            <option value="belum_verif">Belum Diverifikasi</option>
            <option value="ditolak">Ditolak</option>
            <option value="diterima">Diterima</option>
          </select>
        </div>
        <div class="form-group col-md-2">
          <label>&nbsp;</label>
          <button id="btnFilter" class="btn btn-primary btn-block">Terapkan Filter</button>
        </div>
        <!-- <div class="form-group col-md-2">
          <label>&nbsp;</label>
          <a id="btnPdf" class="btn btn-danger btn-block" target="_blank" href="#">
            <i class="fa fa-file-pdf"></i> Export Hirarki PDF
          </a>
        </div> -->
        <div class="form-group col-md-2">
          <label>&nbsp;</label>
          <button id="btnExportTabel" class="btn btn-warning btn-block">
            <i class="fas fa-table"></i> Export PDF Tabel
          </button>
        </div>
      </div>
    </div>
  </div>
</section>