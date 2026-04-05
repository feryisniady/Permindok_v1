$(document).ready(function () {

  const sesi = $('#sesiTable').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
      url: baseURL + "sesi/ajax_list",
      type: "POST"
    },
    columns: [
      { data: 'no', className: 'text-center' },
      { data: 'nama_sesi' },
      { data: 'waktu_mulai' },
      { data: 'waktu_selesai' },
      { data: 'aktif', className: 'text-center' },
      { data: 'aksi', orderable: false, searchable: false, className: 'text-center' }
      ]
  });


// TOMBOL PENGGUNA
  $("#formTambahSesi").submit(function(e) 
  {
    e.preventDefault(); // Mencegah reload halaman
      const formData = new FormData(this); // Ambil data form termasuk file
      
      // Ambil nilai input untuk validasi
      const nama_sesi       = $("#nama_sesi").val();
      const waktu_mulai     = $("#waktu_mulai").val();
      const waktu_selesai   = $("#waktu_selesai").val();


      // Validasi input sebelum submit
      if (!nama_sesi || !waktu_mulai || !waktu_selesai) {
        Swal.fire({
          icon: 'warning',
          title: 'Oops!',
          text: 'Semua kolom wajib diisi sebelum menyimpan!',
          timer: 2500
        });
            return; // Hentikan proses jika ada input kosong
          }

          $.ajax({
            url: baseURL + "sesi/simpan",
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
                        $("#modalSesi").modal("hide"); // Tutup modal
                        $("#formTambahSesi")[0].reset(); // Reset form
                        $("#sesiTable").DataTable().ajax.reload(null, false);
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
  $('#sesiTable').on('click', '.editSesi', function () {
    let id = $(this).data('id');
    $.getJSON(baseURL + 'sesi/get/' + id, function (data) {
      $('#edit_id_sesi').val(data.id_sesi);
      $('#nama_sesi').val(data.nama_sesi);
      $('#waktu_mulai').val(data.waktu_mulai);
      $('#waktu_selesai').val(data.waktu_selesai);
      $('#aktif').val(data.aktif).trigger('change');
      $('#modalSesi').modal('show');
    });
  });


  $(document).on('click', '.hapusSesi', function () {
    let id = $(this).data('id');
    Swal.fire({
      title: 'Hapus Data Sesi Ujian?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Ya, Hapus!'
    }).then(result => {
      if (result.isConfirmed) {
        $.post(baseURL + 'sesi/hapus/' + id, function (res) {
          if (res.status === true) {
            Swal.fire('Sesi Berhasil Dihapus', res.message, 'success');
            $('#sesiTable').DataTable().ajax.reload(null, false);
          } else {
            Swal.fire('Gagal Hapus Pengguna', res.message, 'error');
          }
        }, 'json');
      }
    });
  });


});
