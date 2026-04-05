$(document).ready(function () {


  // ==============================
  // INIT DATATABLE
  // ==============================
  const table = $('#uploadTable').DataTable({
    processing: true,
    serverSide: true,
    responsive: true,
    ajax: {
      url: baseURL + 'mcsp/dokumen_upload/ajax_list',
      type: 'POST'
    },
    columns: [
      { data: 'no', className: 'text-center', width: '5%' },
      { data: 'nm_skpd'},
      { data: 'nama_penilaian' },
      { data: 'nama_dokumen' },
      { data: 'file',className: 'text-center' },
      { data: 'catatan'},
      { data: 'rekomendasi'},
      { data: 'tgl_upload'},
      { data: 'tgl_verif'},
      { data: 'aksi', className: 'text-center', orderable: false }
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
            columns: [0, 1, 2, 3, 7] // Cetak Sesuai Kolom tertentu
          }
        },
        { 
          extend: 'print', 
          text: 'Print', 
          className: 'btn btn-primary', 
          exportOptions: 
          {
              columns: [0, 1, 2, 3, 7] // Cetak Sesuai Kolom tertentu
            } 
          }
          ],
  });


  
  // ==============================
  // INIT SELECT2
  // ==============================
  $('select[name="id_indikator"]').select2({
    theme: 'bootstrap4',
    width: '100%',
    placeholder: 'Pilih Indikator Sasaran',
    ajax: {
      url: baseURL + 'mcsp/penilaian/get_indikator_select2',
      dataType: 'json',
      delay: 300,
      processResults: function (data) {
        return { results: data };
      }
    }
  });

  // ==============================
  // TAMBAH DATA
  // ==============================
  // === Tambah Data ===
  $('#dokumenTambah').on('click', function() {
    $('#formDokumen')[0].reset();
    $('[name=id_dokumen]').val('');
    $('#modalDokumen').modal('show');
  });

  // ==============================
  // EDIT DATA
  // ==============================
  $('#dokumenTable').on('click', '.edit', function () {
    const id = $(this).data('id');

    $.ajax({
      url: baseURL + 'mcsp/dokumen/get/' + id,
      type: 'GET',
      dataType: 'json',
      success: function (res) {
        if (res) {
          $('[name=id_dokumen]').val(res.id_dokumen);
          $('[name=nama_penilaian]').val(res.id_penilaian).trigger('change');
          $('[name=nama_dokumen]').val(res.nama_dokumen);
          $('[name=deskripsi]').val(res.deskripsi);
          $('[name=jenis_file]').val(res.jenis_file);
          $('[name=status]').val(res.status).trigger('change');
          $('#summernote').summernote('code', res.deskripsi);

          const newOption = new Option(res.nama_indikator, res.id_indikator, true, true);
          $('select[name="id_penilaian"]').append(newOption).trigger('change');

          $('#modalDokumenLabel').text('Edit Data Dokumen');
          $('#modalDokumen').modal('show');
        } else {
          Swal.fire('Gagal', 'Data penilaian tidak ditemukan', 'error');
        }
      },
      error: function () {
        Swal.fire('Gagal', 'Terjadi kesalahan koneksi ke server', 'error');
      }
    });
  });

  // ==============================
  // SIMPAN DATA
  // ==============================
  $('#formDokumen').on('submit', function (e) {
    e.preventDefault();

    // Validasi minimal
    const id_penilaian    = $('[name=nama_penilaian]').val().trim();
    const nama_dokumen    = $('[name=nama_dokumen]').val().trim();

    if (id_penilaian === '' || nama_dokumen === '') {
      Swal.fire('Input belum lengkap', 'Kriteria Penilaian dan Nama Dokumen wajib diisi.', 'warning');
      return false;
    }

    const formData = $(this).serialize();

    $.ajax({
      url: baseURL + 'mcsp/dokumen/simpan',
      type: 'POST',
      data: formData,
      dataType: 'json',
      success: function (res) {
        if (res.status) {
          Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: res.msg,
            timer: 1500,
            showConfirmButton: false
          });
          $('#modalDokumen').modal('hide');
          table.ajax.reload();
        } else {
          Swal.fire('Gagal', res.msg, 'error');
        }
      },
      error: function () {
        Swal.fire('Gagal', 'Terjadi kesalahan koneksi ke server', 'error');
      }
    });
  });

  // ==============================
  // HAPUS DATA
  // ==============================
  $('#uploadTable').on('click', '.uploadhapus', function () {
    const id = $(this).data('id');

    Swal.fire({
      title: 'Yakin ingin menghapus data ini?',
      text: 'Data yang dihapus tidak dapat dikembalikan.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonText: 'Batal',
      confirmButtonText: 'Ya, Hapus'
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          url: baseURL + 'mcsp/dokumen_upload/hapus/' + id,
          type: 'GET',
          dataType: 'json',
          success: function (res) {
            Swal.fire('Berhasil', res.msg, 'success');
            table.ajax.reload();
          },
          error: function () {
            Swal.fire('Gagal', 'Terjadi kesalahan koneksi ke server', 'error');
          }
        });
      }
    });
  });
});
