<div class="card">
  <div class="card-body text-center">
    <h4>Sesi Ujian Belum Dimulai</h4>
    <?php if ($jadwal): ?>
     <p>Waktu sesi dimulai: <strong><?= $jadwal->waktu_mulai ?></strong></p>
   <?php else: ?>
     <p>Silakan tunggu hingga waktu dimulai <strong><?= date('H:i:s', $jadwal) ?></strong></p>
   <?php endif; ?>
 </div>
</div>


