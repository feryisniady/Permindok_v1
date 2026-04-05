<div class="section-body">
  <div class="card">
    <div class="card-header">
      <h4><?= $title; ?></h4>
      <div class="card-header-action">
        <button class="btn btn-sm btn-primary float-end" id="dokumenTambah">
          <i class="fas fa-plus-circle"></i> Tambah <?= $title; ?>
        </button>
      </div>
    </div>

    <div class="card-body table-responsive">
      <table class="table table-bordered table-hover" style="width:100%" id="dokumenTable">
        <thead>
          <tr class="text-center">
            <th>No</th>
            <th>Kode - Nama Penilaian</th>
            <th>Nama Dokumen</th>
            <th>Keterangan Dokumen</th>
            <th>Tipe File</th>
            <th>Status</th>
            <th width="10%">Aksi</th>
          </tr>
        </thead>
      </table>
    </div>
  </div>

  <!-- Modal -->
  <div class="modal fade" id="modalDokumen" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header bg-primary text-white">
          <h6 class="modal-title">Form <?= $title; ?></h6>
          <button class="close text-white" data-dismiss="modal">&times;</button>
        </div>
        <form id="formDokumen">
          <div class="modal-body">
            <input type="hidden" name="id_dokumen">
            <div class="form-group">
              <label>Kriteria Penilaian</label>
              <select name="nama_penilaian" class="form-control select2" id="nama_penilaian">
                <option value="">--Pilih Penilaian--</option>
                <?php foreach ($penilaian as $p): ?>
                  <option value="<?= $p['id_penilaian']; ?>"><?= $p['kode_penilaian']."-".$p['nama_penilaian']; ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group">
              <label>Nama Dokumen Pendukung</label>
              <textarea name="nama_dokumen" class="form-control"></textarea>
            </div>
            <div class="form-group">
              <label for="deskripsi">Deskripsi Dokumen</label>
              <textarea id="summernote" name="deskripsi" class="form-control"></textarea>
            </div>
            <div class="form-group">
              <label>Jenis File</label>
              <input type="text" name="jenis_file" class="form-control">
            </div>

            <div class="form-group">
              <label>Status</label>
              <select name="status" class="form-control select2">
                <option value="1">Aktif</option>
                <option value="0">Tidak Aktif</option>
              </select>
            </div>

            <div class="text-right">
              <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>


