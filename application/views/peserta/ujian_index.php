<div class="section-body">
  <div class="card">
    <div class="card-header">
      <h4>Daftar kategori soal yang akan diujikan :</h4>
    </div>
    <div class="card-body">
      <div class="alert alert-primary text-center">
        <strong><h3>Waktu ujian akan dimulai dalamm :</h3></strong>
        <h4><span id="countdown-timer-dashboard">Loading...</span></h4>
      </div>
      <button type="button" class="btn btn-primary btn-block btn-lg fw-bold" id="btnMulaiUjian">
        <i class="fa fa-play-circle fa-2x"></i><h5>Mulai Ujian</h5>
      </button>
    </div>


  </div>
  <div class="card-body table-responsive">
    <table class="table table-bordered" style="width:100%">
      <thead>
        <tr class="text-center">
          <th>No</th>
          <th>Kategori Soal</th>
          <th>Bobot Kelulusan</th>
          <th>Jumlah Soal</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        $no = 1;
        foreach ($kategori as $k) : ?>
          <tr class="text-center">
            <td><?= $no++;?></td>
            <td><?= $k->nama_kategori ?></td>
            <td><?= $k->bobot_lulus ?></td>
            <td><?= $k->jumlah_soal ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
</div>
</div>
</div>