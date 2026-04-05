<!-- Field Manager Modal -->
<div class="modal fade" id="modalFieldManager" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
    <div class="modal-content">
      <form id="formFieldManager">
        <div class="modal-header">
          <h5 class="modal-title">Pengaturan Field Publik</h5>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id_endpoint" id="field_id_endpoint">
          <p><strong>Tabel:</strong> <span id="field_table_name"></span></p>
          <div class="form-group" id="field_checklist_container">
            <!-- Dynamic Checkbox List -->
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Simpan Pengaturan</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        </div>
      </form>
    </div>
  </div>
</div>
