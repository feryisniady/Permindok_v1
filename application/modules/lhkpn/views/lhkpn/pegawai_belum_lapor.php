<section class="section">
  <div class="row">
    <div class="col-md-12">
      <div class="card">
        <div class="card-body">
          <table id="pegawaiTable" class="table table-bordered">
            <thead>
              <tr style="text-align: center;">
                <th>No</th>
                <th>NIP Pegawai</th>
                <th>Nama Pegawai</th>
                <th>Perangkat Daerah</th>
              </tr>
            </thead>
            <tbody>
              <?php 
              $no = 1;
              foreach ($pegawai as $p) { ?>
                <tr>
                  <td style="text-align: center;"><?= $no++; ?></td>
                  <td><?= $p['nip']; ?></td>
                  <td><?= $p['nm_pegawai']; ?></td>
                  <td><?= $p['mst_satker']; ?></td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>            
      </div>
    </div>
  </div>
</section>
