<div class="section-body">
  <div class="card">
    <div class="card-header">
      <h4><?= $title; ?></h4>
      <div class="card-header-action">
        <button class="btn btn-sm btn-primary float-end" id="btnTambahSoal">
          <i class="fa fa-plus"></i> Tambah Soal
        </button>
      </div>
    </div>

    <div class="card-body table-responsive">
      <table class="table table-bordered table-hover" id="tabel-soal" style="width: 100%;">
        <thead class="bg-light">
          <tr class="text-center">
            <th width="5%">#</th>
            <th>Nama Sesi</th>
            <th>Kategori</th>
            <th>Pertanyaan</th>
            <th>Opsi A</th>
            <th>Opsi B</th>
            <th>Opsi C</th>
            <th>Opsi D</th>
            <th>Opsi E</th>
            <th>Kunci</th>
            <th width="10%">Gambar</th>
            <th width="10%">Aksi</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>
  </div>
</div>


<!-- Modal Tambah/Edit Soal -->
<div class="modal fade" id="modalSoal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
    <div class="modal-content">
      <form id="formSoal" enctype="multipart/form-data">
        <div class="modal-header">
          <h5 class="modal-title">Form Soal Ujian</h5>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id_soal" id="id_soal">

          <div class="form-group mb-2">
            <label for="id_sesi">Pilih Jadwal Sesi Ujian</label>
            <select name="id_sesi" id="selectSesi" class="form-control" required>
              <?php foreach ($sesi as $s): ?>
                <option value="<?= $s['id_sesi'] ?>" data-kode="<?= strtolower($s['nama_sesi']) ?>">
                  <?= $s['nama_sesi'] ?>
                </option>
              <?php endforeach ?>
            </select>
          </div>

          <div class="form-group mb-2">
            <label for="id_kategori">Kategori Soal</label>
            <select name="id_kategori" id="selectKategori" class="form-control" required>
              <?php foreach ($kategori as $k): ?>
                <option value="<?= $k['id_kategori'] ?>" data-kode="<?= strtolower($k['nama_kategori']) ?>"
                  <?= @$soal->id_kategori == $k['id_kategori'] ? 'selected' : '' ?>>
                  <?= $k['nama_kategori'] ?>
                </option>
              <?php endforeach ?>
            </select>
          </div>

          <div class="form-group mb-2">
            <label>Pertanyaan</label>
            <textarea name="pertanyaan" id="pertanyaan" class="form-control" rows="5" required></textarea>
          </div>

          <!-- <div class="form-group">
            <label>Upload Gambar (opsional) :</label>
            <input type="file" name="gambar" class="form-control" accept="image/*">

            <?php if (!empty($soal->gambar)): ?>
              <div class="mt-2">
                <p>Gambar saat ini:</p>
                <img src="<?= base_url('dist/uploads/gambar_soal/' . $soal->gambar) ?>" style="height:60px;">
                <div class="form-check mt-2">
                  <input type="checkbox" name="hapus_gambar" id="hapus_gambar" value="1">
                  <label class="form-check-label" for="hapus_gambar">Hapus Gambar</label>
                </div>
              </div>
            <?php endif; ?>
          </div> -->

          <div class="form-group">
            <label>Upload Gambar (opsional) :</label>
            <input type="file" name="gambar" class="form-control" accept="image/*">
            <div class="mt-2">
              <p>Gambar saat ini:</p>
              <div id="previewGambar" class="mt-2" style="display: none;">
                <img id="gambarSaatIni" src="" style="height: 60px;" class="mb-1">
                <div class="form-check">
                  <input type="checkbox" class="form-check-input" name="hapus_gambar" id="hapus_gambar" value="1">
                  <label class="form-check-label" for="hapus_gambar">Hapus Gambar</label>
                </div>
              </div>
              <!-- Hidden input untuk nama file gambar lama -->
              <input type="hidden" name="gambar_lama" id="gambar_lama">
            </div>
          </div>

          <!-- <div class="form-group">
            <label>Upload Gambar (opsional)</label>
            <input type="file" name="gambar" class="form-control" accept="image/*">
            <?php if (!empty($soal->gambar)): ?>
              <p class="mt-2">Gambar saat ini: <img src="<?= base_url('dist/uploads/gambar_soal/' . $soal->gambar) ?>" style="height:60px;"></p>
            <?php endif; ?>
          </div> -->

          <?php foreach (['a', 'b', 'c', 'd'] as $opt): ?>
            <div class="row form-group">
              <div class="col-md-10">
                <label>Opsi <?= strtoupper($opt) ?></label>
                <textarea name="opsi_<?= $opt ?>" class="form-control" required><?= @$soal->{'opsi_'.$opt} ?></textarea>
              </div>
              <div class="col-md-2">
                <label>Skor Opsi <?= strtoupper($opt) ?></label>
                <input type="number" name="skor_<?= $opt ?>" class="form-control" value="<?= @$soal->{'skor_'.$opt} ?? 0 ?>" required>
              </div>
            </div>
          <?php endforeach; ?>

          <!-- Opsi E hanya untuk TKP -->
          <div class="opsi-e-group" style="display:none;">
            <div class="row form-group">
              <div class="col-md-10">
                <label>Opsi E</label>
                <textarea name="opsi_e" class="form-control"><?= @$soal->opsi_e ?></textarea>
              </div>
              <div class="col-md-2">
                <label>Skor Opsi E</label>
                <input type="number" name="skor_e" class="form-control" value="<?= @$soal->skor_e ?? 0 ?>">
              </div>
            </div>
          </div>
          <div class="form-group" id="jawabanGroup">
            <label>Jawaban Benar</label>
            <select name="jawaban" id="selectJawaban" class="form-control">
              <option value="">-- Pilih Jawaban --</option>
              <?php foreach (['A','B','C','D','E'] as $j): ?>
                <option value="<?= $j ?>" <?= @$soal->jawaban == $j ? 'selected' : '' ?>><?= $j ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Simpan</button>
          <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
        </div>
      </form>
    </div>
  </div>
</div>

