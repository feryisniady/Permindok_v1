<div class="section-body">
  <div class="card">
    <div class="card-header">
      <h4><?= $title; ?></h4>
      <div class="card-header-action">
        <?php if (cek_akses('tambah')): ?>
          <button class="btn btn-lg btn-primary" data-toggle="modal" data-target="#modalInputSpm">
            <i class="fa fa-plus"></i> Tambah SPM
          </button>
        <?php endif; ?>
      </div>
    </div>

    <?php if (cek_akses(is_superadmin())): ?>
      <div class="card-body">
        <div class="row">
          <div class="col-md-3">
            <select id="filter_skpd" class="form-control select2">
              <option value="">-- Semua SKPD --</option>
              <?php foreach ($skpd as $s): ?>
                <option value="<?= $s['id_skpd'] ?>"><?= $s['nm_skpd'] ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-3">
            <select id="filter_jenis" class="form-control">
              <option value="">-- Semua Jenis SPM --</option>
              <option value="UP">UP</option>
              <option value="GU">GU</option>
              <option value="TU">TU</option>
              <option value="LS">LS</option>
            </select>
          </div>
          <div class="col-md-3">
            <select id="filter_status" class="form-control">
              <option value="">-- Semua Status --</option>
              <option value="draft">Draft</option>
              <option value="ditolak">Ditolak</option>
              <option value="valid">Valid</option>
            </select>
          </div>
          <div class="col-md-3">
            <!-- <button id="btnExport" class="btn btn-success"><i class="fa fa-file-excel"></i> Export Excel</button> -->
            <button id="btnExportPdf" class="btn btn-primary ml-2"><i class="fa fa-file-pdf"></i> Export PDF</button>
          </div>
        </div>
      </div>
    <?php endif; ?>

    <div class="card-body table-responsive">
      <table class="table table-bordered" id="spmTable">
        <thead>
          <tr class="text-center">
            <th>No</th>
            <th>Nama SKPD</th>
            <th>Nomor SPM</th>
            <th>Tanggal</th>
            <th>Jenis SPM</th>
            <th>Nilai SPM</th>
            <th>Status</th>
            <th>Verifikasi</th>
            <th>Perbaikan</th>
          </tr>
        </thead>
        <tbody>

        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal Input SPM -->
<div class="modal fade" id="modalInputSpm" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <form id="formInputSpm" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Input SPM</h5>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label>No. SPM</label>
          <input type="text" name="no_spm" class="form-control" id="no_spm">
        </div>
        <div class="form-group">
          <label>Tanggal SPM</label>
          <div class="input-group">
            <input type="text" class="form-control" id="tanggal_spm" name="tanggal_spm">
            <div class="input-group-append">
              <span class="input-group-text"><i class="fa fa-calendar"></i></span>
            </div>
          </div>
        </div>
        
        <div class="form-group">
          <label>Jenis SPM</label>
          <select name="jenis_spm" class="form-control" id="jenis_spm">
            <option value="GU">GU</option>
            <option value="LS">LS</option>
            <option value="TUP">TUP</option>
          </select>
        </div>
        <div class="form-group">
          <label>Nilai SPM</label>
          <input type="text" name="nilai_spm" id="nilai_spm" class="form-control">
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
      </div>
    </form>
  </div>
</div>


<div class="modal fade" id="modalLogVerifikasi" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5>Log Verifikasi SPM</h5>
      </div>
      <div class="modal-body">
        <div id="tabel-log-verifikasi"></div>
      </div>
    </div>
  </div>
</div>


<!-- Load modal untuk verifikasi -->
<?php $this->load->view('spm/modal_verifikasi'); ?>
