<div class="section-body">
  <div class="card">
    <div class="card-header">
      <h4>
        <strong><?= htmlspecialchars($row['kode_permintaan']); ?></strong> — <?= htmlspecialchars($row['judul']); ?>
      </h4>
      <div class="card-header-action">
        <a href="<?= base_url('epermenperin/permintaan'); ?>" class="btn btn-primary">Kembali</a>
      </div>
    </div>

    <div class="card-body">
      <div class="text-muted">
        Folder: <code><?= htmlspecialchars($row['nc_root_folder']); ?></code>
      </div>
    </div>

    <div id="permintaanDetail" data-id="<?= (int) $row['id_permintaan'];?>"></div>
    
    <div class="row">
      <div class="col-md-6">
        <div class="card">
          <div class="card-header"><h4>Progress per Dokumen</h4></div>
          <div class="card-body">
            <div id="boxDokumen"></div>
          </div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="card">
          <div class="card-header"><h4>Progress per OPD</h4></div>
          <div class="card-body">
            <div id="boxOpd"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>