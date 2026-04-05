$(document).ready(function () {
  const table = $('#table-endpoint').DataTable({
    ajax: baseURL + 'api_endpoint/ajax_list',
    columns: [
      { data: 'no', className: 'text-center', orderable: false },
      { data: 'nama_endpoint' },
      { data: 'deskripsi' },
      { data: 'source_table' },
      { data: 'token' },
      {
        data: null,
        render: function (data) {

          const apiUrl = `${baseURL}public_api/${data.source_table}?token=${data.token}`;

          return `
          <button class="btn btn-sm btn-info edit" data-id="${data.id}">Edit</button>
          <button class="btn btn-sm btn-danger delete" data-id="${data.id}">Hapus</button>
          <button class="btn btn-sm btn-warning atur-field" data-id="${data.id}" data-table="${data.source_table}">
          Pilih Field
          </button>
          <button class="btn btn-sm btn-primary preview-json" data-token="${data.token}">Cek JSON</button>
          <button class="btn btn-sm btn-dark copy-api-url" data-url="${apiUrl}">
          <i class="fa fa-copy"></i> API URL
          </button>
          `;
        },
        orderable: false,
        className: 'text-center'

      }
      ]
  });

  $('#btn-tambah-endpoint').click(() => {
    $('#form-endpoint')[0].reset();
    $('#id').val('');
    $('#modalEndpoint').modal('show');
  });


  $('#form-endpoint').submit(function (e) {
    e.preventDefault();
    const id = $('#id').val();
    const url = id ? baseURL + 'api_endpoint/update' : baseURL + 'api_endpoint/simpan';

    $.post(url, $(this).serialize(), function (res) {
      if (res.status) {
        Swal.fire('Sukses', res.message, 'success');
        $('#modalEndpoint').modal('hide');
        table.ajax.reload();
      } else {
        Swal.fire('Gagal', res.message, 'error');
      }
    }, 'json');
  });


  $('#table-endpoint').on('click', '.edit', function () {
    const id = $(this).data('id');
    $.get(baseURL + 'api_endpoint/get/' + id, function (data) {
      $('#id').val(data.id);
      $('#nama_endpoint').val(data.nama_endpoint);
      $('#deskripsi').val(data.deskripsi);
      $('#source_table').val(data.source_table);
      $('#modalEndpoint').modal('show');
    }, 'json');
  });

  $('#table-endpoint').on('click', '.delete', function () {
    const id = $(this).data('id');
    Swal.fire({
      title: 'Yakin hapus endpoint ini?',
      showCancelButton: true,
      confirmButtonText: 'Hapus'
    }).then((result) => {
      if (result.isConfirmed) {
        $.post(baseURL + 'api_endpoint/hapus/' + id, function (res) {
          if (res.status) {
            Swal.fire('Terhapus', res.message, 'success');
            table.ajax.reload();
          } else {
            Swal.fire('Gagal', res.message, 'error');
          }
        }, 'json');
      }
    });
  });

  $(document).on('click', '.atur-field', function () {
    const id = $(this).data('id');
    const table = $(this).data('table');
    $('#field_id_endpoint').val(id);

    $.get(baseURL + 'api_endpoint/get_fields/' + id, function (res) {
      let html = '';
      if (res.status && res.fields.length > 0) {
        res.fields.forEach(f => {
          const checked = f.is_public ? 'checked' : '';
          html += `
          <tr>
          <td>${f.field_name}</td>
          <td class="text-center">
          <input type="checkbox" name="fields[]" value="${f.field_name}" ${checked} class="field-check">
          </td>
          </tr>
          `;
        });
      } else {
        html = `<tr><td colspan="2" class="text-center text-danger">Field tidak ditemukan.</td></tr>`;
      }
      $('#table-field-body').html(html);
      $('#modalFieldManager').modal('show');
    }, 'json');
  });


  // Toggle semua checkbox field
  $(document).on('change', '#selectAllFields', function () {
    const checked = $(this).is(':checked');
    $('.field-check').prop('checked', checked);
  });


  $('#formFieldManager').submit(function (e) {
    e.preventDefault();
    $.post(baseURL + 'api_endpoint/simpan_fields', $(this).serialize(), function (res) {
      if (res.status) {
        Swal.fire('Berhasil', 'Pengaturan field berhasil disimpan.', 'success');
        $('#modalFieldManager').modal('hide');
      } else {
        Swal.fire('Gagal', res.message, 'error');
      }
    }, 'json');
  });


  $(document).on('click', '.preview-json', function () {
    const token = $(this).data('token');

    $.get(baseURL + 'api_endpoint/preview/' + token, function (res) {
      let data = res;

      // Jika hasil dari endpoint berupa string JSON, parse dulu
      if (typeof res === 'string') {
        try {
          data = JSON.parse(res);
        } catch (e) {
        // biarkan tetap string jika tidak bisa di-parse
        }
      }

      const pretty = JSON.stringify(data, null, 2);

        $('#jsonPreviewContent').text(pretty); // pastikan ini dalam <pre> tag di modal
        $('#modalPreviewJson').modal('show');
      }).fail(() => {
        Swal.fire('Error', 'Gagal mengambil data dari endpoint.', 'error');
      });
    });


  $(document).on('click', '.copy-api-url', function (e) {
    e.preventDefault();
    const url = $(this).data('url');
    navigator.clipboard.writeText(url).then(() => {
      Swal.fire({
        icon: 'success',
        title: 'URL API Tersalin!',
        text: url
      });
    }).catch(() => {
      Swal.fire('Oops', 'Gagal menyalin URL', 'error');
    });
  });


  






});
