<div class="modal fade" id="modalForm" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <form id="formDokumen">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title" id="modalTitle">Form Master Dokumen</h5>
          <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
        </div>

        <div class="modal-body">
          <input type="hidden" name="id_dokumen" id="id_dokumen">

          <div class="form-row">
            <div class="form-group col-md-3">
              <label>No Urut</label>
              <input type="number" class="form-control" name="no_urut" id="no_urut" value="0">
              <small class="text-muted">Untuk urutan tampil</small>
            </div>

            <div class="form-group col-md-3">
              <label>Tipe Data</label>
              <select class="form-control" name="tipe_data" id="tipe_data">
                <option value="PDF">PDF</option>
                <option value="EXCEL">EXCEL</option>
                <option value="WORD">WORD</option>
                <option value="GAMBAR">GAMBAR</option>
                <option value="LAINNYA">LAINNYA</option>
              </select>
            </div>

            <div class="form-group col-md-3">
              <label>Template Type</label>
              <select class="form-control" name="contoh_format_type" id="contoh_format_type">
                <option value="URL">URL</option>
                <option value="NEXTCLOUD">NEXTCLOUD</option>
                <option value="UPLOAD">UPLOAD</option>
              </select>
              <small class="text-muted">Jika NEXTCLOUD, upload via tombol Upload</small>
            </div>

            <div class="form-group col-md-3">
              <label>Status</label>
              <select class="form-control" name="is_active" id="is_active">
                <option value="1">Aktif</option>
                <option value="0">Nonaktif</option>
              </select>
            </div>
          </div>

          <div class="form-group">
            <label>Nama Dokumen</label>
            <input type="text" class="form-control" name="nama_dokumen" id="nama_dokumen" placeholder="Contoh: LRA Tahun 2025">
          </div>

          <div class="form-group">
            <label>Deskripsi</label>
            <textarea class="form-control" name="deskripsi" id="deskripsi" rows="3"></textarea>
          </div>

          <div class="form-group">
            <label>Contoh Format URL (opsional)</label>
            <input type="text" class="form-control" name="contoh_format_url" id="contoh_format_url" placeholder="https://...">
            <small class="text-muted">Kalau BPK ngasih link template eksternal, taruh di sini. Kalau upload ke Nextcloud, ini boleh kosong.</small>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
          <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>
