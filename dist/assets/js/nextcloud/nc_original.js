// SweetAlert helper
function swalLoading(text){
  Swal.fire({
    title: text || "Memproses...",
    allowOutsideClick: false,
    allowEscapeKey: false,
    didOpen: () => Swal.showLoading()
  });
}

// Toast helper (opsional)
const Toast = Swal.mixin({
  toast: true,
  position: "top-end",
  showConfirmButton: false,
  timer: 2500,
  timerProgressBar: true
});


const URL_CREATE_FOLDER = baseURL + "nextcloud/create_folder";
const URL_LIST_FOLDERS  = baseURL + "nextcloud/list_folders_depth1";
const URL_LIST_FILES    = baseURL + "nextcloud/list_files";
const URL_UPLOAD        = baseURL + "nextcloud/upload_to_folder";

const URL_CREATE_SUBFOLDER = baseURL + "nextcloud/create_subfolder";
const URL_DELETE_FILE      = baseURL + "nextcloud/delete_file";
const URL_VIEW_FILE        = baseURL + "nextcloud/view";
const URL_VIEW_PUBLIC      = baseURL + "nextcloud/view_public";

let currentFolder = ""; // path relatif, contoh: "2026/DINAS"

function showMsg(type, text){
  const box = document.getElementById("msgBox");
  box.style.display = "block";
  box.className = "alert alert-" + (type || "info");
  box.innerHTML = text;
}

function hideMsg(){
  const box = document.getElementById("msgBox");
  box.style.display = "none";
  box.innerHTML = "";
}

function escapeHtml(str){
  return String(str)
  .replaceAll("&","&amp;")
  .replaceAll("<","&lt;")
  .replaceAll(">","&gt;")
  .replaceAll('"',"&quot;")
  .replaceAll("'","&#039;");
}

function formatBytes(bytes){
  bytes = Number(bytes || 0);
  if (bytes === 0) return "0 B";
  const k = 1024;
  const sizes = ["B","KB","MB","GB"];
  const i = Math.floor(Math.log(bytes) / Math.log(k));
  return (bytes / Math.pow(k, i)).toFixed(i === 0 ? 0 : 1) + " " + sizes[i];
}

async function fetchJson(url, opt = {}){
  const r = await fetch(url, opt);
  const text = await r.text();
  try {
    return { ok:true, status:r.status, json: JSON.parse(text), raw:text };
  } catch(e){
    return { ok:false, status:r.status, json:null, raw:text };
  }
}

/* =========================
   Folder
========================= */
async function refreshFolders(){
  hideMsg();

  const res = await fetchJson(URL_LIST_FOLDERS);
  if(!res.ok){
    showMsg("danger", `Endpoint tidak return JSON. HTTP ${res.status}.<br><small>${escapeHtml(res.raw.substring(0,120))}</small>`);
    return;
  }

  const json = res.json;
  if(json.status !== "success"){
    showMsg("danger", json.message || "Gagal load folder");
    return;
  }

  let folders = json.folders || [];
  document.getElementById("folderCount").innerText = folders.length;

  const keyword = (document.getElementById("folderSearch").value || "").toLowerCase().trim();
  if(keyword){
    folders = folders.filter(f => String(f).toLowerCase().includes(keyword));
  }

  const tbody = document.querySelector("#tblFolders tbody");
  if(!folders.length){
    tbody.innerHTML = `<tr><td colspan="2" class="text-muted">Folder kosong / tidak terbaca.</td></tr>`;
    return;
  }

  tbody.innerHTML = folders.map((name, idx) => `
    <tr class="folder-row" data-folder="${escapeHtml(name)}" style="cursor:pointer">
    <td class="text-center">${idx+1}</td>
    <td><i class="fas fa-folder text-warning"></i> ${escapeHtml(name)}</td>
    </tr>
    `).join("");
}

