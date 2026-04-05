document.addEventListener("DOMContentLoaded", function () {
  const el = document.getElementById("tblPermintaan");
  if (!el) return;

  $("#tblPermintaan").DataTable({
    processing: true,
    serverSide: true,
    ajax: {
      url: baseURL + "epermenperin/permintaan_opd/ajax_list",
      type: "POST",
    },
    columns: [
      { data: "no", className: "text-center", orderable: false },
      { data: "judul" },
      { data: "tahun", className: "text-center" },
      { data: "tgl_mulai", className: "text-center" },
      { data: "deadline", className: "text-center" },
      { data: "status", className: "text-center", orderable: false, searchable: false },
      { data: "progress", orderable: false, searchable: false },
      { data: "aksi", className: "text-center", orderable: false, searchable: false },
    ],
    order: [[0, "desc"]],
  });
});
