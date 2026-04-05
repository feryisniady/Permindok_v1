<div class="section-body">
    <div class="card">
        <div class="card-header">
            <h4><?= $title; ?></h4>
            <div class="card-header-action">
                <button class="btn btn-primary" data-toggle="modal" data-target="#modalAssignMenu">
                    <i class="fa fa-key"></i> Tambah Akses Menu
                </button>
            </div>
        </div>
        
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover" id="myTable">
                <thead>
                    <tr class="text-center">
                        <th>#</th>
                        <th>Nama Role</th>
                        <th>Akses Menu</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1; 
                    foreach ($roles as $role) : ?>
                        <tr>
                            <td class="text-center"><?= $no++;?></td>
                            <td><?= $role['nama_role']; ?></td>
                            <td>
                                <?php if (strtolower($role['nama_role']) === 'superadmin'): ?>
                                    <?php foreach ($menus as $m): ?>
                                        <span class="badge badge-info"><?= $m['nama_menu']; ?></span>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <?php foreach ($role['menus'] as $menu): ?>
                                        <span class="badge badge-info"><?= $menu; ?></span>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if (strtolower($role['nama_role']) === 'superadmin'): ?>
                                    <span class="badge badge-success"><?= "Full Akses" ?></span>
                                <?php else: ?>
                                    <a href="#" class="btn btn-sm btn-info edit-akses" data-id="<?= $role['id_roles']; ?>">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Assign -->
<div class="modal fade" id="modalAssignMenu" tabindex="-1" role="dialog" aria-labelledby="assignLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form id="formAssignMenu">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Assign Menu ke Role</h5>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Pilih Role</label>
                        <select name="id_roles" id="id_roles" class="form-control select2" style="width: 100%;">
                            <option value="" disabled>-- Pilih Role --</option>
                            <?php foreach ($roles as $role): ?>
                                <?php if (strtolower($role['nama_role']) !== 'superadmin'): ?>
                                    <option value="<?= $role['id_roles']; ?>"><?= $role['nama_role']; ?></option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>


                    </div>

                    <div id="menuCheckboxes">
                        <div class="table-responsive">
                            <table class="table table-bordered" style="width:100%">
                                <thead>
                                    <tr class="text-center">
                                        <th>Menu</th>
                                        <th>Akses</th>
                                        <th>Tambah</th>
                                        <th>Edit</th>
                                        <th>Hapus</th>
                                        <th>Lihat</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($menus as $menu): ?>
                                        <tr class="text-center">
                                          <td><?= $menu['nama_menu']; ?></td>
                                          <td><input type="checkbox" name="permissions[<?= $menu['id_menu']; ?>][akses]"></td>
                                          <td><input type="checkbox" name="permissions[<?= $menu['id_menu']; ?>][tambah]"></td>
                                          <td><input type="checkbox" name="permissions[<?= $menu['id_menu']; ?>][edit]"></td>
                                          <td><input type="checkbox" name="permissions[<?= $menu['id_menu']; ?>][hapus]"></td>
                                          <td><input type="checkbox" name="permissions[<?= $menu['id_menu']; ?>][lihat]"></td>
                                          <input type="hidden" name="permissions[<?= $menu['id_menu']; ?>][id_menu]" value="<?= $menu['id_menu']; ?>">
                                      </tr>
                                  <?php endforeach; ?>
                              </tbody>
                          </table>
                      </div>
                  </div>
              </div>
              <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Batal</button>
            </div>
        </div>
    </form>
</div>
</div>
