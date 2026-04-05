// =========================
// CREATE FOLDER (NEXTCLOUD)
// =========================
$("#createFolderForm").on('submit', function(event) {
  event.preventDefault();

  let folder_name = $("#folder_name").val().trim();
  if (!folder_name) return;

  $.ajax({
    url: baseURL + 'nc_create',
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



// pastikan base_url tersedia
// const BASE_URL = "<?= base_url(); ?>";
const URL_CREATE = baseURL + "lhkpn/lhkan/create_folder";
const URL_LIST   = baseURL + "lhkpn/lhkan/get_folders";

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
  fetch(baseURL + 'nc_folder')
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


