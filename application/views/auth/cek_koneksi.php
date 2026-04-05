<div class="section-body">
  <div class="card">
    <div class="card-body table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th><th>Nama Modul</th><th>Hostname</th><th>Username</th><th>Database</th><th>Status</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($list_db as $i => $row): ?>
                    <tr>
                        <td><?= $i+1 ?></td>
                        <td><?= $row->nama_module ?></td>
                        <td><?= $row->hostname ?></td>
                        <td><?= $row->username ?></td>
                        <td><?= $row->database ?></td>
                        <td class="text-center" id="status-<?= $row->id_konfigurasi ?>">
                            <span class="text-muted">Belum diuji</span>
                        </td>
                        <td>
                            <button onclick="tesKoneksi(<?= $row->id_konfigurasi ?>)" class="btn btn-sm btn-primary">Tes Koneksi</button>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div>
</div>
<script>
   
    function tesKoneksi(getId) {
        fetch(`<?= base_url('test_koneksi/cek_koneksi/') ?>${getId}`)
        .then(res => res.json())
        .then(data => {
            let el = document.getElementById('status-' + getId);
            if (data.status === 'success') {
                el.innerHTML = '<span class="badge bg-success">Connected</span>';
            } else {
                el.innerHTML = `
                <span class="badge bg-danger">Gagal</span><br>
                <small class="text-danger">${data.message}</small>
                `;
            }
        })
        .catch(err => {
            console.error(err);
            document.getElementById('status-' + getId).innerHTML = `
            <span class="badge bg-danger">Error</span><br>
            <small class="text-danger">Tidak dapat memproses</small>
            `;
        });
    }

</script>
