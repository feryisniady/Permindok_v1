<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title><?= $title;?></title>

  <link rel="shortcut icon" href="<?= base_url();?>dist/assets/img/logo/trunojoyo.png" type="image/x-icon">

  <!-- General CSS Files -->
  <link rel="stylesheet" href="<?= base_url();?>dist/assets/modules/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?= base_url();?>dist/assets/modules/fontawesome/css/all.min.css">

  <link rel="stylesheet" href="<?= base_url();?>dist/assets/modules/jqvmap/dist/jqvmap.min.css">
  <link rel="stylesheet" href="<?= base_url();?>dist/assets/modules/summernote/summernote-bs4.css">
  <link rel="stylesheet" href="<?= base_url();?>dist/assets/modules/owlcarousel2/dist/assets/owl.carousel.min.css">
  <link rel="stylesheet" href="<?= base_url();?>dist/assets/modules/owlcarousel2/dist/assets/owl.theme.default.min.css">

  <!-- Template CSS -->
  <link rel="stylesheet" href="<?= base_url();?>dist/assets/css/style.css">
  <link rel="stylesheet" href="<?= base_url();?>dist/assets/css/components.css">

  <!-- Bootstrap & DataTables CSS -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
  <!-- DataTables FixedHeader CSS -->
  <link rel="stylesheet" href="https://cdn.datatables.net/fixedheader/3.2.2/css/fixedHeader.bootstrap5.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.bootstrap5.min.css">

  <!-- jQuery UI untuk Autocomplete -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css">
  <style type="text/css">
   #btnSyncSimpeg {
    transition: all 0.3s ease;
  }

  #btnSyncSimpeg:hover {
    transform: scale(1.05);
  }

</style>

</head>

