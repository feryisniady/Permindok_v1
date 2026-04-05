<h3>Detail PKPT</h3>
<table class="table">
  <tr><th>Tahun</th><td><?= $pkpt->tahun ?></td></tr>
  <tr><th>Nomor PKPT</th><td><?= $pkpt->nomor_pkpt ?></td></tr>
  <tr><th>Tanggal Input</th><td><?= date('d-m-Y', strtotime($pkpt->tgl_input)) ?></td></tr>
</table>

<hr>
<h4>Tambah Kegiatan</h4>
<form action="<?= base_url('pkpt/pkpt/tambah_kegiatan/'.$pkpt->id) ?>" method="post">
  <div class="form-group">
    <label>Nama Kegiatan</label>
    <input type="text" name="nama_kegiatan" class="form-control" required>
  </div>
  <div class="form-group">
    <label>Jenis Kegiatan</label>
    <input type="text" name="jenis_kegiatan" class="form-control" required>
  </div>
  <div class="form-group">
    <label>Nama Auditi</label>
    <input type="text" name="nama_auditi" class="form-control" required>
  </div>
  <div class="form-group">
    <label>Waktu Mulai</label>
    <input type="date" name="waktu_mulai" class="form-control" required>
  </div>
  <div class="form-group">
    <label>Waktu Selesai</label>
    <input type="date" name="waktu_selesai" class="form-control" required>
  </div>
  <div class="form-group">
    <label>Warna Kalender</label>
    <input type="color" name="warna_kalender" class="form-control" value="#28a745">
  </div>
  <button type="submit" class="btn btn-success">Simpan Kegiatan</button>
</form>

<hr>
<h4>Daftar Kegiatan</h4>
<table class="table table-bordered">
  <thead>
    <tr>
      <th>#</th>
      <th>Nama Kegiatan</th>
      <th>Jenis</th>
      <th>Auditi</th>
      <th>Waktu</th>
      <th>Warna</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach($kegiatan as $i => $k): ?>
      <tr>
        <td><?= $i+1 ?></td>
        <td><?= $k->nama_kegiatan ?></td>
        <td><?= $k->jenis_kegiatan ?></td>
        <td><?= $k->nama_auditi ?></td>
        <td><?= date('d-m-Y', strtotime($k->waktu_mulai)) . ' s.d. ' . date('d-m-Y', strtotime($k->waktu_selesai)) ?></td>
        <td><span style="background:<?= $k->warna_kalender ?>; padding:5px 10px; display:inline-block;"></span></td>
      </tr>
    <?php endforeach ?>
  </tbody>
</table>
   