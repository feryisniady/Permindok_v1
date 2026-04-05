<div class="section-body">
	<div class="card">
		<div class="card-header">
			<h4><?= $title; ?></h4>
			<div class="card-header-action">
				<button class="btn btn-primary btn-sm" id="btnTambah">
					<i class="fa fa-plus"></i> Tambah Data
				</button>
			</div>
		</div>

		<div class="card-body">
			<table id="crudTable" class="table table-bordered table-hover" style="width:100%">
				<thead class="text-center">
					<tr>
						<th>No</th>
						<?php foreach ($columns as $meta): ?>
							<th><?= $meta['label']; ?></th>
						<?php endforeach; ?>
						<th>Aksi</th>
					</tr>
				</thead>
			</table>
		</div>
	</div>
</div>

<!-- Modal Dinamis -->
<div class="modal fade" id="modalCrud" tabindex="-1" role="dialog">
	<div class="modal-dialog" role="document">
		<form id="formCrud" enctype="multipart/form-data">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Form <?= $title; ?></h5>
					<button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
				</div>
				<div class="modal-body">
					<input type="hidden" name="<?= $pk; ?>">
					<?php foreach ($columns as $name => $meta): ?>
						<div class="form-group">
							<label><?= $meta['label']; ?> <?= !empty($meta['required']) ? '<span class="text-danger">*</span>' : '' ?></label>

							<?php if (($meta['type'] ?? '') === 'textarea'): ?>
								<textarea name="<?= $name; ?>" class="form-control" rows="3"></textarea>

							<?php elseif (($meta['type'] ?? '') === 'select' && !empty($meta['options'])): ?>
							<select name="<?= $name; ?>" class="form-control">
								<option value="">-- Pilih <?= $meta['label']; ?> --</option>
								<?php foreach ($meta['options'] as $opt): ?>
									<option value="<?= $opt; ?>"><?= $opt; ?></option>
								<?php endforeach; ?>
							</select>

						<?php elseif (($meta['type'] ?? '') === 'relasi'): ?>
							<select name="<?= $name; ?>" class="form-control">
								<option value="">-- Pilih <?= $meta['label']; ?> --</option>
								<?php
								if (!empty($meta['table'])):
									$list = $this->db_conn->select($meta['key'].','.$meta['value'])->get($meta['table'])->result_array();
									foreach ($list as $row):
										?>
										<option value="<?= $row[$meta['key']]; ?>"><?= $row[$meta['value']]; ?></option>
									<?php endforeach; endif; ?>
								</select>

							<?php elseif (($meta['type'] ?? '') === 'file'): ?>
								<?php 
								$accepts = '';
								if (isset($meta['accept'])) {
									$arr = explode(',', $meta['accept']);
									$formatted = [];
									foreach ($arr as $ext) {
										$formatted[] = '.' . trim($ext);
									}
									$accepts = implode(',', $formatted);
								}
								?>
								<input type="file" name="<?= $name; ?>" class="form-control" accept="<?= $accepts; ?>">

							<?php else: ?>
								<input type="<?= $meta['type'] ?? 'text'; ?>" name="<?= $name; ?>" class="form-control">
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>
				<div class="modal-footer">
					<button type="submit" class="btn btn-success">Simpan</button>
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
				</div>
			</div>
		</form>
	</div>
</div>

<script src="<?= base_url('dist/assets/js/template_crud.js'); ?>"></script>
