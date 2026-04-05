<div class="section-body">
    <div class="card">
        <div class="card-header">
            <h4><?= htmlspecialchars($title) ?></h4>
            
                <div class="card-header-action">
                    <?php if (cek_akses('tambah')): ?>
                    <a href="<?= base_url('epermenperin/t_permintaan'); ?>" class="btn btn-primary">
                        <i class="fa fa-plus"></i> Buat Permintaan
                    </a>
                    <?php endif ?>
                </div>    
            
            
        </div>

        <div class="card-body table-responsive">
            <table id="tablePermintaan" class="table table-striped table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th style="width:40px">No</th>
                        <th>Kode</th>
                        <th>Judul</th>
                        <th style="width:80px">Tahun</th>
                        <th style="width:130px">Dok/OPD</th>
                        <th style="width:130px">Tanggal Permintaan</th>
                        <th style="width:120px">Deadline</th>
                        <th style="width:90px">Progress</th>
                        <th style="width:90px">Status</th>
                        <th style="width:90px">Aksi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>
