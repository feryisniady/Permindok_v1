document.addEventListener("DOMContentLoaded", function () {
  const tbl = document.getElementById("tblPemenuhan");
  if (!tbl) return;

  const dt = $("#tblPemenuhan").DataTable({
    processing: true,
    serverSide: true,
    ajax: {
      url: baseURL + "epermenperin/permintaan_opd/ajax_pemenuhan/" + window.PERMINTAAN_ID,
      type: "POST",
    },
    columns: [
      { data: "no", className: "text-center", orderable: false },
      { data: "nama_dokumen" },
      { data: "status", className: "text-center", orderable: false, searchable: false },
      { data: "last_submit_at", className: "text-center" },
      { data: "aksi", className: "text-center", orderable: false, searchable: false },
      ],
    order: [[0, "asc"]],
  });

  // open modal upload
  $(document).on("click", ".btnUpload", function () {
    const id = $(this).data("id");
    $("#up_id_pemenuhan").val(id);
    $("#up_files").val("");
    $("#modalUpload").modal("show");
  });

  // submit upload
  $("#formUpload").on("submit", function (e) {
    e.preventDefault();

    const idPem = $("#up_id_pemenuhan").val();
    const fd = new FormData(this);

    Swal.fire({
      title: "Upload...",
      text: "Sedang mengunggah file.",
      allowOutsideClick: false,
      didOpen: () => Swal.showLoading(),
    });

    $.ajax({
      url: baseURL + "epermenperin/permintaan_opd/upload/" + idPem,
      type: "POST",
      data: fd,
      contentType: false,
      processData: false,
      dataType: "json",
      success: function (res) {
        Swal.close();
        if (res.status === "success") {
          Swal.fire("Berhasil", res.message || "Upload sukses", "success");
          $("#modalUpload").modal("hide");
          dt.ajax.reload(null, false);
        } else {
          Swal.fire("Gagal", res.message || "Upload gagal", "error");
        }
      },
      error: function () {
        Swal.close();
        Swal.fire("Error", "Terjadi kesalahan saat upload.", "error");
      },
    });
  });

  // open modal files
  $(document).on("click", ".btnFiles", function () {
    const id = $(this).data("id");
    $("#tblFiles tbody").html("");
    $("#filesEmpty").hide();

    Swal.fire({
      title: "Memuat...",
      allowOutsideClick: false,
      didOpen: () => Swal.showLoading(),
    });

    $.getJSON(baseURL + "epermenperin/permintaan_opd/files/" + id, function (res) {
      Swal.close();

      if (res.status !== "success") {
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
        const url = r.nc_public_url ? r.nc_public_url : (baseURL + r.nc_path); // fallback local
        const size = formatBytes(parseInt(r.size_bytes || 0, 10));
        $("#tblFiles tbody").append(`
          <tr>
          <td class="text-center">${idx + 1}</td>
          <td>${escapeHtml(r.original_name || "-")}</td>
          <td class="text-center">${escapeHtml(r.ext || "-")}</td>
          <td class="text-center">${size}</td>
          <td class="text-center">${escapeHtml(r.uploaded_at || "-")}</td>
          <td class="text-center">
          <a class="btn btn-sm btn-primary" target="_blank" href="${url}">
          <i class="fa fa-eye"></i> View
          </a>
          </td>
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

  function formatBytes(bytes) {
    if (!bytes || bytes <= 0) return "0 B";
    const k = 1024;
    const sizes = ["B", "KB", "MB", "GB"];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + " " + sizes[i];
  }

  function escapeHtml(text) {
    return String(text || "")
    .replaceAll("&", "&amp;")
    .replaceAll("<", "&lt;")
    .replaceAll(">", "&gt;")
    .replaceAll('"', "&quot;")
    .replaceAll("'", "&#039;");
  }
});
