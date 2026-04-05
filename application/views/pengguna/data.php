<div class="section-body">
  <div class="card">
    <div class="card-header">
      <h4><?= $title; ?></h4>
      <div class="card-header-action">
        <?php if (cek_akses('tambah')): ?>
          <button class="btn btn-primary mb-3" data-toggle="modal" data-target="#modalUser">
            <i class="fas fa-user-plus"></i> Tambah Pengguna
          </button>  
        <?php endif ?>
        
      </div>
    </div>

    <div class="card-body table-responsive">
      <table class="table table-bordered table-hover" style="width:100%" id="userTable">
        <thead>
          <tr class="text-center">
            <th>No</th>
            <th>NIP</th>
            <th>NAMA</th>
            <th>USERNAME</th>
            <th>No. WA</th>
            <th>AKSES ROLE</th>
            <th>STATUS</th>
            <th>AKSI</th>
          </tr>
        </thead>
      </table>
    </div>
  </div>
</div>


<!-- Modal Tambah/Edit -->
<div class="modal fade" id="modalUser" tabindex="-1" role="dialog">>
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form id="formTambahUser">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Pengguna</h5>
        </div>
        <div class="modal-body">
          <div class="row form-group">
            <div class="col-md-6 mb-3">
              <label>NIP</label>
              <input type="text" name="nip" class="form-control" id="nip">
            </div>
            <div class="col-md-6">
              <label>Nama</label>
              <input type="text" name="nama" class="form-control" id="nama">
            </div>
            
          </div>

          <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" class="form-control" id="username">
          </div>
          <div class="form-group">
            <label>No. WA</label>
            <input type="text" name="no_wa" class="form-control" id="no_wa">
          </div>
          <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control" id="password">
          </div>
          <div class="form-group">
            <label>Role</label>
            <select name="id_roles" class="form-control select2" id="id_roles">
              <?php foreach ($roles as $r): ?>
                <option value="<?= $r['id_roles'] ?>"><?= $r['nama_role'] ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Status</label>
            <select name="is_active" class="form-control">
              <option value="1">Aktif</option>
              <option value="0">Tidak Aktif</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success" id="btnSimpan">Simpan</button>
          <button type="button" class="btn btn-danger" data-dismiss="modal">Batal</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php $this->load->view('pengguna/modal_edit'); ?>

