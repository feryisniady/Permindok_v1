<div class="section">
  <div class="section-header">
    <h1>Nextcloud - File</h1>
  </div>

  <div class="section-body">
    <div class="row">

      <div class="col-12 col-md-5">
        <div class="card">
          <div class="card-header">
            <h4>Tambah Folder</h4>
          </div>
          <div class="card-body">
            <div class="form-group">
              <label>Nama Folder</label>
              <input type="text" id="folderName" class="form-control" placeholder="Contoh: LHKPN/2026/KABUPATEN SAMPANG">
              <small class="text-muted">
                Tips: kamu boleh pakai path bertingkat, contoh <b>2026/KABUPATEN SAMPANG/NIP</b>.
              </small>
            </div>

            <button class="btn btn-primary" id="btnCreateFolder">
              <i class="fas fa-folder-plus"></i> Create Folder
            </button>

            <button class="btn btn-outline-secondary ml-2" id="btnRefreshFolders">
              <i class="fas fa-sync"></i> Refresh
            </button>

            <div class="mt-3" id="msgBox" style="display:none;"></div>
          </div>
        </div>
      </div>

      <div class="col-12 col-md-7">
        <div class="card">
          <div class="card-header d-flex justify-content-between align-items-center">
            <h4>Daftar Folder (Depth: 1)</h4>
            <span class="badge badge-info" id="folderCount">0</span>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-striped table-sm" id="tblFolders">
                <thead>
                  <tr>
                    <th style="width:60px;">No</th>
                    <th>Nama Folder</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td colspan="2" class="text-muted">
                      Klik Refresh untuk memuat folder.</td></tr>
                  </tbody>
                </table>
              </div>

              <div class="alert alert-light mt-3">
                <b>Catatan:</b> daftar folder bergantung ke fungsi <code>get_folders()</code> kamu.
                Pastikan URL PROPFIND-nya benar (mengarah ke root folder user kamu).
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
