$(document).ready(function () {

  $('#id_sekolah').select2({
    dropdownParent: $('#modalpesertaUjian'),
    placeholder: 'Asal Sekolah',
    width: '100%'
  });


  let table = $('#pesertaUjian').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
      url: baseURL + 'peserta/peserta/ajax_list',
      type: 'POST'
    },
    columns: [
      { data: 'no', orderable: false, className: 'text-center' },
      { data: 'nama', className: 'text-center' },
      { data: 'alamat' },
      { data: 'id_sekolah', className: 'text-center' },
      { data: 'no_wa', className: 'text-center' },
      {
        data: 'foto', className: 'text-center',
        render: function (data) {
          return data
          ? `<img src="${baseURL}dist/uploads/foto_peserta/${data}" width="60" class="img-thumbnail">`
          : '<span class="badge badge-danger"><i class="fas fa-times-circle"></i></span>';
        }
      },
      { data: 'aksi', orderable: false, searchable: false, className: 'text-center' }
      ],

    "dom": 
    "<'row'<'col-md-4'l><'col-md-4 text-center'B><'col-md-4'f>>" + 
    "<'row'<'col-md-12'tr>>" + 
    "<'row'<'col-md-5'i><'col-md-7'p>>",
    "buttons": [
      { extend: 'copy', text: 'Copy', className: 'btn btn-secondary', },
      { extend: 'excel', text: 'Export Excel', className: 'btn btn-success' },
      { 
        extend: 'pdf', 
        text: 'Export PDF', 
        className: 'btn btn-danger', 
        exportOptions: 
        {
            columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9] // Cetak Sesuai Kolom tertentu
          }
        },
        { 
          extend: 'print', 
          text: 'Print', 
          className: 'btn btn-primary', 
          exportOptions: 
          {
              columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9] // Cetak Sesuai Kolom tertentu
            } 
          }
          ],
  });

  $('#btnTambahPeserta').click(function () {
    $('#formTambahPesertaUjian')[0].reset();
    $('#id_peserta').val('');
    $('#modalpesertaUjian').modal('show');
  });


  $('#formTambahPesertaUjian').submit(function (e) {
    e.preventDefault();
    let formData = new FormData(this);
    $.ajax({
      url: baseURL + 'peserta/peserta/simpan',
      type: 'POST',
      data: formData,
      contentType: false,
      processData: false,
      dataType: 'json',
      success: function (res) {
        if (res.status) {
          Swal.fire('Berhasil', res.message, 'success');
          $('#modalpesertaUjian').modal('hide');
          $('#pesertaUjian').DataTable().ajax.reload();
        } else {
          Swal.fire('Gagal', res.message, 'error');
        }
      }
    });
  });

  // TOMBOL EDIT
  $('#pesertaUjian').on('click', '.editPeserta', function () {
    let id = $(this).data('id');
    $.getJSON(baseURL + 'peserta/peserta/get/' + id, 
      function (data) {
        $('#edit_id_peserta').val(data.id_peserta);
        $('#id_sekolah').val(data.id_sekolah).trigger('change');
        $('#nama').val(data.nama);
        $('#alamat').val(data.alamat);
        $('#no_wa').val(data.no_wa);
        // $('#foto').val(data.foto);
        $('#status').val(data.status).trigger('change');

        // Gambar
        if (data.foto) {
          $('#previewGambar').show();
          $('#gambarSaatIni').attr('src', baseURL + 'dist/uploads/foto_peserta/' + data.foto);
          $('#gambar_lama').val(data.foto);
        } else {
          $('#previewGambar').hide();
          $('#gambar_lama').val('');
        }
        $('#modalpesertaUjian').modal('show');
      });
  });

  $(document).on('change', '#hapus_gambar', function () {
    if ($(this).is(':checked')) {
      $('input[name="foto"]').val('');
    }
  });

  $('#pesertaUjian').on('click', '.hapusPeserta', function () {
    const id = $(this).data('id');
    Swal.fire({
      title: 'Yakin hapus soal?',
      text: "Data akan dihapus permanen!",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Ya, hapus!',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.isConfirmed) {
        $.post(baseURL + 'peserta/peserta/hapus/' + id, function (res) {
          if (res.status) {
            Swal.fire('Berhasil', res.msg, 'success');
            $('#pesertaUjian').DataTable().ajax.reload();
          } else {
            Swal.fire('Gagal', res.msg || 'Gagal menghapus data.', 'error');
          }
        }, 'JSON');
      }
    });
  });


});

