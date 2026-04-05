<div class="section-body">
  <div class="card">
    <div class="card-header">
      <h4><?= $title; ?></h4>
      <div class="card-header-action">
        <button class="btn btn-sm btn-primary float-end" id="indikatorTambah">
          <i class="fas fa-plus-circle"></i> Tambah Indikator Sasaran
        </button>
      </div>
    </div>

    <div class="card-body table-responsive">
      <table class="table table-bordered table-hover" style="width:100%" id="indikatorTable">
        <thead>
          <tr class="text-center">
            <th>No</th>
            <th>Tahun</th>
            <th>Nama Sasaran</th>
            <th>Kode Indikator</th>
            <th>Nama Indikator</th>
            <th>Status</th>
            <th width="10%">Aksi</th>
          </tr>
        </thead>
      </table>
    </div>
  </div>

  <!-- Modal -->
  <div class="modal fade" id="modalIndikator" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-md">
      <div class="modal-content">
        <div class="modal-header bg-primary text-white">
          <h6 class="modal-title">Form <?= $title; ?></h6>
          <button class="close text-white" data-dismiss="modal">&times;</button>
        </div>
        <form id="formIndikator">
          <div class="modal-body">
            <input type="hidden" name="id_indikator">
            <div class="form-group">
              <label>Tahun</label>
              <input type="text" name="tahun" class="form-control" id="tahun">
            </div>
            
            <div class="form-group">
              <label>Nama Sasaran</label>
              <select name="nama_sasaran" class="form-control select2" id="nama_sasaran">
                <option value="">--Pilih Sasaran--</option>
                <?php foreach ($sasaran as $s): ?>
                  <option value="<?= $s['id_sasaran']; ?>"><?= $s['kode_sasaran']." - ".$s['nama_sasaran']; ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group">
              <label>Kode Indikator</label>
              <input type="text" name="kode_indikator" class="form-control" id="kode_indikator">
            </div>
            <div class="form-group">
              <label>Nama Indikator</label>
              <input type="text" name="nama_indikator" class="form-control" id="nama_indikator">
            </div>

          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-success">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>


