(function () {
  "use strict";

  let tableMasterDok;

  $(document).ready(function () {

    // Fokus otomatis saat modal dibuka
    $('#modalDok').on('shown.bs.modal', function () {
      setTimeout(() => $('#nama_dokumen').trigger('focus'), 150);
    });

    // Ganti mode template (URL/UPLOAD)
    $('#contoh_format_type').on('change', function () {
      setTemplateMode($(this).val());
    });


    tableMasterDok = $('#tableMasterDok').DataTable({
      processing: true,
      serverSide: true,
      responsive: true,
      ajax: {
        url: baseURL + "epermenperin/master_dokumen/ajax_list",
        type: "POST"
      },
      columnDefs: [
        { targets: [0, 7], orderable: false },
        // center kolom: No Urut(1), Tipe(3), Template(5), Status(6), Aksi(7)
        { targets: [0,1,3,5,6,7], className: "text-center align-middle" },
        ]
    });

    $('#btnTambah').on('click', function () {
      resetForm();
      setTemplateMode($('#contoh_format_type').val() || 'URL');
      $('#modalTitle').text('Tambah Dokumen');
      $('#modalDok').modal('show');
    });

    $('#tableMasterDok').on('click', '.btn-edit', function () {
      const id = $(this).data('id');
      resetForm();

      $.get(baseURL + "epermenperin/master_dokumen/get/" + id, function (res) {
        if (!res.status) return Swal.fire('Error', res.message, 'error');

        const d = res.data;
        $('#id_dokumen').val(d.id_dokumen);
        $('#no_urut').val(d.no_urut);
        $('#nama_dokumen').val(d.nama_dokumen);
        $('#tipe_data').val(d.tipe_data);
        $('#jenis_ppk').val(d.jenis_ppk);
        $('#contoh_format_type').val(d.contoh_format_type || 'URL');
        $('#contoh_format_url').val(d.contoh_format_url || '');
        $('#is_active').val(d.is_active);

        $('#modalTitle').text('Edit Dokumen');
        $('#modalDok').modal('show');
      }, 'json');
    });

    $('#tableMasterDok').on('click', '.btn-upload', function () {
      const id = $(this).data('id');
      $('#formUpload')[0].reset();
      $('#up_id_dokumen').val(id);
      $('#modalUpload').modal('show');
    });

    $('#tableMasterDok').on('click', '.btn-hapus', function () {
      const id = $(this).data('id');

      Swal.fire({
        icon: 'warning',
        title: 'Yakin?',
        text: 'Dokumen akan dinonaktifkan (soft delete).',
        showCancelButton: true,
        confirmButtonText: 'Ya, nonaktifkan',
        cancelButtonText: 'Batal'
      }).then((r) => {
        if (!r.isConfirmed) return;

        $.post(baseURL + "epermenperin/master_dokumen/hapus/" + id, function (res) {
          if (!res.status) return Swal.fire('Gagal', res.message, 'error');
          Swal.fire('OK', res.message, 'success');
          tableMasterDok.ajax.reload(null, false);
        }, 'json');
      });
    });

    $('#formDok').on('submit', function (e) {
      e.preventDefault();

      // ====== VALIDASI CLIENT (Swal) ======
      const nama    = ($('#nama_dokumen').val() || '').trim();
      const noUrut  = parseInt($('#no_urut').val() || '0', 10);
      const tipe    = ($('#tipe_data').val() || '').trim();
      const formatType  = ($('#contoh_format_type').val() || 'URL').trim();
      const url         = ($('#contoh_format_url').val() || '').trim();
      if (formatType === 'URL' && url === '') {
        return Swal.fire({ icon: 'warning', title: 'Oops', text: 'Contoh Format URL wajib diisi jika mode = URL.' });
      }

      if (!nama) {
        return Swal.fire({ icon: 'warning', title: 'Oops', text: 'Nama dokumen wajib diisi.' });
      }

      if (Number.isNaN(noUrut) || noUrut < 0) {
        return Swal.fire({ icon: 'warning', title: 'Oops', text: 'No urut tidak valid.' });
      }

      if (!tipe) {
        return Swal.fire({ icon: 'warning', title: 'Oops', text: 'Tipe data wajib dipilih.' });
      }

      // Jika pilih URL, maka URL wajib diisi (biar konsisten)
      if (formatType === 'URL' && url === '') {
        return Swal.fire({ icon: 'warning', title: 'Oops', text: 'Contoh Format URL wajib diisi jika tipe = URL.' });
      }

      // konfirmasi sebelum simpan
      Swal.fire({
        icon: 'question',
        title: 'Simpan data?',
        text: 'Pastikan data sudah benar.',
        showCancelButton: true,
        confirmButtonText: 'Simpan',
        cancelButtonText: 'Batal'
      }).then((r) => {
        if (!r.isConfirmed) return;

        Swal.fire({ title: "Menyimpan...", allowOutsideClick: false, didOpen: () => Swal.showLoading() });

        $.ajax({
          url: baseURL + "epermenperin/master_dokumen/simpan",
          type: "POST",
          data: $('#formDok').serialize(),
          dataType: "json",
          success: function (res) {
            if (!res.status) {
              return Swal.fire('Gagal', res.message || 'Validasi server gagal', 'error');
            }

            $('#modalDok').modal('hide');
            Swal.fire('Sukses', res.message, 'success');
            tableMasterDok.ajax.reload(null, false);
          },
          error: function () {
            Swal.fire('Error', 'Terjadi kesalahan server', 'error');
          }
        });
      });
    });


    $('#formUpload').on('submit', function (e) {
      e.preventDefault();

      const fd = new FormData(this);

      Swal.fire({
        icon: 'question',
        title: 'Upload template?',
        text: 'File akan overwrite template lama (OPSI A).',
        showCancelButton: true,
        confirmButtonText: 'Upload',
        cancelButtonText: 'Batal'
      }).then((r) => {
        if (!r.isConfirmed) return;

        Swal.fire({ title: "Uploading...", allowOutsideClick: false, didOpen: () => Swal.showLoading() });

        $.ajax({
          url: baseURL + "epermenperin/master_dokumen/upload_template",
          type: "POST",
          data: fd,
          processData: false,
          contentType: false,
          dataType: "json",
          success: function (res) {
            if (!res.status) return Swal.fire('Gagal', res.message, 'error');

            $('#modalUpload').modal('hide');
            Swal.fire('Sukses', res.message, 'success');
            tableMasterDok.ajax.reload(null, false);
          },
          error: function () {
            Swal.fire('Error', 'Terjadi kesalahan server', 'error');
          }
        });
      });
    });

  });

function resetForm() {
  $('#formDok')[0].reset();
  $('#id_dokumen').val('');
  // default mode
  const mode = ($('#contoh_format_type').val() || 'URL');
  setTemplateMode(mode);
}


function setTemplateMode(mode) {
  // mode: 'URL' | 'UPLOAD'
  const $url = $('#contoh_format_url');
  const $help = $('#helpTemplate');

  if (mode === 'UPLOAD') {
    $url.val('').prop('disabled', true);
    $help.html('Mode <b>UPLOAD</b>: template diupload ke Nextcloud. Kolom URL tidak diperlukan.');
  } else {
    $url.prop('disabled', false);
    $help.html('Mode <b>URL</b>: isi URL/public link template (misal link Nextcloud public).');
  }
}


})();
