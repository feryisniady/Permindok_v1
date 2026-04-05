<!-- Modal Edit Pengguna -->
<div class="modal fade" id="modalEditSKPD" tabindex="-1" role="dialog" aria-labelledby="editSKPDModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form id="formEditSKPD">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit SKPD</h5>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label for="edit_nm_skpd">Nama SKPD</label>
            <input type="text" class="form-control" name="nm_skpd" id="edit_nm_skpd" required>
          </div>
          <div class="form-group">
            <label for="edit_alamat_skpd">Alamat SKPD</label>
            <input type="text" class="form-control" name="alamat_skpd" id="edit_alamat_skpd" required>
          </div>
        </div>
        <div class="modal-footer">
          <input type="hidden" name="id_skpd" id="edit_id_skpd">
          <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
        </div>
      </div>
    </form>
  </div>
</div>
