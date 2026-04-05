document.addEventListener("DOMContentLoaded", function () {
  const el = document.getElementById("tblDokumen");
  if (!el) return;

  $("#tblDokumen").DataTable({
    processing: true,
    serverSide: true,
    ajax: {
      url: baseURL + "epermenperin/tim_bpk/ajax_list",
      type: "POST",
    },
    columns: [
      { data: "no", className: "text-center", orderable: false },
      { data: "nama_dokumen" },
      { data: "info", orderable: false, searchable: false },
      { data: "aksi", className: "text-center", orderable: false, searchable: false },
    ],
    order: [[0, "desc"]],
  });
});
