$(document).ready(function () {
    $.ajax({
        url: baseURL + 'peserta/ujian/get_batas_waktu',
        type: "GET",
        dataType: "json",
        success: function (response) {
            if (response.waktu_mulai) {
                startCountdownDashboard(response.waktu_mulai);
            } else {
                $("#countdown-timer-dashboard").html("<span class='text-danger'>Batas waktu tidak tersedia</span>");
            }
        }
    });


    function startCountdownDashboard(waktu_mulai) {
        let countDownDate = new Date(waktu_mulai).getTime();

        // Disable tombol di awal
        $('#btnMulaiUjian').prop('disabled', true);

        let timer = setInterval(function () {
            let now = new Date().getTime();
            let distance = countDownDate - now;

            if (distance <= 0) {
                clearInterval(timer);
                $("#countdown-timer-dashboard").html("<span class='fw-bold'><h3>Ujian dapat dimulai</h3></span>");
                $("#btnMulaiUjian").prop('disabled', false); //Aktifkan tombol saat waktu tiba
                return;
            }

            let hari = Math.floor(distance / (1000 * 60 * 60 * 24));
            let jam = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            let menit = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            let detik = Math.floor((distance % (1000 * 60)) / 1000);

            $("#countdown-timer-dashboard").html(`${hari} Hari ${jam} Jam ${menit} Menit ${detik} Detik`);
        }, 1000);
    }




});
