<div class="section-body">
  <div class="card">
    <div class="card-header">
      <h4><?= $title; ?></h4>
      <div class="card-header-action">
        <!-- <button class="btn btn-primary mb-3" data-toggle="modal" data-target="#modalpesertaUjian">
          <i class="fas fa-user-plus"></i> Tambah Peserta Ujian
        </button> -->
        <button class="btn btn-sm btn-primary float-end" id="btnTambahPeserta">
          <i class="fa fa-plus"></i> Tambah Peserta
        </button>
      </div>
    </div>

    <div class="card-body table-responsive">
      <table class="table table-bordered table-hover" style="width:100%" id="pesertaUjian">
        <thead>
          <tr class="text-center">
            <th>No</th>
            <th>Nama Peserta</th>
            <th>Alamat </th>
            <th>Asal Sekolah</th>
            <th>No. WA</th>
            <th>Foto Peserta</th>
            <th>Aksi</th>
          </tr>
        </thead>
      </table>
    </div>
  </div>
</div>


<!-- Modal Tambah/Edit -->
<div class="modal fade" id="modalpesertaUjian" tabindex="-1" role="dialog">>
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <form id="formTambahPesertaUjian">
        <div class="modal-header">
          <h5 class="modal-title">Form Peserta Ujian</h5>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label>Nama Peserta</label>
            <input type="text" name="nama" class="form-control" id="nama">
          </div>
          <div class="form-group">
            <label>Alamat</label>
            <input type="text" name="alamat" class="form-control" id="alamat">
          </div>
          <div class="form-group">
            <label for="id_sekolah" class="form-label">Nama Sekolah</label>
            <select id="id_sekolah" class="form-control" name="id_sekolah">
              <option value=""></option>
              <?php foreach ($asal_sekolah as $s): ?>
                <option value="<?= $s['id_sekolah'] ?>"><?= $s['nm_sekolah']. " | ". $s['alamat'] ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>No. WA</label>
            <input type="text" name="no_wa" class="form-control" id="no_wa">
          </div>
          <div class="form-group">
            <label>Foto Peserta :</label>
            <input type="file" name="foto" class="form-control" accept="image/*">
            <div class="card-body">
              <div id="previewGambar" style="display: none;">
                <img id="gambarSaatIni" src="" class="img-thumbnail">
                <div class="form-check mt-2">
                  <input type="checkbox" class="form-check-input" name="hapus_gambar" id="hapus_gambar" value="1">
                  <label class="form-check-label fw-bold" for="hapus_gambar">Hapus Foto</label>
                </div>
              </div>
              <input type="hidden" name="gambar_lama" id="gambar_lama">
            </div>
          </div>
        </div>
        <div class="modal-footer justify-content-all">
          <input type="hidden" name="id_peserta" id="edit_id_peserta">
          <button type="submit" class="btn btn-success" id="btnSimpan">Simpan</button>
          <button type="button" class="btn btn-danger" data-dismiss="modal">Batal</button>
        </div>
      </form>
    </div>
  </div>
</div>
