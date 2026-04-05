$(document).ready(function () {
    // Switch modal login ↔ register
    $(document).on('click', '#switchToLogin', function () {
        $('#registerModal').modal('hide');
        $('#loginModal').modal('show');
    });

    $(document).on('click', '#switchToRegister', function () {
        $('#loginModal').modal('hide');
        $('#registerModal').modal('show');
    });

    // Form registrasi
    $('#form-register').submit(function (e) {
        e.preventDefault();

        const nama = $('#nama').val().trim();
        const no_wa = $('#no_wa').val().trim();
        const username = $('#username_reg').val().trim();
        const password = $('#password_reg').val().trim();

        if (!nama || !no_wa || !username || !password) 
        {
            Swal.fire('Oops!', 'Semua kolom wajib diisi!', 'warning');
            return;
        }

        const foto = $('#foto').val();
        if (!foto) 
        {
            Swal.fire('Oops!', 'Silakan upload foto peserta!', 'warning');
            return;
        }

        const formData = new FormData(this);

        $.ajax({
            url: baseURL + 'registrasi',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            dataType: 'json',
            success: function (res) 
            {
                if (res.status) 
                {
                    Swal.fire({
                        icon: 'success',
                        title: 'Pendaftaran Berhasil!',
                        html: `
                        <p>Kode OTP telah dikirim ke nomor WhatsApp Anda.</p>
                        <p><strong>Username:</strong> <code>${res.username}</code></p>
                        <p><small>Simpan informasi ini sebelum menutup halaman.</small></p>
                        `,
                        confirmButtonText: 'Input OTP Sekarang',
                        allowOutsideClick: false
                    }).then((result) => 
                    {
                        if (result.isConfirmed && res.redirect) 
                        {
                          window.location.href = res.redirect;
                      }
                  });
                } else {
                  Swal.fire('Gagal', res.msg, 'error');
              }
          },
          error: function () {
            Swal.fire('Error', 'Terjadi kesalahan saat mengirim data!', 'error');
        }
    });
    });

    // Form login
    $('#login-form').submit(function(event){
        event.preventDefault();

        let username = $('#username').val().trim();
        let password = $('#password').val().trim();
        let captcha  = $('#captcha').val().trim();

        if (username === "" || password === "" || captcha === "") {
            Swal.fire({
                icon: 'error',
                title: 'Login Gagal!',
                text: 'Username, Password, dan Kode Captcha wajib diisi!',
            });
            return;
        }

        let formData = $(this).serialize();

        $.ajax({
            url: baseURL + "epermenperin/auth/login_ajax",
            type: "POST",
            data: formData,
            dataType: "json",
            success: function(response){
                if(response.status === 'success'){
                    Swal.fire({
                        icon: 'success',
                        title: 'Login Berhasil!',
                        text: response.message,
                        showConfirmButton: false,
                        timer: 2000
                    }).then(() => {
                        $('#loginModal').modal('hide');
                        window.location.href = baseURL + "epermenperin/dashboard";
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Login Gagal!',
                        text: response.message,
                    });

                    // Jika penyebabnya adalah Captcha, regenerasi otomatis
                    if (response.status.toLowerCase().includes('captcha')) {
                    regenerateCaptcha(); // ⬅️ fungsi pemanggil captcha baru
                }
            }
        },
        error: function(xhr, status, error){
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Terjadi kesalahan, coba lagi!'
            });
            console.log("Error: " + xhr.responseText);
        }
    });
    });


    function regenerateCaptcha() {
        $.ajax({
            url: baseURL + 'mcsp_captcha',
            type: 'POST',
            dataType: 'json',
            success: function(res) {
                if (response.status) {
                $('#captcha-display').text(response.captcha_code); // UBAH isi tag span
            }
        },
        error: function() {
            console.warn('Gagal generate captcha baru.');
        }
    });
    }


    // Logout
    $('#logout-btn').click(function (event) {
        event.preventDefault();
        Swal.fire({
          text: 'Apakah Anda yakin ingin logout?',
          icon: 'warning',
          showCancelButton: true,
          confirmButtonText: 'Ya, Logout',
          cancelButtonText: 'Batal'
      }).then((result) => {
          if (result.isConfirmed) {
            $.ajax({
              url: baseURL + "logout",
              type: "POST",
              dataType: "json",
              success: function (response) {
                Swal.fire({
                  icon: 'success',
                  title: 'Logout Berhasil!',
                  text: response.message,
                  showConfirmButton: false,
                  timer: 2000
              }).then(() => {
                  window.location.href = baseURL + "epermenperin/rekap_matriks";
              });
          },
          error: function (xhr, status, error) {
            Swal.fire({
              icon: 'error',
              title: 'Oops...',
              text: 'Terjadi kesalahan, coba lagi!'
          });
            console.log("Error: " + xhr.responseText);
        }
    });
        }
    });
  });

  // Lupa Username
    $('#form-lupa-username').submit(function (e) {
        e.preventDefault();
        $.post(baseURL + 'auth/kirim_username', $(this).serialize(), function (res) {
          if (res.status) {
            Swal.fire('Sukses!', res.msg, 'success');
            $('#modalLupaUsername').modal('hide');
        } else {
            Swal.fire('Gagal', res.msg, 'error');
        }
    }, 'json');
    });

});
