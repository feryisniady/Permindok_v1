<div class="section-body">
  <div class="card">
    <div class="card-header">
      <h4><?= $title; ?></h4>
      <div class="card-header-action">
        <button class="btn btn-primary mb-3" data-toggle="modal" data-target="#modalSesi">
          <i class="fas fa-user-plus"></i> Tambah Jadwal Sesi
        </button>
      </div>
    </div>

    <div class="card-body table-responsive">
      <table class="table table-bordered table-hover" style="width:100%" id="sesiTable">
        <thead>
          <tr class="text-center">
            <th>No</th>
            <th>Nama Sesi</th>
            <th>Waktu Mulai</th>
            <th>Waktu Selesai</th>
            <th>Status</th>
            <th>#</th>
          </tr>
        </thead>
        <tbody>
          <!-- <?php 
          $no = 1;
          foreach ($sesi as $s): ?>
            <tr>
              <td class="text-center"><?= $no++;?></td>
              <td><?= $s['nama_sesi']?></td>
              <td class="text-center"><?= $s['waktu_mulai']?></td>
              <td class="text-center"><?= $s['waktu_selesai']?></td>
              <td class="text-center">
                <?php if ($s['aktif'] == 1): ?>
                  <?= "Aktif"; ?>
                <?php else: ?>  
                  <?= "Tidak Aktif"; ?>
                <?php endif ?>
              </td>
              <td class="text-center">
                <button class="btn btn-sm btn-info editSesi" data-id="<?= $s['id_sesi']?>">
                  <i class="fa fa-edit"></i>
                </button>
                <button class="btn btn-sm btn-danger hapusSesi" data-id="<?= $s['id_sesi']?>">
                  <i class="fa fa-trash"></i>
                </button>
              </td>
            </tr>
          <?php endforeach ?> -->
        </tbody>
      </table>
    </div>
  </div>
</div>


<!-- Modal Tambah/Edit -->
<div class="modal fade" id="modalSesi" tabindex="-1" role="dialog">>
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <form id="formTambahSesi">
        <div class="modal-header">
          <h5 class="modal-title">Form Jadwal Sesi Ujian</h5>
        </div>
        <div class="modal-body">
          <input type="text" name="id_sesi" id="edit_id_sesi">
          <div class="form-group">
            <label>Nama Sesi</label>
            <input type="text" name="nama_sesi" class="form-control" id="nama_sesi">
          </div>
          <div class="form-group">
            <label>Waktu Mulai</label>
            <input type="datetime-local" name="waktu_mulai" class="form-control" id="waktu_mulai">
          </div>
          <div class="form-group">
            <label>Waktu Selesai</label>
            <input type="datetime-local" name="waktu_selesai" class="form-control" id="waktu_selesai">
          </div>
          <div class="form-group">
            <label>Status</label>
            <select name="aktif" class="form-control" id="aktif">
              <option value="1">Aktif</option>
              <option value="0">Tidak Aktif</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success" id="btnSimpan">Simpan</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        </div>
      </form>
    </div>
  </div>
</div>


