<div class="section-body">
  <div class="card">
    <div class="card-header">
      <h4><?= $title; ?></h4>
      <div class="card-header-action">
        <button class="btn btn-primary mb-4" data-toggle="modal" data-target="#modalGroup">
          <i class="fa fa-plus"></i> Tambah Group Menu
        </button>
      </div>
    </div>
    <div class="card-body table-responsive">
      <table class="table table-bordered table-hover" style="width:100%" id="groupTable">
        <thead>
          <tr class="text-center">
            <th>No</th>
            <th>Nama Group</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
        </tbody>
      </table>
    </div>
  </div>
</div>



<!-- Modal Tambah -->
<div class="modal fade" id="modalGroup" tabindex="-1" role="dialog" aria-labelledby="modalMenuLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="formTambahGroup">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Group Menu</h5>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label>Nama Group Menu</label>
            <input type="text" name="nama_group" id="nama_group" class="form-control">
          </div>
          
        </div>
        <div class="modal-footer">
          <button type="submit" id="btnSimpan" class="btn btn-primary">Simpan</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalGroupEdit" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="formEditGroup">
        <div class="modal-header">
          <h5 class="modal-title">Edit Menu</h5>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id_group" id="edit_id_group">
          <div class="form-group">
            <label>Nama Group Menu</label>
            <input type="text" class="form-control" name="nama_group" id="edit_nama_group">
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Update</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
        </div>
      </form>
    </div>
  </div>
</div>

