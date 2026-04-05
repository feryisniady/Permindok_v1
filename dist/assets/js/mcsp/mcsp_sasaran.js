$(document).ready(function() {
  const table = $('#sasaranTable').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
      url: baseURL + 'mcsp/sasaran/ajax_list',
      type: 'POST'
    },
    columns: [
      { data: 'no', className: 'text-center' },
      { data: 'tahun', className: 'text-center' },
      { data: 'nama_aspek' },
      { data: 'kode_sasaran', className: 'text-center' },
      { data: 'nama_sasaran', className: 'text-center' },
      { data: 'nm_skpd' },
      { data: 'status', className: 'text-center' },
      { data: 'aksi', orderable: false, className: 'text-center' }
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


  // === Tambah Data ===
  $('#sasaranTambah').on('click', function() {
    $('#formSasaran')[0].reset();
    $('[name=id_sasaran]').val('');
    $('#modalSasaran').modal('show');
  });

  // === Edit Data ===
  $('#sasaranTable').on('click', '.edit', function() {
    const id = $(this).data('id');
    $.get(baseURL + 'mcsp/sasaran/get/' + id, function(data) {
      const res = JSON.parse(data);
      $('[name=id_sasaran]').val(res.id_sasaran);
      $('#nama_aspek').val(res.id_aspek).trigger('change');
      $('#kode_sasaran').val(res.kode_sasaran);
      $('#nama_sasaran').val(res.nama_sasaran);
      $('#nm_skpd').val(res.id_skpd).trigger('change');
      $('#tahun').val(res.tahun);
      $('#status').val(res.status);
      $('#modalSasaran').modal('show');
    });
  });

  // === Simpan Data ===
  $('#formSasaran').submit(function(e) {
    e.preventDefault();

    // FRONTEND VALIDATION
    const kode_sasaran  = $('[name=kode_sasaran]').val().trim();
    const nama_sasaran  = $('[name=nama_sasaran]').val().trim();
    const tahun       = $('[name=tahun]').val().trim();

    if (kode_sasaran === '' || nama_sasaran === '' || tahun === '') {
      Swal.fire({
        icon: 'warning',
        title: 'Input belum lengkap!',
        text: 'Pastikan semua kolom wajib diisi (Kode, Nama, dan Tahun).',
        confirmButtonColor: '#d33'
      });
      return false;
    }

    // CEK FORMAT TAHUN (HARUS 4 DIGIT)
    if (!/^\d{4}$/.test(tahun)) {
      Swal.fire({
        icon: 'error',
        title: 'Format Tahun Salah',
        text: 'Tahun harus terdiri dari 4 digit angka (contoh: 2025).',
        confirmButtonColor: '#d33'
      });
      return false;
    }

    // KIRIM KE SERVER
    $.post(baseURL + 'mcsp/sasaran/simpan', $(this).serialize(), function(res) {
      const data = JSON.parse(res);

      if (data.status === false) {
        Swal.fire({
          icon: 'error',
          title: 'Gagal Menyimpan!',
          text: data.message,
          confirmButtonColor: '#d33'
        });
      } else {
        Swal.fire({
          icon: 'success',
          title: 'Berhasil',
          text: data.message,
          timer: 1500,
          showConfirmButton: false
        });
        $('#modalSasaran').modal('hide');
        table.ajax.reload();
      }
    }).fail(() => {
      Swal.fire({
        icon: 'error',
        title: 'Gagal!',
        text: 'Terjadi kesalahan koneksi ke server.',
        confirmButtonColor: '#d33'
      });
    });
  });

  // === Hapus Data ===
  $('#sasaranTable').on('click', '.hapus', function() {
    const id = $(this).data('id');
    Swal.fire({
      title: 'Yakin hapus data ini?',
      text: 'Data yang dihapus tidak dapat dikembalikan!',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Ya, Hapus',
      cancelButtonText: 'Batal',
      confirmButtonColor: '#d33'
    }).then(result => {
      if (result.isConfirmed) {
        $.get(baseURL + 'mcsp/sasaran/hapus/' + id, function(res) {
          const data = JSON.parse(res);
          Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: data.message,
            timer: 1500,
            showConfirmButton: false
          });
          table.ajax.reload();
        }).fail(() => {
          Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Terjadi kesalahan koneksi ke server.',
            confirmButtonColor: '#d33'
          });
        });
      }
    });
  });
});
