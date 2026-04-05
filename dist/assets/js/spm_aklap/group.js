document.addEventListener("DOMContentLoaded", function () {
  const someElement = document.getElementById('groupTable');
  if (!someElement) return;

  const group = $('#groupTable').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
        url: baseURL + "group/get_data_group", // ⬅️ Ganti ini!!
        type: "POST"
    },
    columns: [
        { data: 'no', className: 'text-center', orderable: false },
        { data: "nama_group" },
        { data: "aksi", orderable: false, searchable: false, className: "text-center" }
        ],
        order: [[0, 'asc']] // urut berdasarkan id_menu DESC
    });

});


// TOMBOL TAMBAH GROUP
$("#formTambahGroup").submit(function(e) 
{
    e.preventDefault(); // Mencegah reload halaman

    if (typeof Swal === "undefined") {
        console.error("SweetAlert2 belum dimuat!");
        alert("SweetAlert2 tidak ditemukan. Pastikan script sudah dimuat.");
        return;
    }

        const formData = new FormData(this); // Ambil data form termasuk file

        // Ambil nilai input untuk validasi
        const nama_group     = $("#nama_group").val();
        
        // Validasi input sebelum submit
        if (!nama_group) {
            Swal.fire({
                icon: 'warning',
                title: 'Oops!',
                text: 'Nama Group wajib diisi sebelum menyimpan!',
                timer: 2500
            });
            return; // Hentikan proses jika ada input kosong
        }

        
        $.ajax({
            url: baseURL + "group/simpan",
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
                        $("#modalGroup").modal("hide"); // Tutup modal
                        $("#formTambahGroup")[0].reset(); // Reset form
                        $("#groupTable").DataTable().ajax.reload(null, false);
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
$('#groupTable').on('click', '.edit-group', function () {
    let id = $(this).data('id');
    $.getJSON(baseURL + 'group_edit/' + id, function (data) {
      $('#edit_id_group').val(data.id_group);
      $('#edit_nama_group').val(data.nama_group);
      $('#modalGroupEdit').modal('show');
  });
});

$('#formEditGroup').submit(function (e) {
    e.preventDefault();
    $.ajax({
        url: baseURL + 'group/update',
        type: 'POST',
        data: $(this).serialize(),
        dataType: 'json',
        success: function (res) {
            if (res.status === true) {
                $('#modalGroupEdit').modal('hide');
                $('#groupTable').DataTable().ajax.reload(null, false);
                Swal.fire('Sukses', 'Group Menu berhasil diupdate!', 'success');
            } else {
                Swal.fire('Error', res.message, 'error');
            }
        }
    });
});

// TOMBOL HAPUS
$('#groupTable').on('click', '.hapus-group', function () {
    let id = $(this).data('id');
    Swal.fire({
        title: 'Hapus Group?',
        text: 'Group akan dihapus permanen!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus!',
    }).then((result) => {
        if (result.isConfirmed) {
            $.post(baseURL + 'group_hapus/' + id, function (res) {
                let result = JSON.parse(res);
                if (result.status === true) {
                    $('#groupTable').DataTable().ajax.reload(null, false);
                    Swal.fire('Dihapus!', result.message, 'success');
                } else {
                    Swal.fire('Gagal!', result.message, 'error');
                }
            });
        }
    });
});
