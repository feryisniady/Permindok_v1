$(document).ready(function () {
  let table = $('#tabel-soal').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
      url: baseURL + 'data_soal',
      type: 'POST'
    },
    columns: [
      { data: 'no', orderable: false, className: 'text-center' },
      { data: 'nm_sesi', className: 'text-center' },
      { data: 'kategori', className: 'text-center' },
      { data: 'pertanyaan' },
      { data: 'opsi_a', className: 'text-center' },
      { data: 'opsi_b', className: 'text-center' },
      { data: 'opsi_c', className: 'text-center' },
      { data: 'opsi_d', className: 'text-center' },
      { data: 'opsi_e', className: 'text-center' },
      { data: 'jawaban', className: 'text-center' },
      {
        data: 'gambar', className: 'text-center',
        render: function (data) {
          return data
          ? `<img src="${baseURL}dist/uploads/gambar_soal/${data}" width="50" class="img-thumbnail">`
          : '<span class="badge badge-danger"><i class="fas fa-times-circle"></i></span>';
        }
      },
      { data: 'aksi', orderable: false, searchable: false, className: 'text-center' }
      ]
  });



  const kategoriSelector = $("#selectKategori");
  const opsiEGroup       = $(".opsi-e-group");
  const opsiETextarea    = $("textarea[name='opsi_e']");
  const skorEInput       = $("input[name='skor_e']");
  const jawabanSelect    = $("#selectJawaban");
  const jawabanGroup     = $("#jawabanGroup");
  
  // Toggle Opsi E otomatis
  function toggleOpsiE() {
    const selectedText = kategoriSelector.find("option:selected").text().toLowerCase();
    const isTKP = selectedText.includes("tkp");

    if (isTKP) {
      opsiEGroup.show();
      jawabanGroup.hide(); // karena TKP tidak butuh jawaban
      jawabanSelect.prop('required', false);
      jawabanSelect.val('');
    } else {
      opsiEGroup.hide();
      jawabanGroup.show();
      opsiETextarea.val('');
      skorEInput.val(0);
      jawabanSelect.prop('required', true);
    }
  }

  toggleOpsiE(); // on load
  kategoriSelector.on("change", toggleOpsiE);

  $('#btnTambahSoal').click(function () {
    $('#formSoal')[0].reset();
    $('#id_soal').val('');
    $('#modalSoal').modal('show');
    toggleOpsiE();
  });

  $('#formSoal').submit(function (e) {
    e.preventDefault();
    let formData = new FormData(this);
    $.ajax({
      url: baseURL + 'simpan_soal',
      type: 'POST',
      data: formData,
      contentType: false,
      processData: false,
      dataType: 'json',
      success: function (res) {
        if (res.status) {
          Swal.fire('Berhasil', res.msg, 'success');
          $('#modalSoal').modal('hide');
          $('#tabel-soal').DataTable().ajax.reload();
        } else {
          Swal.fire('Gagal', res.msg, 'error');
        }
      }
    });
  });

  $('#tabel-soal').on('click', '.editSoal', function () {
    const id = $(this).data('id');
    $.get(baseURL + 'edit_soal/get_by_id/' + id, function (res) {
      $('#id_soal').val(res.id_soal);
      $('#selectSesi').val(res.id_sesi).trigger('change');
      $('#selectKategori').val(res.id_kategori).trigger('change');
      $('#pertanyaan').val(res.pertanyaan);
      $('[name="opsi_a"]').val(res.opsi_a);
      $('[name="opsi_b"]').val(res.opsi_b);
      $('[name="opsi_c"]').val(res.opsi_c);
      $('[name="opsi_d"]').val(res.opsi_d);
      $('[name="opsi_e"]').val(res.opsi_e);
      $('[name="skor_a"]').val(res.skor_a);
      $('[name="skor_b"]').val(res.skor_b);
      $('[name="skor_c"]').val(res.skor_c);
      $('[name="skor_d"]').val(res.skor_d);
      $('[name="skor_e"]').val(res.skor_e);
      $('[name="jawaban"]').val(res.jawaban);

      // Gambar
      if (res.gambar) {
        $('#previewGambar').show();
        $('#gambarSaatIni').attr('src', baseURL + 'dist/uploads/gambar_soal/' + res.gambar);
        $('#gambar_lama').val(res.gambar);
      } else {
        $('#previewGambar').hide();
        $('#gambar_lama').val('');
      }

      toggleOpsiE();
      $('#modalSoal').modal('show');
    }, 'json');
  });

  $('#tabel-soal').on('click', '.hapusSoal', function () {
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
        $.post(baseURL + 'hapus_soal/' + id, function (res) {
          if (res.status) {
            Swal.fire('Berhasil', res.msg, 'success');
            $('#tabel-soal').DataTable().ajax.reload();
          } else {
            Swal.fire('Gagal', res.msg || 'Gagal menghapus data.', 'error');
          }
        }, 'json');
      }
    });
  });

  $(document).on('change', '#hapus_gambar', function () {
    if ($(this).is(':checked')) {
      $('input[name="gambar"]').val('');
    }
  });


});
