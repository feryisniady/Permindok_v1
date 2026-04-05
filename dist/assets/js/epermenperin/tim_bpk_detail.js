document.addEventListener("DOMContentLoaded", function () {
  const el = document.getElementById("tblDetail");
  if (!el) return;

  const dt = $("#tblDetail").DataTable({
    processing: true,
    serverSide: true,
    ajax: {
      url: baseURL + "epermenperin/tim_bpk/ajax_detail/" + window.DOKUMEN_ID,
      type: "POST",
    },
    columns: [
      { data: "no", className: "text-center", orderable: false },
      { data: "nm_skpd" },
      { data: "nama_file" },
      { data: "ext", className: "text-center" },
      { data: "ukuran", className: "text-center", orderable: false, searchable: false },
      { data: "uploaded", className: "text-center" },
      { data: "flag", className: "text-center", orderable: false, searchable: false },
      { data: "status", className: "text-center", orderable: false, searchable: false },
      { data: "aksi", className: "text-center", orderable: false, searchable: false },
    ],
    order: [[5, "desc"]],
  });

  // modal histori files per pemenuhan
  $(document).on("click", ".btnFiles", function () {
    const idPem = $(this).data("id");
    $("#tblFiles tbody").html("");
    $("#filesEmpty").hide();

    Swal.fire({
      title: "Memuat...",
      allowOutsideClick: false,
      didOpen: () => Swal.showLoading(),
    });

    $.getJSON(baseURL + "epermenperin/tim_bpk/files/" + idPem, function (res) {
      Swal.close();

      if (!res || res.status !== "success") {
        $("#filesEmpty").show();
        $("#modalFiles").modal("show");
        return;
      }

      const rows = res.data || [];
      if (!rows.length) {
        $("#filesEmpty").show();
        $("#modalFiles").modal("show");
        return;
      }

      rows.forEach((r, idx) => {
        const flag = parseInt(r.is_susulan || 0, 10) === 1
          ? '<span class="badge badge-danger">SUSULAN</span>'
          : '<span class="badge badge-light">UTAMA</span>';

        const url = r.nc_public_url ? r.nc_public_url : "#";
        const btn = r.nc_public_url
          ? `<a class="btn btn-sm btn-primary" target="_blank" href="${url}">
               <i class="fa fa-eye"></i> Open
             </a>`
          : `<button class="btn btn-sm btn-secondary" disabled title="Public URL belum ada">
               <i class="fa fa-eye"></i> Open
             </button>`;

        $("#tblFiles tbody").append(`
          <tr>
            <td class="text-center">${idx + 1}</td>
            <td>${escapeHtml(r.original_name || "-")}</td>
            <td class="text-center">${escapeHtml((r.ext || "-").toUpperCase())}</td>
            <td class="text-center">${escapeHtml(r.size_human || "-")}</td>
            <td class="text-center">${escapeHtml(r.uploaded_at || "-")}</td>
            <td class="text-center">${flag}</td>
            <td class="text-center">${btn}</td>
          </tr>
        `);
      });

      $("#modalFiles").modal("show");
    }).fail(function () {
      Swal.close();
      $("#filesEmpty").show();
      $("#modalFiles").modal("show");
    });
  });

  function escapeHtml(text) {
    return String(text || "")
      .replaceAll("&", "&amp;")
      .replaceAll("<", "&lt;")
      .replaceAll(">", "&gt;")
      .replaceAll('"', "&quot;")
      .replaceAll("'", "&#039;");
  }
});
