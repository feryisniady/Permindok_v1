<form id="formPkpt">
  <div class="modal-header">
    <h5 class="modal-title"><?= $row ? 'Edit' : 'Tambah' ?> PKPT</h5>
  </div>
  <div class="modal-body">
    <input type="hidden" name="id" value="<?= $row->id ?? '' ?>">
    <div class="form-group">
      <label>Tahun</label>
      <input type="number" name="tahun" class="form-control" value="<?= $row->tahun ?? date('Y') ?>" required>
    </div>
    <div class="form-group">
      <label>Nomor PKPT</label>
      <input type="text" name="nomor_pkpt" class="form-control" value="<?= $row->nomor_pkpt ?? '' ?>" required>
    </div>
  </div>
  <div class="modal-footer">
    <button type="submit" class="btn btn-primary">Simpan</button>
    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
  </div>
</form>
