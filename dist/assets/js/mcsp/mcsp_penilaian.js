$(document).ready(function () {

  // ==============================
  // SUMMERNOTE INITIALIZATION (single instance)
  // ==============================
  $('#summernote').summernote({
    height: 200,
    placeholder: 'Tulis kriteria penilaian di sini...',
    toolbar: [
      ['style', ['bold', 'italic', 'underline', 'clear']],
      ['font', ['fontsize', 'color']],
      ['para', ['ul', 'ol', 'paragraph']],
      ['insert', ['link']],
      ['view', ['fullscreen', 'codeview']],
    ['custom', ['olType']] // tombol tambahan
    ],
    buttons: {
      olType: function (context) {
        const ui = $.summernote.ui;
        return ui.buttonGroup([
          ui.button({
            contents: '<i class="fa fa-list-ol"></i> 1,2,3',
            tooltip: 'Daftar Angka (1,2,3)',
            click: function () {
              document.execCommand('insertOrderedList', false, 'decimal');
            }
          }),
          ui.button({
            contents: '<i class="fa fa-list-ol"></i> a,b,c',
            tooltip: 'Daftar Huruf (a,b,c)',
            click: function () {
              const sel = window.getSelection();
              const range = sel.getRangeAt(0);
              const ol = document.createElement('ol');
            ol.style.listStyleType = 'lower-alpha'; // a,b,c
            range.surroundContents(ol);
          }
        }),
          ui.button({
            contents: '<i class="fa fa-list-ol"></i> i,ii,iii',
            tooltip: 'Daftar Romawi (i,ii,iii)',
            click: function () {
              const sel = window.getSelection();
              const range = sel.getRangeAt(0);
              const ol = document.createElement('ol');
            ol.style.listStyleType = 'lower-roman'; // i,ii,iii
            range.surroundContents(ol);
          }
        })
          ]).render();
      }
    }
  });


  // Reset Summernote saat modal ditutup
  $('#modalPenilaian').on('hidden.bs.modal', function () {
    $('#summernote').summernote('reset');
  });

  // ==============================
  // INIT DATATABLE
  // ==============================
  const table = $('#penilaianTable').DataTable({
    processing: true,
    serverSide: true,
    responsive: true,
    ajax: {
      url: baseURL + 'mcsp/penilaian/ajax_list',
      type: 'POST'
    },
    columns: [
      { data: 'no', className: 'text-center', width: '5%' },
      { data: 'nama_indikator' },
      { data: 'kode_penilaian', className: 'text-center' },
      { data: 'nama_penilaian' },
      { data: 'kriteria_penilaian' },
      { data: 'bobot', className: 'text-center' },
      { data: 'status', className: 'text-center' },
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
  $('#penilaianTambah').on('click', function () {
    $('#formPenilaian')[0].reset();
    $('[name=id_penilaian]').val('');
    $('#summernote').summernote('code', '');
    $('select[name="id_indikator"]').val(null).trigger('change');
    $('#modalPenilaianLabel').text('Tambah Data Penilaian');
    $('#modalPenilaian').modal('show');
  });

  // ==============================
  // EDIT DATA
  // ==============================
  $('#penilaianTable').on('click', '.edit', function () {
    const id = $(this).data('id');

    $.ajax({
      url: baseURL + 'mcsp/penilaian/get/' + id,
      type: 'GET',
      dataType: 'json',
      success: function (res) {
        if (res) {
          $('[name=id_penilaian]').val(res.id_penilaian);
          $('[name=nama_indikator]').val(res.id_indikator).trigger('change');
          $('[name=kode_penilaian]').val(res.kode_penilaian);
          $('[name=nama_penilaian]').val(res.nama_penilaian);
          $('[name=bobot]').val(res.bobot);
          $('[name=status]').val(res.status);
          $('[name=keterangan]').val(res.keterangan);
          $('#summernote').summernote('code', res.kriteria_penilaian);

          const newOption = new Option(res.nama_indikator, res.id_indikator, true, true);
          $('select[name="id_indikator"]').append(newOption).trigger('change');

          $('#modalPenilaianLabel').text('Edit Data Penilaian');
          $('#modalPenilaian').modal('show');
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
  $('#formPenilaian').on('submit', function (e) {
    e.preventDefault();

    // Validasi minimal
    const nama_penilaian = $('[name=nama_penilaian]').val().trim();
    const bobot = $('[name=bobot]').val().trim();

    if (nama_penilaian === '' || bobot === '') {
      Swal.fire('Input belum lengkap', 'Nama Penilaian dan Bobot wajib diisi.', 'warning');
      return false;
    }

    const formData = $(this).serialize();

    $.ajax({
      url: baseURL + 'mcsp/penilaian/simpan',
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
          $('#modalPenilaian').modal('hide');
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
  $('#penilaianTable').on('click', '.hapus', function () {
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
          url: baseURL + 'mcsp/penilaian/hapus/' + id,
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
