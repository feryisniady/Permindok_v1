<div class="section-body">
  <div class="card">
    <div class="card-header">
      <h4><?= $title; ?></h4>
      <div class="card-header-action">
        <button class="btn btn-primary mb-3" data-toggle="modal" data-target="#modalSekolah">
          <i class="fas fa-plus"></i> Tambah Sekolah
        </button>
      </div>
    </div>

    <div class="card-body table-responsive">
      <table class="table table-bordered table-hover" style="width:100%" id="sekolahTable">
        <thead>
          <tr class="text-center">
            <th>No</th>
            <th>Nama Sekolah</th>
            <th>Alamat</th>
            <th>Status</th>
            <th>AKSI</th>
          </tr>
        </thead>
      </table>
    </div>
  </div>
</div>


<!-- Modal Tambah/Edit -->
<div class="modal fade" id="modalSekolah" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <form id="formTambahSekolah">
        <div class="modal-header">
          <h5 class="modal-title">Form User</h5>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id_sekolah" id="edit_id_sekolah">
          <div class="form-group">
            <label>Nama Sekolah</label>
            <input type="text" name="nm_sekolah" class="form-control" id="nm_sekolah">
          </div>
          <div class="form-group">
            <label>Alamat Sekolah</label>
            <input type="text" name="alamat" class="form-control" id="alamat">
          </div>
          <div class="form-group">
            <label>Status</label>
            <select name="status" class="form-control" id="status">
              <option value="Negeri">Negeri</option>
              <option value="Swasta">Swasta</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success" id="btnSimpan">Simpan</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        </div>
      </form>
    </div>
  </div>
</div>


