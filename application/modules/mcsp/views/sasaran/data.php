<div class="section-body">
  <div class="card">
    <div class="card-header">
      <h4><?= $title; ?></h4>
      <div class="card-header-action">
        <button class="btn btn-sm btn-primary float-end" id="sasaranTambah">
          <i class="fas fa-plus-circle"></i> Tambah Sasaran
        </button>
      </div>
    </div>

    <div class="card-body table-responsive">
      <table class="table table-bordered table-hover" style="width:100%" id="sasaranTable">
        <thead>
          <tr class="text-center">
            <th>No</th>
            <th>Tahun</th>
            <th>Nama Aspek</th>
            <th>Kode Sasaran</th>
            <th>Nama Sasaran</th>
            <th>SKPD</th>
            <th>Status</th>
            <th width="15%">Aksi</th>
          </tr>
        </thead>
      </table>
    </div>
  </div>

  <!-- Modal -->
  <div class="modal fade" id="modalSasaran" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-md">
      <div class="modal-content">
        <div class="modal-header bg-primary text-white">
          <h6 class="modal-title">Form <?= $title; ?></h6>
          <button class="close text-white" data-dismiss="modal">&times;</button>
        </div>
        <form id="formSasaran">
          <div class="modal-body">
            <input type="hidden" name="id_sasaran">
            <div class="form-group">
              <label>Tahun</label>
              <input type="text" name="tahun" class="form-control" id="tahun">
            </div>
            
            <div class="form-group">
              <label>Nama Aspek</label>
              <select name="nama_aspek" class="form-control select2" id="nama_aspek">
                <option value="">--Pilih Aspek--</option>
                <?php foreach ($aspek as $a): ?>
                  <option value="<?= $a['id_aspek']; ?>"><?= $a['kode_aspek']." - ".$a['nama_aspek']; ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group">
              <label>Kode Aspek</label>
              <input type="text" name="kode_sasaran" class="form-control" id="kode_sasaran">
            </div>
            <div class="form-group">
              <label>Nama Sasaran</label>
              <input type="text" name="nama_sasaran" class="form-control" id="nama_sasaran">
            </div>
            <div class="form-group">
              <label>SKPD Pengampu</label>
              <select name="nm_skpd" class="form-control select2" id="nm_skpd">
                <option value="">--Pilih SKPD--</option>
                <?php foreach ($skpd as $skpd): ?>
                  <option value="<?= $skpd['id_skpd']; ?>"><?= $skpd['nm_skpd']; ?></option>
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


