<style type="text/css">
  /* Badge path (breadcrumb) biar gak over */
  .nc-path-badge{
    max-width: 100%;
    display: inline-flex;
    align-items: center;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

/* Biar panel kanan tetap rapi */
.nc-path-wrap{
  display: flex;
  justify-content: flex-end;
  align-items: center;
  max-width: 100%;
}

</style>

<div class="section">
  <div class="section-header">
    <h1>Storage Nextcloud</h1>
    <div class="section-header-breadcrumb">
      <div class="breadcrumb-item active">Nextcloud</div>
      <div class="breadcrumb-item">File Manager</div>
    </div>
  </div>

  <div class="section-body">
    <div class="row">

      <!-- LEFT: Folder -->
      <div class="col-12 col-lg-5">
        <div class="card">
          <div class="card-header">
            <h4>Daftar Folder</h4>
            <div class="card-header-action">
              <button class="btn btn-light btn-sm" id="btnRefreshFolders">
                <i class="fas fa-sync"></i> Refresh
              </button>
            </div>
          </div>

          <div class="card-body">
            <div id="msgBox" style="display:none;"></div>

            <div class="form-group">
              <label>Create Folder</label>
              <div class="input-group">
                <input type="text" id="folderName" class="form-control" placeholder="Contoh: 2026/INSPEKTORAT">
                <div class="input-group-append">
                  <button class="btn btn-primary" id="btnCreateFolder">
                    <i class="fas fa-folder-plus"></i> Buat
                  </button>
                </div>
              </div>
              <small class="text-muted">Gunakan path bertingkat untuk otomatis buat parent folder.</small>
            </div>

            <div class="form-group mb-2">
              <input type="text" id="folderSearch" class="form-control" placeholder="Cari folder...">
            </div>

            <div class="d-flex justify-content-between align-items-center mb-2">
              <small class="text-muted">Daftar Folder (Depth: 1)</small>
              <span class="badge badge-info" id="folderCount">0</span>
            </div>

            <table class="table table-sm table-striped" id="tblFolders">
              <thead>
                <tr>
                  <th style="width:60px;">No</th>
                  <th>Nama Folder</th>
                  <th style="width:80px;" class="text-center">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <tr><td colspan="3" class="text-muted">Klik Refresh untuk memuat folder.</td></tr>
              </tbody>
            </table>


            <div class="alert alert-light mt-3 mb-0">
              <b>Tips :</b> Klik nama folder untuk membuka isi file di panel kanan.
            </div>
          </div>
        </div>
      </div>

      <!-- RIGHT: Files -->
      <div class="col-12 col-lg-7">
        <div class="card">
          <div class="card-header">
            <h4>Daftar Isi Folder</h4>
          </div>
          <div class="card-header">
            <div class="card-header-action">
              <span class="badge badge-primary" id="currentFolderBadge">ROOT</span>
            </div>
          </div>

          <div class="card-body">
            <div class="form-group">
              <label>Upload File (ke folder aktif)</label>
              <div class="custom-file">
                <!-- <input type="file" class="custom-file-input" id="fileUpload"> -->
                <input type="file" id="fileUpload" name="files[]" class="form-control" multiple>
                <small class="text-muted">Bisa pilih banyak file sekaligus (Ctrl/Shift).</small>
                <label class="custom-file-label" for="fileUpload">Pilih file...</label>
              </div>
              <small class="text-muted">Allowed : pdf/jpg/jpeg/png. Max 10MB.</small>
            </div>

            <button class="btn btn-success mb-3" id="btnUpload" disabled>
              <i class="fas fa-upload"></i> Upload ke Folder Aktif
            </button>

            <div class="form-group">
              <label>Tambah Subfolder (di folder aktif)</label>
              <div class="input-group">
                <input type="text" id="subfolderName" class="form-control" placeholder="Contoh: 2026 / Dokumen / Draft">
                <div class="input-group-append">
                  <button class="btn btn-primary" id="btnCreateSubfolder">
                    <i class="fas fa-folder-plus"></i> Tambah
                  </button>
                </div>
              </div>
              <small class="text-muted">Subfolder dibuat di dalam folder yang sedang dibuka.</small>
            </div>



            <table class="table table-sm table-striped" id="tblFiles">
              <thead>
                <tr>
                  <th>Nama</th>
                  <th style="width:90px;">Tipe</th>
                  <th style="width:110px;">Ukuran</th>
                  <th style="width:160px;">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <tr><td colspan="4" class="text-muted">Pilih folder untuk melihat isi.</td></tr>
              </tbody>
            </table>


            <div class="alert alert-light mt-3 mb-0">
              <b>Catatan :</b> Subfolder bisa diklik untuk masuk level berikutnya. Gunakan <b>..</b> untuk naik level.
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<!-- <script>
  const baseURL = "<?= base_url(); ?>";
</script>
<script src="<?= base_url('dist/assets/js/nextcloud/nc.js'); ?>"></script> -->
