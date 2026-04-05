  <div class="card">
    <div class="card-header">
      <h4><?= $title; ?></h4>
      <div class="card-header-action">
        <?php if (cek_akses('tambah')): ?>
          <button class="btn btn-lg btn-primary" data-toggle="modal" data-target="#modalInputSpm">
            <i class="fa fa-plus"></i> Tambah SPM
          </button>
        <?php endif; ?>
      </div>
    </div>
    <div class="card-body">
      <div class="form-group">  


        <form id="formUploadMateri" enctype="multipart/form-data">
          <input type="text" name="judul" class="form-control mb-2" placeholder="Judul Materi" required>
          <textarea name="deskripsi" class="form-control mb-2" placeholder="Deskripsi" required></textarea>
          <input type="file" name="video" class="form-control mb-2" accept="video/mp4,video/webm" required>
          <input type="file" name="modul" class="form-control mb-2" accept="application/pdf" required>
          <input type="number" name="jam_pelajaran" class="form-control mb-2" placeholder="Jam Pelajaran" required>
          <button type="submit" class="btn btn-success">Upload</button>
        </form>
      </div>

    </div>
  </div>


  <div class="card">
    <div class="card-header">
      <h4>Input Group Text</h4>
    </div>
    <div class="card-body">
      <div class="form-group">
        <div class="input-group mb-2">
          <div class="input-group-prepend">
            <div class="input-group-text">@</div>
          </div>
          <input type="text" class="form-control" id="inlineFormInputGroup" placeholder="Username">
        </div>
      </div>
      <div class="form-group">
        <div class="input-group mb-2">
          <input type="text" class="form-control text-right" id="inlineFormInputGroup2" placeholder="Your URL">
          <div class="input-group-append">
            <div class="input-group-text">.com</div>
          </div>
        </div>
      </div>
      <div class="form-group">
        <div class="input-group mb-3">
          <div class="input-group-prepend">
            <span class="input-group-text">$</span>
          </div>
          <input type="text" class="form-control" aria-label="Amount (to the nearest dollar)">
          <div class="input-group-append">
            <span class="input-group-text">.00</span>
          </div>
        </div>
      </div>
    </div>
  </div>
