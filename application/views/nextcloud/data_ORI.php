<div class="section">
  <div class="section-header">
    <h1>Storage LHKPN</h1>
    <div class="section-header-breadcrumb">
      <div class="breadcrumb-item active">Nextcloud</div>
      <div class="breadcrumb-item">File Manager</div>
    </div>
  </div>

  <div class="section-body">
    <div class="row">

      <!-- LEFT: FOLDER -->
      <div class="col-12 col-lg-5">
        <div class="card">
          <div class="card-header">
            <h4>Folder</h4>
            <div class="card-header-action">
              <button class="btn btn-outline-secondary btn-sm" id="btnRefreshFolders">
                <i class="fas fa-sync"></i> Refresh
              </button>
            </div>
          </div>

          <div class="card-body">

            <div id="msgBox" class="alert" style="display:none;"></div>

            <!-- Create folder -->
            <div class="form-group">
              <label>Create Folder</label>
              <div class="input-group">
                <input type="text" id="folderName" class="form-control"
                placeholder="Contoh: 2026/INSPEKTORAT/NIP">
                <div class="input-group-append">
                  <button class="btn btn-primary" id="btnCreateFolder">
                    <i class="fas fa-folder-plus"></i> Buat
                  </button>
                </div>
              </div>
              <small class="text-muted">
                Gunakan path bertingkat untuk otomatis buat parent folder.
              </small>
            </div>

            <hr>

            <!-- Search + count -->
            <div class="d-flex justify-content-between align-items-center mb-2">
              <input type="text" class="form-control form-control-sm" id="txtSearchFolder"
              placeholder="Cari folder...">
              <span class="badge badge-info ml-2" id="folderCount">0</span>
            </div>

            <!-- Folder list -->
            <div class="table-responsive" style="max-height: 420px; overflow:auto;">
              <table class="table table-sm table-striped" id="tblFolders">
                <thead>
                  <tr>
                    <th style="width:60px;">No</th>
                    <th>Nama Folder</th>
                  </tr>
                </thead>
                <tbody>
                  <tr><td colspan="2" class="text-muted">Klik Refresh untuk memuat folder.</td></tr>
                </tbody>
              </table>
            </div>

            <div class="alert alert-light mt-3 mb-0">
              <b>Tips:</b> Klik nama folder untuk membuka isi file di panel kanan.
            </div>
          </div>
        </div>
      </div>

      <!-- RIGHT: UPLOAD + FILE LIST -->
      <div class="col-12 col-lg-7">
        <div class="card">
          <div class="card-header">
            <h4>Upload & File</h4>
          </div>

          <div class="card-body">

            <!-- Current folder -->
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
              <div>
                Folder aktif:
                <span class="badge badge-primary" id="currentFolderBadge">-</span>
                <input type="hidden" id="currentFolder" value="">
              </div>

              <div class="mt-2 mt-md-0">
                <button class="btn btn-outline-primary btn-sm" id="btnReloadFiles" disabled>
                  <i class="fas fa-redo"></i> Reload File
                </button>
              </div>
            </div>

            <div class="row">

              <!-- Upload box -->
              <div class="col-12 col-md-6">
                <div class="form-group">
                  <label>Pilih Folder untuk Upload</label>
                  <select class="form-control" id="ddlFolder">
                    <option value="">(Root LHKPN)</option>
                  </select>
                  <small class="text-muted">
                    Folder dropdown akan ikut terupdate dari daftar folder.
                  </small>
                </div>

                <div class="border rounded p-3 text-center" id="dropZone"
                style="cursor:pointer; min-height:140px;">
                <div class="mb-2">
                  <i class="fas fa-cloud-upload-alt fa-2x"></i>
                </div>
                <div><b>Drag & Drop</b> file ke sini</div>
                <div class="text-muted">atau klik untuk pilih file</div>
                <input type="file" id="fileInput" class="d-none" accept=".pdf,.jpg,.jpeg,.png">
              </div>

              <div class="mt-3">
                <button class="btn btn-success btn-block" id="btnUpload" disabled>
                  <i class="fas fa-upload"></i> Upload
                </button>
              </div>

              <div class="mt-3">
                <div class="progress" style="height: 18px;">
                  <div class="progress-bar" id="uploadProgress" role="progressbar" style="width:0%;">0%</div>
                </div>
                <small class="text-muted" id="uploadHint">Pilih file dulu.</small>
              </div>
            </div>

            <!-- File list -->
            <div class="col-12 col-md-6">
              <div class="alert alert-light">
                <b>Daftar File</b>
                <div class="text-muted small">Akan muncul setelah folder dibuka / upload sukses.</div>
              </div>

              <div id="fileBox" style="max-height:320px; overflow:auto;">
                <div class="text-muted">Belum ada folder yang dibuka.</div>
              </div>

            </div>

          </div><!-- row -->
        </div>
      </div>
    </div>
  </div>
</div>
</div>
