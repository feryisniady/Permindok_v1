const URL_LIST_FOLDERS    = baseURL + "nextcloud/list_folders_depth1";
const URL_LIST_FILES      = baseURL + "nextcloud/list_files";
const URL_CREATE_FOLDER   = baseURL + "nextcloud/create_folder";
const URL_CREATE_SUBFOLDER= baseURL + "nextcloud/create_subfolder";
const URL_UPLOAD          = baseURL + "nextcloud/upload_to_folder";
const URL_DELETE_FILE     = baseURL + "nextcloud/delete_file";
const URL_VIEW_FILE       = baseURL + "nextcloud/view";
const URL_VIEW_PUBLIC     = baseURL + "nextcloud/view_public";

let currentFolder = "";

document.addEventListener("DOMContentLoaded", () => {
  bindEvents();
  refreshFolders();
  loadFiles(""); // ROOT langsung tampil
});

function bindEvents(){
  // refresh
  document.getElementById("btnRefreshFolders").addEventListener("click", refreshFolders);

  // klik folder kiri
  document.querySelector("#tblFolders").addEventListener("click", (e) => {
    const tr = e.target.closest("tr[data-folder]");
    if(!tr) return;
    setCurrentFolder(tr.dataset.folder || "");
  });

  // klik open subfolder / up
  // public link
  document.querySelector("#tblFiles").addEventListener("click", async (e) => {
    const btn = e.target.closest(".btn-public");
    if(!btn) return;

    const name = btn.dataset.name || "";
    if(!name) return;

    const ok = await Swal.fire({
      icon:"question",
      title:"Buka Public Link?",
      text: name,
      showCancelButton:true,
      confirmButtonText:"Buka",
      cancelButtonText:"Batal"
    });
    if(!ok.isConfirmed) return;

  // buka tab baru ke endpoint view_public (controller akan redirect ke URL public Nextcloud)
    const url = `${URL_VIEW_PUBLIC}?folder=${encodeURIComponent(currentFolder||"")}&name=${encodeURIComponent(name)}`;
    window.open(url, "_blank");
  });


  // create folder root
  document.getElementById("btnCreateFolder").addEventListener("click", createFolderRoot);

  // create subfolder
  document.getElementById("btnCreateSubfolder").addEventListener("click", createSubfolder);

  // file input label + enable upload
  const fileInput = document.getElementById("fileUpload");
  fileInput.addEventListener("change", () => {
    const files = fileInput.files || [];
    document.getElementById("btnUpload").disabled = files.length === 0;

    // update label (kalau kamu masih pakai .custom-file-label)
    const label = document.querySelector(`label[for="fileUpload"].custom-file-label`);
    if(label){
      label.textContent = files.length ? `${files.length} file dipilih` : "Pilih file...";
    }
  });

  // upload
  document.getElementById("btnUpload").addEventListener("click", uploadFile);

  // delete file
  document.querySelector("#tblFiles").addEventListener("click", async (e) => {
    const btn = e.target.closest(".btn-del");
    if(!btn) return;
    await deleteFile(btn.dataset.name);
  });
}

function setCurrentFolder(folder){
  currentFolder = folder || "";
  const badge = document.getElementById("currentFolderBadge");
  badge.textContent = currentFolder || "ROOT";
  badge.title = currentFolder || "ROOT";
  loadFiles(currentFolder);
}

/* ======================
   FOLDER LIST (LEFT)
====================== */
async function refreshFolders(){
  const tbody = document.querySelector("#tblFolders tbody");
  tbody.innerHTML = `<tr><td colspan="2" class="text-muted">Memuat...</td></tr>`;

  const res = await fetchJson(URL_LIST_FOLDERS);
  if(!res.ok){
    tbody.innerHTML = `<tr><td colspan="2" class="text-danger">HTTP ${res.status}</td></tr>`;
    return;
  }
  if(res.json.status !== "success"){
    tbody.innerHTML = `<tr><td colspan="2" class="text-danger">${escapeHtml(res.json.message || "Gagal load")}</td></tr>`;
    return;
  }

  const folders = res.json.folders || [];
  document.getElementById("folderCount").textContent = folders.length;

  let html = `
  <tr data-folder="" style="cursor:pointer">
  <td class="text-center">0</td>
  <td><i class="fas fa-hdd text-primary"></i> ROOT</td>
  </tr>
  `;

  folders.forEach((f, idx) => {
    html += `
    <tr data-folder="${escapeHtml(f)}" style="cursor:pointer">
    <td class="text-center">${idx+1}</td>
    <td><i class="fas fa-folder text-warning"></i> ${escapeHtml(f)}</td>
    </tr>
    `;
  });

  tbody.innerHTML = html;
}

