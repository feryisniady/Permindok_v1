$(document).ready(function () {
  const baseURL = window.baseURL || $('body').data('base') || '';

  // Klik tab area
  $('.nav-link-area').on('click', function (e) {
    e.preventDefault();

    const id = $(this).data('id');
    const nama = $(this).text();

    $('.nav-link-area').removeClass('active');
    $(this).addClass('active');

    $('#areaContent').html(`
      <div class="text-center text-muted py-5">
      <div class="spinner-border text-primary" role="status"></div>
      <p class="mt-3">Memuat data <b>${nama}</b>...</p>
      </div>
      `);

    $.ajax({
      url: baseURL + 'mcsp/matriks/ajax_detail_area/' + id,
      type: 'GET',
      dataType: 'html',
      success: function (res) {
        $('#areaContent').hide().html(res).fadeIn(200);
      },
      error: function (xhr, status, err) {
        $('#areaContent').html(`
          <div class="alert alert-danger mt-4">
          <strong>Gagal memuat data.</strong><br>
          (${xhr.status}) ${err}
          </div>
          `);
      }
    });
  });

  // Otomatis klik tab pertama
  $('.nav-link-area:first').trigger('click');


  $(document).on('click', '.detail-belum', function() {
    const id_area = $(this).data('id');
    const id_skpd = $(this).data('skpd');
    const area    = $(this).data('area');

    $('#modalDetailBelum').modal('show');
    $('#modalDetailBelum .modal-content').html('<div class="p-3 text-center">Loading data...</div>');

    $.get(baseURL + 'mcsp/matriks/detail_belum_upload/' + id_area, { id_skpd: id_skpd }, function(html) {
      $('#modalDetailBelum .modal-content').html(html);
    }).fail(() => {
      $('#modalDetailBelum .modal-content').html('<div class="p-3 text-danger text-center">Gagal memuat data.</div>');
    });
  });


  // === Handle upload langsung dari hierarki area ===
  $(document).on('submit', '.uploadForm', function (e) {
    e.preventDefault();
    const form = this;
    const formData = new FormData(form);

    Swal.fire({
      title: 'Mengupload...',
      text: 'Mohon tunggu sebentar.',
      allowOutsideClick: false,
      didOpen: () => Swal.showLoading()
    });

    $.ajax({
      url: baseURL + 'mcsp/matriks/upload_dokumen',
      type: 'POST',
      data: formData,
      processData: false,
      contentType: false,
      dataType: 'json',
      success: function (res) {
        Swal.close();
        if (res.status) {
          Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: res.msg,
            timer: 1500,
            showConfirmButton: false
          }).then(() => location.reload());
        } else {
          Swal.fire('Gagal', res.msg, 'error');
        }
      },
      error: function () {
        Swal.fire('Error', 'Terjadi kesalahan koneksi server.', 'error');
      }
    });
  });


  $(document).on('change', '.file-input', function() {
    const fileName = this.files[0]?.name || 'Pilih File...';
    $(this).siblings('.fake-input').find('.file-name').text(fileName);
  });

  // === Tombol verifikasi admin ===
  $(document).on('click', '.verif-btn', function () {
    const id_upload   = $(this).data('idupload');
    const id_dokumen  = $(this).data('iddokumen');
    const status      = $(this).data('status');
    const row         = $(this).closest('tr'); // baris tabel terkait

    const updateRowUI = (statusVal, catatan = '', rekom = '') => {
      let badge     = '';
      if (statusVal == '1') badge = '<span class="badge-status bg-success text-white">Diterima</span>';
      else if (statusVal == '2') badge = '<span class="badge-status bg-danger text-white">Ditolak</span>';
      else badge    = '<span class="badge-status bg-warning text-dark">Menunggu Verifikasi</span>';

      row.find('td:nth-child(4)').html(badge);
      row.find('.verif-btn').remove(); // sembunyikan tombol ✔/✖
    };

    if (status == 2) {
      Swal.fire({
        title: 'Tolak Dokumen?',
        html: `
        <textarea id="catatan" class="form-control mb-2" placeholder="Catatan alasan penolakan"></textarea>
        <textarea id="rekom" class="form-control" placeholder="Rekomendasi perbaikan"></textarea>
        `,
        showCancelButton: true,
        confirmButtonText: 'Simpan',
        preConfirm: () => ({
          catatan: $('#catatan').val(),
          rekomendasi: $('#rekom').val()
        })
      }).then(result => {
        if (result.isConfirmed) {
          $.post(baseURL + 'mcsp/matriks/verifikasi_dokumen', {
            id_upload: id_upload,
            id_dokumen: id_dokumen,
            status: status,
            catatan: result.value.catatan,
            rekomendasi: result.value.rekomendasi
          }, function(res) {
            if (res.status) {
              Swal.fire('Tersimpan', 'Dokumen ditolak.', 'success');
              updateRowUI('2', result.value.catatan, result.value.rekomendasi);
            } else Swal.fire('Gagal', res.msg, 'error');
          }, 'json');
        }
      });
    } else {
      $.post(baseURL + 'mcsp/matriks/verifikasi_dokumen', {
        id_upload: id_upload,
        id_dokumen: id_dokumen,
        status: status
      }, function(res) {
        if (res.status) {
          Swal.fire('Berhasil', 'Dokumen diterima.', 'success');
          updateRowUI('1');
        } else Swal.fire('Gagal', res.msg, 'error');
      }, 'json');
    }
  });


  // === Preview Dokumen ===
  $(document).on('click', '.btnPreview', function () {
    const fileUrl   = $(this).data('file');
    const modal     = $('#previewModal');
    const frame     = $('#filePreviewFrame');
    const fallback  = $('#fileDownloadFallback');
    const link      = $('#fileDownloadLink');

    // deteksi ekstensi file
    const ext = fileUrl.split('.').pop().toLowerCase();

    if (ext === 'pdf') {
      frame.attr('src', fileUrl);
      frame.show();
      fallback.hide();
    } else {
      frame.hide();
      link.attr('href', fileUrl);
      fallback.show();
    }
    modal.modal('show');
  });


  $(document).on('click', '.btnLihatCatatan', function() {
    const id_upload = $(this).data('idupload');
    $('#modalCatatan').modal('show');
    $('#catatanContent').html('<div class="text-center text-muted"><div class="spinner-border text-primary"></div> Memuat catatan...</div>');

    $.getJSON(baseURL + 'mcsp/matriks/get_log_catatan/' + id_upload, function(res) {
      if (res.status && res.data.length > 0) {
        let html = 
        `<div class="table-responsive">
        <table class="table table-bordered table-striped">
        <thead><tr>
        <th>No</th><th>Status</th><th>Catatan</th><th>Rekomendasi</th>
        <th>Verifikator</th><th>Tanggal</th>
        </tr></thead><tbody>`;
        $.each(res.data, function(i, log) {
          let badge = log.status_verifikasi == 1 ? 
          '<span class="badge badge-success">Diterima</span>' : 
          '<span class="badge badge-danger">Ditolak</span>';
          html += `<tr>
          <td>${i+1}</td>
          <td class="text-center">${badge}</td>
          <td>${log.catatan || '-'}</td>
          <td>${log.rekomendasi || '-'}</td>
          <td>${log.nama_verifikator}</td>
          <td>${log.waktu_verifikasi}</td>
          </tr>`;
        });
        html += `</tbody></table></div>`;
        $('#catatanContent').html(html);
      } else {
        $('#catatanContent').html('<div class="alert alert-warning text-center">Belum ada catatan verifikasi.</div>');
      }
    });
  });






});
