// File: public/assets/js/api_endpoint_external.js

$(document).ready(function () {
  const table = $('#table-endpoint-external').DataTable({
    ajax: baseURL + 'api_endpoint_external/ajax_list',
    columns: [
      { data: 'no', className: 'text-center', orderable: false },
      { data: 'nama_endpoint' },
      { data: 'deskripsi' },
      { data: 'source_url' },
      { data: 'token' },
      {
        data: null,
        render: function (data) {
          return `
          <button class="btn btn-sm btn-info edit" data-id="${data.id}">Edit</button>
          <button class="btn btn-sm btn-danger hapus" data-id="${data.id}">Hapus</button>
          <button class="btn btn-sm btn-warning atur-field" data-id="${data.id}">Field</button>
          <button class="btn btn-sm btn-primary btn-preview-json-external" data-token="${data.token}">Cek JSON</button>
          <button class="btn btn-sm btn-dark btn-copy-url" data-token="${data.token}">
          <i class="fa fa-copy"></i> API URL
          </button>
          `;
        },
        orderable: false,
        className: 'text-center'
      }
      ]
  });

  // Tombol Tambah Endpoint
  $('#btn-tambah-endpoint').click(() => {
    $('#form-endpoint')[0].reset();
    $('#id').val('');
    $('#modalEndpoint').modal('show');
  });

  // Submit Form
  $('#form-endpoint').submit(function (e) {
    e.preventDefault();
    const id = $('#id').val();
    const url = id ? baseURL + 'api_endpoint_external/update' : baseURL + 'api_endpoint_external/simpan';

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

  // Edit Button
  $('#table-endpoint-external').on('click', '.edit', function () {
    const id = $(this).data('id');
    $.get(baseURL + 'api_endpoint_external/get/' + id, function (data) {
      $('#id').val(data.id);
      $('#nama_endpoint').val(data.nama_endpoint);
      $('#deskripsi').val(data.deskripsi);
      $('#source_url').val(data.source_url);
      $('#modalEndpoint').modal('show');
    }, 'json');
  });

  // Hapus Button
  $('#table-endpoint-external').on('click', '.hapus', function () {
    const id = $(this).data('id');
    Swal.fire({
      title: 'Yakin ingin menghapus?',
      showCancelButton: true,
      confirmButtonText: 'Ya, hapus'
    }).then(result => {
      if (result.isConfirmed) {
        $.post(baseURL + 'api_endpoint_external/hapus/' + id, function (res) {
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


  // File: assets/js/api_endpoint_external.js (lanjutan untuk Step 5)

  $(document).ready(function () {
  // Tabel utama sudah didefinisikan sebelumnya

  // Tombol atur field
    $('#table-endpoint-external').on('click', '.atur-field', function () {
      const id = $(this).data('id');
      $('#id_field').val(id);

      $.get(baseURL + 'api_endpoint_external/get_fields_json/' + id, function (res) {
        let html = '';
        if (res.status) {
          res.fields.forEach(f => {
            const checked = f.publish ? 'checked' : '';
            html += `
            <tr>
            <td>${f.name}</td>
            <td class="text-center">
            <input type="checkbox" name="fields[]" value="${f.name}" ${checked} class="field-check">
            </td>
            </tr>
            `;
          });

        } else {
          html = '<tr><td colspan="2">Gagal memuat field dari API.</td></tr>';
        }

        $('#field_checklist_container').html(html);
        $('#modalFieldManager').modal('show');
      }, 'json');
    });



  // Submit simpan field
    $('#formFieldManagerExternal').submit(function (e) {
      e.preventDefault();
      const data = $(this).serialize();
      $.post(baseURL + 'api_endpoint_external/simpan_fields', data, function (res) {
        if (res.status) {
          Swal.fire('Berhasil', res.msg, 'success');
          $('#modalFieldManager').modal('hide');
        } else {
          Swal.fire('Gagal', res.msg, 'error');
        }
      }, 'json');
    });
  });


  
  $(document).on('click', '.btn-preview-json-external', function () {
    const token = $(this).data('token');
    $.get(baseURL + 'api_endpoint_external/preview_json/' + token, function (res) {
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

        $('#jsonPreviewContentExternal').text(pretty); // pastikan ini dalam <pre> tag di modal
        $('#modalPreviewJsonExternal').modal('show');
      }).fail(() => {
        Swal.fire('Error', 'Gagal mengambil data dari endpoint.', 'error');
      });
    });

  // Toggle semua checkbox field
  $(document).on('change', '#selectAllFields', function () {
    const checked = $(this).is(':checked');
    $('.field-check').prop('checked', checked);
  });


  
  // Tombol Copy URL API Publik + Authorization Header
  $(document).on('click', '.btn-copy-url', function () {
    const token = $(this).data('token');
    const fullUrl = baseURL + 'api_endpoint_external/external?token=' + token;

    // Gabungkan output
    const textToCopy = `${fullUrl}`;

    navigator.clipboard.writeText(textToCopy).then(() => {
      Swal.fire({
        icon: 'success',
        title: 'Disalin!, URL berhasil disalin ke clipboard',
        text: textToCopy
      });
    }).catch(err => {
      Swal.fire('Gagal', 'Tidak dapat menyalin URL.', 'error');
    });
  });





});
