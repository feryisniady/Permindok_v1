<style>
  table { border-collapse: collapse; width: 100%; font-size: 11px; }
  th, td { border: 1px solid #666; padding: 5px; text-align: center; }
  th { background-color: #e8e8e8; font-weight: bold; }
  h4 { text-align: center; margin-bottom: 10px; }
</style>

<h4>Rekapitulasi Dokumen MCSP<br>
  Periode <?= IndonesiaTgl($start) ?> – <?= IndonesiaTgl($end) ?></h4>

  <table>
    <thead>
      <tr>
        <th>No</th>
        <th>Area</th>
        <th>Total Dokumen</th>
        <th>Diunggah</th>
        <th>Belum Diunggah</th>
        <th>Diterima</th>
        <th>Ditolak</th>
        <th>Belum Diverifikasi</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!empty($rekap)): $no=1; foreach ($rekap as $r): ?>
        <tr>
          <td><?= $no++; ?></td>
          <td><?= $r['nama_area']; ?></td>
          <td><?= $r['total_dokumen']; ?></td>
          <td><?= $r['diunggah']; ?></td>
          <td><?= $r['belum_diunggah']; ?></td>
          <td><?= $r['diterima']; ?></td>
          <td><?= $r['ditolak']; ?></td>
          <td><?= $r['belum_diverifikasi']; ?></td>
        </tr>
      <?php endforeach; else: ?>
      <tr><td colspan="9">Tidak ada data untuk periode ini.</td></tr>
    <?php endif; ?>
  </tbody>
</table>

<br><br>
<p style="text-align:right; font-size:10px;">
  Dicetak pada : <?= IndonesiaTgl(date('Y-m-d')) ?>
</p>
