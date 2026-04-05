<style type="text/css">
  #backup-progress .progress {
    height: 25px;
  }

</style>
<div class="section-body">
  <div class="card-header-action mt-2">
    <div class="card profile-widget">
      <div class="profile-widget-header">                     
        <img src="<?= base_url(); ?>dist/assets/img/logo/trunojoyo.png" class="profile-widget-picture">
      </div>
      <div class="profile-widget-description">
        <div class="profile-widget-name">Fitur Backup Database 
          <div class="text-muted d-inline font-weight-normal">
            <div class="slash"></div> #InspektoratDaerah
          </div>
        </div>
        Merupakan salah satu komponen penting dalam menjaga integritas dan keamanan data pada sistem aplikasi. Dengan fitur ini, administrator dapat melakukan pencadangan (backup) seluruh isi database secara otomatis maupun manual, sehingga apabila terjadi kerusakan sistem, kehilangan data, atau serangan siber, data yang telah dicadangkan dapat dipulihkan dengan mudah.
        <ol>
          <ul>
            <li><strong>Klik tombol "Backup DB Sekarang".</strong></li>
            <li>Sistem akan memproses seluruh data database menjadi satu file SQL.</li>
            <li>File dapat langsung diunduh, dan tersimpan di folder <b>/backup</b> sistem untuk dokumentasi internal.</li>
            <li>Riwayat backup akan otomatis tercatat di tabel log.</li>
          </ul>
        </ol>
      </div>

      <div class="card-footer text-center">
        <div id="backup-progress" style="display: none; margin-top: 10px;">
          <div class="progress">
            <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary" 
            role="progressbar" style="width: 100%">Sedang memproses backup...
          </div>
        </div>
      </div>
    </div>

      <!-- <button class="btn btn-primary" id="btn-backup"><i class="fa fa-database mt-2"></i> 
        <h4 class="mt-2">Backup DB Sekarang...!!!</h4>
      </button> -->
      <div class="card-header">
        <button class="btn btn-primary mb-3" id="btn-backup">
          <h4><i class="fas fa-database"></i> Backup Db...!!!</h4>
        </button>
      </div>
    </div>
  </div>
</div>