<body>
  <div id="app">
    <div class="main-wrapper main-wrapper-1">
      <div class="navbar-bg"></div>
      <nav class="navbar navbar-expand-lg main-navbar">
        <form class="form-inline mr-auto">
          <ul class="navbar-nav mr-3">
            <li><a href="#" data-toggle="sidebar" class="nav-link nav-link-lg"><i class="fas fa-bars"></i></a></li>
          </ul>
        </form>
        <ul class="navbar-nav navbar-right">
        </ul>
      </nav>
      <div class="main-sidebar sidebar-style-2">
        <aside id="sidebar-wrapper">
          <div class="sidebar-brand">
            <a href="#">Inspektorat Daerah</a>
          </div>
          <ul class="sidebar-menu">
            <li class="menu-header">Dashboard</li>
            <li class="dropdown active">
              <a href="<?= base_url('pasti');?>" class="nav-link">
                <i class="fas fa-info"></i><span>Infografis</span>
              </a>
            </li>
            <li class="dropdown active">
              <a href="<?= base_url('response');?>" class="nav-link">
                <i class="fas fa-database"></i><span>Data Pelaporan</span>
              </a>
            </li>
          </ul>
        </aside>
      </div>
      <!-- MODAL LOGIN -->
      <div class="modal fade" id="loginModal" role="dialog" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-md">
          <div class="modal-content">
            <div class="d-flex justify-content-center">
              <img src="<?= base_url('dist/assets/img/logo/trunojoyo.png'); ?>" width="100" class="mb-3">
            </div>
            <div class="modal-body">
              <form id="login-form">
                <div class="form-group">
                  <label for="username" class="form-label">Username</label>
                  <input type="text" class="form-control" id="username" name="username">
                </div>
                <div class="form-group">
                  <div class="d-block">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password">
                  </div>

                </div>

                <div class="form-group">
                  <div class="custom-control custom-checkbox">
                    <input type="checkbox" name="remember" class="custom-control-input" tabindex="3" id="remember-me">
                    <label class="custom-control-label" for="remember-me">Remember Me</label>
                  </div>
                </div>

                <div class="form-group">
                  <button type="submit" class="btn btn-primary btn-lg btn-block" tabindex="4">
                    Login
                  </button>
                </div>
                <!-- <div class="form-group">
                  <button type="submit" class="btn btn-info btn-lg btn-block" tabindex="4">
                    <a href="<?php echo base_url(); ?>dist/auth_register" class="">Registrasi disini</a>
                  </button>
                </div> -->
                <p class="text-center fw-bold">Inspektorat Daerah Kabupaten Sampang</p>
              </form>

            </div>
          </div>
        </div>
      </div>

      <!-- Main Content -->
      <div class="main-content">
        <?= $contents;?>
      </div>

      <footer class="main-footer">
        <div class="footer-left">
          Copyright &copy; 2025 <div class="bullet"></div> Inspektorat Daerah <a href="https://sampangkab.go.id/inspektorat" target="_blank">Kabupaten Sampang</a>
        </div>
        <div class="footer-right"></div>
      </footer>

    </div>
  </div>

  <!-- JQUERY HARUS DIMUAT DULU -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <!-- Bootstrap dan Plugin yang Bergantung pada jQuery -->
  <script src="<?= base_url();?>dist/assets/modules/popper.js"></script>
  <script src="<?= base_url();?>dist/assets/modules/bootstrap/js/bootstrap.min.js"></script>
  

  <!-- Nicescroll dan Plugin Sidebar -->
  <script src="<?= base_url();?>dist/assets/modules/nicescroll/jquery.nicescroll.min.js"></script>
  <script src="<?= base_url();?>dist/assets/modules/moment.min.js"></script>
  <script src="<?= base_url();?>dist/assets/js/stisla.js"></script>

  <!-- PENTING: LOAD TEMPLATE JS FILE DARI STISLA -->
  <script src="<?= base_url();?>dist/assets/js/scripts.js"></script>
  <script src="<?= base_url();?>dist/assets/js/custom.js"></script>

  <!-- DataTables -->
  <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
  <!-- DataTables FixedHeader JS -->
  <script src="https://cdn.datatables.net/fixedheader/3.2.2/js/dataTables.fixedHeader.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.bootstrap5.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>

  <!-- CHART.JS -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.3.0/dist/chart.umd.min.js"></script>

  <!-- SWEETALERT2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- jQuery UI untuk Autocomplete -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>

  <!-- SCRIPT CUSTOM -->
  <script src="<?= base_url('dist/assets/js/lhkan.js');?>"></script>
  <script src="<?= base_url('dist/assets/js/timer.js');?>"></script>
  <!-- <script src="<?= base_url('dist/assets/js/login.js');?>"></script> -->



  <script type='text/javascript'>
    var baseURL= "<?php echo base_url();?>";
  </script>

  <script>
    document.addEventListener("DOMContentLoaded", function () {
      const ctx = document.getElementById("stackedBarChart").getContext("2d");

      fetch(baseURL + "lhkpn/lhkan/get_matriks_json")
      .then(r => r.json())
      .then(res => {
        if (!res.ok) return;

        const rows          = res.data || [];
        const labels        = rows.map(x => x.mst_satker || "(Tidak diketahui)");
        const totalPegawai  = rows.map(x => parseInt(x.total_pegawai || 0));
        const totalLaporan  = rows.map(x => parseInt(x.total_laporan || 0));
        const belumLapor    = rows.map((x,i) => totalPegawai[i] - totalLaporan[i]);

        const sudahPersen   = rows.map((x,i) => totalPegawai[i] ? ((totalLaporan[i]/totalPegawai[i])*100).toFixed(2) : 0);
        const belumPersen   = rows.map((x,i) => totalPegawai[i] ? ((belumLapor[i]/totalPegawai[i])*100).toFixed(2) : 0);

        new Chart(ctx, {
          type: "bar",
          data: {
            labels: labels,
            datasets: [
              { label: "Sudah Lapor", data: sudahPersen, stack: "s1" },
              { label: "Belum Lapor", data: belumPersen, stack: "s1" }
              ]
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
              x: { stacked: true, ticks: { autoSkip: false, maxRotation: 45, minRotation: 45 } },
              y: { stacked: true, beginAtZero: true, max: 100, ticks: { callback: v => v + "%" } }
            },
            plugins: {
              tooltip: {
                callbacks: {
                  label: function (tt) {
                    const i = tt.dataIndex;
                    const persen = parseFloat(tt.raw || 0);
                    const total = totalPegawai[i] || 0;
                    const jumlah = Math.round((persen/100)*total);
                    return `${tt.dataset.label}: ${persen}% (${jumlah} pegawai)`;
                  }
                }
              }
            }
          }
        });
      });
    });
  </script>

  <script>
    // pastikan base_url tersedia
    const BASE_URL = "<?= base_url(); ?>";
    const URL_CREATE = BASE_URL + "lhkpn/lhkan/create_folder";
    const URL_LIST   = BASE_URL + "lhkpn/lhkan/get_folders";

    function showMsg(type, text){
      const box = document.getElementById("msgBox");
      box.style.display = "block";
      box.className = "alert alert-" + (type || "info");
      box.innerHTML = text;
    }

    function escapeHtml(str){
      return String(str)
      .replaceAll("&","&amp;")
      .replaceAll("<","&lt;")
      .replaceAll(">","&gt;")
      .replaceAll('"',"&quot;")
      .replaceAll("'","&#039;");
    }

    async function refreshFolders(){
      try{
        const res = await fetch(URL_LIST, { method: "GET" });
        const json = await res.json();

        const folders = (json && json.folders) ? json.folders : [];
        document.getElementById("folderCount").innerText = folders.length;

        const tbody = document.querySelector("#tblFolders tbody");
        if (!folders.length){
          tbody.innerHTML = `<tr><td colspan="2" class="text-muted">Folder kosong / tidak terbaca.</td></tr>`;
          return;
        }

        let html = "";
        folders.forEach((name, idx) => {
          html += `<tr>
          <td class="text-center">${idx+1}</td>
          <td><i class="fas fa-folder text-warning"></i> ${escapeHtml(name)}</td>
          </tr>`;
        });
        tbody.innerHTML = html;

      }catch(err){
        showMsg("danger", "Gagal load folder: " + err);
      }
    }

    async function createFolder(){
      const raw = document.getElementById("folderName").value || "";
      const folderName = raw.trim();

      if (!folderName){
        showMsg("warning", "Nama folder tidak boleh kosong.");
        return;
      }

      // disable tombol biar gak double click
      const btn = document.getElementById("btnCreateFolder");
      btn.disabled = true;
      btn.innerHTML = `<i class="fas fa-spinner fa-spin"></i> Memproses...`;

      try{
        const res = await fetch(URL_CREATE, {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({ folder_name: folderName })
        });

        const json = await res.json();
        if (json.status === "success"){
          showMsg("success", "✅ " + (json.message || "Folder berhasil dibuat."));
          await refreshFolders();
        } else {
          showMsg("danger", "❌ " + (json.message || "Gagal membuat folder."));
        }

      }catch(err){
        showMsg("danger", "❌ Error request: " + err);
      } finally {
        btn.disabled = false;
        btn.innerHTML = `<i class="fas fa-folder-plus"></i> Create Folder`;
      }
    }

    document.getElementById("btnCreateFolder").addEventListener("click", createFolder);
    document.getElementById("btnRefreshFolders").addEventListener("click", refreshFolders);

    // auto load saat halaman dibuka
    document.addEventListener("DOMContentLoaded", refreshFolders);


    function refreshFolders(){
      fetch(BASE_URL + 'lhkpn/lhkan/get_folders')
      .then(async (r) => {
        const text = await r.text();
        try { return JSON.parse(text); }
        catch(e){ throw new Error('Response bukan JSON: ' + text.substring(0,120)); }
      })
      .then(res => {
        if(res.error){
          $('#tblFolders').html(`<tr><td colspan="2" style="color:red;">${res.error}</td></tr>`);
          return;
        }
        if(!res.folders || res.folders.length === 0){
          $('#tblFolders').html('<tr><td colspan="2">Folder kosong / tidak terbaca.</td></tr>');
          return;
        }
        let html = '';
        res.folders.forEach((f,i)=> html += `<tr><td>${i+1}</td><td>${f}</td></tr>`);
        $('#tblFolders').html(html);
      })
      .catch(err => {
        $('#tblFolders').html(`<tr><td colspan="2" style="color:red;">${err.message}</td></tr>`);
      });
    }


  </script>


</body>
</html>