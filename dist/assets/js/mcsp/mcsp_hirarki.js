$(document).ready(function () {
    // baseURL diambil dari <script> di layout
  var baseURL = window.baseURL || '';

    // Saat klik tab area
  $('.nav-link-area').on('click', function (e) {
    e.preventDefault();

    var id_area = $(this).data('id');
    var nama_area = $(this).text();

        // aktifkan tab
    $('.nav-link-area').removeClass('active');
    $(this).addClass('active');

        // tampilkan loader dulu
    $('#areaContent').html(`
      <div class="text-center text-muted py-4">
      <div class="spinner-border text-primary" role="status"></div>
      <p class="mt-2">Memuat data ${nama_area}...</p>
      </div>
      `);

        // Panggil data dari controller
    $.ajax({
      url: baseURL + 'mcsp/matriks/ajax_detail_area/' + id_area,
      type: 'GET',
      dataType: 'html',
      success: function (response) {
        $('#areaContent').html(response);
      },
      error: function (xhr, status, error) {
        $('#areaContent').html(`
          <div class="alert alert-danger m-3">
          <strong>Gagal memuat data!</strong><br>
          (${xhr.status}) ${error}
          </div>
          `);
      }
    });
  });

    // Klik otomatis tab pertama saat halaman dibuka
  $('.nav-link-area:first').trigger('click');
});
