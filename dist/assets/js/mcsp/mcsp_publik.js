(function(){
  const api = baseURL + 'mcsp/beranda/api_infografis_area'; // route: mcsp/public/api

  function number(n){ return (n||0).toLocaleString('id-ID'); }

  function loadData() {
    $.get(api, { tahun: new Date().getFullYear() }, function(res){
      // KPI cards
      $('#kpi_upload').text((res.summary.persen_upload||0) + '%');
      $('#kpi_ok').text((res.summary.persen_diterima||0) + '%');
      $('#kpi_no').text((res.summary.persen_ditolak||0) + '%');
      $('#kpi_wait').text((res.summary.persen_belum_verif||0) + '%');

      // table rows
      const tb = $('#tRekapArea tbody');
      tb.empty();
      (res.rows || []).forEach(function(r){
        tb.append(
          `<tr>
          <td>${r.nama_area}</td>
          <td class="text-center">${number(r.total)}</td>
          <td class="text-center">${number(r.upload)}</td>
          <td class="text-center">${number(r.ok)}</td>
          <td class="text-center">${number(r.no)}</td>
          <td class="text-center">${number(r.wait)}</td>
          <td class="text-center"><strong>${r.progress}%</strong></td>
          </tr>`
          );
      });

      // total row
      $('#tot_total_area').text(number(res.total.total));
      $('#tot_upload_area').text(number(res.total.upload));
      $('#tot_ok_area').text(number(res.total.ok));
      $('#tot_no_area').text(number(res.total.no));
      $('#tot_wait_area').text(number(res.total.wait));
    }, 'json');
  }

  $(document).ready(loadData);
})();

