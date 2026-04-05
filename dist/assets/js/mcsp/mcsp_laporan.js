$(document).ready(function() {
  // Kalau ada select2 khusus untuk filter SKPD tabel
  $('#filter_skpd, #id_skpd, #id_area').select2({ width: '100%' });

  $('#btnExportTabel').on('click', function() {
    const tahun   = $('#tahun').val()   || '';
    const id_skpd = $('#id_skpd').val() || '';
    const status  = $('#status').val()  || 'all';
    const id_area = $("#id_area").val() || '';

    if (!tahun) {
      Swal.fire('Peringatan', 'Silakan pilih tahun terlebih dahulu!', 'warning');
      return;
    }

    const url = `${baseURL}mcsp/laporan/export_pdf_tabel`
    + `?tahun=${encodeURIComponent(tahun)}`
    + `&id_skpd=${encodeURIComponent(id_skpd)}`
    + `&status=${encodeURIComponent(status)}`
    + `&id_area=${encodeURIComponent(id_area)}`;

    window.open(url, '_blank');
  });
});


$(function () {
  // === INIT SELECT2 ===
  $('.select2').select2({ width: '100%' });

  // === Fungsi build URL PDF ===
  function buildPdfUrl(params) {
    const q = $.param(params);
    return baseURL + 'mcsp/laporan/export_pdf_hirarki?' + q;
  }

  // === Fungsi render data laporan ===
  function renderLaporan(res) {
    const summary = res.data.summary;
    const rekap = res.data.rekap;
    const $ctn = $('#treeContainer').empty();

    // --- Update Summary ---
    $('#sumTotal').text(summary.total_dokumen);
    $('#sumSudah').text(summary.sudah_upload);
    $('#sumBelum').text(summary.belum_upload);
    $('#sumPersen').text(summary.persentase + '%');

    // --- Jika tidak ada data ---
    if (!rekap || $.isEmptyObject(rekap)) {
      $ctn.html('<div class="text-muted text-center py-2">Tidak ada data.</div>');
      return;
    }

    // --- Loop data rekapan ---
    for (const skpd in rekap) {
      $ctn.append(`<h5 class="mt-3">🏛️ ${skpd}</h5>`);
      const areas = rekap[skpd].areas;

      areas.forEach(area => {
        $ctn.append(`<div class="indent-1"><b>Area:</b> ${area.nama_area}</div>`);
        $ctn.append(`<div class="indent-2"><b>Aspek:</b> ${area.nama_aspek}</div>`);
        $ctn.append(`<div class="indent-3"><b>Sasaran:</b> ${area.nama_sasaran}</div>`);
        $ctn.append(`<div class="indent-4"><b>Indikator:</b> ${area.nama_indikator}</div>`);
        $ctn.append(`<div class="indent-4"><b>Penilaian:</b> ${area.nama_penilaian}</div>`);

        const $ul = $('<ul class="indent-5 mb-2"></ul>');
        area.dokumen.forEach(d => {
          const cls = d.path_file ? 'status-sudah' : 'status-belum';
          const txt = d.path_file ? 'Sudah Upload' : 'Belum Upload';
          $ul.append(`<li class="${cls}">${d.nama_dokumen} — ${txt}</li>`);
        });
        $ctn.append($ul);
      });

      $ctn.append('<hr/>');
    }

    // --- Scroll ke hasil laporan ---
    $('html, body').animate({
      scrollTop: $("#treeContainer").offset().top - 60
    }, 500);
  }

  // === Fungsi load data via AJAX ===
  function fetchData() {
    const params = {
      tahun: $('#tahun').val(),
      id_skpd: $('#id_skpd').val(),
      status: $('#status').val(),
      id_area: $('#id_area').val()
    };

    // Validasi input
    if (!params.tahun) {
      Swal.fire({
        icon: 'warning',
        title: 'Tahun belum dipilih!',
        text: 'Silakan isi tahun laporan terlebih dahulu.'
      });
      return;
    }

    // Update link PDF
    $('#btnPdf').attr('href', buildPdfUrl(params));

    // Tampilkan loading
    const $ctn = $('#treeContainer');
    $ctn.html('<div class="text-center py-3 text-muted"><i class="fa fa-spinner fa-spin"></i> Memuat data...</div>');

    $.getJSON(baseURL + 'mcsp/laporan/api_laporan', params)
    .done(function (res) {
      if (!res || !res.ok) {
        $ctn.html('<div class="text-danger text-center py-2">Gagal memuat data laporan.</div>');
        return;
      }
      renderLaporan(res);
    })
    .fail(function () {
      $ctn.html('<div class="text-danger text-center py-2">Terjadi kesalahan koneksi ke server.</div>');
    });
  }

  // === EVENT HANDLERS ===
  $('#btnFilter').on('click', fetchData);

  // === Placeholder awal (belum klik filter) ===
  $('#treeContainer').html(`
    <div class="alert alert-info text-center my-2">
    <i class="fas fa-info-circle"></i> Silakan pilih filter dan klik <b>Terapkan Filter</b> untuk menampilkan laporan.
    </div>
    `);
});
