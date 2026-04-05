document.addEventListener("DOMContentLoaded", function () {
  const tahunSelect = $("#filterTahun");
  const daysSelect = $("#filterDays");

  // load tahun
  $.getJSON(baseURL + "epermenperin/rekap_matriks/get_years", function (res) {
    if (res && res.status === "success") {
      tahunSelect.empty();
      (res.data || []).forEach((y) => {
        tahunSelect.append(`<option value="${y}">${y}</option>`);
      });
      const y0 = tahunSelect.val() || new Date().getFullYear();
      $("#lblTahun,#lblTahun2").text(y0);
      loadSummary(y0);
      dtRekap.ajax.reload();
      dtMon.ajax.reload();
    }
  });

  function loadSummary(tahun) {
    $.post(baseURL + "epermenperin/rekap_matriks/ajax_summary", { tahun }, function (res) {
      if (!res || res.status !== "success") return;
      const d = res.data || {};
      $("#cTotal").text(d.total_dokumen || 0);
      $("#cUploaded").text(d.uploaded || 0);
      $("#cBelum").text(d.belum_upload || 0);
      $("#cPctUpload").text((d.pct_upload || 0) + "%");
      $("#cPctBelum").text((d.pct_belum_upload || 0) + "%");
    }, "json");
  }

  const dtRekap = $("#tblRekap").DataTable({
    processing: true,
    serverSide: true,
    pageLength: 50,
    order: [[5, "desc"]],
    // 'l' = length (show entries), 'B' = buttons, 'f' = filter (search box)
    // 'r' = processing, 't' = table, 'i' = info, 'p' = pagination
    dom: "<'row'<'col-md-3'l><'col-md-5 text-center'B><'col-md-4'f>>" +
    "<'row'<'col-md-12'tr>>" +
    "<'row'<'col-md-5'i><'col-md-7'p>>",
    buttons: [
    { 
      extend: 'excel', 
      text: '<i class="fas fa-file-excel"></i> Excel', 
      className: 'btn btn-success btn-sm' 
    },
    { 
      extend: 'pdf', 
      text: '<i class="fas fa-file-pdf"></i> PDF', 
      className: 'btn btn-danger btn-sm',
      orientation: 'portrait',
      pageSize: 'A4',
      exportOptions: {
        columns: ':visible',
        format: {
          body: function (data, row, column, node) {
            // Ambil teks bersih (tanpa tag HTML) dari setiap cell
            let cleanText = node.textContent || node.innerText || "";

            // Bersihkan kolom 'Sisa Belum' (Index 4)
            if (column === 4) {
              return cleanText.includes('Klik disini') ? cleanText.replace('Klik disini', '').trim() : cleanText;
            }
            
            // Bersihkan kolom 'Progress' (Index 5) agar tidak jadi kode HTML
            if (column === 5) {
              return cleanText.trim();
            }

            return cleanText;
          }
        }
      },
      customize: function (doc) {
        doc.styles.tableHeader.alignment = 'center';
        doc.styles.tableBodyEven.alignment = 'center';
        doc.styles.tableBodyOdd.alignment = 'center';
        // Nama SKPD (Kolom 1) rata kiri
        doc.content[1].table.body.forEach(function(row) {
          row[1].alignment = 'left';
        });
      }
    },
     {
      extend: 'print',
      text: '<i class="fas fa-print"></i> Print',
      className: 'btn btn-primary btn-sm',
      title: '',
      exportOptions: {
        columns: ':visible',
        // --- UNTUK MEMBERSIHKAN TEKS ---
        format: {
          body: function (data, row, column, node) {
            // Ambil teks bersih dari cell
            let cleanText = node.textContent || node.innerText || "";

            // Jika kolom Sisa Belum (Index 4), hapus kata "Klik disini"
            if (column === 4) {
              return cleanText.includes('Klik disini') ? cleanText.replace('Klik disini', '').trim() : cleanText;
            }

            // Jika kolom Progress (Index 5), pastikan bersih dari tag HTML
            if (column === 5) {
              return cleanText.trim();
            }

            return cleanText;
          }
        }
      },
      customize: function (win) {
        // 1. Ambil data dari widget summary di halaman
        const upload = $("#cUploaded").text() || "0";
        const belum = $("#cBelum").text() || "0";
        const pUpload = $("#cPctUpload").text() || "0%";
        const pBelum = $("#cPctBelum").text() || "0%";

        // 2. Buat struktur HTML untuk Summary yang akan dicetak
        const summaryHtml = `
        <div style="text-align:center; margin-bottom: 20px;">
        <h2 style="margin-bottom: 5px;">Rekap Matriks Pemenuhan Dokumen Interim</h2>
        <hr>
        </div>
        <div style="display: flex; justify-content: space-between; margin-bottom: 20px; text-align: center; font-family: sans-serif;">
        <div style="flex: 1; border: 1px solid #ddd; padding: 10px; margin-right: 5px;">
        <div style="font-size: 12px; font-weight: bold; color: #666;">TOTAL TERPENUHI</div>
        <div style="font-size: 18px; font-weight: bold; color: #28a745;">${upload}</div>
        </div>
        <div style="flex: 1; border: 1px solid #ddd; padding: 10px; margin-right: 5px;">
        <div style="font-size: 12px; font-weight: bold; color: #666;">SISA BELUM</div>
        <div style="font-size: 18px; font-weight: bold; color: #dc3545;">${belum}</div>
        </div>
        <div style="flex: 1; border: 1px solid #ddd; padding: 10px; margin-right: 5px;">
        <div style="font-size: 12px; font-weight: bold; color: #666;">% PROGRESS</div>
        <div style="font-size: 18px; font-weight: bold; color: #007bff;">${pUpload}</div>
        </div>
        <div style="flex: 1; border: 1px solid #ddd; padding: 10px;">
        <div style="font-size: 12px; font-weight: bold; color: #666;">% SISA</div>
        <div style="font-size: 18px; font-weight: bold; color: #6c757d;">${pBelum}</div>
        </div>
        </div>
        <hr>
        `;

        // 3. Sisipkan HTML Summary sebelum tabel di jendela print
        $(win.document.body)
            .find('h1').after(summaryHtml); // Menyisipkan setelah Judul H1

            // 4. Tambahan: Merapikan tampilan tabel saat di-print
                $(win.document.body).find('table')
                .addClass('compact')
                .css('font-size', '10pt')
                .css('width', '100%');
                
            // Pusatkan semua teks di dalam tabel print kecuali kolom Nama Perangkat Daerah
                $(win.document.body).find('table tbody td').css('text-align', 'center');
                $(win.document.body).find('table tbody td:nth-child(2)').css('text-align', 'left');
              }
            }
    ],
    ajax: {
      url: baseURL + "epermenperin/rekap_matriks/ajax_list",
      type: "POST",
      data: d => { d.tahun = $("#filterTahun").val(); }
    },
    columns: [
      { data: "no", className: "text-center", orderable: false },
      { data: "nm_skpd" },
      { data: "total_diminta", className: "text-center" },
      { data: "dok_terpenuhi", className: "text-center" },
      { data: "sisa", className: "text-center", orderable: false },
      { data: "progress", className: "text-center" }
      ]
  });


  let dtSisa = null; // Variabel global untuk menyimpan instance DataTable

  $(document).on("click", ".btnSisa", function () {
    const idSkpd = $(this).data("id");
    // Ambil nama SKPD langsung dari kolom kedua (index 1) pada baris yang diklik
    const nmSkpd = $(this).closest('tr').find('td:eq(1)').text();

    $("#mNamaSkpd").text(nmSkpd);
    $("#modalSisa").modal("show");

    // Jika tabel belum pernah dibuat, inisialisasi DataTables
    if (dtSisa === null) {
      dtSisa = $("#tblDetailSisa").DataTable({
        processing: true,
        serverSide: true,
        ajax: {
          url: baseURL + "epermenperin/rekap_matriks/ajax_list_sisa",
          type: "POST",
          data: function (d) {
                    // d.id_skpd akan mengambil nilai terbaru dari input hidden saat request dikirim
            d.id_skpd = $("#current_id_skpd").val();
          }
        },
        columns: [
          { data: "no", className: "text-center", orderable: false },
          { data: "kode", className: "text-center" },
          { data: "tahun", className: "text-center" },
          { data: "deadline", className: "text-center" },
          { data: "dokumen" },
          { data: "tipe", className: "text-center" },
          { data: "status", className: "text-center" }
          ],
            // Bersihkan sisa-sisa pencarian lama agar data tidak terfilter saat ganti SKPD
        "drawCallback": function(settings) {
          if (settings.aoData.length === 0) {
            $("#sisaEmpty").show();
          } else {
            $("#sisaEmpty").hide();
          }
        }
      });
    }

    // Buat input hidden jika belum ada untuk menampung ID SKPD aktif
    if (!$('#current_id_skpd').length) {
      $('body').append('<input type="hidden" id="current_id_skpd">');
    }
    
    // Perbarui ID SKPD dan paksa DataTable memuat ulang data
    $('#current_id_skpd').val(idSkpd);
    dtSisa.ajax.reload();
  });

  // --- DT Monitoring Upload ---
  const dtMon = $("#tblMonitoring").DataTable({
    processing: true,
    serverSide: true,
    pageLength: 10,
    ajax: {
      url: baseURL + "epermenperin/rekap_matriks/ajax_monitoring",
      type: "POST",
      data: function (d) {
        d.tahun = tahunSelect.val();
        d.days = daysSelect.val();
      },
    },
    columns: [
      { data: "no", className: "text-center", orderable: false },
      { data: "nm_skpd" },
      { data: "last_upload", className: "text-center" },
      // { data: "selisih", className: "text-center" },
      { data: "upload_le_days", className: "text-center" },
      { data: "status", className: "text-center", orderable: false, searchable: false },
      ],
    order: [[2, "desc"]],
  });

  // change tahun
  tahunSelect.on("change", function () {
    const y = tahunSelect.val();
    $("#lblTahun,#lblTahun2").text(y);
    loadSummary(y);
    dtRekap.ajax.reload();
    dtMon.ajax.reload();
  });

  // change days monitoring
  daysSelect.on("change", function () {
    dtMon.ajax.reload();
  });

  function esc(text) {
    return String(text || "")
    .replaceAll("&", "&amp;")
    .replaceAll("<", "&lt;")
    .replaceAll(">", "&gt;")
    .replaceAll('"', "&quot;")
    .replaceAll("'", "&#039;");
  }
});
