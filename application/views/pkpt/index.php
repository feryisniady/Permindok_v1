<div class="section-body">
  <div class="card">
    <div class="card-header">
      <h4><?= $title; ?></h4>
      <div class="card-header-action">
        <?php if (cek_akses('tambah')): ?>
          <button class="btn btn-primary mb-4" data-toggle="modal" data-target="#modalPKPT">
            <i class="fa fa-plus"></i> Tambah PKPT
          </button>

          <!-- <button class="btn btn-primary mb-4" data-toggle="modal" data-target="#modalKegPKPT">
            <i class="fa fa-plus"></i> Tambah Kegiatan PKPT
          </button> -->

        <?php endif ?>
        
      </div>
    </div>
    <div class="card-body table-responsive">
      <table class="table table-bordered table-hover" style="width:100%" id="tablePKPT">
        <thead>
          <tr class="text-center">
            <th>#</th>
            <th>Tahun</th>
            <th>Nomor PKPT</th>
            <th>Tanggal PKPT</th>
            <th>Inputer</th>
            <th>Aksi</th>
            <th>Tambah Kegiatan</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>
  </div>


  <!-- Modal Tambah/Edit PKPT -->
  <div class="modal fade" id="modalPKPT" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <form id="formTambahPKPT" enctype="multipart/form-data">
          <div class="modal-header">
            <h5 class="modal-title">Form Input PKPT</h5>
          </div>
          <div class="modal-body">
            <input type="hidden" name="id_pkpt" id="id_pkpt">
            <div class="form-group">
              <label>Tahun</label>
              <input type="number" name="tahun" class="form-control" value="<?= $row->tahun ?? date('Y') ?>" id="tahun">
            </div>
            <div class="form-group">
              <label>Nomor PKPT</label>
              <input type="text" name="nomor_pkpt" class="form-control" id="nomor_pkpt">
            </div>
            <div class="form-group">
              <label>Tanggal SPM</label>
              <div class="input-group">
                <input type="text" class="form-control" id="tgl_pkpt" name="tgl_pkpt">
                <div class="input-group-append">
                  <span class="input-group-text"><i class="fa fa-calendar"></i></span>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-primary" id="btnSimpan">Simpan</button>
            <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
          </div>
        </form>
      </div>
    </div>
  </div>


  <!-- <div class="modal fade" id="modalKegPKPT" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-body">

          <form id="formKegiatanPKPT">
            <input type="text" name="id_pkpt" id="id_keg_pkpt">

            <div class="form-group">
              <label>Uraian Kegiatan</label>
              <textarea name="uraian_kegiatan" class="form-control" required></textarea>
            </div>

            <div class="form-group">
              <label>Jenis Pengawasan</label>
              <select name="id_jenis" class="form-control" required>
                <option value="">- Pilih -</option>
                <?php foreach ($jenis_pengawasan as $j): ?>
                  <option value="<?= $j['id_jenis_pengawasan'] ?>"><?= $j['jenis'] ?></option>
                <?php endforeach ?>
              </select>
            </div>

            <div class="form-group">
              <label>Entitas Pengawasan</label>
              <select name="entitas[]" class="form-control select2" multiple required style="width:100%">
                <?php foreach ($skpd as $s): ?>
                  <option value="<?= $s['id_skpd'] ?>"><?= $s['nm_skpd'] ?></option>
                <?php endforeach ?>
              </select>
            </div>

            <div class="form-group">
              <label>Periode</label>
              <div class="input-group">
                <input type="text" class="form-control" name="periode_awal" id="periode_awal" placeholder="Mulai">
                <input type="text" class="form-control" name="periode_akhir" id="periode_akhir" placeholder="Selesai">
              </div>
            </div>

            <div class="modal-footer">
              <button type="submit" class="btn btn-primary" id="btnSimpanKegiatan">Simpan</button>
              <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div> -->

  <!-- Form Input PKPT - Versi Refactor Dinamis -->
  <div class="modal fade" id="modalKegPKPT" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-body">
          <form id="form_pkpt_kegiatan" method="post">
            <input type="text" name="id_pkpt" id="id_keg_pkpt">
            <div class="row">
              <!-- 1. Informasi Umum Pengawasan -->
              <div class="col-md-12">
                <h5 class="mb-2">Informasi Umum Pengawasan</h5>
                <div class="form-group">
                  <label>Entitas yang diawasi <small class="text-danger">(multiple)</small></label>
                  <select name="entitas[]" class="form-control select2" style="width: 100%;" multiple required>
                    <?php foreach($skpd as $s): ?>
                      <option value="<?= $s['id_skpd'] ?>"><?= $s['nm_skpd'] ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="form-group">
                  <label>Area Pengawasan</label>
                  <input type="text" name="area" class="form-control" required>
                </div>
                <div class="form-group">
                  <label>Jenis Pengawasan</label>
                  <select name="jenis" class="form-control select2" style="width: 100%;" required>
                    <option value="Audit Kinerja">Audit Kinerja</option>
                    <option value="Audit Ketaatan">Audit Ketaatan</option>
                    <option value="Audit Dengan Tujuan Tertentu">ADTT</option>
                    <option value="Evaluasi">Evaluasi</option>
                  </select>
                </div>
                <div class="form-group">
                  <label>Tujuan / Sasaran</label>
                  <textarea name="tujuan" class="form-control" rows="2"></textarea>
                </div>
                <div class="form-group">
                  <label>Ruang Lingkup</label>
                  <textarea name="ruang_lingkup" class="form-control" rows="2"></textarea>
                </div>
                <div class="form-group">
                  <label>Risiko Audit</label>
                  <select name="risiko" class="form-control select2" style="width: 100%;" required>
                    <option value="Tinggi">Tinggi</option>
                    <option value="Sedang">Sedang</option>
                    <option value="Rendah">Rendah</option>
                  </select>
                </div>
              </div>
            </div>

            <!-- 2. Jadwal -->
            <h5 class="mb-2">Jadwal Pengawasan</h5>
            <div class="row form-group">
              <div class="col-md-6 mb-2">
                <label>Jadwal RMP</label>
                <input type="text" name="rmp" class="form-control" placeholder="Contoh: Mg-II Jan 2025">
              </div>
              <div class="col-md-6">
                <label>Jadwal RPL</label>
                <input type="text" name="rpl" class="form-control" placeholder="Contoh: Mg-III Jan 2025">
              </div>
            </div> 

            <div class="row form-group">
              <div class="col-md-12">
                <label>Tanggal Pelaksanaan</label>
                <input type="text" name="tanggal_pelaksanaan" class="form-control daterange">
              </div>
            </div>
          </div>

          <!-- 3. Personil Tim -->
          <div class="form-group">
            <div class="col-md-12">
              <h5 class="mb-2">Tim Pengawasan</h5>
              <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-bordered card-header bg-white mb-2" style="width: 100%;">
                    <thead>
                      <tr>
                        <th class="text-center">Nama Pegawai</th>
                        <th class="text-center">Jabatan dalam Tim</th>
                        <th class="text-center">Jumlah HP</th>
                        <th class="text-center">Aksi</th>
                      </tr>
                    </thead>
                    <tbody id="dynamicTableTim">
                      <tr>
                        <td>
                          <select name="id_pegawai[]" class="form-control select2" id="pegawai-options">
                            <option value="">-- Pilih Pegawai --</option>
                            <?php foreach ($pegawai as $p) : ?>
                              <option value="<?= $p['id_mst_pegawai'] ?>"><?= $p['nip'] . " | " . $p['nama'] ?></option>
                            <?php endforeach; ?>
                          </select>
                        </td>
                        <td>
                          <input type="text" name="jabatan_tim[]" class="form-control" placeholder="Contoh: Ketua Tim / Anggota">
                        </td>
                        <td>
                          <input type="text" name="hp[]" class="form-control" placeholder="Jumlah HP">
                        </td>
                        <td class="text-center">
                          <button type="button" class="btn btn-danger btn-sm remove-tr"><i class="fa fa-trash"></i></button>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                  <button type="button" id="addTim" class="btn btn-sm btn-primary mb-2">
                    <i class="fa fa-plus"></i> Tambah Tim
                  </button>
                </div>
              </div>

              <div class="form-group">
                <label>HP / PJ / WPJ / Dalnis / KT / AT</label>
                <div class="row">
                  <div class="col"><input type="number" name="hp" class="form-control" placeholder="HP"></div>
                  <div class="col"><input type="number" name="pj" class="form-control" placeholder="PJ"></div>
                  <div class="col"><input type="number" name="wpj" class="form-control" placeholder="WPJ"></div>
                </div>
                <div class="row mt-2">
                  <div class="col"><input type="number" name="dalnis" class="form-control" placeholder="Dalnis"></div>
                  <div class="col"><input type="number" name="kt" class="form-control" placeholder="KT"></div>
                  <div class="col"><input type="number" name="at" class="form-control" placeholder="AT"></div>
                </div>
              </div>
              <div class="form-group">
                <label>Total JP</label>
                <input type="number" name="jp" class="form-control" required>
              </div>
            </div>
          </div>

          <!-- 4. Output -->
          <div class="col-md-12">
            <h5 class="mb-2">Output Pengawasan</h5>
            <div class="row">
              <div class="col-md-4">
                <label>Jumlah Laporan</label>
                <input type="number" name="laporan" class="form-control">
              </div>
              <div class="col-md-4">
                <label>Anggaran (Rp)</label>
                <input type="text" name="anggaran" class="form-control rupiah">
              </div>
              <div class="col-md-4">
                <label>Sarana & Prasarana</label>
                <textarea name="sarana" class="form-control" rows="1"></textarea>
              </div>
            </div>
          </div>
        </div>

        <hr>
        <div class="text-end">
          <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan</button>
          <button type="reset" class="btn btn-secondary">Reset</button>
        </div>
      </form>
    </div>
  </div>
</div>
</div>



</div>

