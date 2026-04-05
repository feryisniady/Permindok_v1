<h4>Data Indikator MCSP</h4>
<table class="table">
  <thead><tr><th>Kode</th><th>Nama</th></tr></thead>
  <tbody>
    <?php foreach($indikator as $i): ?>
      <tr>
        <td><?= $i->kode_indikator ?></td>
        <td><?= $i->nama_indikator ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
