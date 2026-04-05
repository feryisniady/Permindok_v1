$(document).ready(function() {
    // ✅ INISIALISASI DATATABLES
    if ($.fn.DataTable) {
        $('.datatable').DataTable({
            "responsive": true,
            "autoWidth": false
        });
    }

    // ✅ INISIALISASI SELECT2
    if ($.fn.select2) {
        $('.select2').select2({
            theme: "bootstrap-5",
            width: "100%"
        });
    }

    // ✅ INISIALISASI SWEETALERT2 UNTUK KONFIRMASI
    $(".btn-delete").click(function(e) {
        e.preventDefault();
        let link = $(this).attr("href");
        Swal.fire({
            title: "Yakin ingin menghapus?",
            text: "Data yang dihapus tidak bisa dikembalikan!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "Ya, Hapus!"
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = link;
            }
        });
    });

    // ✅ TOASTR NOTIFIKASI
    function showToast(type, message) {
        toastr.options = {
            closeButton: true,
            progressBar: true,
            positionClass: "toast-top-right",
            timeOut: 3000
        };
        toastr[type](message);
    }

    // ✅ MOMENT.JS UNTUK FORMAT TANGGAL OTOMATIS
    $(".time-format").each(function() {
        let timeString = $(this).text();
        let formattedTime = moment(timeString).format("DD MMM YYYY, HH:mm");
        $(this).text(formattedTime);
    });

});
