<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
date_default_timezone_set('Asia/Jakarta');

class Laporan extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        cek_login();
        // DB dinamis modul MCSP
        $this->load->model('Db_config_model');
        $this->load->model('M_Laporan', 'laporan');
        $this->load->library('tcpdf_lib'); // load TCPDF wrapper

        // ambil konfigurasi DB modul MCSP
        $db_config = $this->Db_config_model->get_db_config('mcsp');
        if (!$db_config) {
            show_error('Konfigurasi database MCSP tidak ditemukan.');
        }

        
        $db_conn = [
            'dsn'      => '',
            'hostname' => $db_config->hostname,
            'username' => $db_config->username,
            'password' => $db_config->password,
            'database' => $db_config->database,
            'dbdriver' => 'mysqli',
            'dbprefix' => '',
            'pconnect' => FALSE,
            'db_debug' => (ENVIRONMENT !== 'production'),
            'cache_on' => FALSE,
            'cachedir' => '',
            'char_set' => 'utf8',
            'dbcollat' => 'utf8_general_ci',
            'swap_pre' => '',
            'encrypt' => FALSE,
            'compress' => FALSE,
            'stricton' => FALSE,
            'failover' => array(),
            'save_queries' => TRUE
        ];

        $this->db_mcsp = $this->load->database($db_conn, TRUE);
        $this->laporan->set_db($this->db_mcsp);
        

        $this->load->library('Datatables_custom');

        $this->load->library('session');
        // $this->load->library('Datatables_custom'); // jika nanti dipakai
    }

    /** Halaman laporan */
    public function index()
    {
        $tahun = $this->input->get('tahun') ?: date('Y');

        $data = [
            'title'     => 'Laporan Dokumen MCSP',
            'tahun'     => $tahun,
            'list_skpd' => $this->laporan->get_list_skpd(),
            'list_area' => $this->laporan->get_list_area()
        ];
        
        // $this->load->view('laporan/laporan_hirarki', $data);
        $this->template->load('mcsp/tmpl/layout', 'laporan/laporan_hirarki', $data);
    }

    /** API JSON untuk render laporan (AJAX) */
    /*Code 1*/
    /*public function api_laporan()
    {
        $tahun   = $this->input->get('tahun') ?: date('Y');
        $id_skpd = $this->input->get('id_skpd') ?: null;
        $status  = $this->input->get('status') ?: 'all'; // all|belum|sudah

        $data = $this->laporan->get_laporan_dokumen_hirarki($tahun, $id_skpd, $status);

        $this->output->set_content_type('application/json')->set_output(json_encode([
            'ok'      => true,
            'message' => 'success',
            'data'    => $data
        ]));
    }*/

    /*Code Original*/

    public function api_laporan()
    {
        $tahun   = $this->input->get('tahun');
        $id_skpd = $this->input->get('id_skpd') ?: null;
        $status  = $this->input->get('status') ?: 'all';
        $id_area = $this->input->get('id_area') ?: null;

        $result = $this->laporan->get_laporan_hirarki($tahun, $id_skpd, $status, $id_area);

        echo json_encode(array(
            'ok' => true,
            'data' => $result
        ));
    }


    /*public function api_laporan()
    {
        $tahun   = $this->input->get('tahun') ?: date('Y');
        $id_skpd = $this->input->get('id_skpd') ?: null;
        $id_area = $this->input->get('id_area') ?: null;
        $status  = $this->input->get('status') ?: 'all';

        $data = $this->laporan->get_laporan_hirarki($tahun, $id_skpd, $status, $id_area);

        // --- Grouping SKPD ---
        $rekap = array();
        foreach ($data as $row) {
            $skpd = !empty($row['nama_skpd']) ? $row['nama_skpd'] : 'Tanpa SKPD';
            if (!isset($rekap[$skpd])) {
                $rekap[$skpd] = array(
                    'areas' => array(),
                );
            }

            $rekap[$skpd]['areas'][] = $row;
        }

        // --- Hitung Summary (compatible PHP 7.3) ---
        $summary = array(
            'total_dokumen'  => count($data),
            'sudah_upload'   => 0,
            'belum_upload'   => 0,
            'persentase'     => 0
        );

        // Hitung status upload
        foreach ($data as $r) {
            if ($r['status_upload'] === 'sudah') {
                $summary['sudah']++;
            } else {
                $summary['belum']++;
            }
        }

        // Hindari pembagian 0
        $total = max($summary['total_dokumen'], 1);
        $summary['persentase'] = round(($summary['sudah'] / $total) * 100, 2);

        // --- Output JSON ---
        echo json_encode(array(
            'ok'      => true,
            'rekap'   => $rekap,
            'summary' => $summary
        ));
    }*/

    /*Code 3*/
    public function export_pdf_hirarki()
    {
        $tahun = $this->input->get('tahun') ?? date('Y');
        $id_skpd = $this->input->get('id_skpd');
        $id_area = $this->input->get('id_area') ?: null;
        $status = $this->input->get('status') ?? 'ALL';

        $data = $this->laporan->get_laporan_hirarki($tahun, $id_skpd, $status, $id_area);

        // Buat instance TCPDF
        $pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->SetCreator('Inspektorat Daerah Kabupaten Sampang');
        $pdf->SetAuthor('Inspektorat Daerah');
        $pdf->SetTitle('Laporan Dokumen MCSP KPK - ' . $tahun);
        $pdf->SetMargins(12, 15, 12);
        $pdf->AddPage();

        // Header Laporan
        $pdf->SetFont('helvetica', 'B', 12);
        $pdf->Cell(0, 8, 'LAPORAN DOKUMEN MCSP KPK', 0, 1, 'L');
        $pdf->SetFont('helvetica', '', 10);
        $pdf->Cell(0, 6, 'Tahun ' . $tahun, 0, 1, 'L');
        $pdf->Ln(3);

        // Ringkasan singkat
        $summary = $data['summary'];
        $pdf->SetFillColor(230, 230, 230);
        $pdf->SetFont('helvetica', 'B', 9);
        $pdf->Cell(45, 8, 'Total Dokumen', 1, 0, 'C', 1);
        $pdf->Cell(45, 8, 'Sudah Upload', 1, 0, 'C', 1);
        $pdf->Cell(45, 8, 'Belum Upload', 1, 0, 'C', 1);
        $pdf->Cell(45, 8, 'Capaian', 1, 1, 'C', 1);

        $pdf->SetFont('helvetica', '', 9);
        $pdf->Cell(45, 7, $summary['total_dokumen'], 1, 0, 'C');
        $pdf->Cell(45, 7, $summary['sudah_upload'], 1, 0, 'C');
        $pdf->Cell(45, 7, $summary['belum_upload'], 1, 0, 'C');
        $pdf->Cell(45, 7, $summary['persentase'] . '%', 1, 1, 'C');
        $pdf->Ln(4);

        // Isi laporan (mirip tampilan dashboard)
        foreach ($data['rekap'] as $skpd => $areas) {
            $pdf->SetFont('helvetica', 'B', 10);
            $pdf->SetFillColor(210, 230, 255);
            $pdf->Cell(0, 8, strtoupper($skpd), 1, 1, 'L', 1);

            foreach ($areas['areas'] as $area) {
                $pdf->SetFont('helvetica', 'B', 9);
                $pdf->Ln(2);
                $pdf->Cell(0, 6, 'Area: ' . $area['nama_area'], 0, 1, 'L');
                $pdf->SetFont('helvetica', '', 9);
                $pdf->MultiCell(0, 5,
                    "Area: " . $area['nama_area'] . "\n" .
                    "Aspek: " . $area['nama_aspek'] . "\n" .
                    "Sasaran: " . $area['nama_sasaran'] . "\n" .
                    "Indikator: " . $area['nama_indikator'] . "\n" .
                    "Penilaian: " . $area['nama_penilaian'], 0, 'L'
                );

                // Daftar dokumen di bawahnya
                $pdf->Ln(1);
                foreach ($area['dokumen'] as $d) {
                    $status = $d['path_file'] ? 'Sudah Upload' : 'Belum Upload';
                    $color = $d['path_file'] ? [0, 120, 0] : [200, 0, 0];
                    $pdf->SetTextColor($color[0], $color[1], $color[2]);
                    $pdf->MultiCell(0, 5, "• " . $d['nama_dokumen'] . " — " . $status, 0, 'L');
                }
                $pdf->SetTextColor(0, 0, 0);
                $pdf->Ln(2);
            }

            $pdf->Ln(3);
        }

        // Footer
        $pdf->SetY(-20);
        $pdf->SetFont('helvetica', 'I', 8);
        $pdf->Cell(0, 6, 'SiMonja`iM (Sistem Monitoring Kinerja Indikator MCSP)| Inspektorat Daerah Kabupaten Sampang', 0, 1, 'C');

        // Output file
        $pdf->Output('Laporan_MCSP_' . date('Ymd_His') . '.pdf', 'I');
    }


    /*CODE ORIGINAL*/
    /*public function export_pdf_tabel()
    {
        $tahun   = $this->input->get('tahun') ?: date('Y');
        $id_skpd = $this->input->get('id_skpd') ?: null;
        $status  = $this->input->get('status') ?: 'all';

        $data = $this->laporan->get_laporan_tabel($tahun, $id_skpd, $status);

        // Kelompokkan data per SKPD
        $grouped = [];
        foreach ($data as $row) {
            $grouped[$row['nama_skpd']][] = $row;
        }

        $pdf = new TCPDF('L', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->SetTitle('Laporan Dokumen MCSP');
        $pdf->AddPage();

        // === HEADER INSTANSI ===
        $logoPath = FCPATH . 'dist/assets/img/logo/trunojoyo.png';
        $pdf->Image($logoPath, 25, 10, 20, 25);
        $pdf->SetFont('helvetica', 'B', 14);
        $pdf->Cell(0, 8, 'PEMERINTAH KABUPATEN SAMPANG', 0, 1, 'C');
        $pdf->SetFont('helvetica', 'B', 16);
        $pdf->Cell(0, 8, 'INSPEKTORAT DAERAH', 0, 1, 'C');
        $pdf->SetFont('helvetica', '', 11);
        $pdf->Cell(0, 6, 'Jalan Rajawali No. 36 Telp/Fax (0323) 321053', 0, 1, 'C');
        $pdf->Ln(3);
        $pdf->Line(15, 37, 280, 37);
        $pdf->Ln(8);

        // === JUDUL LAPORAN ===
        $pdf->SetFont('helvetica', 'B', 13);
        $pdf->Cell(0, 8, 'LAPORAN DOKUMEN MCSP KPK (Format Tabel)', 0, 1, 'C');
        $periode = "Tahun $tahun";
        $pdf->SetFont('helvetica', '', 10);
        $pdf->Cell(0, 6, "Periode: " . $periode, 0, 1, 'C');
        $pdf->Ln(5);

        // === TABEL ===
        $html = '
        <style>
        th { background-color:#f2f2f2; font-weight:bold; text-align:center; }
        td { vertical-align: middle; }
        .status-sudah { color: #198754; font-weight: bold; }
        .status-belum { color: #dc3545; font-weight: bold; }
        .icon { font-weight:bold; font-size:14px; }
        </style>
        <table border="1" cellspacing="0" cellpadding="4" width="100%">
        <thead>
        <tr>
        <th>No</th>
        <th>Nama SKPD</th>
        <th>Nama Penilaian</th>
        <th>Kriteria Penilaian</th>
        <th>Dokumen Pendukung</th>
        <th>Status</th>
        </tr>
        </thead>
        <tbody>';

        $no = 1;
        foreach ($grouped as $skpd => $rows) {
            $rowspan = count($rows);
            $first = true;

            foreach ($rows as $r) {
                if ($r['status_upload'] == 'sudah_upload') {
                    $statusText = '<span class="status-sudah">Sudah Upload</span>';
                } else {
                    $statusText = '<span class="status-belum">Belum Upload</span>';
                }

                $html .= '<tr>';
                if ($first) {
                    $html .= '<td rowspan="' . $rowspan . '" align="center">' . $no++ . '</td>';
                    $html .= '<td rowspan="' . $rowspan . '"><b>' . htmlspecialchars($skpd) . '</b></td>';
                    $first = false;
                }

                $html .= '<td>' . htmlspecialchars($r['nama_penilaian']) . '</td>';
                $html .= '<td>' . htmlspecialchars($r['kriteria_penilaian']) . '</td>';
                $html .= '<td>' . htmlspecialchars($r['dokumen_pendukung']) . '</td>';
                $html .= '<td align="center">' . $statusText . '</td>';
                $html .= '</tr>';
            }
        }

        $html .= '</tbody></table>';

        $pdf->SetFont('helvetica', '', 9);
        $pdf->writeHTML($html, true, false, true, false, '');

        // === FOOTER ===
        $pdf->Ln(5);
        $pdf->SetFont('helvetica', 'I', 8);
        $pdf->Cell(0, 6, 'Dicetak otomatis oleh SiTemanAPIP pada ' . date('d/m/Y H:i'), 0, 1, 'R');

        $pdf->Output('Laporan_Tabel_MCSP_' . $tahun .'.pdf','I');
    }*/

    public function export_pdf_tabel()
    {
        $tahun   = $this->input->get('tahun') ?: date('Y');
        $id_skpd = $this->input->get('id_skpd') ?: null;
        $status  = $this->input->get('status') ?: 'all';
        $id_area = $this->input->get('id_area') ?: null; //fitur baru
        $status  = strtolower($status);

        $data = $this->laporan->get_laporan_tabel($tahun, $id_skpd, $status, $id_area);

        // Kelompokkan data per SKPD
        $grouped = array();
        foreach ($data as $row) {
            $nama_skpd = $row['nama_skpd'] ?: 'Tanpa SKPD';
            if (!isset($grouped[$nama_skpd])) {
                $grouped[$nama_skpd] = array();
            }
            $grouped[$nama_skpd][] = $row;
        }

        // Label status untuk ditampilkan di header
        $statusLabel = 'Semua Dokumen';
        if ($status === 'sudah') {
            $statusLabel = 'Sudah Upload';
        } elseif ($status === 'belum') {
            $statusLabel = 'Belum Upload';
        } elseif ($status === 'sudah_verif') {
            $statusLabel = 'Sudah Diverifikasi';
        } elseif ($status === 'belum_verif') {
            $statusLabel = 'Belum Diverifikasi';
        } elseif ($status === 'diterima') {
            $statusLabel = 'Diterima';
        } elseif ($status === 'ditolak') {
            $statusLabel = 'Ditolak';
        }

        // === INIT PDF ===
        $pdf = new TCPDF('L', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->SetTitle('Laporan Dokumen MCSP');
        $pdf->AddPage();

        // === HEADER INSTANSI ===
        $logoPath = FCPATH . 'dist/assets/img/logo/trunojoyo.png';
        if (file_exists($logoPath)) {
            $pdf->Image($logoPath, 25, 10, 20, 25);
        }
        $pdf->SetFont('helvetica', 'B', 14);
        $pdf->Cell(0, 8, 'PEMERINTAH KABUPATEN SAMPANG', 0, 1, 'C');
        $pdf->SetFont('helvetica', 'B', 16);
        $pdf->Cell(0, 8, 'INSPEKTORAT DAERAH', 0, 1, 'C');
        $pdf->SetFont('helvetica', '', 11);
        $pdf->Cell(0, 6, 'Jalan Rajawali No. 36 Telp/Fax (0323) 321053', 0, 1, 'C');
        $pdf->Ln(3);
        $pdf->Line(15, 37, 280, 37);
        $pdf->Ln(8);

        // === JUDUL LAPORAN ===
        $pdf->SetFont('helvetica', 'B', 13);
        $pdf->Cell(0, 8, 'LAPORAN DOKUMEN MCSP KPK (Format Tabel)', 0, 1, 'C');
        $pdf->SetFont('helvetica', '', 10);
        $pdf->Cell(0, 6, 'Periode: Tahun ' . $tahun, 0, 1, 'C');
        $pdf->Cell(0, 6, 'Status Laporan: ' . $statusLabel, 0, 1, 'C');
        $pdf->Ln(5);

        // === TABEL ===
        $html = '
        <style>
        th { background-color:#f2f2f2; font-weight:bold; text-align:center; }
        td { vertical-align: middle; }
        .status-upload-sudah { color: #198754; font-weight: bold; }
        .status-upload-belum { color: #dc3545; font-weight: bold; }
        .verif-diterima      { color: #198754; font-weight: bold; }
        .verif-ditolak       { color: #dc3545; font-weight: bold; }
        .verif-belum         { color: #fd7e14; font-weight: bold; } /* orange */
        .icon { font-weight:bold; font-size:14px; }
        </style>
        <table border="1" cellspacing="0" cellpadding="4" width="100%">
        <thead>
        <tr>
        <th>No</th>
        <th>Nama SKPD</th>
        <th>Kode Penilaian</th>
        <th>Nama Penilaian</th>
        <th>Kriteria Penilaian</th>
        <th>Dokumen Pendukung</th>
        <th>Status Upload</th>
        <th>Status Verifikasi</th>
        </tr>
        </thead>
        <tbody>';

        $no = 1;
        foreach ($grouped as $skpd => $rows) {
            $rowspan = count($rows);
            $first   = true;

            foreach ($rows as $r) {
                // Status upload
                if ($r['status_upload'] === 'sudah_upload') {
                    $statusUploadText = '<span class="status-upload-sudah">Sudah Upload</span>';
                } else {
                    $statusUploadText = '<span class="status-upload-belum">Belum Upload</span>';
                }

                // Status verifikasi
                $statusVerifText = '-';
                $verif = $r['status_verifikasi'];

                if ($verif === 'diterima') {
                    $statusVerifText = '<span class="verif-diterima">Diterima</span>';
                } elseif ($verif === 'ditolak') {
                    $statusVerifText = '<span class="verif-ditolak">Ditolak</span>';
                } elseif ($verif === 'belum_verif') {
                    $statusVerifText = '<span class="verif-belum">Belum Diverifikasi</span>';
                } elseif ($verif === 'belum_upload') {
                    $statusVerifText = '<span class="status-upload-belum">Belum Upload</span>';
                }

                $html .= '<tr>';
                if ($first) {
                    $html .= '<td rowspan="' . $rowspan . '" align="center">' . $no++ . '</td>';
                    $html .= '<td rowspan="' . $rowspan . '"><b>' . htmlspecialchars($skpd, ENT_QUOTES, 'UTF-8') . '</b></td>';
                    $first = false;
                }

                $html .= '<td align="center">' . "Penilaian ".htmlspecialchars($r['kode_penilaian'], ENT_QUOTES, 'UTF-8') . '</td>';
                $html .= '<td>' . htmlspecialchars($r['nama_penilaian'], ENT_QUOTES, 'UTF-8') . '</td>';
                $html .= '<td>' . htmlspecialchars($r['kriteria_penilaian'], ENT_QUOTES, 'UTF-8') . '</td>';
                $html .= '<td>' . htmlspecialchars($r['dokumen_pendukung'], ENT_QUOTES, 'UTF-8') . '</td>';
                $html .= '<td align="center">' . $statusUploadText . '</td>';
                $html .= '<td align="center">' . $statusVerifText . '</td>';
                $html .= '</tr>';
            }
        }

        $html .= '</tbody></table>';

        $pdf->SetFont('helvetica', '', 9);
        $pdf->writeHTML($html, true, false, true, false, '');

        // === FOOTER ===
        $pdf->Ln(5);
        $pdf->SetFont('helvetica', 'I', 8);
        $pdf->Cell(0, 6, 'Dicetak otomatis oleh SiTemanAPIP pada ' . date('d/m/Y H:i'), 0, 1, 'R');

        $pdf->Output('Laporan_Tabel_MCSP_' . $tahun . '.pdf', 'I');
    }

}