async function createFolder(){
  const raw = document.getElementById("folderName").value || "";
  const folderName = raw.trim();

  if(!folderName){
    showMsg("warning", "Nama folder tidak boleh kosong.");
    return;
  }

  const btn = document.getElementById("btnCreateFolder");
  btn.disabled = true;
  btn.innerHTML = `<i class="fas fa-spinner fa-spin"></i> Memproses...`;

  try{
    const res = await fetchJson(URL_CREATE_FOLDER, {
      method: "POST",
      headers: {"Content-Type":"application/json"},
      body: JSON.stringify({ folder_name: folderName })
    });

    if(!res.ok){
      showMsg("danger", `HTTP ${res.status}. <small>${escapeHtml(res.raw.substring(0,120))}</small>`);
      return;
    }

    const json = res.json;
    if(json.status === "success"){
      showMsg("success", "✅ " + (json.message || "Folder berhasil dibuat."));
      document.getElementById("folderName").value = "";
      await refreshFolders();
    } else {
      showMsg("danger", "❌ " + (json.message || "Gagal membuat folder."));
    }

  }catch(err){
    showMsg("danger", "❌ Error request: " + err);
  } finally {
    btn.disabled = false;
    btn.innerHTML = `<i class="fas fa-folder-plus"></i> Buat`;
  }
}

/* =========================
   Files
========================= */
function setCurrentFolder(folder){
  currentFolder = folder || "";
  document.getElementById("currentFolderBadge").textContent = currentFolder || "ROOT";
  document.getElementById("btnUpload").disabled = true; // aktif setelah file dipilih
  loadFiles(currentFolder);
}

async function loadFiles(folder){
  const tbody = document.querySelector("#tblFiles tbody");
  tbody.innerHTML = `<tr><td colspan="4" class="text-muted">Memuat...</td></tr>`;

  const qs = new URLSearchParams({ folder: folder || "" }).toString();
  const res = await fetchJson(URL_LIST_FILES + "?" + qs);

  if(!res.ok){
    tbody.innerHTML = `<tr><td colspan="4" class="text-danger">HTTP ${res.status} (bukan JSON)</td></tr>`;
    return;
  }

  const json = res.json;
  if(json.status !== "success"){
    tbody.innerHTML = `<tr><td colspan="4" class="text-danger">${escapeHtml(json.message || "Gagal load file")}</td></tr>`;
    return;
  }

  const items = json.items || [];
  renderFileList(items);
}

function renderFileList(items){
  const tbody = document.querySelector("#tblFiles tbody");

  let html = "";

  // tombol naik level
  if(currentFolder){
    html += `
    <tr class="file-folder" data-name=".." style="cursor:pointer">
    <td><i class="fas fa-level-up-alt"></i> ..</td>
    <td>folder</td>
    <td>-</td>
    <td><span class="badge badge-light">Up</span></td>
    </tr>
    `;
  }

  if(!items.length){
    html += `<tr><td colspan="4" class="text-muted">Folder kosong.</td></tr>`;
    tbody.innerHTML = html;
    return;
  }

  items.forEach(it => {
    const isDir = it.type === "folder";
    const icon  = isDir ? "fa-folder text-warning" : "fa-file text-secondary";
    const size  = isDir ? "-" : formatBytes(it.size || 0);
    
    const viewBtn = (!isDir)
    ? `<a class="btn btn-sm btn-outline-primary btn-view" target="_blank"
    href="${URL_VIEW_FILE}?folder=${encodeURIComponent(currentFolder||"")}&name=${encodeURIComponent(it.name)}">
    <i class="fas fa-eye"></i>
    </a>`
    : '';

    const delBtn = (!isDir)
    ? `<button class="btn btn-sm btn-outline-danger btn-del" data-name="${escapeHtml(it.name)}">
    <i class="fas fa-trash"></i>
    </button>`
    : '';

    const viewBtnPublic = (!isDir)
    ? `<a class="btn btn-sm btn-outline-primary btn-public" target="_blank"
    href="${URL_VIEW_PUBLIC}?folder=${encodeURIComponent(currentFolder||"")}&name=${encodeURIComponent(it.name)}">
    Public URL
    </a>`
    : '';


    html += `
    <tr class="${isDir ? "file-folder" : "file-item"}" data-name="${escapeHtml(it.name)}" style="cursor:${isDir ? "pointer" : "default"}">
    <td><i class="fas ${icon}"></i> ${escapeHtml(it.name)}</td>
    <td>${escapeHtml(it.type)}</td>
    <td>${size}</td>
    <td>
    ${isDir ? '<span class="badge badge-info">Open</span>' : (viewBtn + " " + delBtn + "" + viewBtnPublic)}
    </td>
    </tr>
    `;
  });

  tbody.innerHTML = html;
}