/* ======================
   FILE LIST (RIGHT)
====================== */
async function loadFiles(folder){
  const tbody = document.querySelector("#tblFiles tbody");
  tbody.innerHTML = `<tr><td colspan="4" class="text-muted">Memuat...</td></tr>`;

  const qs = new URLSearchParams({ folder: folder || "" }).toString();
  const res = await fetchJson(URL_LIST_FILES + "?" + qs);

  if(!res.ok){
    tbody.innerHTML = `<tr><td colspan="4" class="text-danger">HTTP ${res.status}</td></tr>`;
    return;
  }
  if(res.json.status !== "success"){
    tbody.innerHTML = `<tr><td colspan="4" class="text-danger">${escapeHtml(res.json.message || "Gagal")}</td></tr>`;
    return;
  }

  renderFileList(res.json.items || []);
}

function renderFileList(items){
  const tbody = document.querySelector("#tblFiles tbody");
  let html = "";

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
    ? `<a class="btn btn-sm btn-outline-primary" target="_blank"
    href="${URL_VIEW_FILE}?folder=${encodeURIComponent(currentFolder||"")}&name=${encodeURIComponent(it.name)}"
    title="View (Proxy)">
    <i class="fas fa-eye"></i>
    </a>`
    : "";

    const pubBtn = (!isDir)
    ? `<button class="btn btn-sm btn-outline-info btn-public"
    data-name="${escapeHtml(it.name)}"
    title="Buka Public Link">
    <i class="fas fa-link"></i>
    </button>`
    : "";

    const delBtn = (!isDir)
    ? `<button class="btn btn-sm btn-outline-danger btn-del"
    data-name="${escapeHtml(it.name)}"
    title="Hapus">
    <i class="fas fa-trash"></i>
    </button>`
    : "";


    html += `
    <tr class="${isDir ? "file-folder" : "file-item"}" data-name="${escapeHtml(it.name)}" style="cursor:${isDir ? "pointer" : "default"}">
    <td><i class="fas ${icon}"></i> ${escapeHtml(it.name)}</td>
    <td>${escapeHtml(it.type)}</td>
    <td>${size}</td>
    <td>${isDir ? '<span class="badge badge-info">Open</span>' : (viewBtn + " " + pubBtn + " " + delBtn)}</td>


    </tr>
    `;
  });

  tbody.innerHTML = html;
}

/* ======================
   CRUD + Upload (Swal)
====================== */
async function createFolderRoot(){
  const folder = (document.getElementById("folderName").value || "").trim();
  if(!folder) return Swal.fire({icon:"warning", title:"Oops", text:"Nama folder kosong"});

  const ok = await Swal.fire({
    icon:"question",
    title:"Buat folder?",
    text: folder,
    showCancelButton:true,
    confirmButtonText:"Buat",
    cancelButtonText:"Batal"
  });
  if(!ok.isConfirmed) return;

  Swal.fire({title:"Memproses...", allowOutsideClick:false, didOpen:()=>Swal.showLoading()});

  const res = await fetchJson(URL_CREATE_FOLDER, {
    method:"POST",
    headers:{ "Content-Type":"application/json" },
    body: JSON.stringify({ folder_name: folder })
  });

  if(!res.ok) return Swal.fire({icon:"error", title:"Gagal", text:`HTTP ${res.status}`});
  if(res.json.status !== "success") return Swal.fire({icon:"error", title:"Gagal", text: res.json.message || "Gagal"});

  Swal.fire({icon:"success", title:"Berhasil", text: res.json.message || "Folder dibuat"});
  document.getElementById("folderName").value = "";
  refreshFolders();
}

