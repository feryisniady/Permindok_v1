<div class="section-body">
  <div class="card">
    <div class="card-header">
      <h4><?= htmlspecialchars($title) ?></h4>
      <?php if (cek_akses('tambah')): ?>
        <div class="card-header-action">
          <button class="btn btn-primary" id="btnTambah"><i class="fa fa-plus"></i> Tambah</button>
        </div>  
      <?php endif ?>
      
    </div>



    <div class="card-body">
      <small class="text-muted">
        Template : tombol <b>View</b> aktif jika sudah ada URL/public link. Tombol <b>Upload</b> untuk upload template ke Nextcloud folder :
        <b><?= htmlspecialchars($template_root) ?></b>
      </small>
    </div>

    <div class="card-body table-responsive">
      <table class="table table-bordered" id="tableMasterDok" width="100%">
        <thead class="thead-light">
          <tr class="text-center">
            <th width="40">No</th>
            <th width="80">No Urut</th>
            <th>Nama Dokumen</th>
            <th width="120">Tipe</th>
            <th width="160">Jenis PPK</th>
            <th width="120">Template</th>
            <th width="100">Status</th>
            <th width="180">Aksi</th>
          </tr>
        </thead>
      </table>
    </div>
  </div>


  <!-- Modal CRUD -->
  <div class="modal fade" id="modalDok" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <form id="formDok">
          <div class="modal-header bg-primary text-white">
            <h5 class="modal-title" id="modalTitle">Tambah Dokumen</h5>
            <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
          </div>

          <div class="modal-body">
            <input type="hidden" name="id_dokumen" id="id_dokumen">

            <div class="form-row">
              <div class="form-group col-md-2">
                <label>No Urut</label>
                <input type="number" class="form-control" name="no_urut" id="no_urut" value="0">
              </div>
              <div class="form-group col-md-10">
                <label>Nama Dokumen</label>
                <input type="text" class="form-control" name="nama_dokumen" id="nama_dokumen">
              </div>
            </div>

            <div class="form-row">
              <div class="form-group col-md-4">
                <label>Tipe Data</label>
                <select class="form-control" name="tipe_data" id="tipe_data">
                  <?php foreach($tipe_data as $t): ?>
                    <option value="<?= $t ?>"><?= $t ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="form-group col-md-4">
                <label>Jenis PPK</label>
                <input type="text" class="form-control" name="jenis_ppk" id="jenis_ppk" placeholder="Bendahara Pengeluaran / dll">
              </div>
              <div class="form-group col-md-4">
                <label>Status</label>
                <select class="form-control" name="is_active" id="is_active">
                  <option value="1">Aktif</option>
                  <option value="0">Nonaktif</option>
                </select>
              </div>
            </div>

            <div class="form-row">
              <div class="form-group col-md-3">
                <label>Contoh Format</label>
                <select class="form-control" name="contoh_format_type" id="contoh_format_type">
                  <option value="URL">URL</option>
                  <option value="UPLOAD">UPLOAD (Nextcloud)</option>
                </select>
                <small class="text-muted">UPLOAD dipakai setelah kamu upload template.</small>
              </div>
              <div class="form-group col-md-9">
                <label>Contoh Format URL (jika pilih URL)</label>
                <input type="text" class="form-control" name="contoh_format_url" id="contoh_format_url" placeholder="https://...">
              </div>
            </div>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-light" data-dismiss="modal">Tutup</button>
            <button type="submit" class="btn btn-primary" id="btnSimpan">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Modal Upload Template -->
  <div class="modal fade" id="modalUpload" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <form id="formUpload" enctype="multipart/form-data">
          <div class="modal-header bg-primary text-white">
            <h5 class="modal-title">Upload Template (Nextcloud)</h5>
            <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
          </div>

          <div class="modal-body">
            <input type="hidden" id="up_id_dokumen" name="id_dokumen">
            <div class="form-group">
              <label>File Template</label>
              <input type="file" class="form-control" name="file" id="up_file" required>
              <small class="text-muted">
                File akan disimpan sebagai: <b>md_{id}.{ext}</b> di folder <b><?= htmlspecialchars($template_root) ?></b> (overwrite).
              </small>
            </div>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary">Upload</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
