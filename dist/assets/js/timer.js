$(document).ready(function () {
    $.ajax({
        url: baseURL + 'lhkpn/lhkan/get_batas_waktu',
        type: "GET",
        dataType: "json",
        success: function (response) {
            if (response.batas_waktu) {
                startCountdownDashboard(response.batas_waktu);
            } else {
                $("#countdown-timer-dashboard").html("<span class='text-danger'>Batas waktu tidak tersedia</span>");
            }
        }
    });

    function startCountdownDashboard(batas_waktu) {
        let countDownDate = new Date(batas_waktu).getTime();

        let timer = setInterval(function () {
            let now = new Date().getTime();
            let distance = countDownDate - now;

            let hari = Math.floor(distance / (1000 * 60 * 60 * 24));
            let jam = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            let menit = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            let detik = Math.floor((distance % (1000 * 60)) / 1000);

            $("#countdown-timer-dashboard").html(`${hari} Hari ${jam} Jam ${menit} Menit ${detik} Detik`);

            if (distance < 0) {
                clearInterval(timer);
                $("#countdown-timer-dashboard").html("<span class='text-danger fw-bold'>Batas waktu habis!</span>");
                $("#btn-tambah-pelaporan").prop("disabled", true);
            }
        }, 1000);
    }
});
