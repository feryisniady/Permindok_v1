/**
 * Template Standar Modular JS - CI3 (Reusable Style)
 * Dapat digunakan untuk semua modul (pengguna, role, skpd, dll)
 */

const AppModule = (function () {
  const selectors = {
    form: '#formID', // Ganti sesuai form
    table: '#tableID', // Ganti sesuai datatable
    modal: '#modalID', // Ganti sesuai modal
    btnSubmit: '#btnSimpan'
  };

  const init = () => {
    bindEvents();
    if (document.querySelector(selectors.table)) initDataTable();
  };

  const bindEvents = () => {
    // Submit form
    $(selectors.form).submit(handleFormSubmit);

    // Tombol Edit
    $(selectors.table).on('click', '.btn-edit', function () {
      const id = $(this).data('id');
      fetchEditData(id);
    });

    // Tombol Hapus
    $(selectors.table).on('click', '.btn-delete', function () {
      const id = $(this).data('id');
      confirmDelete(id);
    });
  };

  const initDataTable = () => {
    $(selectors.table).DataTable({
      processing: true,
      serverSide: true,
      ajax: baseURL + 'controller/ajax_list',
      columns: [
        { data: 'no' },
        { data: 'nama' },
        { data: 'aksi', orderable: false, searchable: false }
      ]
    });
  };

  const handleFormSubmit = function (e) {
    e.preventDefault();
    const formData = new FormData(this);

    $.ajax({
      url: baseURL + 'controller/simpan',
      method: 'POST',
      data: formData,
      processData: false,
      contentType: false,
      dataType: 'json',
      beforeSend: () => {
        $(selectors.btnSubmit).prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Simpan...');
      },
      success: function (res) {
        if (res.status === 'success') {
          Swal.fire('Berhasil', res.message, 'success').then(() => {
            $(selectors.modal).modal('hide');
            $(selectors.form)[0].reset();
            $(selectors.table).DataTable().ajax.reload(null, false);
          });
        } else {
          Swal.fire('Gagal', res.message, 'error');
        }
      },
      complete: () => {
        $(selectors.btnSubmit).prop('disabled', false).html('Simpan');
      },
      error: () => {
        Swal.fire('Error', 'Terjadi kesalahan saat menyimpan.', 'error');
      }
    });
  };

  const fetchEditData = (id) => {
    $.getJSON(baseURL + 'controller/get/' + id, function (data) {
      $('#edit_id').val(data.id);
      $('#edit_nama').val(data.nama);
      $(selectors.modal).modal('show');
    });
  };

  const confirmDelete = (id) => {
    Swal.fire({
      title: 'Hapus Data?',
      text: 'Data yang dihapus tidak dapat dikembalikan!',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Ya, Hapus!'
    }).then(result => {
      if (result.isConfirmed) {
        $.post(baseURL + 'controller/hapus/' + id, function (res) {
          if (res.status === true) {
            Swal.fire('Terhapus!', res.message, 'success');
            $(selectors.table).DataTable().ajax.reload(null, false);
          } else {
            Swal.fire('Gagal Hapus', res.message, 'error');
          }
        }, 'json');
      }
    });
  };

  return { init };
})();

// Jalankan saat dokumen siap
$(document).ready(function () {
  AppModule.init();
});
