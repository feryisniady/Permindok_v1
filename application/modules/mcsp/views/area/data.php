<div class="section-body">
  <div class="card">
    <div class="card-header">
      <h4><?= $title; ?></h4>
      <div class="card-header-action">
        <button class="btn btn-sm btn-primary float-end" id="btnTambah">
          <i class="fas fa-plus-circle"></i> Tambah Area
        </button>
      </div>
    </div>

    <div class="card-body table-responsive">
      <table class="table table-bordered table-hover" style="width:100%" id="areaTable">
        <thead>
          <tr>
            <th width="5%">No</th>
            <th>Tahun</th>
            <th>Kode Area</th>
            <th>Nama Area</th>
            <th>SKPD</th>
            <th>Status</th>
            <th width="15%">Aksi</th>
          </tr>
        </thead>
      </table>
    </div>
  </div>

  <!-- Modal -->
  <div class="modal fade" id="modalArea" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-md">
      <div class="modal-content">
        <div class="modal-header bg-primary text-white">
          <h6 class="modal-title">Form <?= $title; ?></h6>
          <button class="close text-white" data-dismiss="modal">&times;</button>
        </div>
        <form id="formArea">
          <div class="modal-body">
            <input type="hidden" name="id_area" id="id_area">
            <div class="form-group">
              <label>Tahun</label>
              <input type="text" name="tahun" class="form-control" id="tahun">
            </div>
            <div class="form-group">
              <label>Kode Area</label>
              <input type="text" name="kode_area" class="form-control" id="kode_area">
            </div>
            <div class="form-group">
              <label>Nama Area</label>
              <input type="text" name="nama_area" class="form-control" id="nama_area">
            </div>
            <div class="form-group">
              <label>SKPD Pengampu</label>
              <select name="nm_skpd" id="nm_skpd" class="form-control select2">
                <option value="">Pilih SKPD</option>
                <!-- Khusus untuk Multi SKPD -->
                <option value="0" <?= isset($row) && $row['id_skpd'] == 0 ? 'selected' : ''; ?>>
                  MULTI SKPD (Jika lebih dari satu SKPD pengampu)
                </option>
                <?php foreach ($skpd as $s): ?>
                  <option value="<?= $s['id_skpd']; ?>" 
                    <?= isset($row) && $row['id_skpd'] == $s['id_skpd'] ? 'selected' : ''; ?>>
                    <?= $s['nm_skpd']; ?>
                  </option>
                <?php endforeach; ?>
              </select>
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




