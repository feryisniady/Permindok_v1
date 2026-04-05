<!-- Modal Edit Pengguna -->
<div class="modal fade" id="modalEditPengguna" tabindex="-1" role="dialog" aria-labelledby="editPenggunaModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form id="formEditPengguna">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Pengguna</h5>
        </div>
        <div class="modal-body">

          <div class="form-group">
            <label for="edit_nama">Nama</label>
            <input type="text" class="form-control" name="nama" id="edit_nama" required>
          </div>

          <div class="form-group">
            <label for="edit_nip">NIP</label>
            <input type="text" class="form-control" name="nip" id="edit_nip" required>
          </div>

          <div class="form-group">
            <label for="edit_username">Username</label>
            <input type="text" class="form-control" name="username" id="edit_username" required>
          </div>

          <div class="form-group">
            <label for="edit_password">Password <small class="text-muted">(Kosongkan jika tidak ingin ganti)</small></label>
            <input type="password" class="form-control" name="password" id="edit_password">
          </div>
          <div class="form-group">
            <label for="edit_wa">Nomor WA</label>
            <input type="text" class="form-control" name="no_wa" id="edit_wa" required>
          </div>

          <div class="form-group">
            <label for="edit_id_roles">Role</label>
            <select class="form-control select2" name="id_roles" id="edit_id_roles" style="width: 100%;" required>
              <?php foreach ($roles as $r): ?>
                <option value="<?= $r['id_roles'] ?>"><?= $r['nama_role'] ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <input type="hidden" name="id_users" id="edit_id">
          <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
        </div>
      </div>
    </form>
  </div>
</div>
