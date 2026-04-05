<div class="section-body">
  <div class="card">
    <div class="card-header">
      <h4><?= $title; ?></h4>
      <div class="card-header-action">
        <button class="btn btn-sm btn-primary float-end" id="penilaianTambah">
          <i class="fas fa-plus-circle"></i> Tambah <?= $title; ?>
        </button>
      </div>
    </div>

    <div class="card-body table-responsive">
      <table class="table table-bordered table-hover" style="width:100%" id="penilaianTable">
        <thead>
          <tr class="text-center">
            <th>No</th>
            <th>Nama Indikator</th>
            <th>Kode Penilaian</th>
            <th>Nama Penilaian</th>
            <th>Kriteria Penilaian</th>
            <th>Nilai Bobot</th>
            <th>Status</th>
            <th width="10%">Aksi</th>
          </tr>
        </thead>
      </table>
    </div>
  </div>

  <!-- Modal -->
  <div class="modal fade" id="modalPenilaian" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header bg-primary text-white">
          <h6 class="modal-title">Form <?= $title; ?></h6>
          <button class="close text-white" data-dismiss="modal">&times;</button>
        </div>
        <form id="formPenilaian">
          <div class="modal-body">
            <input type="hidden" name="id_penilaian">
            <div class="form-group">
              <label>Nama Indikator Sasaran</label>
              <select name="nama_indikator" class="form-control select2" id="nama_indikator">
                <option value="">--Pilih Indikator--</option>
                <?php foreach ($indikator as $i): ?>
                  <option value="<?= $i['id_indikator']; ?>"><?= $i['kode_indikator']." - ".$i['nama_indikator']; ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group">
              <label>Kode Penilaian</label>
              <input type="text" name="kode_penilaian" class="form-control">
            </div>
            <div class="form-group">
              <label>Nama Penilaian</label>
              <textarea name="nama_penilaian" class="form-control"></textarea>
            </div>
            <div class="form-group">
              <label for="kriteria_penilaian">Kriteria Penilaian</label>
              <textarea id="summernote" name="kriteria_penilaian" class="form-control"></textarea>
            </div>
            <div class="form-group">
              <label>Bobot</label>
              <input type="number" step="0.01" name="bobot" class="form-control">
            </div>

            <div class="form-group">
              <label>Status</label>
              <select name="status" class="form-control select2">
                <option value="Belum Diverifikasi">Belum Diverifikasi</option>
                <option value="Terverifikasi">Terverifikasi</option>
                <option value="Revisi">Revisi</option>
              </select>
            </div>

            <div class="form-group">
              <label>Keterangan</label>
              <textarea name="keterangan" class="form-control"></textarea>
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


