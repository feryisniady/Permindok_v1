<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        cek_login();
        $this->load->model('Admin_model', 'admin');
        $this->load->model('Role_model', 'role');
        $this->load->model('Menu_model', 'menu');
        $this->load->model('Db_config_model');
        $this->load->model('M_Mcsp', 'mcsp');

        // koneksi DB dinamis untuk MCSP KPK
        $db_config = $this->Db_config_model->get_db_config('mcsp');
        if (!$db_config) show_error('Konfigurasi DB MCSP KPK tidak ditemukan.');

        $db_conn = [
            'hostname' => $db_config->hostname,
            'username' => $db_config->username,
            'password' => $db_config->password,
            'database' => $db_config->database,
            'dbdriver' => 'mysqli',
            'char_set' => 'utf8',
            'dbcollat' => 'utf8_general_ci',
            'pconnect' => FALSE,
            'db_debug' => (ENVIRONMENT !== 'production')
        ];
        $this->db_mcsp = $this->load->database($db_conn, TRUE);
        $this->mcsp->set_db($this->db_mcsp);
    }

    public function index()
    {
        $id_role = $this->session->userdata('login_session')['id_roles']; // Ambil role dari session

        $tahun = date('Y');
        $data = [
            'title'       => 'Dashboard MCSP KPK',
            'tahun'       => $tahun,
            'list_area'   => $this->mcsp->get_all_area($tahun),
        ];
        $this->template->load('mcsp/tmpl/layout', 'publik_dashboard', $data);
    }

    public function api_infografis_area()
    {
        $tahun      = $this->input->get('tahun') ?: date('Y');
        $start_date = $this->input->get('start_date'); // opsional
        $end_date   = $this->input->get('end_date');   // opsional
        $id_area    = $this->input->get('id_area');    // opsional

        $q = $this->mcsp->get_rekap_area_filtered($tahun, $start_date, $end_date, $id_area);

        $total_dok = $q['total']['total'];
        $upload    = $q['total']['upload'];

        $res = [
            'summary' => [
                'persen_upload'      => $total_dok > 0 ? round(($upload / $total_dok) * 100, 2) : 0,
                'persen_diterima'    => $upload   > 0 ? round(($q['total']['ok']   / $upload) * 100, 2) : 0,
                'persen_ditolak'     => $upload   > 0 ? round(($q['total']['no']   / $upload) * 100, 2) : 0,
                'persen_belum_verif' => $upload   > 0 ? round(($q['total']['wait'] / $upload) * 100, 2) : 0,
            ],
            'rows' => $q['rows'],
            'total'=> $q['total'],
        ];

        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }

    public function export_pdf()
    {
        $tahun      = $this->input->post('tahun') ?? date('Y');
        $start_date = $this->input->post('start_date');
        $end_date   = $this->input->post('end_date');
        $id_area    = $this->input->post('id_area');
        $chart_img  = $this->input->post('chart_image');

        $rekap_data = $this->mcsp->get_rekap_grouped_filtered($tahun, $start_date, $end_date, $id_area);

        $this->load->library('Pdf');
        $pdf = new Pdf('L', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->SetCreator('SiTemanAPIP');
        $pdf->SetTitle("Laporan MCSP KPK $tahun");
        $pdf->AddPage();

        $logo1 = base_url('dist/assets/img/logo/trunojoyo.png');
        $logo2 = base_url('dist/assets/img/logo/inspektorat.png');
        $pdf->Image($logo1, 15, 10, 20);
        $pdf->Image($logo2, 260, 10, 20);

        $pdf->SetFont('helvetica', 'B', 14);
        $pdf->Cell(0, 10, 'LAPORAN CAPAIAN PEMENUHAN DOKUMEN MCSP KPK', 0, 1, 'C');
        $pdf->SetFont('helvetica', '', 10);
        $pdf->Cell(0, 8, "Periode: " . ($start_date ?? '-') . " s.d " . ($end_date ?? '-'), 0, 1, 'C');
        $pdf->Ln(10);

        if (!empty($chart_img)) {
            $pdf->Image('@' . base64_decode(str_replace('data:image/png;base64,', '', $chart_img)), 55, 50, 180, 90, 'PNG');
            $pdf->Ln(90);
        }

        $html = "<h4 align='center'>Rekapitulasi Per SKPD</h4>
        <table border='1' cellspacing='0' cellpadding='4' width='100%'>
        <thead>
        <tr style='background-color:#d9edf7;text-align:center;font-weight:bold;'>
        <th width='5%'>No</th>
        <th width='25%'>Nama SKPD</th>
        <th width='10%'>Total</th>
        <th width='10%'>Diupload</th>
        <th width='10%'>Diterima</th>
        <th width='10%'>Ditolak</th>
        <th width='10%'>Belum Verif</th>
        <th width='10%'>%</th>
        </tr>
        </thead><tbody>";

        $no = 1;
        foreach ($rekap_data as $skpd => $r) {
            $s = $r['subtotal'];
            $total = max($s['total_dokumen'], 1);
            $persen = round(($s['diunggah'] / $total) * 100, 2);
            $html .= "<tr>
            <td align='center'>{$no}</td>
            <td>{$skpd}</td>
            <td align='center'>{$s['total_dokumen']}</td>
            <td align='center'>{$s['diunggah']}</td>
            <td align='center'>{$s['diterima']}</td>
            <td align='center'>{$s['ditolak']}</td>
            <td align='center'>{$s['belum_diverifikasi']}</td>
            <td align='center'>{$persen}%</td>
            </tr>";
            $no++;
        }
        $html .= "</tbody></table>";

        $pdf->writeHTML($html, true, false, true, false, '');
        $pdf->Ln(5);
        $pdf->SetFont('helvetica', 'I', 9);
        $pdf->Cell(0, 8, 'Generated by SiTemanAPIP - ' . date('d M Y H:i'), 0, 0, 'R');

        $pdf->Output("Laporan_MCSP_KPK_{$tahun}.pdf", 'I');
    }
}
