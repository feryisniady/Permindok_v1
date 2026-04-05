<div class="section-body">
    <div class="card">
        <div class="card-header">
            <h4><?= htmlspecialchars($title) ?></h4>
            <div class="card-header-action">
                <a href="<?= base_url('epermenperin/permintaan'); ?>" class="btn btn-primary">Kembali</a>
            </div>
        </div>
        
        <div class="card">
            <div class="card-body">
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Judul Permintaan</label>
                        <input type="text" id="judul" class="form-control" placeholder="Contoh: Permintaan Dokumen BPK LRA 2025">
                    </div>
                    <div class="form-group col-md-2">
                        <label>Tahun</label>
                        <input type="number" id="tahun" class="form-control" value="<?= date('Y'); ?>">
                    </div>
                    <div class="form-group col-md-2">
                        <label>Deadline</label>
                        <input type="date" id="tgl_deadline" class="form-control">
                    </div>
                    <div class="form-group col-md-2">
                        <label>Kategori</label>
                        <select id="kategori" class="form-control">
                            <option value="BPK_FINANCIAL">BPK FINANCIAL</option>
                            <option value="BPK_NONFINANCIAL">BPK NON FINANCIAL</option>
                            <option value="INTERIM">INTERIM</option>
                        </select>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-6">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="mb-0">Pilih Dokumen</h6>
                            <div>
                                <label class="mb-0 mr-2"><input type="checkbox" id="chkAllDok"> Check All</label>
                                <span class="badge badge-light">Terpilih: <span id="cntDok">0</span></span>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table id="tableDok" class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width:40px">#</th>
                                        <th>Nama Dokumen</th>
                                        <th class="text-center" style="width:110px">Tipe</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="mb-0">Pilih OPD</h6>
                            <div>
                                <label class="mb-0 mr-2"><input type="checkbox" id="chkAllOpd"> Check All</label>
                                <span class="badge badge-light">Terpilih: <span id="cntOpd">0</span></span>
                                <span class="badge badge-info">Matrix: <span id="cntMatrix">0</span></span>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table id="tableOpd" class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width:40px">#</th>
                                        <th>OPD</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <hr>

                <div class="text-right">
                    <button id="btnSubmit" class="btn btn-primary">
                        <i class="fa fa-paper-plane"></i> Buat & Kirim Permintaan
                    </button>
                </div>

            </div>
        </div>
    </div>
</div>