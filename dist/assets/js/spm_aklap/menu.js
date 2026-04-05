document.addEventListener("DOMContentLoaded", function () {
  const someElement = document.getElementById('menuTable');
  if (!someElement) return;

  const menu = $('#menuTable').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
        url: baseURL + "menu/get_data_menu", // ⬅️ Ganti ini!!
        type: "POST"
    },
    columns: [
        { data: 'no', className: 'text-center', orderable: false },
        { data: "nama_menu" },
        { data: "url" },
        { data: "icon" },
        { data: "urutan", className: "text-center" },
        { data: "status", className: "text-center" },
        { data: "aksi", orderable: false, searchable: false, className: "text-center" }
        ],
        order: [[0, 'asc']] // urut berdasarkan id_menu DESC
    });

});

// TOMBOL TAMBAH MENU
$("#formTambahMenu").submit(function(e) 
{
    e.preventDefault(); // Mencegah reload halaman

    if (typeof Swal === "undefined") {
        console.error("SweetAlert2 belum dimuat!");
        alert("SweetAlert2 tidak ditemukan. Pastikan script sudah dimuat.");
        return;
    }

        const formData = new FormData(this); // Ambil data form termasuk file

        // Ambil nilai input untuk validasi
        const nama_menu     = $("#nama_menu").val();
        const url           = $("#url").val();
        const icon          = $("#icon").val();
        const urutan        = $("#urutan_menu").val();
        const id_group      = $("select[name='id_group']").val();
        const status        = $("select[name='status']").val();


        // Validasi input sebelum submit
        if (!nama_menu || !url || !icon || !id_group || !urutan || !status) {
            Swal.fire({
                icon: 'warning',
                title: 'Oops!',
                text: 'Semua kolom wajib diisi sebelum menyimpan!',
                timer: 2500
            });
            return; // Hentikan proses jika ada input kosong
        }

        
        $.ajax({
            url: baseURL + "menu/simpan",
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
                        $("#modalMenu").modal("hide"); // Tutup modal
                        $("#formTambahMenu")[0].reset(); // Reset form
                        $("#menuTable").DataTable().ajax.reload(null, false);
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
                console.error("AJAX Error:", xhr.responseText);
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
$('#menuTable').on('click', '.edit-menu', function () {
    let id = $(this).data('id');
    $.getJSON(baseURL + 'edit/' + id, function (data) {
      $('#edit_id_menu').val(data.id_menu);
      $('#edit_nama_menu').val(data.nama_menu);
      $('#edit_url').val(data.url);
      $('#edit_icon').val(data.icon);
      $('#edit_urutan').val(data.urutan);
      $('#edit_id_group').val(data.id_group).trigger('change');
      $('#edit_is_active').val(data.is_active);
      $('#modalMenuEdit').modal('show');
  });
});

$('#formEditMenu').submit(function (e) {
    e.preventDefault();
    $.ajax({
        url: baseURL + 'menu/update',
        type: 'POST',
        data: $(this).serialize(),
        dataType: 'json',
        success: function (res) {
            if (res.status === true) {
                $('#modalMenuEdit').modal('hide');
                $('#menuTable').DataTable().ajax.reload(null, false);
                Swal.fire('Sukses', 'Menu berhasil diupdate!', 'success');
            } else {
                Swal.fire('Error', res.message, 'error');
            }
        }
    });
});

// TOMBOL HAPUS
$('#menuTable').on('click', '.hapus-menu', function () {
    let id = $(this).data('id');
    Swal.fire({
        title: 'Hapus Menu?',
        text: 'Menu akan dihapus permanen!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus!',
    }).then((result) => {
        if (result.isConfirmed) {
            $.post(baseURL + 'menu/hapus/' + id, function (res) {
                let result = JSON.parse(res);
                if (result.status === true) {
                    $('#menuTable').DataTable().ajax.reload(null, false);
                    Swal.fire('Dihapus!', result.message, 'success');
                } else {
                    Swal.fire('Gagal!', result.message, 'error');
                }
            });
        }
    });
});


//AutoRefresh
$('#refreshMenuCache').click(function () {
  Swal.fire({
    title: 'Yakin ingin refresh cache menu?',
    text: 'Cache menu akan dihapus dan sidebar otomatis diperbarui.',
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'Ya, Refresh',
    cancelButtonText: 'Batal'
}).then((result) => {
    if (result.isConfirmed) {
      $.ajax({
        url: baseURL + 'clear-cache',
        type: 'GET',
        success: function (res) {
            Swal.fire('Berhasil!', 'Cache menu berhasil di-refresh.', 'success').then(() => {
              location.reload(); // reload agar sidebar ikut refresh
          });
        },
        error: function () {
          Swal.fire('Gagal!', 'Terjadi kesalahan saat me-refresh cache.', 'error');
      }
  });
  }
});
});



$('#btnClearSidebarCache').on('click', function () {
  Swal.fire({
    title: 'Yakin?',
    text: 'Cache menu akan dihapus dan sidebar otomatis diperbarui.',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Ya, hapus!'
}).then((result) => {
    if (result.isConfirmed) {
      $.getJSON(baseURL + 'menu/clear_sidebar_cache', function (res) {
        if (res.status) {
          Swal.fire('Berhasil', res.message, 'success').then(() => {
            location.reload(); // Reload untuk apply menu baru
        });
      } else {
          Swal.fire('Gagal', 'Cache gagal dibersihkan', 'error');
      }
  });
  }
});
});


