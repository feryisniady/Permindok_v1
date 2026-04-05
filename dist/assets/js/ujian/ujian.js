$(document).ready(function () {
  $('#btnMulaiUjian').click(function () {
    Swal.fire({
      title: 'Yakin mulai ujian?',
      text: "Setelah dimulai, waktu akan langsung berjalan.",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Ya, mulai sekarang!',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.isConfirmed) {
        window.location.href = baseURL + 'peserta/ujian/soal'; // langsung ke soal, akan generate otomatis
      }
    });
  });
});

$(document).ready(function () {
  $('input[name="jawaban"]').change(function () {
    const formData = $('#formJawaban').serialize();
    $.post(baseURL + 'simpan_jawaban', formData, function (res) {
      console.log("Tersimpan:", res);
    });
  });
});


$(document).ready(function () {
  $('#btnSelesaiUjian').click(function (e) {
    e.preventDefault();

    Swal.fire({
      title: 'Yakin selesai ujian?',
      text: "Jawaban akan dikunci dan nilai Anda akan dihitung.",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Selesai & Lihat Nilai',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.isConfirmed) {
        Swal.fire({
          title: 'Memproses nilai...',
          text: 'Mohon tunggu sebentar',
          allowOutsideClick: false,
          allowEscapeKey: false,
          didOpen: () => {
            Swal.showLoading();
          }
        });

        $.post(baseURL + 'selesai_ujian', function () {
          $.get(baseURL + 'cetak_ujian', function (res) {
            if (res.status) {
              const isLulus = res.status_text.toLowerCase().includes('lulus');
              const warna = isLulus ? 'success' : 'danger';
              const teksStatus = `<strong class="text-${warna}">${res.status_text}</strong>`;

              Swal.fire({
                title: 'Nilai Skor Anda',
                html: `
                <h2 class="text-${warna}">${res.total}</h2>
                <hr>
                <p>Status: ${teksStatus}</p>
                `,
                icon: 'success',
                confirmButtonText: 'Kembali ke Dashboard'
              }).then(() => {
                window.location.href = baseURL + 'hasil_ujian';
              });

            } else {
              Swal.fire('Gagal', 'Gagal mengambil data nilai.', 'error');
            }
          }, 'json');
        });
      }
    });
  });
});





$(document).ready(function () {
  let prevData = {};
  let fullData = [];

  function initDataTable() {
    $('#tabelSkor').DataTable({
      destroy: true,
      pageLength: 50,
      searching: true,
      ordering: false,
      lengthChange: false,
      info: false
    });
  }

  function renderTable(data) {
    let html = '';
    let headers = '';

    if (data.length === 0) {
      $('#bodySkor').html('<tr><td colspan="100%" class="text-center">Belum ada data peserta.</td></tr>');
      return;
    }

    let kategoriList = Object.keys(data[0].skor || {});
    kategoriList.forEach(k => {
      headers += `<th class="text-center">${k}</th>`;
    });

    $('#header-kategori').html(`
      <th class="text-center">No</th>
      <th>Nama</th>
      <th>Asal Sekolah</th>
      ${headers}
      <th class="text-center">Total</th>
      <th class="text-center">Status</th>
      `);

    data.forEach((d, i) => {
      let warna = '';
      let prevRank = prevData[d.nama];
      let ikon = '';

      if (prevRank !== undefined) {
        if (prevRank > i) {
          warna = 'rank-up';
          ikon = '<span class="text-success ms-1"><i class="fa fa-arrow-up" aria-hidden="true"></i></span>';
        } else if (prevRank < i) {
          warna = 'rank-down';
          ikon = '<span class="text-danger ms-1"><i class="fa fa-arrow-down" aria-hidden="true"></i></span>';
        }
      }

      prevData[d.nama] = i;

      let highlight = i < 10 ? 'table-success fw-bold' : '';

      let row = `<tr class="${warna} ${highlight}">
      <td class="text-center">${i + 1}${ikon}</td>
      <td>${d.nama}</td>
      <td class="text-center">${d.sekolah || '-'}</td>`;

      kategoriList.forEach(kat => {
        row += `<td class="text-center">${d.skor[kat]}</td>`;
      });

      row += `
      <td class="text-center fw-bold">${d.total}</td>
      <td class="text-center ${d.status === 'LULUS' ? 'text-success' : 'text-danger'}">
      ${d.status}
      ${d.gagal_di ? `<br><small class="text-danger">❌ ${d.gagal_di}</small>` : ''}
      </td>
      </tr>`;

      html += row;
    });

    $('#bodySkor').html(html);
    initDataTable();
  }

  function loadSkor() {
    $.getJSON(baseURL + 'skor', function (data) {
      fullData = data;
      const showTop10 = $('#toggleTop10').is(':checked');
      const dataToRender = showTop10 ? data.slice(0, 10) : data;
      renderTable(dataToRender);
    });
  }

  $('#toggleTop10').change(function () {
    const showTop10 = $(this).is(':checked');
    const dataToRender = showTop10 ? fullData.slice(0, 10) : fullData;
    renderTable(dataToRender);
  });

  loadSkor();
  setInterval(loadSkor, 10000);
});







