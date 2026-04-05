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
    /*$('#login-form').submit(function(event){
        event.preventDefault();


        const username = $('#username').val().trim();
        const password = $('#password').val().trim();
        const captcha = $('#captcha').val().trim();


        if (!username || !password || !captcha) {
            Swal.fire({
                icon: 'error',
                title: 'Login Gagal!',
                text: 'Username, Password, dan Kode Captcha wajib diisi!',
            });
            return;
        }


        $.ajax({
            url: baseURL + "login",
            type: "POST",
            data: $(this).serialize(),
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
                        $('#loginModal').modal('hide'); // Tutup modal
                        window.location.href = baseURL + "dashboard"; // Redirect ke dashboard
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Login Gagal!',
                        text: response.message
                    });


                    if (response.message.toLowerCase().includes('captcha')) {
                        regenerateCaptcha();
                    }
                }
            },
            error: function(xhr){
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Terjadi kesalahan, coba lagi!'
                });
                console.error("Error: ", xhr.responseText);
            }
        });
    });


    function regenerateCaptcha() {
        $.ajax({
            url: baseURL + 'regenerate-captcha',
            type: 'POST',
            dataType: 'json',
            success: function(response) {
                if (response.status && response.captcha) {
                    $('#captcha-display').text(response.captcha);
                }
            },
            error: function() {
                console.warn('Gagal regenerate captcha');
            }
        });
    }*/



    // Fungsi untuk memperbarui gambar captcha
    function regenerateCaptcha() {
        // Kita gunakan endpoint yang sama dengan refactor controller sebelumnya
        $.ajax({
            url: baseURL + "auth/get_captcha", 
            type: "GET",
            dataType: "json",
            beforeSend: function() {
                // Beri efek loading sederhana
                $('#captcha-display').css('opacity', '0.5');
            },
            success: function(response) {
                if (response.status && response.image) {
                    // Update kontainer dengan HTML gambar dari server
                    $('#captcha-display').html(response.image);
                    // Bersihkan input captcha setiap kali generate baru
                    $('#captcha').val('');
                }
            },
            error: function() {
                console.warn('Gagal memuat ulang captcha');
            },
            complete: function() {
                $('#captcha-display').css('opacity', '1');
            }
        });
    }

        // Jalankan pertama kali saat halaman siap atau modal dibuka
    $('#loginModal').on('shown.bs.modal', function () {
        regenerateCaptcha();
    });

        // Klik pada gambar captcha untuk ganti kode (UX friendly)
    $(document).on('click', '#captcha-display', function() {
        regenerateCaptcha();
    });

        // Form login submit
    $('#login-form').submit(function(event){
        event.preventDefault();

        const btn = $(this).find('button[type="submit"]');
        const username = $('#username').val().trim();
        const password = $('#password').val().trim();
        const captcha = $('#captcha').val().trim();

        if (!username || !password || !captcha) {
            Swal.fire({
                icon: 'warning',
                title: 'Perhatian',
                text: 'Username, Password, dan Kode Captcha wajib diisi!',
            });
            return;
        }

        $.ajax({
            url: baseURL + "auth/login_ajax", // Pastikan route ini sesuai di routes.php
            type: "POST",
            data: $(this).serialize(),
            dataType: "json",
            beforeSend: function() {
                btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Loading...');
            },
            success: function(response){
                if(response.status === 'success'){
                    Swal.fire({
                        icon: 'success',
                        title: 'Login Berhasil!',
                        text: response.message,
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        window.location.href = baseURL + "dashboard"; 
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Login Gagal!',
                        text: response.message
                    });

                    // Selalu ganti captcha jika login gagal (Keamanan agar tidak brute-force)
                    regenerateCaptcha();
                }
            },
            error: function(xhr){
                Swal.fire({
                    icon: 'error',
                    title: 'System Error',
                    text: 'Terjadi kesalahan pada server. Silahkan coba lagi.'
                });
                regenerateCaptcha();
            },
            complete: function() {
                btn.prop('disabled', false).text('Login Sekarang...!');
            }
        });
    });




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
                  window.location.href = baseURL + "beranda";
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
