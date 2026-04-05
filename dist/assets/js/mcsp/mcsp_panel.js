$(document).ready(function () {
  const panel = new bootstrap.Offcanvas(document.getElementById('panelDetail'));

  $('.row-area').on('click', function () {
    const id = $(this).data('id');
    const nama = $(this).find('td:nth-child(2)').text().trim();

    $('#panelBody').html(`
      <div class='text-center py-3'>
      <i class='fa fa-spinner fa-spin text-primary'></i> Memuat data untuk <b>${nama}</b>...
      </div>
      `);
    panel.show();

    $.ajax({
      url: baseURL + 'mcsp/matriks/ajax_detail_area/' + id,
      type: 'GET',
      dataType: 'json',
      success: function (res) {
        if (!res.length) {
          $('#panelBody').html(`<div class='text-muted'>Belum ada data untuk area <b>${nama}</b>.</div>`);
          return;
        }

        let html = `<h5 class='fw-bold text-primary mb-3'>${nama}</h5>`;
        let aspekNow = '', sasaranNow = '';

        res.forEach(r => {
          if (r.nama_aspek !== aspekNow) {
            aspekNow = r.nama_aspek;
            html += `<h6 class='mt-3 text-dark'><i class='fas fa-caret-right'></i> ${r.nama_aspek}</h6>`;
          }
          if (r.nama_sasaran !== sasaranNow) {
            sasaranNow = r.nama_sasaran;
            html += `<div class='ms-3 text-secondary mb-1'>Sasaran: ${r.nama_sasaran}</div>`;
          }

          html += `
          <div class='ms-4 border-start ps-3 mb-2'>
          <div><b>Indikator:</b> ${r.kode_indikator} - ${r.nama_indikator}</div>
          <div class='ms-2'><b>Penilaian:</b> ${r.kode_penilaian} - ${r.nama_penilaian}</div>
          <div class='ms-3 text-muted fst-italic'><b>Kriteria:</b> ${r.kriteria_penilaian ?? '-'}</div>
          </div>`;
        });

        $('#panelBody').html(html);
      },
      error: function () {
        $('#panelBody').html('<div class="text-danger">Gagal memuat data.</div>');
      }
    });
  });
});
