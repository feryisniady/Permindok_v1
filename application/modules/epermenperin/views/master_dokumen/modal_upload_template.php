<div class="modal fade" id="modalUploadTemplate" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <form id="formUploadTemplate" enctype="multipart/form-data">
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title">Upload Template ke Nextcloud</h5>
          <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
        </div>

        <div class="modal-body">
          <input type="hidden" id="up_id_dokumen" name="id_dokumen">
          <div class="form-group">
            <label>Pilih File Template</label>
            <input type="file" class="form-control" name="file_template" id="file_template"
                   accept=".pdf,.doc,.docx,.xls,.xlsx" required>
            <small class="text-muted">Disarankan sesuai tipe data dokumen (PDF/EXCEL/WORD).</small>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
          <button type="submit" class="btn btn-success"><i class="fa fa-upload"></i> Upload</button>
        </div>
      </form>
    </div>
  </div>
</div>