/* =========================
   Upload
========================= */
document.getElementById("fileUpload").addEventListener("change", function(){
  const file = this.files && this.files[0] ? this.files[0] : null;
  const label = document.querySelector('label[for="fileUpload"]');
  if(label) label.textContent = file ? file.name : "Pilih file...";

  // aktif kalau file ada dan folder sudah dipilih (ROOT juga boleh, jadi tetap boleh)
  document.getElementById("btnUpload").disabled = !file;
});

/*document.getElementById("btnUpload").addEventListener("click", async function(){
  const inp = document.getElementById("fileUpload");
  const file = inp.files && inp.files[0] ? inp.files[0] : null;

  if(!file){
    showMsg("warning", "Pilih file dulu.");
    return;
  }

  const btn = this;
  btn.disabled = true;
  btn.innerHTML = `<i class="fas fa-spinner fa-spin"></i> Upload...`;

  try{
    const fd = new FormData();
    fd.append("folder", currentFolder || "");
    fd.append("file", file);

    const res = await fetchJson(URL_UPLOAD, { method:"POST", body: fd });

    if(!res.ok){
      showMsg("danger", `Upload gagal. HTTP ${res.status}. <small>${escapeHtml(res.raw.substring(0,120))}</small>`);
      return;
    }

    const json = res.json;
    if(json.status !== "success"){
      showMsg("danger", json.message || "Upload gagal");
      return;
    }

    showMsg("success", "✅ " + (json.message || "Upload berhasil"));
    inp.value = "";
    const label = document.querySelector('label[for="fileUpload"]');
    if(label) label.textContent = "Pilih file...";

    // refresh list dari response (lebih cepat)
    if(Array.isArray(json.items)){
      renderFileList(json.items);
    } else {
      await loadFiles(currentFolder);
    }

  }catch(err){
    showMsg("danger", "Error: " + err);
  }finally{
    btn.disabled = false;
    btn.innerHTML = `<i class="fas fa-upload"></i> Upload ke Folder Aktif`;
  }
});*/

async function uploadFile(){
  if(!currentFolder){
    Toast.fire({ icon:"warning", title:"Pilih folder dulu" });
    return;
  }

  const input = document.getElementById("fileUpload");
  if(!input.files || !input.files.length){
    Toast.fire({ icon:"warning", title:"Pilih file dulu" });
    return;
  }

  const fd = new FormData();
  fd.append("folder", currentFolder);

  // append semua file
  for(const f of input.files){
    fd.append("files[]", f);
  }

  swalLoading("Proses Upload file...");

  try{
    const res = await fetch(URL_UPLOAD, { method:"POST", body: fd });
    const json = await res.json();
    Swal.close();

    if(json.status !== "success"){
      Swal.fire("Gagal", json.message || "Upload gagal", "error");
      return;
    }

    // refresh list
    if(Array.isArray(json.items)) renderFileList(json.items);

    // tampilkan ringkasan
    const okCount = (json.success || []).length;
    const failCount = (json.failed || []).length;

    let html = `<div style="text-align:left">
      <b>Upload Sukses :</b> ${okCount}<br>
      <b>Upload Gagal :</b> ${failCount}
    </div>`;

    if(failCount){
      html += `<hr><div style="text-align:left"><b>Detail Upload Gagal :</b><ul>`;
      (json.failed || []).slice(0,10).forEach(x=>{
        html += `<li>${escapeHtml(x.file)} — <small>${escapeHtml(x.error)}</small></li>`;
      });
      html += `</ul></div>`;
      if(failCount > 10) html += `<div class="text-muted">(+${failCount-10} lainnya)</div>`;
    }

    Swal.fire({
      title: "Upload selesai",
      html,
      icon: failCount ? "warning" : "success"
    });

    input.value = "";
  }catch(err){
    Swal.close();
    Swal.fire("Error", String(err), "error");
  }
}

document.getElementById("btnUpload").addEventListener("click", uploadFile);


