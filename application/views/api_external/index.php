<style type="text/css">
  #jsonPreviewContentExternal {
    white-space: pre-wrap;
    word-break: break-word;
    max-height: 70vh;
    overflow-y: auto;
    background-color: #1e1e1e;
    color: #ffffff;
    padding: 10px;
    font-family: monospace;
    border-radius: 4px;
  }

</style>

<div class="section-body">
  <div class="card">
    <div class="card-header">
      <h4>Manajemen API Eksternal</h4>
      <div class="card-header-action">
        <button class="btn btn-primary" id="btn-tambah-endpoint">
          <i class="fa fa-plus"></i> Tambah Endpoint
        </button>
      </div>
    </div>
    <div class="card-body table-responsive">
      <table class="table table-bordered" id="table-endpoint-external" width="100%">
        <thead>
          <tr class="text-center">
            <th>No</th>
            <th>Nama</th>
            <th>Deskripsi</th>
            <th>URL Sumber</th>
            <th>Token</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal Tambah/Edit Endpoint -->
<div class="modal fade" id="modalEndpoint" tabindex="-1">
  <div class="modal-dialog">
    <form id="form-endpoint" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Form Endpoint Eksternal</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="id" id="id">
        <div class="form-group">
          <label>Nama</label>
          <input type="text" name="nama_endpoint" id="nama_endpoint" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Deskripsi</label>
          <textarea name="deskripsi" id="deskripsi" class="form-control"></textarea>
        </div>
        <div class="form-group">
          <label>URL API Sumber</label>
          <input type="text" name="source_url" id="source_url" class="form-control" required>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-success" type="submit">Simpan</button>
        <button class="btn btn-danger" data-dismiss="modal">Batal</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Pengaturan Field -->
<div class="modal fade" id="modalFieldManager" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <form id="formFieldManagerExternal" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Pengaturan Field Endpoint</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="id" id="id_field">
        <div class="table-responsive">
          <table class="table table-bordered table-sm">
            <thead>
              <tr>
                <th class="text-center">Nama Field</th>
                <th class="text-center">
                  <input type="checkbox" id="selectAllFields"> Publish..?
                </th>
              </tr>
            </thead>
            <tbody id="field_checklist_container">
              <!-- Diisi oleh JS -->
            </tbody>
          </table>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-success" type="submit">Simpan</button>
        <button class="btn btn-danger" data-dismiss="modal">Tutup</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Preview JSON -->
<div class="modal fade" id="modalPreviewJsonExternal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Preview Output JSON</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <pre id="jsonPreviewContentExternal" style="white-space: pre-wrap; word-break: break-word; max-height: 70vh; overflow-y: auto; background-color: #1e1e1e; color: #fff; padding: 10px; font-family: monospace;"></pre>
      </div>
      <div class="modal-footer">
        <button class="btn btn-danger" data-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>


