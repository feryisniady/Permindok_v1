<div class="modal fade" id="modalVerifikasi" tabindex="-1" role="dialog"> 
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Verifikasi SPM</h5>
      </div>
      <div class="modal-body">
        <form id="formVerifikasiSPM">
          <input type="hidden" name="id_spm" id="verif_id_spm">
          <div class="form-group">
            <label>No. SPM</label>
            <input type="text" name="no_spm" id="v_no_spm" class="form-control" readonly>
          </div>
          <div class="form-group">
            <label>Tanggal SPM</label>
            <input type="text" name="tanggal_spm" id="v_tanggal_spm" class="form-control" readonly>
          </div>
          <div class="form-group">
            <label>Nilai SPM</label>
            <input type="text" name="nilai_spm" id="v_nilai_spm" class="form-control" readonly>
          </div>

          <div class="form-group">
            <label>Status Jurnal</label>
            <div class="card shadow-sm bottom-primary">
              <div class="card-header">
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" name="jurnal_tbp" id="jurnal_tbp">
                      <label class="form-check-label" for="jurnal_tbp">Jurnal TBP</label>
                    </div>
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" name="jurnal_sp2d" id="jurnal_sp2d">
                      <label class="form-check-label" for="jurnal_sp2d">Jurnal SP2D</label>
                    </div>
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" name="jurnal_pengembalian" id="jurnal_pengembalian">
                      <label class="form-check-label" for="jurnal_pengembalian">Pengembalian</label>
                    </div>
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" name="jurnal_umum" id="jurnal_umum">
                      <label class="form-check-label" for="jurnal_umum">Jurnal Umum</label>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" name="jurnal_tna" id="jurnal_tna">
                      <label class="form-check-label" for="jurnal_tna">Jurnal TNA</label>
                    </div>
                    <div class="form-check">
                      <input type="hidden" name="jurnal_penerimaan" value="0">
                      <input class="form-check-input" type="checkbox" name="jurnal_penerimaan" id="jurnal_penerimaan">
                      <label class="form-check-label" for="jurnal_penerimaan">Penerimaan</label>
                    </div>
                    <div class="form-check">
                      <input type="hidden" name="jurnal_setoran" value="0">
                      <input class="form-check-input" type="checkbox" name="jurnal_setoran" id="jurnal_setoran">
                      <label class="form-check-label" for="jurnal_setoran">Setoran</label>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="form-group mt-3 mb-3" id="catatan_container" style="display: none;">
            <label>Catatan Verifikasi</label>
            <textarea name="catatan_verifikasi" id="catatan_verifikasi" class="form-control" rows="10"></textarea>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-success">Validasi</button>
            <button type="button" class="btn btn-danger" id="btn-tolak">✖ Tolak</button>
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Modal Perbaikan SPM oleh SKPD -->
<div class="modal fade" id="modalPerbaikanSPM" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Perbaiki Pengajuan SPM</h5>
      </div>
      <div class="modal-body">
        <form id="formPerbaikanSPM">
          <input type="hidden" name="id_spm" id="edit_id_spm">
          <div class="form-group">
            <label>No. SPM</label>
            <input type="text" name="no_spm" id="edit_no_spm" class="form-control">
          </div>
          <div class="form-group">
            <label>Tanggal SPM</label>
            <input type="text" name="tanggal_spm" id="edit_tanggal_spm" class="form-control">
          </div>
          <div class="form-group">
            <label>Nilai SPM</label>
            <input type="text" name="nilai_spm" id="edit_nilai_spm" class="form-control">
          </div>


          <div class="form-group">
            <label>Status Jurnal</label>
            <div class="card shadow-sm bottom-primary">
              <div class="card-header">
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" name="jurnal_tbp" id="edit_jurnal_tbp" disabled>
                      <label class="form-check-label" for="edit_jurnal_tbp">Jurnal TBP</label>
                    </div>
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" name="jurnal_sp2d" id="edit_jurnal_sp2d" disabled>
                      <label class="form-check-label" for="edit_jurnal_sp2d">Jurnal SP2D</label>
                    </div>
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" name="jurnal_pengembalian" id="edit_jurnal_pengembalian" disabled>
                      <label class="form-check-label" for="edit_jurnal_pengembalian">Pengembalian</label>
                    </div>
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" name="jurnal_umum" id="edit_jurnal_umum" disabled>
                      <label class="form-check-label" for="edit_jurnal_umum">Jurnal Umum</label>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" name="jurnal_tna" id="edit_jurnal_tna" disabled>
                      <label class="form-check-label" for="edit_jurnal_tna">Jurnal TNA</label>
                    </div>
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" name="jurnal_penerimaan" id="edit_jurnal_penerimaan" disabled>
                      <label class="form-check-label" for="edit_jurnal_penerimaan">Penerimaan</label>
                    </div>
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" name="jurnal_setoran" id="edit_jurnal_setoran" disabled>
                      <label class="form-check-label" for="edit_jurnal_setoran">Setoran</label>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="form-group">
            <label>Catatan dari BPPKAD</label>
            <div class="alert alert-warning" id="catatan_ditolak">Silakan isi perbaikan sesuai catatan yang telah diberikan oleh BPPKAD.</div>
          </div>

          <div class="modal-footer">
            <button type="submit" class="btn btn-primary">Simpan & Kirim Ulang</button>
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
          </div>
        </form>

      </div>

    </div>
  </div>
</div>
