$(document).ready(function() {
  // Date Range Picker
  $('.daterange').daterangepicker({
    locale: { format: 'YYYY-MM-DD' },
    opens: 'left'
  });

  // Tombol Filter
  $('#filterBtn').on('click', function() {
    let range = $('#filter_range').val();
    let id_area = $('#filter_jenis_area').val();

    $.ajax({
      url: baseURL + 'mcsp/matriks/filter_rekap',
      type: 'POST',
      data: { range: range, id_area: id_area },
      beforeSend: function() {
        $('#rekap_result').html('<div class="text-center p-3"><i class="fa fa-spinner fa-spin"></i> Memuat...</div>');
      },
      success: function(res) {
        $('#rekap_result').html(res);
      },
      error: function() {
        Swal.fire('Gagal', 'Terjadi kesalahan server.', 'error');
      }
    });
  });

  $('#exportPdfBtn').on('click', function () {
    let range = $('#filter_range').val();
    let id_area = $('#filter_jenis_area').val();
    if (!range) {
      Swal.fire('Pilih Rentang Tanggal', 'Silakan pilih tanggal sebelum export.', 'warning');
      return;
    }
    window.open(baseURL + 'mcsp/matriks/export_rekap_pdf?range=' + range + '&id_area=' + id_area, '_blank');
  });



});
