$(document).ready(function () {
    // Timer otomatis dari sesi
    $.get(baseURL + 'peserta/ujian/get_timer_selesai', function (res) {
        if (res.status) {
            startUjianCountdown(res.waktu_selesai);
        }
    }, 'json');

    // Fungsi countdown
    function startUjianCountdown(waktu_selesai) {
        let target = new Date(waktu_selesai).getTime();
        let countdownBox = $('#countdown-timer');
        let progressBar = $('#progress-ujian');

        // Hitung durasi total dari server ke target
        let mulai = new Date().getTime();
        let durasi_total = target - mulai;

        let timer = setInterval(function () {
            let now = new Date().getTime();
            let distance = target - now;

            if (distance <= 0) {
                clearInterval(timer);
                countdownBox.html(`<span class="text-danger">Waktu Habis!</span>`);

                Swal.fire({
                    title: 'Waktu Habis!',
                    text: 'Jawaban Anda akan dikirim otomatis.',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    icon: 'info',
                    showConfirmButton: false
                });

                $.post(baseURL + 'peserta/ujian/selesai', function () {
                    setTimeout(() => {
                        window.location.href = baseURL + 'hasil_ujian';
                    }, 2000);
                });

                return;
            }

            // Hitung waktu tersisa
            let jam   = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            let menit = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            let detik = Math.floor((distance % (1000 * 60)) / 1000);

            countdownBox.text(`${jam} Jam ${menit} Menit ${detik} Detik`);

            // Hitung persentase sisa waktu
            let persen = (distance / durasi_total) * 100;
            persen = Math.max(0, Math.min(persen, 100));

            // Ganti warna progress bar jika < 10%
            if (persen <= 10) {
                progressBar.removeClass('bg-success').addClass('bg-danger');
            } else {
                progressBar.removeClass('bg-danger').addClass('bg-success');
            }

            // Update nilai progress bar
            progressBar.css('width', `${persen}%`);
            progressBar.attr('aria-valuenow', persen);

        }, 1000);
    }


});