async function createSubfolder(){
  const sub = (document.getElementById("subfolderName").value || "").trim();
  if(!sub) return Swal.fire({icon:"warning", title:"Oops", text:"Nama subfolder kosong"});
  if(!currentFolder) return Swal.fire({icon:"warning", title:"Oops", text:"Pilih folder dulu (bukan ROOT)"});

  const full = `${currentFolder}/${sub}`;
  const ok = await Swal.fire({
    icon:"question",
    title:"Tambah subfolder?",
    text: full,
    showCancelButton:true,
    confirmButtonText:"Tambah",
    cancelButtonText:"Batal"
  });
  if(!ok.isConfirmed) return;

  Swal.fire({title:"Memproses...", allowOutsideClick:false, didOpen:()=>Swal.showLoading()});

  const res = await fetchJson(URL_CREATE_SUBFOLDER, {
    method:"POST",
    headers:{ "Content-Type":"application/json" },
    body: JSON.stringify({ parent: currentFolder, name: sub })

  });

  if(!res.ok) return Swal.fire({icon:"error", title:"Gagal", text:`HTTP ${res.status}`});
  if(res.json.status !== "success") return Swal.fire({icon:"error", title:"Gagal", text: res.json.message || "Gagal"});

  Swal.fire({icon:"success", title:"Berhasil", text: res.json.message || "Subfolder dibuat"});
  document.getElementById("subfolderName").value = "";
  loadFiles(currentFolder);
}

async function uploadFile(){
  const input = document.getElementById("fileUpload");
  const files = input.files || [];
  if(!files.length) return Swal.fire({icon:"warning", title:"Oops", text:"Pilih file dulu"});
  if(!currentFolder) return Swal.fire({icon:"warning", title:"Oops", text:"Pilih folder dulu (bukan ROOT)"});

  const fd = new FormData();
  fd.append("folder", currentFolder);
  for(const f of files) fd.append("files[]", f);

    Swal.fire({title:"Uploading...", allowOutsideClick:false, didOpen:()=>Swal.showLoading()});

  const res = await fetchJson(URL_UPLOAD, { method:"POST", body: fd });

  if(!res.ok) return Swal.fire({icon:"error", title:"Gagal", text:`HTTP ${res.status}`});
  if(res.json.status !== "success") return Swal.fire({icon:"error", title:"Gagal", text: res.json.message || "Upload gagal"});

  const up = res.json.success || [];
  const fail = res.json.failed || [];


  let msg = `Berhasil: ${up.length} file`;
  if(fail.length) msg += ` | Gagal: ${fail.length} file`;

  Swal.fire({icon:"success", title:"Selesai", text: msg});

  input.value = "";
  document.getElementById("btnUpload").disabled = true;
  const label = document.querySelector(`label[for="fileUpload"].custom-file-label`);
  if(label) label.textContent = "Pilih file...";

  renderFileList(res.json.items || []);
}

async function deleteFile(name){
  const ok = await Swal.fire({
    icon:"warning",
    title:"Hapus file?",
    text:name,
    showCancelButton:true,
    confirmButtonText:"Hapus",
    cancelButtonText:"Batal"
  });
  if(!ok.isConfirmed) return;

  Swal.fire({title:"Menghapus...", allowOutsideClick:false, didOpen:()=>Swal.showLoading()});

  const res = await fetchJson(URL_DELETE_FILE, {
    method:"POST",
    headers:{ "Content-Type":"application/json" },
    body: JSON.stringify({ folder: currentFolder, name })
  });

  if(!res.ok) return Swal.fire({icon:"error", title:"Gagal", text:`HTTP ${res.status}`});
  if(res.json.status !== "success") return Swal.fire({icon:"error", title:"Gagal", text: res.json.message || "Gagal hapus"});

  Swal.fire({icon:"success", title:"Berhasil", text: res.json.message || "File dihapus"});
  renderFileList(res.json.items || []);
}

/* ======================
   Helpers
====================== */
function parentPath(path){
  if(!path) return "";
  const parts = path.split("/").filter(Boolean);
  parts.pop();
  return parts.join("/");
}

function escapeHtml(str){
  return String(str ?? "")
  .replace(/&/g,"&amp;").replace(/</g,"&lt;")
  .replace(/>/g,"&gt;").replace(/"/g,"&quot;")
  .replace(/'/g,"&#039;");
}

function formatBytes(bytes){
  const b = Number(bytes||0);
  if(b < 1024) return b + " B";
  const kb = b/1024;
  if(kb < 1024) return kb.toFixed(1) + " KB";
  const mb = kb/1024;
  if(mb < 1024) return mb.toFixed(1) + " MB";
  const gb = mb/1024;
  return gb.toFixed(1) + " GB";
}

async function fetchJson(url, opt = {}){
  const res = await fetch(url, opt);
  const text = await res.text();
  try{
    return { ok: res.ok, status: res.status, json: JSON.parse(text) };
  }catch(e){
    return { ok: false, status: res.status, text };
  }
}
