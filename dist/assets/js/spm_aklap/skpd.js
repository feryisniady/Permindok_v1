document.addEventListener("DOMContentLoaded", function () {
  const someElement = document.getElementById('skpdTable');
  if (!someElement) return;

  const skpd = $('#skpdTable').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
        url: baseURL + "skpd/ajax_list", // ⬅️ Ganti ini!!
        type: "POST"
    },
    columns: [
        { data: 'no', className: 'text-center', orderable: false },
        { data: "nm_skpd" },
        { data: "alamat_skpd" },
        { data: "aksi", orderable: false, searchable: false, className: "text-center" }
        ],
        order: [[0, 'asc']] // urut berdasarkan id_menu DESC
    });

});

// TOMBOL TAMBAH MENU
$("#formTambahSKPD").submit(function(e) 
{
    e.preventDefault(); // Mencegah reload halaman

    if (typeof Swal === "undefined") {
        console.error("SweetAlert2 belum dimuat!");
        alert("SweetAlert2 tidak ditemukan. Pastikan script sudah dimuat.");
        return;
    }

        const formData = new FormData(this); // Ambil data form termasuk file

        // Ambil nilai input untuk validasi
        const nm_skpd       = $("#nm_skpd").val();
        const alamat_skpd   = $("#alamat_skpd").val();

        // Validasi input sebelum submit
        if (!nm_skpd || !alamat_skpd) {
            Swal.fire({
                icon: 'warning',
                title: 'Oops!',
                text: 'Semua kolom wajib diisi sebelum menyimpan!',
                timer: 2500
            });
            return; // Hentikan proses jika ada input kosong
        }

        
        $.ajax({
            url: baseURL + "skpd/simpan",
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
                        $("#modalSKPD").modal("hide"); // Tutup modal
                        $("#formTambahSKPD")[0].reset(); // Reset form
                        $("#skpdTable").DataTable().ajax.reload(null, false);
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
$('#skpdTable').on('click', '.edit-skpd', function () {
    let id = $(this).data('id');
    $.getJSON(baseURL + 'skpd/get/' + id, function (data) {
      $('#edit_id_skpd').val(data.id_skpd);
      $('#edit_nm_skpd').val(data.nm_skpd);
      $('#edit_alamat_skpd').val(data.alamat_skpd);
      $('#modalEditSKPD').modal('show');
  });
});

$('#formEditSKPD').submit(function (e) {
    e.preventDefault();
    $.ajax({
        url: baseURL + 'skpd/update',
        type: 'POST',
        data: $(this).serialize(),
        dataType: 'json',
        success: function (res) {
            if (res.status === true) {
                $('#modalEditSKPD').modal('hide');
                $('#skpdTable').DataTable().ajax.reload(null, false);
                Swal.fire('Sukses', 'SKPD berhasil diupdate!', 'success');
            } else {
                Swal.fire('Error', res.message, 'error');
            }
        }
    });
});

// TOMBOL HAPUS
$('#skpdTable').on('click', '.hapus-skpd', function () {
    let id = $(this).data('id');
    Swal.fire({
        title: 'Hapus SKPD?',
        text: 'SKPS akan dihapus permanen!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus!',
    }).then((result) => {
        if (result.isConfirmed) {
            $.post(baseURL + 'skpd/hapus/' + id, function (res) {
                let result = JSON.parse(res);
                if (result.status === true) {
                    $('#skpdTable').DataTable().ajax.reload(null, false);
                    Swal.fire('Dihapus!', result.message, 'success');
                } else {
                    Swal.fire('Gagal!', result.message, 'error');
                }
            });
        }
    });
});


