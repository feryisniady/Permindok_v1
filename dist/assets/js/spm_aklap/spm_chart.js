document.addEventListener("DOMContentLoaded", function () {
  
  function fetchChartData(filters = {}) {
    $.ajax({
      url: baseURL + "spm/get_chart_data",
      method: "GET",
      data: filters,
      dataType: "json",
      success: function (response) {
        renderBarChart(response);
      },
      error: function () {
        console.error("Gagal memuat data chart");
      }
    });
  }

  function renderBarChart(data) {
    const ctx = document.getElementById("chartRekapSPM").getContext("2d");

    if (window.chartInstance) window.chartInstance.destroy();

    window.chartInstance = new Chart(ctx, {
      type: "bar",
      data: {
        labels: data.labels,
        datasets: data.datasets.map((ds, i) => 
          ({
            ...ds,
            backgroundColor: [
              "rgba(255,99,132,0.5)",
              "rgba(255,206,86,0.5)",
              "rgba(75,192,192,0.5)"
              ][i],
              borderColor: "#fff",
              borderWidth: 1
            }))
      },
      options: {
        responsive: true,
        plugins: {
          title: {
            display: true,
            text: "Rekapitulasi Status Pengajuan SPM per SKPD"
          }
        },
        scales: {
          y: {
            beginAtZero: true,
            precision: 0,
            title: { display: true, text: 'Jumlah Pengajuan' }
          }
        }
      }
    });
  }

  // Initial Load
  fetchChartData();

  // Jika ingin menambahkan filter event: (contoh)
  $("#filterBtn").on("click", function () {
    const jenis_spm = $("#filter_jenis_spm").val();
    const range     = $("#filter_range").val();

    let start = "", end = "";
    if (range.includes(" - ")) {
      [start, end] = range.split(" - ");
    }

    fetchChartData({
      jenis_spm: jenis_spm,
      start_date: start,
      end_date: end
    });
  });


});
