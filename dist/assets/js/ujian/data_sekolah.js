$(document).ready(function () {
  const sekolah = $('#sekolahTable').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
      url: baseURL + "sekolah/ajax_list",
      type: "POST"
    },
    columns: [
      { data: 'no', className: 'text-center' },
      { data: 'nm_sekolah' },
      { data: 'alamat' },
      { data: 'status', className: 'text-center' },
      { data: 'aksi', orderable: false, searchable: false, className: 'text-center' }
      ]
  });


// TOMBOL PENGGUNA
  $("#formTambahSekolah").submit(function(e) 
  {
    e.preventDefault(); // Mencegah reload halaman
      const formData = new FormData(this); // Ambil data form termasuk file
      
      // Ambil nilai input untuk validasi
      const nm_sekolah  = $("#nm_sekolah").val();
      const alamat      = $("#alamat").val();
      const status      = $("#status").val();


      // Validasi input sebelum submit
      if (!nm_sekolah || !alamat || !status) {
        Swal.fire({
          icon: 'warning',
          title: 'Oops!',
          text: 'Semua kolom wajib diisi sebelum menyimpan!',
          timer: 2500
        });
            return; // Hentikan proses jika ada input kosong
          }

          $.ajax({
            url: baseURL + "sekolah/simpan",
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
                        $("#modalSekolah").modal("hide"); // Tutup modal
                        $("#formTambahSekolah")[0].reset(); // Reset form
                        $("#sekolahTable").DataTable().ajax.reload(null, false);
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
  $('#sekolahTable').on('click', '.edit-sekolah', function () {
    let id = $(this).data('id');
    $.getJSON(baseURL + 'sekolah/get/' + id, function (data) {
      $('#edit_id_sekolah').val(data.id_sekolah);
      $('#nm_sekolah').val(data.nm_sekolah);
      $('#alamat').val(data.alamat);
      $('#status').val(data.status).trigger('change');
      $('#modalSekolah').modal('show');
    });
  });


  $(document).on('click', '.hapus-sekolah', function () {
    let id = $(this).data('id');
    Swal.fire({
      title: 'Hapus Data Sekolah?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Ya, Hapus!'
    }).then(result => {
      if (result.isConfirmed) {
        $.post(baseURL + 'sekolah/hapus/' + id, function (res) {
          if (res.status === true) {
            Swal.fire('Sekolah Berhasil Dihapus', res.message, 'success');
            $('#sekolahTable').DataTable().ajax.reload(null, false);
          } else {
            Swal.fire('Gagal Hapus Pengguna', res.message, 'error');
          }
        }, 'json');
      }
    });
  });

  



});
