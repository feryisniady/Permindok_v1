$(document).ready(function () {
  const pengguna = $('#userTable').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
      url: baseURL + "pengguna/ajax_list",
      type: "POST"
    },
    columns: [
      { data: 'no', className: 'text-center' },
      { data: 'nip' },
      { data: 'nama' },
      { data: 'username' },
      { data: 'no_wa', className: 'text-center' },
      { data: 'role' },
      { data: 'status', className: 'text-center' },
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
            columns: [0, 1, 2, 3, 4, 5] // Cetak Sesuai Kolom tertentu
          }
        },
        { 
          extend: 'print', 
          text: 'Print', 
          className: 'btn btn-primary', 
          exportOptions: 
          {
              columns: [0, 1, 2, 3, 4, 5] // Cetak Sesuai Kolom tertentu
            } 
          }
          ],
  });


  // TOMBOL PENGGUNA
  $("#formTambahUser").submit(function(e) 
  {
    e.preventDefault(); // Mencegah reload halaman
      const formData = new FormData(this); // Ambil data form termasuk file
      // Ambil nilai input untuk validasi
      const nip       = $("#nip").val();
      const nama      = $("#nama").val();
      const username  = $("#username").val();
      const password  = $("#password").val();
      const no_wa     = $("#no_wa").val();
      const id_roles  = $("select[name='id_roles']").val();
      const is_active = $("select[name='is_active']").val();


      // Validasi input sebelum submit
      if (!nip || !nama || !username || !password || !no_wa || !id_roles) {
        Swal.fire({
          icon: 'warning',
          title: 'Oops!',
          text: 'Semua kolom wajib diisi sebelum menyimpan!',
          timer: 2500
        });
            return; // Hentikan proses jika ada input kosong
          }

          $.ajax({
            url: baseURL + "pengguna/simpan",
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
                        $("#modalUser").modal("hide"); // Tutup modal
                        $("#formTambahUser")[0].reset(); // Reset form
                        $("#userTable").DataTable().ajax.reload(null, false);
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
  $('#userTable').on('click', '.edit-pengguna', function () {
    let id = $(this).data('id');
    $.getJSON(baseURL + 'pengguna/get/' + id, function (data) {
      $('#edit_id').val(data.id_users);
      $('#edit_nama').val(data.nama);
      $('#edit_nip').val(data.nip);
      $('#edit_username').val(data.username);
      $('#edit_wa').val(data.no_wa);
      $('#edit_id_roles').val(data.id_roles).trigger('change');
      $('#edit_is_active').prop('checked', data.is_active == 1); // Update ini
      $('#modalEditPengguna').modal('show');
    });
  });


  $('#formEditPengguna').submit(function (e) {
    e.preventDefault();
    $.ajax({
      url: baseURL + 'pengguna/update',
      type: 'POST',
      data: $(this).serialize(),
      dataType: 'json',
      success: function (res) {
        if (res.status === true) {
          $('#modalEditPengguna').modal('hide');
          $('#userTable').DataTable().ajax.reload(null, false);
          Swal.fire('Sukses', 'Pengguna berhasil diupdate!', 'success');
        } else {
          Swal.fire('Error', res.message, 'error');
        }
      }
    });
  });



  $(document).on('click', '.hapus-pengguna', function () {
    let id = $(this).data('id');
    Swal.fire({
      title: 'Hapus User?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Ya, Hapus!'
    }).then(result => {
      if (result.isConfirmed) {
        $.post(baseURL + 'pengguna/hapus/' + id, function (res) {
          if (res.status === true) {
            Swal.fire('Pengguna Berhasil Dihapus', res.message, 'success');
            $('#userTable').DataTable().ajax.reload(null, false);
          } else {
            Swal.fire('Gagal Hapus Pengguna', res.message, 'error');
          }
        }, 'json');
      }
    });
  });

  
  $(document).on('click', '.toggle-status', function () {
    const id = $(this).data('id');
    $.ajax({
      url: baseURL + 'pengguna/toggle_status',
      type: 'POST',
      data: { id_users: id },
      dataType: 'json',
      success: function (res) {
        if (res.status === true) {
          Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Status user berhasil diperbarui',
            timer: 1500,
            showConfirmButton: false
          });
          $('#userTable').DataTable().ajax.reload(null, false);
        } else {
          Swal.fire('Gagal', res.message, 'error');
        }
      }
    });
  });

  $('#btn-backup').click(function () {
    Swal.fire({
      title: 'Proses Backup?',
      icon: 'question',
      showCancelButton: true,
      confirmButtonText: 'Backup Sekarang'
    }).then(result => {
      if (result.isConfirmed) {
        $.get(baseURL + 'backup/backup_all', function (res) {
          if (res.status) {
            Swal.fire({
              icon: 'success',
              title: 'Berhasil',
              text: res.message,
              footer: `<a href="${res.file}" target="_blank"><i class="fas fa-download"></i> Download Backup</a>`
            });
          } else {
            Swal.fire('Gagal', res.message, 'error');
          }
        }, 'json');
      }
    });
  });





});
