<style>
    body { font-family: "dejavusans", sans-serif; font-size: 10pt; }
    table { border-collapse: collapse; width: 100%; }
    th, td 
    {
        border: 1px solid #000;
        padding: 10px;
    }
    .no-border { border: none !important; }
    .center { text-align: center; }
    .bold { font-weight: bold; }
    .mt-3 { margin-top: 15px; }
    .mt-5 { margin-top: 45px; }
</style>

<?php
date_default_timezone_set('Asia/Jakarta');
$waktu_validasi = date('H:i:s', strtotime($spm['tgl_validasi']));
?>
<table border="1" cellpadding="6" cellspacing="0" width="100%">
  <tr>
    <td colspan="3" align="justify">Persyaratan Pengajuan SPP/SPM telah diverifikasi dan divalidasi Bidang Akuntansi Konsolidator pada Tanggal : <strong><i><?= IndonesiaTgl($spm['created_at']) . "/" . $waktu_validasi; ?></i></strong> dengan Nomor : <strong><i><?= $spm['nomor_resmi'] ?></i></strong>
    </td>
</tr>
<tr>
    <td class="no-border" width="20%">Nama SKPD</td>
    <td class="no-border" width="5%" align="center">:</td>
    <td class="no-border" width="75%"> <?= $spm['nm_skpd'] ?> </td>
</tr>
<tr>
    <td class="no-border">No SPM</td>
    <td class="no-border" align="center">:</td>
    <td class="no-border"> <?= $spm['no_spm'] ?> </td>
</tr>
<tr>
    <td class="no-border">Tanggal SPM</td>
    <td class="no-border" align="center">:</td>
    <td class="no-border"> <?= IndonesiaTgl($spm['tanggal_spm']) ?> </td>
</tr>
<tr>
    <td class="no-border">Jenis SPM</td>
    <td class="no-border" align="center">:</td>
    <td class="no-border"> <?= strtoupper($spm['jenis_spm']) ?> </td>
</tr>
<tr>
    <td class="no-border">Nilai SPM</td>
    <td class="no-border" align="center">:</td>
    <td class="no-border"> <?= 'Rp ' . number_format($spm['nilai_spm'], 2, ',', '.') ?> </td>
</tr>
</table>

<table cellpadding="5">
  <thead>
    <tr>
        <th width="60%"><strong>Akuntansi Pengeluaran</strong></th>
        <th rowspan="7" width="40%" style="vertical-align: middle;"></th>
    </tr>
</thead>
<tbody>
    <tr>
        <td width="60%">1. POSTING JURNAL BELANJA - TBP</td>
        <td width="7%" class="center"> <?= $spm['jurnal_tbp'] ? '✔' : '-' ?></td>
        <td rowspan="8" align="center">
            <br><br><br>
            <img src="<?= $spm['qr_code_path'];?>" width="100">
            <small><?= $spm['nomor_resmi'] ?></small><br>
           <!--  Disahkan oleh : <br>
            <strong><?= $spm['disahkan_oleh'] ?></strong> -->
        </td>
    </tr>
    <tr>
        <td>2. POSTING JURNAL BELANJA - SP2D</td>
        <td class="center"> <?= $spm['jurnal_sp2d'] ? '✔' : '-' ?> </td>
    </tr>
    <tr>
        <td>3. POSTING JURNAL PENGEMBALIAN BELANJA</td>
        <td class="center"> <?= $spm['jurnal_pengembalian'] ? '✔' : '-' ?> </td>
    </tr>
    <tr>
        <td>4. POSTING JURNAL UMUM</td>
        <td class="center"> <?= $spm['jurnal_umum'] ? '✔' : '-' ?> </td>
    </tr>
    <tr>
        <td>5. POSTING JURNAL TNA</td>
        <td class="center"> <?= $spm['jurnal_tna'] ? '✔' : '-' ?> </td>
    </tr>
    <tr>
        <th colspan="2"><strong>Akuntansi Penerimaan</strong></th>
    </tr>
    <tr>
        <td>1. POSTING JURNAL PENDAPATAN - PENERIMAAN</td>
        <td class="center"> <?= $spm['jurnal_penerimaan'] ? '✔' : '-' ?> </td>
    </tr>
    <tr>
        <td>2. POSTING JURNAL PENDAPATAN - SETORAN</td>
        <td class="center"> <?= $spm['jurnal_setoran'] ? '✔' : '-' ?> </td>
    </tr>

</tbody>
</table>


<table border="0" cellpadding="5" cellspacing="0" width="100%">
  <tr>
    <td width="60%" valign="middle">
      <strong><i>#Sahabat Akuntansi BPPKAD</i></strong>
  </td>
  <td width="40%" align="center">
      <strong>Validasi Oleh :</strong><br><small><?= $spm['disahkan_oleh'] ?></small>
  </td>
</tr>
</table>
