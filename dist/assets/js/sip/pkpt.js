$(document).ready(function () {

  $('#tgl_pkpt').daterangepicker({
    singleDatePicker: true,
    showDropdowns: true,
    locale: {
      format: 'DD-MM-YYYY'
    }
  });


  const pkpt = $('#tablePKPT').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
      url: baseURL + "pkpt/pkpt/ajax_list",
      type: "POST"
    },
    columns: [
      { data: 'no', className: 'text-center' },
      { data: 'tahun' },
      { data: 'nomor_pkpt' },
      { data: 'tgl_pkpt', className: 'text-center' }, 
      { data: 'dibuat_oleh', className: 'text-center' },
      { data: 'aksi', orderable: false, searchable: false, className: 'text-center' },
      { data: 'kegiatan', orderable: false, searchable: false, className: 'text-center' }
      ]
  });


  // TOMBOL PKPT
  $("#formTambahPKPT").submit(function(e) 
  {
    e.preventDefault(); // Mencegah reload halaman
      const formData = new FormData(this); // Ambil data form termasuk file
      
      // Ambil nilai input untuk validasi
      const tahun       = $("#tahun").val();
      const nomor_pkpt  = $("#nomor_pkpt").val();
      const tgl_pkpt    = $("#tgl_pkpt").val();


      // Validasi input sebelum submit
      if (!tahun || !nomor_pkpt || !tgl_pkpt) {
        Swal.fire({
          icon: 'warning',
          title: 'Oops!',
          text: 'Semua kolom wajib diisi sebelum menyimpan!',
          timer: 2500
        });
            return; // Hentikan proses jika ada input kosong
          }

          $.ajax({
            url: baseURL + "pkpt/pkpt/simpan",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            dataType: "json",
            beforeSend: function() {
              $("#btnSimpan").prop("disabled", true).html('<i class="fa fa-spinner fa-spin"></i> Menyimpan...');
            },
            success: function(response) {
              if (response.status === "success") {
                Swal.fire({
                  icon: 'success',
                  title: 'Berhasil!',
                  text: 'Data berhasil disimpan!',
                  timer: 2000,
                  showConfirmButton: false
                }).then(() => {
                        $("#modalPKPT").modal("hide"); // Tutup modal
                        $("#formTambahPKPT")[0].reset(); // Reset form
                        $("#tablePKPT").DataTable().ajax.reload(null, false);
                      });
              } else {
                Swal.fire({
                  icon: 'error',
                  title: 'Gagal!',
                  text: response.message
                });
              }
            },
            error: function(xhr, status, error) {
                console.error("AJAX Error:", xhr.responseText); // Debugging error response
                Swal.fire({
                  icon: 'error',
                  title: 'Oops...',
                  text: 'Terjadi kesalahan, coba lagi! (' + error + ')'
                });
              },
              complete: function() {
                $("#btnSimpan").prop("disabled", false).html("Simpan");
              }
            });
        });


  // TOMBOL EDIT
  $('#tablePKPT').on('click', '.editPKPT', function () {
    let id    = $(this).data('id');

    $.getJSON(baseURL + 'pkpt/pkpt/get_by_id/' + id, function (data) {
      $('#id_pkpt').val(data.id_pkpt);
      $('#tahun').val(data.tahun);
      $('#nomor_pkpt').val(data.nomor_pkpt);
      $('#tgl_pkpt').val(data.tgl);
      $('#modalPKPT').modal('show');
    });
  });


  $(document).on('click', '.hapusPKPT', function () {
    let id = $(this).data('id');
    Swal.fire({
      title: 'Hapus Data PKPT?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Ya, Hapus!'
    }).then(result => {
      if (result.isConfirmed) {
        $.post(baseURL + 'pkpt/pkpt/hapus/' + id, function (res) {
          if (res.status === true) {
            Swal.fire('Data Berhasil Dihapus', res.message, 'success');
            $('#tablePKPT').DataTable().ajax.reload(null, false);
          } else {
            Swal.fire('Gagal Hapus PKPT', res.message, 'error');
          }
        }, 'json');
      }
    });
  });


  // TambahKegiatanPKPT
  $('#tablePKPT').on('click', '.kegiatanPKPT', function () {
    let id    = $(this).data('id');

    $.getJSON(baseURL + 'pkpt/pkpt/kegiatan/' + id, function (data) {
      $('#id_keg_pkpt').val(data.id_pkpt);
      /*$('#tahun').val(data.tahun);
      $('#nomor_pkpt').val(data.nomor_pkpt);
      $('#tgl_pkpt').val(data.tgl);*/
      $('#modalKegPKPT').modal('show');
    });
  });


  $(document).on('submit', '#formKegiatanPKPT', function (e) {
    e.preventDefault();
    $.ajax({
      url: baseURL + 'pkpt/pkpt/simpan_kegiatan',
      type: 'POST',
      data: $(this).serialize(),
      dataType: 'json',
      beforeSend: function () {
        $('#btnSimpanKegiatan').prop('disabled', true).text('Menyimpan...');
      },
      success: function (res) {
        if (res.status === 'success') {
          Swal.fire('Berhasil', res.message, 'success');
          $('#modalGlobal').modal('hide');
          $('#tablePKPT').DataTable().ajax.reload(null, false);
        } else {
          Swal.fire('Gagal', res.message, 'error');
        }
      },
      complete: function () {
        $('#btnSimpanKegiatan').prop('disabled', false).text('Simpan');
      }
    });
  });

  $(document).ready(function () {
  // Ambil isi dari script template opsi pegawai
  function pegawaiOptions() {
    return $('#pegawai-options').html();
  }

  let htmlRow = function () {
    return `
      <tr>
        <td>
          <select name="id_pegawai[]" class="form-control select2" style="width:100%;">
            <option value="">-- Pilih Pegawai --</option>
            ${pegawaiOptions()}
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
      </tr>`;
  }

  // Tambah baris baru
  $('#addTim').on('click', function () {
    $('#dynamicTableTim').append(htmlRow());
    // $('.select2').select2({ width: '100%' }); // reinit select2
  });

  // Hapus baris
  $(document).on('click', '.remove-tr', function () {
    $(this).closest('tr').remove();
  });
});



  



});
