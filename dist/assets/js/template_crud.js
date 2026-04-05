$(document).ready(function() {
  const base = window.location.href.replace(/\/+$/, ''); // sanitize trailing slash
  const columns = [];
  $('#crudTable thead th').each(function(i, el){
    const t = $(el).text().trim();
    if (t === 'No') columns.push({ data: 'no', className: 'text-center', width: '5%' });
    else if (t === 'Aksi') columns.push({ data: 'aksi', className: 'text-center', orderable: false, width: '15%' });
    else columns.push({ data: t.toLowerCase().replace(/\s+/g,'_') });
  });

  const table = $('#crudTable').DataTable({
    processing: true,
    serverSide: true,
    ajax: { url: base + '/ajax_list', type: 'POST' },
    columns: columns
  });

  $('#btnTambah').on('click', function(){
    $('#formCrud')[0].reset();
    $('#modalCrud').modal('show');
  });

  $('#crudTable').on('click', '.edit', function(){
    const id = $(this).data('id');
    $.get(base + '/get/' + id, function(res){
      const data = JSON.parse(res);
      if (!data) return Swal.fire('Error', 'Data tidak ditemukan', 'error');
      Object.keys(data).forEach(k => {
        const $el = $('[name="'+k+'"]');
        if ($el.attr('type') === 'file') return; // skip file
        $el.val(data[k]);
      });
      $('#modalCrud').modal('show');
    }).fail(()=> Swal.fire('Error', 'Gagal memuat data', 'error'));
  });

  $('#formCrud').on('submit', function(e){
    e.preventDefault();
    const formData = new FormData(this);
    $.ajax({
      url: base + '/simpan',
      type: 'POST',
      data: formData,
      processData: false,
      contentType: false,
      success: function(res){
        const data = JSON.parse(res);
        Swal.fire({
          icon: data.status ? 'success' : 'error',
          title: data.status ? 'Berhasil' : 'Gagal',
          html: data.message
        });
        if (data.status) {
          $('#modalCrud').modal('hide');
          table.ajax.reload(null, false);
        }
      },
      error: function(){
        Swal.fire('Error', 'Terjadi kesalahan koneksi', 'error');
      }
    });
  });

  $('#crudTable').on('click', '.hapus', function(){
    const id = $(this).data('id');
    Swal.fire({
      title: 'Hapus data ini?',
      text: 'Data yang dihapus tidak dapat dikembalikan!',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Ya, hapus',
      cancelButtonText: 'Batal'
    }).then(r=>{
      if (r.isConfirmed) {
        $.get(base + '/hapus/' + id, function(res){
          const data = JSON.parse(res);
          Swal.fire('Berhasil', data.message, 'success');
          table.ajax.reload(null, false);
        }).fail(()=> Swal.fire('Error','Gagal menghapus data','error'));
      }
    });
  });
});
