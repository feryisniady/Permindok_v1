<div class="card shadow-sm">
  <div class="card-body">
    <ul class="nav nav-pills mb-3" id="areaTabs">
      <?php foreach ($area as $a): ?>
        <li class="nav-item">
          <a class="nav-link nav-link-area" data-id="<?= $a['id_area']; ?>" href="#">
            <?= $a['nama_area']; ?>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>

    <div id="areaContent" class="p-4 border text-center text-muted">
      Pilih area untuk melihat hierarki data.
    </div>
  </div>
</div>

