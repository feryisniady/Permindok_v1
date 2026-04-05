let selectedDok = new Set();
let selectedSkpd = new Set();

let tableDok, tableOpd;

$(document).ready(function () {
  initTableDok();
  initTableOpd();
  bindSubmit();
  updateCounter();
});

function initTableDok(){
  tableDok = $('#tableDok').DataTable({
    processing:true,
    serverSide:false,
    responsive:true,
    ajax:{
      url: baseURL + 'epermenperin/permintaan/list_master_dokumen',
      type:"GET",
      dataSrc: function(json){
        return (json && json.data) ? json.data : [];
    }
},
columns:[
{
    data:null,
    className:"text-center",
    orderable:false,
    render:function(row){
      return `<input type="checkbox" class="chk-dok" data-id="${row.id_dokumen}">`;
  }
},
{ data:"nama_dokumen" },
{ data:"tipe_data", className:"text-center",
render:(d)=> `<span class="badge badge-light">${escapeHtml(d)}</span>`
}
]
});

  // change individual (delegation)
  $('#tableDok tbody').on('change', '.chk-dok', function(){
    const id = Number($(this).data('id'));
    if (this.checked) selectedDok.add(id);
    else selectedDok.delete(id);
    updateCounter();
});

  // check all (current page)
  $('#chkAllDok').on('change', function(){
    const checked = this.checked;
    tableDok.rows({ page:'current' }).nodes().to$()
    .find('.chk-dok').prop('checked', checked).trigger('change');
});
}

function initTableOpd(){
  tableOpd = $('#tableOpd').DataTable({
    processing:true,
    serverSide:false,
    responsive:true,
    ajax:{
      url: baseURL + "epermenperin/permintaan/list_opd",
      type:"GET",
      dataSrc: function(json){
        return (json && json.data) ? json.data : [];
    }
},
columns:[
{
    data:null,
    className:"text-center",
    orderable:false,
    render:function(row){
      return `<input type="checkbox" class="chk-opd" data-id="${row.id_skpd}">`;
  }
},
{
    data:null,
    render:function(row){
      return `<strong>${escapeHtml(row.kode_opd || '')}</strong> — ${escapeHtml(row.nama_opd || '')}`;
  }
}
]
});

  $('#tableOpd tbody').on('change', '.chk-opd', function(){
    const id = Number($(this).data('id'));
    if (this.checked) selectedSkpd.add(id);
    else selectedSkpd.delete(id);
    updateCounter();
});

  $('#chkAllOpd').on('change', function(){
    const checked = this.checked;
    tableOpd.rows({ page:'current' }).nodes().to$()
    .find('.chk-opd').prop('checked', checked).trigger('change');
});
}

function updateCounter(){
  $('#cntDok').text(selectedDok.size);
  $('#cntOpd').text(selectedSkpd.size);
  $('#cntMatrix').text(selectedDok.size * selectedSkpd.size);
}

function bindSubmit(){
  $('#btnSubmit').on('click', async function(){
    const judul = ($('#judul').val() || '').trim();
    const tahun = parseInt($('#tahun').val() || new Date().getFullYear(), 10);
    const kategori = $('#kategori').val();
    const tgl_deadline = $('#tgl_deadline').val() || '';

    if(!judul) return Swal.fire({icon:"warning", title:"Validasi", text:"Judul wajib diisi"});
    if(selectedDok.size < 1) return Swal.fire({icon:"warning", title:"Validasi", text:"Pilih minimal 1 dokumen"});
    if(selectedSkpd.size < 1) return Swal.fire({icon:"warning", title:"Validasi", text:"Pilih minimal 1 OPD"});

    const payload = {
      judul, tahun, kategori, tgl_deadline,
      dokumen_ids: Array.from(selectedDok),
      skpd_ids: Array.from(selectedSkpd)
  };

  const ok = await Swal.fire({
      icon:"question",
      title:"Buat & kirim permintaan?",
      html:`<b>${escapeHtml(judul)}</b><br>Dokumen: ${selectedDok.size} | OPD: ${selectedSkpd.size}<br>Matrix: ${selectedDok.size*selectedSkpd.size}`,
      showCancelButton:true,
      confirmButtonText:"Ya, proses",
      cancelButtonText:"Batal"
  });
  if(!ok.isConfirmed) return;

  Swal.fire({title:"Memproses...", allowOutsideClick:false, didOpen:()=>Swal.showLoading()});

  $.ajax({
      url: baseURL + "epermenperin/permintaan/create",
      type: "POST",
      contentType: "application/json",
      data: JSON.stringify(payload),
      dataType: "json",
      success: function(res){
        if(!res.status){
          return Swal.fire({icon:"error", title:"Gagal", text: res.message || "Error"});
      }
      Swal.fire({
          icon:"success",
          title:"Berhasil",
          html:`${escapeHtml(res.message)}<br><small>Kode: ${escapeHtml(res.kode_permintaan)}<br>Folder: ${escapeHtml(res.nc_root_folder)}</small>`
      }).then(()=> {
          window.location.href = baseURL + "epermenperin/permintaan/detail/" + res.id_permintaan;
      });
  },
  error: function(xhr){
    Swal.fire({icon:"error", title:"Error", text: "Terjadi kesalahan server"});
}
});
});
}

function escapeHtml(str){
  return String(str ?? "")
  .replace(/&/g,"&amp;").replace(/</g,"&lt;")
  .replace(/>/g,"&gt;").replace(/"/g,"&quot;")
  .replace(/'/g,"&#039;");
}
