let tablePermintaan;

$(document).ready(function () {
  tablePermintaan = $('#tablePermintaan').DataTable({
    processing: true,
    serverSide: true,
    responsive: true,
    ajax: {
      url: baseURL + "epermenperin/permintaan/ajax_list",
      type: "POST"
    },
    columns: [
      { data: "no", className:"text-center" },
      { data: "kode" },
      { data: "judul" },
      { data: "tahun", className:"text-center" },
      { data: "dok_opd", className:"text-center" },
      { data: "tgl_mulai", className:"text-center" },
      { data: "deadline", className:"text-center" },
      { data: "progress", className:"text-center" },
      { data: "status", className:"text-center", orderable:false },
      { data: "aksi", className:"text-center", orderable:false }
    ]
  });
});
