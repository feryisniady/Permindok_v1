$(document).ready(function() {
  const table = $('#indikatorTable').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
      url: baseURL + 'mcsp/indikator_sasaran/ajax_list',
      type: 'POST'
    },
    columns: [
      { data: 'no', className: 'text-center' },
      { data: 'tahun', className: 'text-center' },
      { data: 'nama_sasaran' },
      { data: 'kode_indikator', className: 'text-center' },
      { data: 'nama_indikator' },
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
            columns: [0, 1, 2, 3, 4] // Cetak Sesuai Kolom tertentu
          }
        },
        { 
          extend: 'print', 
          text: 'Print', 
          className: 'btn btn-primary', 
          exportOptions: 
          {
              columns: [0, 1, 2, 3, 4] // Cetak Sesuai Kolom tertentu
            } 
          }
          ],
  });


  // === Tambah Data ===
  $('#indikatorTambah').on('click', function() {
    $('#formIndikator')[0].reset();
    $('[name=id_indikator]').val('');
    $('#modalIndikator').modal('show');
  });

  // === Edit Data ===
  $('#indikatorTable').on('click', '.edit', function() {
    const id = $(this).data('id');
    $.get(baseURL + 'mcsp/indikator_sasaran/get/' + id, function(data) {
      const res = JSON.parse(data);
      $('[name=id_indikator]').val(res.id_indikator);
      $('#nama_sasaran').val(res.id_sasaran).trigger('change');
      $('#kode_indikator').val(res.kode_indikator);
      $('#nama_indikator').val(res.nama_indikator);
      $('#nm_skpd').val(res.id_skpd).trigger('change');
      $('#tahun').val(res.tahun);
      $('#status').val(res.status);
      $('#modalIndikator').modal('show');
    });
  });

  // === Simpan Data ===
  $('#formIndikator').submit(function(e) {
    e.preventDefault();

    // FRONTEND VALIDATION
    const nama_sasaran    = $('[name=nama_sasaran]').val().trim();
    const tahun           = $('[name=tahun]').val().trim();
    const kode_indikator  = $('[name=kode_indikator]').val().trim();
    const nama_indikator  = $('[name=nama_indikator]').val().trim();

    if (nama_sasaran === '' || tahun === '' || kode_indikator === '' || nama_indikator === '') {
      Swal.fire({
        icon: 'warning',
        title: 'Input belum lengkap!',
        text: 'Pastikan semua kolom wajib diisi (Kode Sasaran, Kode Indikator, Nama Indikator, dan Tahun).',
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
    $.post(baseURL + 'mcsp/indikator_sasaran/simpan', $(this).serialize(), function(res) {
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
        $('#modalIndikator').modal('hide');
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
  $('#indikatorTable').on('click', '.hapus', function() {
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
        $.get(baseURL + 'mcsp/indikator/hapus/' + id, function(res) {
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
