<section class="section">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="container">
                            <div class="input-group mb-3">
                                <select id="folder_list" name="folder" class="form-control">
                                    <option value="">Pilih Folder</option>
                                </select>
                            </div>
                        </div>


                        <div class="container">
                            <form id="createFolderForm">
                                <div class="input-group mb-3">
                                    <input type="text" id="folder_name" name="folder_name" class="form-control" placeholder="Nama Folder Baru">
                                    <button type="submit" class="btn btn-primary">Buat Folder</button>
                                </div>
                            </form>
                            <div id="responseMessage"></div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Nama File</th>
                                        <th>Download</th>
                                    </tr>
                                </thead>
                                <?php 
                                $no = 1;
                                foreach ($files as $file): ?>
                                    <tr>
                                        <td><?= $no++;?></td>
                                        <td><?= $file->file_spt ?></td>
                                        <td>
                                            <?php if (!empty($file->public_url)): ?>
                                                <a href="<?= $file->public_url ?>" target="_blank">Lihat File</a>
                                            <?php else: ?>
                                                <span class="text-danger">Tidak Ada Link Publik</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
