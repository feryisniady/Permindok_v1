<section class="section">
  <div class="row">
    <div class="col-lg-3 col-md-3 col-sm-12">
      <div class="card card-statistic-2">
        <div class="card-icon shadow-primary bg-primary">
          <i class="fas fa-database"></i>
        </div>
        <div class="card-wrap">
          <div class="card-header">
            <h4>Total AREA</h4>
          </div>
          <div class="card-body">
            1
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-3 col-sm-12">
      <div class="card card-statistic-2">
        <div class="card-icon shadow-primary bg-primary">
          <i class="fas fa-clone" aria-hidden="true"></i>
        </div>
        <div class="card-wrap">
          <div class="card-header">
            <h4>Total ASPEK</h4>
          </div>
          <div class="card-body">
            1
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-3 col-sm-12">
      <div class="card card-statistic-2">
        <div class="card-icon shadow-primary bg-primary">
          <i class="fas fa-paper-plane" aria-hidden="true"></i>
        </div>
        <div class="card-wrap">
          <div class="card-header">
            <h4>Total SASARAN</h4>
          </div>
          <div class="card-body">
            1
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-3 col-sm-12">
      <div class="card card-statistic-2">
        <!-- <div class="card-icon shadow-primary bg-primary">
          <i class="fas fa-check-square" aria-hidden="true"></i>
        </div> -->
        <div class="card-wrap">
          <div class="card-header">
            <h4>Total INDIKATOR SASARAN</h4>
          </div>
          <div class="card-body">
            1
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-3 col-sm-12">
      <div class="card card-statistic-2">
        <div class="card-icon shadow-primary bg-primary">
          <i class="fas fa-check-square" aria-hidden="true"></i>
        </div>
        <div class="card-wrap">
          <div class="card-header">
            <h4>Total PENILAIAN</h4>
          </div>
          <div class="card-body">
            1
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-3 col-sm-12">
      <div class="card card-statistic-2">
        <div class="card-icon shadow-primary bg-primary">
          <i class="fas fa-check-square" aria-hidden="true"></i>
        </div>
        <div class="card-wrap">
          <div class="card-header">
            <h4>Total DOKUMEN</h4>
          </div>
          <div class="card-body">
            1
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-body">
      <div class="row mb-3">
        <div class="col-md-4">
          <input type="text" id="filter_range" class="form-control daterange" placeholder="Pilih Rentang Tanggal">
        </div>
        <div class="col-md-4">
          <select id="filter_jenis_spm" class="form-control">
            <option value="">Semua Jenis</option>
            <option value="GU">GU</option>
            <option value="LS">LS</option>
            <option value="TUP">TUP</option>
          </select>
        </div>
        <div class="col-md-3">
          <button id="filterBtn" class="btn btn-primary btn-lg w-100">
            <i class="fas fa-filter"></i> Terapkan Filter
          </button>
        </div>
      </div>
      <canvas id="chartRekapSPM" height="100"></canvas>
    </div>
  </div>

</section>

<!-- Modal Tambah Data -->
<div class="modal fade" id="modalTambah" tabindex="-1" role="dialog" aria-labelledby="modalTambahLabel">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="modalTambahLabel">Tambah Data Response</h5>
      </div>
      <div class="modal-body">
        <form id="formTambah" enctype="multipart/form-data"> <!-- Tambahkan enctype untuk upload -->
          <div class="form-group">
            <label for="getNip">NIP</label>
            <input type="text" class="form-control" id="getNip" name="nip_response" placeholder="Ketik NIP atau Nama Pegawai">
            <!-- Spinner loading -->
            <div id="loading-nip" style="display: none;" class="mt-2">
              <div class="text-primary text-sm d-flex align-items-center">
                <div class="spinner-border spinner-border-sm mr-2" role="status"></div>
                <span>Memuat data pegawai...</span>
              </div>
            </div>
          </div>

          <div class="form-group">
            <label for="nama">Nama</label>
            <input type="text" class="form-control" id="nama" name="nm_response" readonly>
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
            <!-- <input type="text" class="form-control" id="id_simpeg" name="id_simpeg" readonly> -->
          </div>
        </form>
      </div>
    </div>
  </div>
</div>