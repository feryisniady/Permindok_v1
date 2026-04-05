<div class="modal fade" id="modalArea" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form id="formArea">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Form Area MCSP</h5>
          <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id_area">
          <div class="form-group">
            <label>Kode Area</label>
            <input type="text" class="form-control" name="kode_area" required>
          </div>
          <div class="form-group">
            <label>Nama Area</label>
            <input type="text" class="form-control" name="nama_area" required>
          </div>
          <div class="form-group">
            <label>Tahun</label>
            <input type="number" class="form-control" name="tahun" value="<?= date('Y'); ?>" required>
          </div>
          <div class="form-group">
            <label>Status</label>
            <select class="form-control" name="status">
              <option value="Aktif">Aktif</option>
              <option value="Nonaktif">Nonaktif</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Simpan</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        </div>
      </div>
    </form>
  </div>
</div>
