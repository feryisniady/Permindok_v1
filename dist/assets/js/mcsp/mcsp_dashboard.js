/*$(document).ready(function () {
  const base = baseURL + "mcsp/beranda/";
  const $tbl = $("#tRekap tbody");

  // ==========================
  // 🔹 Load Summary & Tabel
  // ==========================
  function loadInfografis() {
    $.ajax({
      url: base + "api_infografis_adopsi",
      type: "GET",
      dataType: "json",
      beforeSend: function () {
        $tbl.html(
          `<tr><td colspan="8" class="text-muted">Memuat data...</td></tr>`
          );
      },
      success: function (res) {
        if (!res || !res.summary) {
          showEmpty("Data tidak ditemukan.");
          return;
        }

        renderSummary(res.summary);
        renderTable(res.rekap);
      },
      error: function (xhr, status, err) {
        console.error("Gagal memuat data:", err);
        showEmpty("Terjadi kesalahan memuat data.");
      },
    });
  }

  // ==========================
  // 🔹 Render Summary Card
  // ==========================
  function renderSummary(s) {
    const format = (n) => (isNaN(n) ? "0.00" : parseFloat(n).toFixed(2) + "%");

    $("#persen_upload").text(format(s.persentase_upload));
    $("#persen_diterima").text(format(s.persentase_diterima));
    $("#persen_ditolak").text(format(s.persentase_ditolak));
    $("#persen_verifikasi").text(format(s.persentase_verifikasi));
    $("#persen_belum_verif").text(format(s.persentase_blm_verifikasi));

    // Total angka global
    $("#tot_total").text(s.total_dokumen || 0);
    $("#tot_upload").text(s.diunggah || 0);
    $("#tot_belum").text(s.belum_diunggah || 0);
    $("#tot_ok").text(s.diterima || 0);
    $("#tot_no").text(s.ditolak || 0);
    $("#tot_wait").text(s.belum_diverifikasi || 0);
  }

  // ==========================
  // 🔹 Render Tabel Rekap
  // ==========================
  function renderTable(rekap) {
    $tbl.empty();

    if (!rekap || Object.keys(rekap).length === 0) {
      showEmpty("Tidak ada data rekapitulasi ditemukan.");
      return;
    }

    let html = "";
    Object.entries(rekap).forEach(([skpd, data]) => {
      const subtotal = data.subtotal;
      html += `
      <tr class="table-primary fw-bold">
      <td colspan="8">${skpd}</td>
      </tr>
      `;

      data.areas.forEach((a, i) => {
        const progress = safePercent(a.progress_upload);
        html += `
        <tr>
        <td>${a.nama_area}</td>
        <td class="class="text-center"">${a.total_dokumen}</td>
        <td class="class="text-center"">${a.diunggah}</td>
        <td class="class="text-center"">${a.belum_diunggah}</td>
        <td class="class="text-center" text-success">${a.diterima}</td>
        <td class="class="text-center" text-danger">${a.ditolak}</td>
        <td class="class="text-center" text-warning">${a.belum_diverifikasi}</td>
        <td class="class="text-center"ter fw-bold">${progress}%</td>
        </tr>
        `;
      });
    });

    $tbl.html(html);
  }

  // ==========================
  // 🔹 Helper Functions
  // ==========================
  function showEmpty(msg) {
    $tbl.html(
      `<tr><td colspan="8" class="text-center text-muted">${msg}</td></tr>`
      );
  }

  function safePercent(val) {
    if (!val || isNaN(val)) return "0.00";
    return parseFloat(val).toFixed(2);
  }

  // ==========================
  // 🔹 Event Filter Tahun / SKPD
  // ==========================
  $("#filterForm").on("submit", function (e) {
    e.preventDefault();
    loadInfografis();
  });

  // Auto-load saat halaman dibuka
  loadInfografis();
});
*/


$(document).ready(function () {

  function loadInfografisAdopsi() {
    $.ajax({
      url: baseURL + "mcsp/beranda/api_infografis_adopsi",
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