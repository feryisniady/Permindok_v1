<!DOCTYPE html>
<html>
<head>
  <title><?= $judul; ?></title>
  <style>
    body { font-family: Arial, sans-serif; font-size: 12px; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { border: 1px solid #000; padding: 5px; text-align: center; }
    h3 { text-align: center; }
  </style>
</head>
<body>
  <table>
    <thead>
      <tr>
        <th>No</th>
        <th>Nama SKPD</th>
        <th>Jenis SPM</th>
        <th>Nomor SPM</th>
        <th>Tgl. SPM</th>
        <th>Status</th>
        <th>Tgl. Validasi</th>
        <th>Disahkan</th>
      </tr>
    </thead>
    <tbody>
      <?php $no = 1; foreach ($result as $s): ?>
        <tr>
          <td><?= $no++; ?></td>
          <td><?= $s['nm_skpd']; ?></td>
          <td><?= $s['jenis_spm']; ?></td>
          <td><?= $s['no_spm']; ?></td>
          <td><?= IndonesiaTgl($s['tanggal_spm']); ?></td>
          <td><?= ucfirst($s['status']); ?></td>
          <td><?= IndonesiaTgl($s['tgl_validasi']); ?></td>
          <td><?= $s['disahkan_oleh']; ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>


</body>
</html>
