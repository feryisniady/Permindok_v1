<div class="card">
  <div class="card-header">
    <h4><?= isset($soal) ? 'Edit Soal' : 'Tambah Soal' ?></h4>
  </div>
  <form action="<?= base_url('soal_ujian/soal/simpan') ?>" method="post" enctype="multipart/form-data">
    <div class="card-body">
      <input type="hidden" name="id_soal" value="<?= @$soal->id_soal ?>">

      <div class="form-group">
        <label>Kategori Soal</label>
        <select name="id_kategori" id="selectKategori" class="form-control" required>
          <?php foreach ($kategori as $k): ?>
            <option value="<?= $k['id_kategori'] ?>" data-kode="<?= strtolower($k['nama_kategori']) ?>"
              <?= @$soal->id_kategori == $k['id_kategori'] ? 'selected' : '' ?>>
              <?= $k['nama_kategori'] ?>
            </option>
          <?php endforeach ?>
        </select>
      </div>

      <div class="form-group">
        <label>Pertanyaan</label>
        <textarea name="pertanyaan" class="form-control" required><?= @$soal->pertanyaan ?></textarea>
      </div>

      <div class="form-group">
        <label>Upload Gambar (opsional)</label>
        <input type="file" name="gambar" class="form-control" accept="image/*">
        <?php if (!empty($soal->gambar)): ?>
          <p class="mt-2">Gambar saat ini: <img src="<?= base_url('dist/uploads/gambar_soal/' . $soal->gambar) ?>" style="height:60px;"></p>
        <?php endif; ?>
      </div>

      <?php foreach (['a', 'b', 'c', 'd'] as $opt): ?>
        <div class="form-group">
          <label>Opsi <?= strtoupper($opt) ?></label>
          <textarea name="opsi_<?= $opt ?>" class="form-control" required><?= @$soal->{'opsi_'.$opt} ?></textarea>
        </div>
        <div class="form-group">
          <label>Skor Opsi <?= strtoupper($opt) ?></label>
          <input type="number" name="skor_<?= $opt ?>" class="form-control" value="<?= @$soal->{'skor_'.$opt} ?? 0 ?>" required>
        </div>
      <?php endforeach; ?>

      <!-- Opsi E hanya untuk TKP -->
      <div class="opsi-e-group" style="display:none;">
        <div class="form-group">
          <label>Opsi E</label>
          <textarea name="opsi_e" class="form-control"><?= @$soal->opsi_e ?></textarea>
        </div>
        <div class="form-group">
          <label>Skor Opsi E</label>
          <input type="number" name="skor_e" class="form-control" value="<?= @$soal->skor_e ?? 0 ?>">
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

    <div class="card-footer">
      <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Simpan</button>
      <a href="<?= base_url('soal_ujian') ?>" class="btn btn-secondary">Kembali</a>
    </div>
  </form>
</div>
