<div class="modal fade" id="modalGlobal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-body">

                <form id="formKegiatanPKPT">
                    <input type="hidden" name="id_pkpt" value="<?= $id_pkpt ?>">

                    <div class="form-group">
                        <label>Uraian Kegiatan</label>
                        <textarea name="uraian_kegiatan" class="form-control" required></textarea>
                    </div>

                    <div class="form-group">
                        <label>Jenis Pengawasan</label>
                        <select name="id_jenis" class="form-control" required>
                            <option value="">- Pilih -</option>
                            <?php foreach ($jenis as $j): ?>
                                <option value="<?= $j['id'] ?>"><?= $j['nama_jenis'] ?></option>
                            <?php endforeach ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Entitas Pengawasan</label>
                        <select name="entitas[]" class="form-control select2" multiple required>
                            <?php foreach ($entitas as $e): ?>
                                <option value="<?= $e['id_skpd'] ?>"><?= $e['nama_skpd'] ?></option>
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
</div>