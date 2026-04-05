<style type="text/css">
  #jsonPreviewContent {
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
      <h4><?= $title; ?></h4>
      <div class="card-header-action">
        <button class="btn btn-primary mb-4" id="btn-tambah-endpoint">
          <i class="fa fa-plus"></i> Tambah Endpoint
        </button>
      </div>
    </div>
    <div class="card-body table-responsive">
      <table class="table table-bordered" style="width:100%" id="table-endpoint">
        <thead>
          <tr class="text-center">
            <th>No</th>
            <th>Nama</th>
            <th>Deskripsi</th>
            <th>Nama Tabel</th>
            <th>Token</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>
  </div>
</div>



<!-- Modal Tambah/Edit -->
<div class="modal fade" id="modalEndpoint" tabindex="-1">
  <div class="modal-dialog">
    <form id="form-endpoint" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Form Endpoint</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="id" id="id">
        <div class="mb-2">
          <label>Nama</label>
          <input type="text" name="nama_endpoint" id="nama_endpoint" class="form-control" required>
        </div>
        <div class="mb-2">
          <label>Deskripsi</label>
          <textarea name="deskripsi" id="deskripsi" class="form-control"></textarea>
        </div>
        <div class="mb-2">
          <label>Nama Tabel</label>
          <input type="text" name="source_table" id="source_table" class="form-control" required>
        </div>
      </div>
      <div class="modal-footer">
        <input type="text" id="tempApiUrl" style="opacity:0;position:absolute;left:-9999px;">
        <button class="btn btn-success" type="submit">Simpan</button>
        <button type="button" class="btn btn-danger" data-dismiss="modal">Batal</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Field Manager -->
<div class="modal fade" id="modalFieldManager" tabindex="-1">
  <div class="modal-dialog">
    <form id="formFieldManager" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Pilih Field yang Dipublish</h5>
      </div>
      <div class="modal-body">
        <input type="hidden" name="id_endpoint" id="field_id_endpoint">
        <div class="table-responsive">
          <table class="table table-bordered table-sm">
            <thead class="table-light">
              <tr>
                <th class="text-center">Nama Field</th>
                <th class="text-center">
                  <input type="checkbox" id="selectAllFields"> Publish..?
                </th>
              </tr>
            </thead>
            <tbody id="table-field-body"></tbody>
          </table>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary" type="submit">Simpan</button>
        <button class="btn btn-secondary" data-dismiss="modal">Batal</button>
      </div>
    </form>
  </div>
</div>
<!-- Modal Preview JSON -->
<div class="modal fade" id="modalPreviewJson" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Preview Output JSON</h5>
        <button type="button" class="btn-close" data-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <pre id="jsonPreviewContent"
        style="white-space: pre-wrap; font-family: monospace; background: #1e1e1e; color: #fff; padding: 15px; border-radius: 5px; max-height: 60vh; overflow-y: auto;"></pre>
      </div>
      <div class="modal-footer">
        <button class="btn btn-outline-light btn-primary" onclick="navigator.clipboard.writeText($('#jsonPreviewContent').text())">Copy</button>
        <button class="btn btn-danger" data-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>


