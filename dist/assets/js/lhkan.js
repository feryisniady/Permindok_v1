let dtResponse = null;
let dtMatriks  = null;
let dtPegawai  = null;
let chartBar   = null;

$(document).ready(function() {

  // =========================
  // DATATABLE: RESPONSE
  // =========================
  dtResponse = $('#datatable-response').DataTable({
    processing: true,
    serverSide: true,
    deferRender: true,
    scrollX: true,
    autoWidth: false,
    order: [[4, "desc"]],
    lengthMenu: [[50, 100, 150, 200], [50, 100, 150, "SEMUA"]],
    ajax: {
      url: baseURL + "lhkpn/lhkan/get_data",
      type: "POST",
      dataType: "json",
    },
    columns: [
      { data: "no", className: "text-center" },
      { data: "nip_info" },
      { data: "satker", className: "text-center"},
      { data: "status", className: "text-center" },
      { data: "file_status", className: "text-center"},
      { data: "aksi_file", className: "text-center", orderable: false }
      ],
    dom:
    "<'row'<'col-md-4'l><'col-md-4 text-center'B><'col-md-4'f>>" +
    "<'row'<'col-md-12'tr>>" +
    "<'row'<'col-md-5'i><'col-md-7'p>>",
    buttons: [
      { extend: 'copy',  text: 'Copy',        className: 'btn btn-secondary' },
      { extend: 'excel', text: 'Export Excel',className: 'btn btn-success' },
      { extend: 'pdf',   text: 'Export PDF',  className: 'btn btn-danger' },
      {
        extend: 'print',
        text: 'Print',
        className: 'btn btn-primary',
        exportOptions: { columns: [0,1,2,3,4] }
      }
      ],
    fixedHeader: true
  });


  // =========================
  // DATATABLE: REKAP MATRIKS
  // =========================
  if ($.fn.DataTable.isDataTable('#rekapMatriksTable')) {
    dtMatriks = $('#rekapMatriksTable').DataTable();
  } else {
    dtMatriks = $('#rekapMatriksTable').DataTable({
      processing: true,
      serverSide: true,
      deferRender: true,
      scrollX: true,
      autoWidth: false,
      order: [[4, "desc"]],
      lengthMenu: [[50, 100, 150, 200], [50, 100, 150, "SEMUA"]],
      ajax: {
        url: baseURL + "lhkpn/lhkan/get_matriks_laporan",
        type: "POST",
        dataType: "json",
      },
      columns: [
        { data: "no", className: "text-center", orderable: false },
        { data: "mst_satker" },
        { data: "total_pegawai", className: "text-center" },
        { data: "total_laporan", className: "text-center" },
        { data: "belum_laporan", className: "text-center", orderable: true }
        ],
      dom:
      "<'row'<'col-md-4'l><'col-md-4 text-center'B><'col-md-4'f>>" +
      "<'row'<'col-md-12'tr>>" +
      "<'row'<'col-md-5'i><'col-md-7'p>>",
      buttons: 
      [
      {
        extend: 'excel',
        text: 'Export Excel',
        className: 'btn btn-success',
        exportOptions: {
          columns: [0,1,2,3,4],
          format: {
            body: function (data, row, column, node) {
            // kolom ke-4 = "Total Belum Laporan" (sesuaikan index kalau beda)
              if (column === 4) {
                // data bisa berupa HTML <a>..</a> / badge
                const text = $('<div>').html(data).text().trim(); // strip HTML
                const m = text.match(/(\d+)\s*$/);                // ambil angka terakhir
                return m ? m[1] : '0';
              }
              // kolom lain: strip HTML saja biar rapi
              return $('<div>').html(data).text().trim();
            }
          }
        }
      },
      {
        extend: 'pdf',
        text: 'Export PDF',
        className: 'btn btn-danger',
        exportOptions: {
          columns: [0,1,2,3,4],
          format: {
            body: function (data, row, column, node) {
              if (column === 4) {
                const text = $('<div>').html(data).text().trim();
                const m = text.match(/(\d+)\s*$/);
                return m ? m[1] : '0';
              }
              return $('<div>').html(data).text().trim();
            }
          }
        }
      },
      {
        extend: 'print',
        text: 'Print',
        className: 'btn btn-primary',
        exportOptions: {
          columns: [0,1,2,3,4],
          format: {
            body: function (data, row, column, node) {
              if (column === 4) {
                const text = $('<div>').html(data).text().trim();
                const m = text.match(/(\d+)\s*$/);
                return m ? m[1] : '0';
              }
              return $('<div>').html(data).text().trim();
            }
          }
        }
      }
      ],
      fixedHeader: true
    });
  }


  // =========================
  // DATATABLE: PEGAWAI (DETAIL)
  // =========================
  if ($('#pegawaiTable').length) {
    dtPegawai = $('#pegawaiTable').DataTable({
      processing: true,
      deferRender: true,
      scrollX: true,
      autoWidth: false,
      lengthMenu: [[25, 50, 100, -1], [25, 50, 100, "Semua"]],
      dom:
      "<'row'<'col-md-4'l><'col-md-4 text-center'B><'col-md-4'f>>" +
      "<'row'<'col-md-12'tr>>" +
      "<'row'<'col-md-5'i><'col-md-7'p>>",
      buttons: [
        { extend: 'copy',  text: 'Copy',        className: 'btn btn-secondary' },
        { extend: 'excel', text: 'Export Excel',className: 'btn btn-success' },
        { extend: 'pdf',   text: 'Export PDF',  className: 'btn btn-danger' },
        { extend: 'print', text: 'Print',       className: 'btn btn-primary' }
        ],
    });
  }


  // =========================
  // VIEW FILE MODAL
  // =========================
  $('#datatable-response').on('click', '.view-file', function() {
    let fileUrl  = $(this).data('url') || '';
    let fileType = ($(this).data('type') || '').toString().toLowerCase();

    $("#pdfFrame").hide().attr("src", "");
    $("#imageView").hide().attr("src", "");
    $("#fileMessage").hide().text("");

    if (!fileUrl) {
      $("#fileMessage").text("URL file tidak valid.").show();
      $("#fileModal").modal("show");
      return;
    }

    // fallback detect dari url kalau type salah
    let lower = fileUrl.toLowerCase();
    if (!fileType || fileType === 'other') {
      if (lower.includes('.pdf')) fileType = 'pdf';
      else if (lower.match(/\.(jpg|jpeg|png|gif|webp)(\?|$)/)) fileType = 'image';
    }

    if (fileType === "pdf") {
      $("#pdfFrame").attr("src", fileUrl).show();
    } else if (fileType === "image") {
      $("#imageView").attr("src", fileUrl).show();
    } else {
      $("#fileMessage").text("File tidak bisa ditampilkan. Silakan download.").show();
    }

    $("#fileModal").modal("show");
  });


  // =========================
  // SUBMIT TAMBAH DATA
  // =========================
  $("#formTambah").on('submit', function(e) {
    e.preventDefault();

    let formData = new FormData(this);

    let nip   = $("#getNip").val();
    let nama  = $("#nama").val();
    let file  = $("#file").val();
    let status = $("input[name='status']:checked").val();

    if (!nip || !nama || !status) {
      Swal.fire({ icon:'warning', title:'Oops!', text:'Semua kolom wajib diisi!', timer:2500 });
      return;
    }

    if (!file) {
      Swal.fire({ icon:'warning', title:'Oops!', text:'File SPT wajib diunggah!', timer:2500 });
      return;
    }

    $.ajax({
      url: baseURL + "lhkpn/lhkan/tambah",
      type: "POST",
      data: formData,
      contentType: false,
      processData: false,
      dataType: "json",
      beforeSend: function() {
        $("#btnSimpan").prop("disabled", true).html('<i class="fa fa-spinner fa-spin"></i> Menyimpan...');
      },
      success: function(res) {
        if (res.status === "success") {
          Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data berhasil disimpan!',
            timer: 1500,
            showConfirmButton: false
          }).then(() => {

            $("#modalTambah").modal("hide");
            $("#formTambah")[0].reset();

            // reload response
            if (dtResponse) dtResponse.ajax.reload(null, false);

            // reload matriks
            if (dtMatriks) dtMatriks.ajax.reload(null, false);

            // refresh chart
            refreshBarChart();
          });

        } else {
          Swal.fire({ icon:'error', title:'Gagal!', text: res.message || 'Gagal menyimpan' });
        }
      },
      error: function(xhr, status, error) {
        console.error("AJAX Error:", xhr.responseText);
        Swal.fire({ icon:'error', title:'Oops...', text:'Terjadi kesalahan ('+ error +')' });
      },
      complete: function() {
        $("#btnSimpan").prop("disabled", false).html("Simpan");
      }
    });
  });


  // =========================
  // CHECK NIP (AUTO FILL)
  // =========================
  let nipTimer = null;
  $('#getNip').on('input', function () {
    clearTimeout(nipTimer);

    let nip = $(this).val().replace(/\D/g,'');
    $(this).val(nip);

    if (nip.length < 18) {
      $('#nama,#jabatan,#unker,#satker').val('');
      return;
    }

    nipTimer = setTimeout(function () {
      $('#loading-nip').show();

      $.getJSON(baseURL + 'lhkpn/lhkan/check_nip', { nip })
      .done(function (res) {
        if (res.status === 'success') {
          $('#nama').val(res.nama);
          $('#jabatan').val(res.jabatan);
          $('#unker').val(res.unit_kerja);
          $('#satker').val(res.satuan_kerja);
        } else {
          Swal.fire('Gagal', res.message, 'warning');
          $('#nama,#jabatan,#unker,#satker').val('');
        }
      })
      .fail(function () {
        Swal.fire('Error', 'Gagal koneksi ke server', 'error');
      })
      .always(function () {
        $('#loading-nip').hide();
      });

    }, 300);
  });


  // =========================
  // CREATE FOLDER (NEXTCLOUD)
  // =========================
  $("#createFolderForm").on('submit', function(event) {
    event.preventDefault();

    let folder_name = $("#folder_name").val().trim();
    if (!folder_name) return;

    $.ajax({
      url: baseURL + 'lhkpn/lhkan/create_folder',
      type: "POST",
      data: JSON.stringify({ folder_name: folder_name }), // samakan dengan controller: folder_name
      contentType: "application/json",
      dataType: "json",
      success: function(res) {
        $("#responseMessage").html("<strong>" + (res.message || '') + "</strong>");
        $("#folder_name").val("");
      },
      error: function(xhr) {
        console.error(xhr.responseText);
        $("#responseMessage").html("<span style='color:red;'>Gagal membuat folder!</span>");
      }
    });
  });


  // label custom input file
  document.getElementById("file")?.addEventListener("change", function() {
    let fileName = this.files?.[0]?.name || '';
    if (this.nextElementSibling) this.nextElementSibling.innerText = fileName;
  });


  // =========================
  // INIT CHART pertama kali
  // =========================
  // refreshBarChart();

});