/* =========================
   Events
========================= */
document.getElementById("btnCreateFolder").addEventListener("click", createFolder);
document.getElementById("btnRefreshFolders").addEventListener("click", refreshFolders);
document.getElementById("folderSearch").addEventListener("input", refreshFolders);

// klik folder di tabel folder (panel kiri)
document.addEventListener("click", function(e){
  const row = e.target.closest("tr.folder-row");
  if(!row) return;

  const folder = row.getAttribute("data-folder") || "";
  setCurrentFolder(folder);
});

// klik folder/subfolder di tabel files (panel kanan)
document.addEventListener("click", function(e){
  const row = e.target.closest("tr.file-folder");
  if(!row) return;

  const name = row.getAttribute("data-name") || "";
  if(!name) return;

  if(name === ".."){
    const parts = currentFolder.split("/").filter(Boolean);
    parts.pop();
    setCurrentFolder(parts.join("/"));
    return;
  }

  const next = currentFolder ? (currentFolder + "/" + name) : name;
  setCurrentFolder(next);
});

// auto load
document.addEventListener("DOMContentLoaded", refreshFolders);

async function createSubfolder(){
  const name = (document.getElementById("subfolderName").value || "").trim();
  if(!name){
    showMsg("warning","Nama subfolder tidak boleh kosong.");
    return;
  }

  const btn = document.getElementById("btnCreateSubfolder");
  btn.disabled = true;
  btn.innerHTML = `<i class="fas fa-spinner fa-spin"></i> Memproses...`;

  try{
    const res = await fetchJson(URL_CREATE_SUBFOLDER, {
      method:"POST",
      headers: {"Content-Type":"application/json"},
      body: JSON.stringify({ parent: currentFolder || "", name })
    });

    if(!res.ok){
      showMsg("danger", `HTTP ${res.status}. ${escapeHtml(res.raw.substring(0,120))}`);
      return;
    }

    const json = res.json;
    if(json.status === "success"){
      showMsg("success","✅ " + (json.message || "Subfolder dibuat"));
      document.getElementById("subfolderName").value = "";
      await loadFiles(currentFolder); // refresh isi folder aktif
      await refreshFolders();         // opsional: refresh list folder kiri (kalau subfolder dibuat di root)
    } else {
      showMsg("danger","❌ " + (json.message || "Gagal buat subfolder"));
    }

  }catch(err){
    showMsg("danger","Error: " + err);
  }finally{
    btn.disabled = false;
    btn.innerHTML = `<i class="fas fa-folder-plus"></i> Tambah`;
  }
}

document.getElementById("btnCreateSubfolder").addEventListener("click", createSubfolder);


document.addEventListener("click", async function(e){
  const btn = e.target.closest(".btn-del");
  if(!btn) return;

  const name = btn.getAttribute("data-name") || "";
  if(!name) return;

  const result = await Swal.fire({
    title: "Hapus file ini?",
    html: `<div style="word-break:break-word">${escapeHtml(name)}</div>`,
    icon: "warning",
    showCancelButton: true,
    confirmButtonText: "Ya, hapus",
    cancelButtonText: "Batal",
    reverseButtons: true
  });

  if(!result.isConfirmed) return;

  // loading
  Swal.fire({
    title: "Menghapus...",
    allowOutsideClick: false,
    didOpen: () => Swal.showLoading()
  });

  try{
    const res = await fetchJson(URL_DELETE_FILE, {
      method:"POST",
      headers: {"Content-Type":"application/json"},
      body: JSON.stringify({ folder: currentFolder || "", name })
    });

    if(!res.ok){
      Swal.close();
      await Swal.fire("Gagal", `HTTP ${res.status} - ${escapeHtml(res.raw.substring(0,120))}`, "error");
      return;
    }

    const json = res.json;
    Swal.close();

    if(json.status === "success"){
      await Swal.fire("Berhasil", json.message || "File dihapus", "success");

      // refresh list
      if(Array.isArray(json.items)) renderFileList(json.items);
      else await loadFiles(currentFolder);
    } else {
      await Swal.fire("Gagal", json.message || "Gagal hapus file", "error");
    }
  } catch(err){
    Swal.close();
    await Swal.fire("Error", String(err), "error");
  }
});