$(document).ready(function() {
  loadMonitoring();

  function formatTanggalIndo(tgl) {
    if (!tgl) return '-';
    const options = { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit', timeZone: 'Asia/Jakarta' };
    return new Date(tgl).toLocaleDateString('id-ID', options) + ' WIB';
  }

  function labelSelisih(days) {
    if (days === null) return 'Belum pernah upload';
    if (days === 0) return 'Baru saja';
    if (days === 1) return '1 hari lalu';
    if (days <= 5) return days + ' hari lalu';
    return 'Lebih dari 5 hari lalu';
  }

  function loadMonitoring() {
    $.ajax({
      url: baseURL + "mcsp/beranda/get_data",
      method: "GET",
      dataType: "json",
      success: function(res) {
        const data = res.data || [];
        const tbody = $("#tblMonitoring tbody");
        tbody.empty();

        let total5 = 0, totalSelisih = 0, aktif = 0, tidak = 0, belum = 0, countSelisih = 0, totalSelesai = 0;

        if (data.length === 0) {
          tbody.html(`<tr><td colspan="6" class="text-center text-muted py-3">Tidak ada data ditemukan</td></tr>`);
          return;
        }

        data.forEach((r, i) => {
          const tglUpload = formatTanggalIndo(r.last_upload);
          const selisih = labelSelisih(r.days_ago);
          total5 += parseInt(r.total_5hari || 0);

          if (r.days_ago !== null) {
            totalSelisih += r.days_ago;
            countSelisih++;
          }

          let badge = 'secondary';
          if (r.status === 'Aktif') { badge = 'success'; aktif++; }
          else if (r.status === 'Tidak Aktif') { badge = 'danger'; tidak++; }
          else if (r.status === 'Belum Upload') { badge = 'warning'; belum++; }
          else if (r.status === 'Selesai') { badge = 'warning'; totalSelesai++; }

          tbody.append(`
            <tr>
            <td class="text-center">${i + 1}</td>
            <td class="text-start">${r.nm_skpd}</td>
            <td class="text-center">${tglUpload}</td>
            <td class="text-center">${selisih}</td>
            <td class="text-center">${r.total_5hari}</td>
            <td class="text-center"><span class="badge bg-${badge}">${r.status}</span></td>
            </tr>
            `);
        });

         // Footer hanya menampilkan total upload & ringkasan status
        $("#tot_5hari").text(total5);
        $("#tot_status").html(
          `<span class='badge bg-success'>${aktif}</span> /
          <span class='badge bg-danger'>${tidak}</span> /
          <span class='badge bg-warning text-dark'>${totalSelesai}</span>`
          );

        // Header ringkasan
        const total = data.length;
        $("#summary_status").html(`
          <span class='fw-bold text-primary'>${totalSelesai}</span> Selesai,
          <span class="fw-bold text-success">${aktif}</span> Aktif,
           <span class='fw-bold text-danger'>${tidak}</span> Tidak Aktif
          `);
      },

      error: function(err) {
        console.error("Error load monitoring:", err);
        Swal.fire('Error', 'Gagal memuat data monitoring!', 'error');
      }
    });
  }
});



/*Fungsi Filter Rekap Per Tahun Matriks Grouped SKPD*/
$(document).ready(function () {

  $('#filterTahunGrouped').on('change', function () {
    loadInfografisAdopsi($(this).val());
  });

  loadInfografisAdopsi($('#filterTahunGrouped').val());

  function loadInfografisAdopsi(tahun) {
    $.ajax({
      url: baseURL + "mcsp/beranda/api_infografis_adopsi?tahun=" + tahun,
      type: "GET",
      dataType: "json",
      success: function (res) {

        const s = res.summary;
        const rekap = res.rekap || {};
        const tbody = $("#tRekap tbody");
        tbody.empty();

        // === Update Summary Card ===
        $("#total").text(s.total_dokumen);
        $("#persen_upload").text(s.persentase_upload + "%");
        $("#persen_diterima").text(s.persentase_diterima + "%");
        $("#persen_ditolak").text(s.persentase_ditolak + "%");
        $("#persen_verifikasi").text(s.persentase_verifikasi + "%");
        $("#belum_diverifikasi").text(s.persentase_blm_verifikasi + "%");

        // === Siapkan data SKPD untuk sorting ===
        let dataUrut = [];
        $.each(rekap, function (nama_skpd, data) {
          let totalProgress = 0;
          let jumlahArea = data.areas.length;

          $.each(data.areas, function (i, area) {
            totalProgress += parseFloat(area.progress_upload || 0);
          });

          let rata2Progress = jumlahArea > 0 ? totalProgress / jumlahArea : 0;

          dataUrut.push({
            nama_skpd: nama_skpd,
            data_area: data.areas,
            avg_progress: rata2Progress
          });
        });

        // === Urutkan dari progress tertinggi ===
        dataUrut.sort(function (a, b) {
          return b.avg_progress - a.avg_progress;
        });

        // === Render Data ===
        let totalDok = 0, totalUpload = 0, totalBlmUpload = 0, totalOK = 0, totalNO = 0, totalWait = 0;

        $.each(dataUrut, function (i, skpd) {
          // Tentukan warna berdasarkan progress
          const bgClass = skpd.avg_progress >= 50 ? "table-success fw-bold" : "table-primary fw-bold";

          // Header SKPD
          tbody.append(`
            <tr class="${bgClass}">
            <td colspan="8">${skpd.nama_skpd.toUpperCase()} 
            <span class="float-end badge ${skpd.avg_progress >= 50 ? 'bg-success' : 'bg-danger'}">
            ${skpd.avg_progress.toFixed(1)}%
            </span>
            </td>
            </tr>
            `);

          // Area di bawah SKPD
          $.each(skpd.data_area, function (j, area) {
            tbody.append(`
              <tr>
              <td>${area.nama_area}</td>
              <td class="text-center">${area.total_dokumen}</td>
              <td class="text-center">${area.diunggah}</td>
              <td class="text-center">${area.belum_diunggah}</td>
              <td class="text-center">${area.diterima}</td>
              <td class="text-center">${area.ditolak}</td>
              <td class="text-center">${area.belum_diverifikasi}</td>
              <td class="text-center fw-bold">${area.progress_upload}%</td>
              </tr>
              `);

            // Akumulasi total global
            totalDok        += parseInt(area.total_dokumen || 0);
            totalUpload     += parseInt(area.diunggah || 0);
            totalBlmUpload  += parseInt(area.belum_diunggah || 0);
            totalOK         += parseInt(area.diterima || 0);
            totalNO         += parseInt(area.ditolak || 0);
            totalWait       += parseInt(area.belum_diverifikasi || 0);
          });
        });

        // === Footer total global ===
        $("#tot_total").text(totalDok);
        $("#tot_upload").text(totalUpload);
        $("#tot_blm_upload").text(totalBlmUpload);
        $("#tot_ok").text(totalOK);
        $("#tot_no").text(totalNO);
        $("#tot_wait").text(totalWait);
      },
      error: function () {
        Swal.fire("Error", "Gagal memuat data infografis adopsi", "error");
      },
    });
  }

  loadInfografisAdopsi();

});
