<section class="section">

    <!-- Summary Cards -->
    <div class="row g-3">
        <div class="col-md-3">
            <div class="card card-kpi shadow-sm">
                <div class="card-body text-center">
                    <div class="text-muted"><h6>Total Upload</h6></div>
                    <h1 class="text-success" id="cUploaded">0</h1>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-kpi shadow-sm">
                <div class="card-body text-center">
                    <div class="text-muted"><h6>Total Belum Upload</h6></div>
                    <h1 class="text-danger" id="cBelum">0</h1>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-kpi shadow-sm">
                <div class="card-body text-center">
                    <div class="text-muted"><h6>% Upload</h6></div>
                    <h1 class="text-primary" id="cPctUpload">0%</h1>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-kpi shadow-sm">
                <div class="card-body text-center">
                    <div class="text-muted"><h6>% Belum Upload</h6></div>
                    <h1 class="text-primary" id="cPctBelum">0%</h1>
                </div>
            </div>
        </div>
    </div>

    <!-- TITLE + FILTER TAHUN -->
    <div class="card">
        <div class="card-body">
            <div class="d-flex align-items-center gap-2 mb-2">

                <h3 class="fw-bold mb-0">
                    <img src="<?= base_url('dist/assets/img/logo/trunojoyo.png');?>" width="28" class="me-2">
                    Rekap Per Tahun <span id="lblTahun"><?= date('Y') ?></span>
                </h3>

                <div style="height:1px;background:#00b894;flex:1;"></div>
                <select id="filterTahun" class="form-control" style="max-width:180px;">
                    <option value="<?= date('Y') ?>"><?= date('Y') ?></option>
                </select>
            </div>
        </div>
    </div>

    <!-- Tabel -->
    <div class="card mt-4 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0" id="tblRekap" style="width:100%">
                    <thead class="table-light">
                        <tr class="text-center">
                            <th>No</th>
                            <th>Perangkat Daerah</th>
                            <th>Total Diminta</th>
                            <th>Terpenuhi</th>
                            <th>Sisa Belum</th>
                            <th>Progress</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card mt-4 shadow-sm">
        <div class="card-body mb-3">
            <div class="mb-4">

                <h5 class="fw-bold mt-2" id="monSummary">
                    <img src="<?= base_url('dist/assets/img/logo/trunojoyo.png');?>" width="28" class="me-2">
                    Monitoring upload ≤ 5 hari Tahun <span id="lblTahun2"><?= date('Y') ?></span>
                </h5>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0" id="tblMonitoring" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">No</th>
                            <th>Nama SKPD</th>
                            <th width="25%">Upload Terakhir</th>
                            <!-- <th width="20%">Selisih Waktu</th> -->
                            <th width="10%">Upload ≤ 5 Hari</th>
                            <th width="15%">Status</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<!-- Modal Sisa -->
<div class="modal fade" id="modalSisa" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"> SKPD : <small><span id="mNamaSkpd" class="text-primary"></span></small></h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered w-100" id="tblDetailSisa">
                        <thead>
                            <tr class="bg-light text-center">
                                <th width="5%">No</th>
                                <th width="15%">Kode</th>
                                <th width="10%">Tahun</th>
                                <th width="15%">Deadline</th>
                                <th width="35%">Nama Dokumen</th>
                                <th width="10%">Tipe</th>
                                <th width="10%">Status</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
<script src="<?= base_url('dist/assets/js/epermenperin/rekap_matriks.js') ?>"></script>