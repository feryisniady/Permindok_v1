(function () {
  "use strict";
  
  $(document).ready(function () {
    // Guard biar gak bentrok kalau script ini keload di halaman lain
    if (!$('#permintaanDetail').length || !$('#boxDokumen').length || !$('#boxOpd').length) return;

    const id = Number($('#permintaanDetail').data('id') || 0);
    if (!id) {
      console.warn('ID_PERMINTAAN tidak ditemukan di #permintaanDetail');
      return;
    }

    loadDokumen(id);
    loadOpd(id);
  });

  function escapeHtml(str){
    return String(str ?? "")
    .replace(/&/g,"&amp;").replace(/</g,"&lt;")
    .replace(/>/g,"&gt;").replace(/"/g,"&quot;")
    .replace(/'/g,"&#039;");
  }

  function loadDokumen(id){
    $.getJSON(baseURL + "epermenperin/permintaan/dashboard_dokumen/" + id, function(res){
      if(!res || !res.status) return;

      const rows = res.data || [];
      let html = `<div class="table-responsive">
      <table class="table table-sm table-bordered">
      <thead>
      <tr>
      <th>Dokumen</th>
      <th class="text-center" style="width:80px">Done</th>
      <th class="text-center" style="width:80px">%</th>
      </tr>
      </thead>
      <tbody>`;

      rows.forEach(r => {
        html += `<tr>
        <td>${escapeHtml(r.nama_dokumen)} <div class="text-muted small">${escapeHtml(r.tipe_data)}</div></td>
        <td class="text-center">${Number(r.terpenuhi || 0)}/${Number(r.total_opd || 0)}</td>
        <td class="text-center">${Number(r.progress_pct || 0)}%</td>
        </tr>`;
      });

      html += `</tbody></table></div>`;
      $('#boxDokumen').html(html);
    });
  }

  function loadOpd(id){
    $.getJSON(baseURL + "epermenperin/permintaan/dashboard_opd/" + id, function(res){
      if(!res || !res.status) return;

      const rows = res.data || [];
      let html = `<div class="table-responsive">
      <table class="table table-sm table-bordered">
      <thead>
      <tr>
      <th>OPD</th>
      <th class="text-center" style="width:80px">Done</th>
      <th class="text-center" style="width:80px">%</th>
      </tr>
      </thead>
      <tbody>`;

      rows.forEach(r => {
        html += `<tr>
        <td><strong>${escapeHtml(r.kode_opd || '')}</strong> — ${escapeHtml(r.nama_opd || '')}</td>
        <td class="text-center">${Number(r.terpenuhi || 0)}/${Number(r.total_diminta || 0)}</td>
        <td class="text-center">${Number(r.progress_pct || 0)}%</td>
        </tr>`;
      });

      html += `</tbody></table></div>`;
      $('#boxOpd').html(html);
    });
  }



})();
