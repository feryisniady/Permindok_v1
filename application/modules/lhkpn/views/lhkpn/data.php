<section class="section">
	<div class="row">
		<div class="col-md-12">
			<div class="card">
				<div class="card-body">
					<!-- <div class="row">
						<div class="col-md-3">
							<div class="card bg-primary text-white">
								<div class="card-body">
									📂 Total File: <span id="totalFiles">0</span>
								</div>
							</div>
						</div>
						<div class="col-md-3">
							<div class="card bg-success text-white">
								<div class="card-body">
									✅ File Ada: <span id="fileAda">0</span>
								</div>
							</div>
						</div>
						<div class="col-md-3">
							<div class="card bg-warning text-dark">
								<div class="card-body">
									⚠️ File Hilang: <span id="fileHilang">0</span>
								</div>
							</div>
						</div>
						<div class="col-md-3">
							<div class="card bg-danger text-white">
								<div class="card-body">
									❌ Tidak Ada: <span id="fileTidakAda">0</span>
								</div>
							</div>
						</div>
					</div> -->
					<div class="table-responsive">
						<table class="table table-bordered table-hover" id="datatable-response" style="width:100%">
							<thead>
								<tr style="text-align: center;">
									<th>No</th>
									<th>NIP</th>
									<th>Perangkat Daerah</th>
									<th>Status</th>
									<th>File SPT</th>
									<th>Status FIle</th>	
								</tr>
							</thead>
						</table>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- Modal untuk View File -->
	<div class="modal fade" id="fileModal" tabindex="-1" role="dialog" aria-labelledby="fileModalLabel" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header bg-primary text-white">
					<h5 class="modal-title" id="fileModalLabel">Tambah Data Response</h5>
				</div>
				<div class="modal-body">
					<div class="modal-body text-center">
						<iframe id="pdfFrame" src="" style="width:100%; height:600px; display:none; border:none;"></iframe>
						<img id="imageView" src="" style="max-width:100%; height:auto; display:none;">
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-danger" data-dismiss="modal">
							<i class="fas fa-times"></i> Batal
						</button>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
