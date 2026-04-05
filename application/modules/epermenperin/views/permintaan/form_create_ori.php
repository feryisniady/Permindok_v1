<div class="section">
  <div class="section-header">
    <h1>Buat Permintaan Dokumen BPK</h1>
    <div class="section-header-breadcrumb">
      <div class="breadcrumb-item"><a href="<?= base_url('edokbpk'); ?>">eDokBPK</a></div>
      <div class="breadcrumb-item active">Buat Permintaan</div>
    </div>
  </div>

  <div class="section-body">
    <div class="row">

      <!-- LEFT -->
      <div class="col-12 col-lg-4">
        <div class="card">
          <div class="card-header">
            <h4>Data Permintaan</h4>
          </div>
          <div class="card-body">

            <div class="form-group">
              <label>Judul Permintaan</label>
              <input type="text" id="judul" class="form-control" placeholder="Contoh: Permintaan Dokumen BPK LRA 2025">
            </div>

            <div class="form-group">
              <label>Tahun Pemeriksaan</label>
              <input type="number" id="tahun" class="form-control" value="<?= date('Y'); ?>">
            </div>

            <div class="form-group">
              <label>Kategori</label>
              <select id="kategori" class="form-control">
                <option value="BPK_FINANCIAL">BPK Financial</option>
                <option value="BPK_NONFINANCIAL">BPK Non-Financial</option>
                <option value="INTERIM">Interim</option>
              </select>
            </div>

            <div class="form-group">
              <label>Deadline</label>
              <input type="date" id="tgl_deadline" class="form-control">
              <small class="text-muted">Opsional, kalau tidak diisi berarti tanpa batas.</small>
            </div>

            <div class="form-group">
              <label>Preview Folder Nextcloud</label>
              <input type="text" id="previewFolder" class="form-control" readonly>
              <small class="text-muted">
                Folder dibuat otomatis: <b>BPK/Tahun/Judul</b> lalu subfolder per dokumen & OPD.
              </small>
            </div>

            <div class="alert alert-light">
              <div>Dokumen dipilih: <b id="cntDok">0</b></div>
              <div>OPD dipilih: <b id="cntOpd">0</b></div>
              <div>Total matriks: <b id="cntMatrix">0</b></div>
            </div>

            <button class="btn btn-primary btn-block" id="btnSubmit">
              <i class="fas fa-folder-plus"></i> Buat Permintaan & Generate Folder
            </button>

          </div>
        </div>
      </div>

      <!-- RIGHT -->
      <div class="col-12 col-lg-8">
        <div class="card">
          <div class="card-header">
            <h4>Pilih Dokumen & OPD</h4>
          </div>
          <div class="card-body">

            <ul class="nav nav-pills mb-3" id="tabSelect" role="tablist">
              <li class="nav-item">
                <a class="nav-link active" id="tab-dok" data-toggle="pill" href="#dok" role="tab">
                  Dokumen
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link" id="tab-opd" data-toggle="pill" href="#opd" role="tab">
                  OPD
                </a>
              </li>
            </ul>

            <div class="tab-content">

              <!-- TAB DOKUMEN -->
              <div class="tab-pane fade show active" id="dok" role="tabpanel">
                <div class="table-responsive">
                  <table class="table table-striped table-sm" id="tblDokumen">
                    <thead>
                      <tr>
                        <th style="width:40px;"><input type="checkbox" id="chkAllDok"></th>
                        <th>Nama Dokumen</th>
                        <th style="width:120px;">Tipe Data</th>
                      </tr>
                    </thead>
                    <tbody>
                      <!-- render dari JS (via endpoint list dokumen) -->
                    </tbody>
                  </table>
                </div>
              </div>

              <!-- TAB OPD -->
              <div class="tab-pane fade" id="opd" role="tabpanel">
                <div class="table-responsive">
                  <table class="table table-striped table-sm" id="tblOpd">
                    <thead>
                      <tr>
                        <th style="width:40px;"><input type="checkbox" id="chkAllOpd"></th>
                        <th>Nama OPD</th>
                      </tr>
                    </thead>
                    <tbody>
                      <!-- render dari JS -->
                    </tbody>
                  </table>
                </div>
              </div>

            </div>

          </div>
        </div>
      </div>

    </div>
  </div>
</div>

