<div class="section-body">
  <div class="card">
    <div class="card-header">
      <h4><?= $title; ?></h4>
      <div class="card-header-action">
        <?php if (cek_akses('tambah')): ?>
          <button class="btn btn-primary mb-3" data-toggle="modal" data-target="#modalSKPD">
            <i class="fas fa-home"></i> Tambah SKPD
          </button>
        <?php endif ?>
        
      </div>
    </div>

    <div class="card-body table-responsive">
      <table class="table table-bordered table-hover" style="width:100%" id="skpdTable">
        <thead>
          <tr class="text-center">
            <th>No</th>
            <th>Nama</th>
            <th>Alamat SKPD</th>
            <th>AKSI</th>
          </tr>
        </thead>
      </table>
    </div>
  </div>
</div>


<!-- Modal Tambah/Edit -->
<div class="modal fade" id="modalSKPD" tabindex="-1" role="dialog">>
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <form id="formTambahSKPD">
        <div class="modal-header">
          <h5 class="modal-title">Form SKPD</h5>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label>Nama SKPD</label>
            <input type="text" name="nm_skpd" class="form-control" id="nm_skpd">
          </div>
          <div class="form-group">
            <label>Alamat SKPD</label>
            <input type="text" name="alamat_skpd" class="form-control" id="alamat_skpd">
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success" id="btnSimpan">Simpan</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php $this->load->view('skpd/modal_edit'); ?>