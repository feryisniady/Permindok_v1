<div class="card shadow-sm">
  <div class="card-header">
    <strong>📊 Rekapitulasi Dokumen MCSP Tahun <?= date('Y'); ?> per SKPD & Area</strong>
  </div>

  <div class="card mt-4 shadow-sm">
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered" id="tRekap">
          <thead class="table-light">
            <tr class="text-center">
              <th style="width:40%">Nama SKPD / Area</th>
              <th>Total Dokumen</th>
              <th>Diupload</th>
              <th>Belum Upload</th>
              <th>Diterima</th>
              <th>Ditolak</th>
              <th>Belum Diverifikasi</th>
              <th>Progress <sup>%</sup></th>
            </tr>
          </thead>
          <tbody></tbody>
          <tfoot class="table-light fw-bold">
            <tr>
              <td>TOTAL</td>
              <td class="text-center" id="tot_total">0</td>
              <td class="text-center" id="tot_upload">0</td>
              <td class="text-center" id="tot_blm_upload">0</td>
              <td class="text-center" id="tot_ok">0</td>
              <td class="text-center" id="tot_no">0</td>
              <td class="text-center" id="tot_wait">0</td>
              <td class="text-center">-</td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>
  
</div>
