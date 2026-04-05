<div class="mb-3">
  <div class="alert alert-warning text-center mb-2">
    <i class="far fa-clock"></i><strong> Sisa Waktu :</strong>
    <span id="countdown-timer" class="fw-bold fs-5">Memuat...</span>
  </div>
  <div class="progress">
    <div id="progress-ujian" class="progress-bar bg-success progress-bar-striped" 
    role="progressbar" style="width: 100%" 
    aria-valuenow="100" aria-valuemin="0" aria-valuemax="100">
  </div>
</div>
</div>

<div class="row">
  <!-- Kolom Soal -->
  <div class="col-md-9">
    <div class="card mb-3">
      <div class="card-body">
        <div class="alert alert-primary mb-3">
          <i class="fas fa-layer-group text-primary"></i>
          <strong>Kategori Soal:</strong> <?= $soal->nama_kategori ?>
        </div>

        <h5 class="mb-3">Soal <?= $nomor ?> dari <?= $total_soal ?>:</h5>

        <?php if ($soal->gambar): ?>
          <div class="text-center mb-3">
            <img src="<?= base_url('dist/uploads/gambar_soal/' . $soal->gambar) ?>" 
            alt="Gambar Soal" class="img-fluid rounded border" 
            style="max-height:250px;">
          </div>
        <?php endif; ?>

        <p><?= $soal->pertanyaan ?></p>

        <form id="formJawaban">
          <input type="hidden" name="id_jawaban" value="<?= $jawaban->id ?>">

          <?php
            // Tentukan opsi berdasarkan kategori soal
          $opsi = strtolower($soal->nama_kategori) === 'tkp' ? ['A','B','C','D','E'] : ['A','B','C','D'];
          foreach ($opsi as $opt):
            $isi_opsi = $soal->{'opsi_' . strtolower($opt)};
            if (!empty($isi_opsi)):
              ?>
              <div class="form-check mb-2">
                <input class="form-check-input" type="radio" 
                name="jawaban" id="opsi_<?= $opt ?>" 
                value="<?= $opt ?>" <?= ($jawaban->jawaban === $opt ? 'checked' : '') ?>>
                <label class="form-check-label" for="opsi_<?= $opt ?>">
                  <strong><?= $opt ?>.</strong> <?= $isi_opsi ?>
                </label>
              </div>
              <?php 
            endif;
          endforeach; 
          ?>
        </form>
      </div>
    </div>
  </div>

  <!-- Kolom Navigasi Soal -->
  <div class="col-md-3">
    <div class="card sticky-top">
      <div class="card-body">
        <h6 class="mb-2">🔢 Nomor Soal:</h6>
        <div class="d-flex flex-wrap gap-2 justify-content-start">
          <?php for ($i = 1; $i <= $total_soal; $i++): ?>
            <?php
            $j = $list_soal[$i - 1];
            $isAnswered = !empty($j->jawaban);
            $warna = $i == $nomor ? 'btn-warning' : ($isAnswered ? 'btn-primary' : 'btn-outline-danger');
            ?>
            <a href="<?= base_url('peserta/ujian/soal/' . $i) ?>" 
             class="btn btn-sm <?= $warna ?>"><?= $i ?></a>
           <?php endfor; ?>
         </div>

         <hr>
         <?php if ($nomor == $total_soal): ?>
          <button type="button" class="btn btn-primary w-100 mt-2" id="btnSelesaiUjian">
            <i class="fas fa-check-circle"></i> Selesai Ujian
          </button>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>