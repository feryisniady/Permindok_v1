<section class="section">
  <div class="card">
    <div class="card-body">
      <div class="mb-2">
        <div class="d-flex align-items-center gap-2">
          <h6 class="text-uppercase mb-0 text-muted">Dashboard</h6>
          <div style="height:1px;background:#00b894;flex:1;"></div>
        </div>
        <h3 class="fw-bold mt-2">
          <img src="<?= base_url('dist/assets/img/logo/trunojoyo.png');?>" width="28" class="me-2">
          Publik MCSP KPK
        </h3>
      </div>
    </div>
  </div>
  <!-- Summary Cards -->
  <div class="row g-3">
    <div class="col-lg-3 col-md-3 col-sm-12">
      <div class="card card-kpi shadow-sm">
        <div class="card-body text-center">
          <div class="text-muted">Diupload</div>
          <h1 class="text-primary" id="kpi_upload">0%</h1>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card card-kpi shadow-sm">
        <div class="card-body text-center">
          <div class="text-muted">Diterima</div>
          <h1 class="text-success" id="kpi_ok">0%</h1>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card card-kpi shadow-sm">
        <div class="card-body text-center">
          <div class="text-muted">Ditolak</div>
          <h1 class="text-danger" id="kpi_no">0%</h1>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card card-kpi shadow-sm">
        <div class="card-body text-center">
          <div class="text-muted">Belum Diverifikasi</div>
          <h1 class="text-warning" id="kpi_wait">0%</h1>
        </div>
      </div>
    </div>
  </div>

  <!-- Tabel -->
  <div class="card mt-4 shadow-sm">
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered table-hover mb-0" id="tRekapArea">
          <thead class="table-light">
            <tr class="text-center">
              <th>Nama Area</th>
              <th>Total Dokumen</th>
              <th>Diupload</th>
              <th>Diterima</th>
              <th>Ditolak</th>
              <th>Belum Diverifikasi</th>
              <th>Progress</th>
            </tr>
          </thead>
          <tbody></tbody>
          <tfoot class="table-light">
            <tr class="fw-bold">
              <td>TOTAL</td>
              <td class="text-center" id="tot_total_area">0</td>
              <td class="text-center" id="tot_upload">0</td>
              <td class="text-center" id="tot_ok_area">0</td>
              <td class="text-center" id="tot_no_area">0</td>
              <td class="text-center" id="tot_wait_area">0</td>
              <td class="text-center">-</td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>
</section>

