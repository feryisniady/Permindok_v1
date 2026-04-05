<style type="text/css">
  .badge-click {
    cursor: pointer;
    font-size: 0.85rem;
    transition: all .15s ease-in-out;
  }
  .badge-click:hover {
    opacity: 0.9;
    box-shadow: 0 0 0 2px rgba(220,53,69,.25);
  }

</style>


<section class="section">
  <div class="row">
    <div class="col-lg-3 col-md-3 col-sm-12">
      <div class="card card-statistic-2">
        <div class="card-icon shadow-primary bg-primary">
          <i class="fas fa-users"></i>
        </div>
        <div class="card-wrap">
          <div class="card-header">
            <h4>Data SIMPEG</h4>
          </div>
          <div class="card-body">
            <?= number_format($simpeg);?>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-3 col-sm-12">
      <div class="card card-statistic-2">
        <div class="card-icon shadow-primary bg-primary">
          <i class="fas fa-user"></i>
        </div>
        <div class="card-wrap">
          <div class="card-header">
            <h4>Data Pelapor</h4>
          </div>
          <div class="card-body">
            <?= number_format($response);?>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-3 col-sm-12">
      <div class="card card-statistic-2">
        <div class="card-icon shadow-primary bg-primary">
          <i class="fas fa-file-alt"></i>
        </div>
        <div class="card-wrap">
          <div class="card-header">
            <h4>Wajib LHKPN</h4>
          </div>
          <div class="card-body">
            <?= number_format($status1);?>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-3 col-sm-12">
      <div class="card card-statistic-2">
        <div class="card-icon shadow-primary bg-primary">
          <i class="fas fa-file-alt"></i>
        </div>
        <div class="card-wrap">
          <div class="card-header">
            <h4>Tidak Wajib LHKPN</h4>
          </div>
          <div class="card-body">
            <?= number_format($status);?>
          </div>
        </div>
      </div>
    </div>
  </div>


  <div class="card-header bg-primary text-white mb-4">
    <h5 class="card-title text-center">Batas Waktu Pelaporan<p id="countdown-timer-dashboard"></p></h5>
  </div>

  <div class="row">
    <div class="col-lg-12">
      <!-- <button id="btnSyncSimpeg" class="btn btn-lg btn-icon icon-left btn-success shadow">
        <i class="fas fa-sync-alt"></i> Sinkronisasi Data SIMPEG
      </button> -->
      <button class="btn btn-lg btn-icon icon-left btn-primary mb-4" id="btn-tambah-pelaporan" data-toggle="modal" data-target="#modalTambah">
        <i class="fas fa-plus-circle fw-bold"></i>Tambah Pelaporan
      </button>

    </div>
    <div class="col-lg-12">
      <div class="card">
        <div class="card-header">
          <h3>Target Pelaporan Per Satker</h3>
        </div>
        <div class="card-body">
          <canvas id="stackedBarChart" height="800"></canvas> 
        </div>
      </div>
    </div>
  </div>
  <div class="row">
    <div class="col-md-12">
      <div class="card">
        <div class="card-header">
          <h3>Matriks Laporan</h3>
        </div>
        <div class="card-body">
          <table class="table table-bordered table-hover" id="rekapMatriksTable" style="width:100%">
            <thead>                                 
              <tr>
                <th class="text-center">No</th>
                <th class="text-center">Perangkat Daerah</th>
                <th class="text-center">Total Pegawai</th>
                <th class="text-center">Total Laporan</th>
                <th class="text-center">
                  Belum Laporan
                  <i class="fa fa-info-circle text-muted" title="Klik angka untuk melihat detail pegawai yang belum lapor"></i>
                </th>
              </tr>
            </thead>
          </table>
        </div>            

      </div>
    </div>
  </div>
</section>

<!-- Modal Tambah Data -->
<div class="modal fade" id="modalTambah" tabindex="-1" role="dialog" aria-labelledby="modalTambahLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="modalTambahLabel">Tambah Data Response</h5>
      </div>
      <div class="modal-body">
        <form id="formTambah" enctype="multipart/form-data"> <!-- Tambahkan enctype untuk upload -->
          <div class="form-group">
            <input type="hidden" id="tahun" name="tahun" value="<?= date('Y'); ?>">
            <div class="form-group">
              <label for="getNip">NIP</label>
              <input type="text" class="form-control" id="getNip" name="nip_response" placeholder="Masukkan NIP 18 digit">
              <small class="text-muted">Setelah 18 digit, data pegawai akan otomatis ditarik dari SIMPEG.</small>

              <div id="loading-nip" style="display:none" class="mt-2">
                <div class="text-primary text-sm d-flex align-items-center">
                  <div class="spinner-border spinner-border-sm mr-2" role="status"></div>
                  <span>Memuat data pegawai dari SIMPEG...</span>
                </div>
              </div>
            </div>
          </div>
          <div class="form-group">
            <label for="nama">Nama</label>
            <input type="text" class="form-control" id="nama" name="nm_response" readonly>
          </div>

          <div class="form-group">
            <label for="jabatan">Nama Jabatan</label>
            <input type="text" class="form-control" id="jabatan" name="jabatan_response" readonly>
          </div>

          <div class="form-group">
            <label for="unker">Unit Kerja</label>
            <input type="text" class="form-control" id="unker" name="unker_response" readonly>
          </div>

          <div class="form-group">
            <label for="satker">Satuan Kerja</label>
            <input type="text" class="form-control" id="satker" name="satker_response" readonly>
          </div>

          <div class="form-group">
            <label for="status1">Status</label>
            <div class="form-check">
              <input class="form-check-input" type="radio" name="status" id="status1" value="Wajib LHKPN (Khusus Pejabat Eselon 2 sampai Eselon 3a)">
              <label class="form-check-label" for="status1">
                Wajib LHKPN (Khusus Pejabat Eselon 2 sampai Eselon 3a)
              </label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="radio" name="status" id="status2" value="Tidak Wajib LHKPN (Menyampaikan SPT Tahunan)">
              <label class="form-check-label" for="status2">
                Tidak Wajib LHKPN (Menyampaikan SPT Tahunan)
              </label>
            </div>
          </div>
          <div class="form-group">
            <label for="file">Upload File</label>
            <div class="custom-file">
              <input type="file" class="custom-file-input" id="file" name="file_spt">
              <label class="custom-file-label" for="file">Pilih File</label>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-dismiss="modal">
              <i class="fas fa-times"></i> Batal
            </button>
            <button type="submit" id="btnSimpan" class="btn btn-primary">
              <i class="fas fa-save"></i> Simpan
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>