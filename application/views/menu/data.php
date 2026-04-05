<div class="section-body">
  <div class="card">
    <div class="card-header">
      <h4><?= $title; ?></h4>
      <div class="card-header-action">
        <button class="btn btn-primary mb-4" data-toggle="modal" data-target="#modalMenu">
          <i class="fa fa-plus"></i> Tambah Menu
        </button>
        <button id="refreshMenuCache" class="btn btn-warning mb-4">
          <i class="fa fa-sync-alt fw-bold"></i> Refresh Cache
        </button>

      </div>
    </div>
    <div class="card-body table-responsive">
      <table class="table table-bordered table-hover" style="width:100%" id="menuTable">
        <thead>
          <tr class="text-center">
            <th>No</th>
            <th>Nama Menu</th>
            <th>URL</th>
            <th>Icon</th>
            <th>Urutan Menu</th>
            <th>Status</th>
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
<div class="modal fade" id="modalMenu" tabindex="-1" role="dialog" aria-labelledby="modalMenuLabel">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="formTambahMenu">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Menu</h5>
        </div>
        <div class="modal-body">

          <div class="row form-group">
            <div class="col-md-6">
              <label>Nama Group</label>
              <select name="id_group" class="form-control select2" style="width: 100%;">
                <option value="">-- Pilih Group Menu --</option>
                <?php foreach ($groups as $group): ?>
                  <option value="<?= $group['id_group'] ?>"><?= $group['nama_group'] ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6">
              <label>Urutan Menu</label>
              <input type="text" name="urutan_menu" id="urutan_menu" class="form-control">
            </div>
          </div>

          <div class="form-group">
            <label>Nama Menu</label>
            <input type="text" name="nama_menu" id="nama_menu" class="form-control">
          </div>
          <div class="form-group">
            <label>URL</label>
            <input type="text" name="url" id="url" class="form-control">
          </div>
          <div class="form-group">
            <label>Icon</label>
            <input type="text" name="icon" id="icon" class="form-control">
          </div>
          <div class="form-group">
            <label>Status</label>
            <select name="status" id="status" class="form-control">
              <option value="1">Active</option>
              <option value="2">Non-Active</option>
            </select>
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
<div class="modal fade" id="modalMenuEdit" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="formEditMenu">
        <div class="modal-header">
          <h5 class="modal-title">Edit Menu</h5>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id_menu" id="edit_id_menu">

          <div class="row form-group">
            <div class="col-md-6">
              <label>Nama Group</label>
              <select name="id_group" class="form-control select2" id="edit_id_group" required>
                <option value="">-- Pilih Group Menu --</option>
                <?php foreach ($groups as $group): ?>
                  <option value="<?= $group['id_group'] ?>"><?= $group['nama_group'] ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6">
              <label>Urutan Menu</label>
              <input type="text" name="urutan" id="edit_urutan" class="form-control">
            </div>
          </div>
          <div class="form-group">
            <label>Nama Menu</label>
            <input type="text" class="form-control" name="nama_menu" id="edit_nama_menu">
          </div>
          <div class="form-group">
            <label>URL</label>
            <input type="text" class="form-control" name="url" id="edit_url" required>
          </div>
          <div class="form-group">
            <label>Icon</label>
            <input type="text" class="form-control" name="icon" id="edit_icon">
          </div>
          <div class="form-group">
            <label>Status</label>
            <select name="is_active" class="form-control" id="edit_is_active" style="width:100%">
              <option value="1">Active</option>
              <option value="2">Non-Active</option>
            </select>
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

