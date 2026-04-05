$(document).ready(function () {

  $('.summernote').summernote({
    height: 150,
    toolbar: [
      ['style', ['bold', 'italic', 'underline', 'clear']],
      ['para', ['ul', 'ol']],
      ['insert', ['link']],
      ['view', ['codeview']]
      ]
  });

  $('#tanggal_spm').daterangepicker({
    singleDatePicker: true,
    showDropdowns: true,
    locale: {
      format: 'DD-MM-YYYY'
    }
  });

  const spm = $('#spmTable').DataTable({
    processing: true,
    serverSide: true,
    responsive: true,
    ajax: {
      url: baseURL + "spm/ajax_list",
      type: "POST"
    },
    columns: 
    [
      { data: 'no', className: 'text-center' },
      { data: 'nm_skpd' },
      { data: 'no_spm', className: 'text-center' },
      { data: 'tanggal_spm', className: 'text-center' },
      { data: 'jenis_spm', className: 'text-center' },
      {
        data: 'nilai_spm',
        render: $.fn.dataTable.render.number('.', ',', 2, 'Rp '),
        className: 'text-right'
      },
      {data: 'status', className: 'text-center'},
      {data: 'verifikasi', className: 'text-center' },
      {
        data: 'aksi',
        orderable: false,
        searchable: false,
        className: 'text-center'
      }
      ]
  });

  $('#formInputSpm').submit(function (e) {
    e.preventDefault();

    const noSpm       = $('#no_spm').val().trim();
    const tanggalSpm  = moment($('#tanggal_spm').val(), 'DD-MM-YYYY').format('YYYY-MM-DD');
    const jenisSpm    = $('#jenis_spm').val();
    const nilaiSpmRaw = $('#nilai_spm').val();

    if (!noSpm) {
      Swal.fire('Peringatan', 'Nomor SPM tidak boleh kosong', 'warning');
      return;
    }

    if (!tanggalSpm) {
      Swal.fire('Peringatan', 'Tanggal SPM harus diisi', 'warning');
      return;
    }

    if (!jenisSpm) {
      Swal.fire('Peringatan', 'Silakan pilih jenis SPM', 'warning');
      return;
    }

    if (!nilaiSpmRaw) {
      Swal.fire('Peringatan', 'Nilai SPM harus diisi', 'warning');
      return;
    }

    $('#nilai_spm').val(nilaiSpmRaw);

    $.ajax({
      url: baseURL + 'spm/simpan_spm',
      type: 'POST',
      data: $(this).serialize(),
      dataType: 'json',
      success: function (res) {
        if (res.status) {
          Swal.fire('Berhasil', 'SPM berhasil disimpan!', 'success')
          .then(() => location.reload());
        } else {
          Swal.fire('Gagal', 'Terjadi kesalahan saat menyimpan', 'error');
        }
      }
    });
  });


  $(document).on('click', '.verifikasi-spm', function () {

    let id      = $(this).data('id');
    let spm     = $(this).data('spm');
    const tgl   = moment(spm.tanggal_spm, 'YYYY-MM-DD').format('DD-MM-YYYY');

    $('#v_no_spm').val(spm.no_spm);
    $('#v_tanggal_spm').val(tgl);
    $('#v_nilai_spm').val(parseFloat(spm.nilai_spm).toLocaleString('id-ID', { minimumFractionDigits: 2 }));
    

    // Set checkbox sesuai data ketika admin SKPD kirim Perbaikan
    $('#jurnal_tbp').prop('checked', spm.jurnal_tbp == 1);
    $('#jurnal_sp2d').prop('checked', spm.jurnal_sp2d == 1);
    $('#jurnal_pengembalian').prop('checked', spm.jurnal_pengembalian == 1);
    $('#jurnal_umum').prop('checked', spm.jurnal_umum == 1);
    $('#jurnal_tna').prop('checked', spm.jurnal_tna == 1);
    $('#jurnal_penerimaan').prop('checked', spm.jurnal_penerimaan == 1);
    $('#jurnal_setoran').prop('checked', spm.jurnal_setoran == 1);

    $('#verif_id_spm').val(id);
    $('#catatan_container').hide();
    $('#modalVerifikasi').modal('show');
  });


  $('#formVerifikasiSPM').submit(function (e) {
    e.preventDefault();

    $.ajax({
      url: baseURL + 'spm/simpan_verifikasi',
      method: 'POST',
      data: $(this).serialize(),
      dataType: 'json',
      success: function (res) {
        if (res.status) {
          Swal.fire('Berhasil', 'SPM berhasil diverifikasi!', 'success')
          .then(() => location.reload());
        } else {
          Swal.fire('Gagal', 'Terjadi kesalahan saat menyimpan', 'error');
        }
      }
    });
  });


  $(document).on('click', '.kirim-ulang', function () {
    const id = $(this).data('id');
    Swal.fire({
      title: 'Kirim Ulang?',
      text: 'Pastikan semua revisi sudah dilakukan',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Ya, Kirim!',
    }).then((result) => {
      if (result.isConfirmed) {
        $.post(baseURL + 'spm/kirim_ulang', { id_spm: id }, function(res) {
          Swal.fire('Terkirim', 'SPM dikirim ulang ke BPPKAD.', 'success').then(() => location.reload());
        });
      }
    });
  });


  $('#btn-tolak').click(function () {
    let catatan = $('#catatan_verifikasi').val();
    if (catatan.trim() === '') {
      Swal.fire('Harus isi catatan!', 'Alasan penolakan wajib diisi.', 'warning');
      return;
    }

    // Ambil semua status jurnal centang
    let data = {
      id_spm: $('#verif_id_spm').val(),
      catatan_verifikasi: catatan,
      jurnal_tbp: $('#jurnal_tbp').is(':checked') ? 1 : 0,
      jurnal_sp2d: $('#jurnal_sp2d').is(':checked') ? 1 : 0,
      jurnal_pengembalian: $('#jurnal_pengembalian').is(':checked') ? 1 : 0,
      jurnal_umum: $('#jurnal_umum').is(':checked') ? 1 : 0,
      jurnal_tna: $('#jurnal_tna').is(':checked') ? 1 : 0,
      jurnal_penerimaan: $('#jurnal_penerimaan').is(':checked') ? 1 : 0,
      jurnal_setoran: $('#jurnal_setoran').is(':checked') ? 1 : 0
    };

    $.post(baseURL + 'spm/tolak_spm', data, function(res) {
      Swal.fire('Ditolak!', 'SPM dikembalikan ke SKPD.', 'success').then(() => location.reload());
    });
  });


  $('#btn-tolak').on('click', function () {
    $('#catatan_container').show();
  });


  $(document).on('click', '.btn-perbaiki', function () {
    let spm = $(this).data('spm');
    const tgl = moment(spm.tanggal_spm, 'YYYY-MM-DD').format('DD-MM-YYYY');

    $('#edit_id_spm').val(spm.id_spm);
    $('#edit_no_spm').val(spm.no_spm);
    $('#edit_tanggal_spm').val(tgl);
    $('#edit_nilai_spm').val(parseFloat(spm.nilai_spm).toLocaleString('id-ID', { minimumFractionDigits: 2 }));
    $('#catatan_ditolak').text(spm.catatan_verifikasi);

    // Set checkbox sesuai data
    $('#edit_jurnal_tbp').prop('checked', spm.jurnal_tbp == 1);
    $('#edit_jurnal_sp2d').prop('checked', spm.jurnal_sp2d == 1);
    $('#edit_jurnal_pengembalian').prop('checked', spm.jurnal_pengembalian == 1);
    $('#edit_jurnal_umum').prop('checked', spm.jurnal_umum == 1);
    $('#edit_jurnal_tna').prop('checked', spm.jurnal_tna == 1);
    $('#edit_jurnal_penerimaan').prop('checked', spm.jurnal_penerimaan == 1);
    $('#edit_jurnal_setoran').prop('checked', spm.jurnal_setoran == 1);

    $('#modalPerbaikanSPM').modal('show');
  });


  $('#formPerbaikanSPM').submit(function(e) {
    e.preventDefault();
    $.ajax({
      url: baseURL + 'spm/submit_perbaikan',
      type: 'POST',
      data: {
        id_spm: $('#edit_id_spm').val(),
        no_spm: $('#edit_no_spm').val(),
        tanggal_spm: $('#edit_tanggal_spm').val(),
        nilai_spm: $('#edit_nilai_spm').val(),
        jurnal_tbp: $('#edit_jurnal_tbp').is(':checked') ? 1 : 0,
        jurnal_sp2d: $('#edit_jurnal_sp2d').is(':checked') ? 1 : 0,
        jurnal_pengembalian: $('#edit_jurnal_pengembalian').is(':checked') ? 1 : 0,
        jurnal_umum: $('#edit_jurnal_umum').is(':checked') ? 1 : 0,
        jurnal_tna: $('#edit_jurnal_tna').is(':checked') ? 1 : 0,
        jurnal_penerimaan: $('#edit_jurnal_penerimaan').is(':checked') ? 1 : 0,
        jurnal_setoran: $('#edit_jurnal_setoran').is(':checked') ? 1 : 0
      },
      dataType: 'json',
      success: function(res) {
        if (res.status) {
          Swal.fire('Terkirim', 'SPM berhasil dikirim ulang ke BPPKAD.', 'success').then(() => location.reload());
        }
      }
    });
  });

  $(document).on('click', '.lihat-log', function () {
    const id = $(this).data('id');
    $.get(baseURL + 'spm/log_verifikasi/' + id, function (html) {
      $('#tabel-log-verifikasi').html(html);
      $('#modalLogVerifikasi').modal('show');
    });
  });


  $('#btnExport').on('click', function () {
    let skpd    = $('#filter_skpd').val();
    let jenis   = $('#filter_jenis').val();
    let status  = $('#filter_status').val();

    let url = baseURL + 'spm/export?skpd=' + skpd + '&jenis=' + jenis + '&status=' + status;
    window.open(url, '_blank');
  });


  $('#btnExportPdf').on('click', function () {
    let skpd = $('#filter_skpd').val();
    let jenis = $('#filter_jenis').val();
    let status = $('#filter_status').val();

    let url = baseURL + 'spm/export_pdf?skpd=' + skpd + '&jenis=' + jenis + '&status=' + status;
    window.open(url, '_blank');
  });





});
