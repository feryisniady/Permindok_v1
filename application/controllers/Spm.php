<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
date_default_timezone_set('Asia/Jakarta');

class Spm extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		cek_login();
		$this->load->model('Admin_model', 'admin');
		$this->load->model('Menu_model', 'menu');
		$this->load->model('Spm_model', 'spm');
		$this->load->library('Datatables_custom');
		$this->load->library('tcpdf_lib'); // load TCPDF wrapper
	}

	private function _log_verifikasi($id, $data, $aksi)
	{
		$this->db->insert('log_verifikasi_spm', [
			'id_spm' 	=> $id,
			'tgl_log' 	=> date('Y-m-d H:i:s'),
			'aksi' 		=> $aksi,
			'catatan' 	=> $data['catatan_verifikasi'] ?? null,
			'jurnal_tbp' 	=> $data['jurnal_tbp'] ?? 0,
			'jurnal_sp2d' 	=> $data['jurnal_sp2d'] ?? 0,
			'jurnal_pengembalian'	=> $data['jurnal_pengembalian'] ?? 0,
			'jurnal_umum'			=> $data['jurnal_umum'] ?? 0,
			'jurnal_tna' 			=> $data['jurnal_tna'] ?? 0,
			'jurnal_penerimaan' 	=> $data['jurnal_penerimaan'] ?? 0,
			'jurnal_setoran' 		=> $data['jurnal_setoran'] ?? 0,
			'verifikator' 			=> $this->session->userdata('login_session')['nama']
		]);
	}

	public function index()
	{
		$login 		= $this->session->userdata('login_session');
		$id_role 	= $login['id_roles'];

		$data = [
			'title' => "Data SPM",
			'skpd'	=> $this->admin->get('skpd')
		];
		$this->template->load('tmpl/layout', 'spm/data', $data);
	}


	public function ajax_list() 
	{
	    $this->load->helper('spm'); // load helper
	    $login = $this->session->userdata('login_session');
	    $id_role = $login['id_roles'];

	    $where = [];
	    if ($id_role == 5) {
	        $where['a.id_skpd'] = $login['id_skpd']; //batasi akses user SKPD
	    }

	    $config = [
	    	'table' => 'spm a',
	    	'select' => 'a.*, s.nm_skpd',
	    	'join' => [
	    		['table' => 'skpd s', 'on' => 'a.id_skpd = s.id_skpd']
	    	],
	    	'where' => $where, //tambahkan filter di sini
	    	'column_order' => ['a.id_spm', 's.nm_skpd', 'a.no_spm'],
	    	'column_search' => ['a.no_spm', 's.nm_skpd'],
	    	'order' => ['a.id_spm' => 'DESC']
	    ];

	    $this->datatables_custom->initialize($config);
	    $list = $this->datatables_custom->get_data();
	    $data = [];
	    $no = $_POST['start'];

	    foreach ($list as $row) {
	    	$no++;
	    	$data[] = [
	    		'id_spm'       => $row->id_spm, // ⬅️ tambahkan ini!
	    		'no' => $no,
	    		'nm_skpd' => $row->nm_skpd,
	    		'no_spm' => $row->no_spm,
	    		'tanggal_spm' => IndonesiaTgl($row->tanggal_spm),
	    		'jenis_spm' => strtoupper($row->jenis_spm),
	    		'nilai_spm' => $row->nilai_spm,
	    		'status' => spm_status_badge($row->status),
	    		'verifikasi' => spm_aksi_button($row, $id_role),
	    		'aksi' => spm_tombol_perbaikan($row, $id_role)
	    	];
	    }

	    echo json_encode([
	    	"draw" => $_POST['draw'],
	    	"recordsTotal" => $this->datatables_custom->count_all(),
	    	"recordsFiltered" => $this->datatables_custom->count_filtered(),
	    	"data" => $data,
	    ]);
	}

	public function simpan_spm()
	{
		$input = $this->input->post(null, true);
		$nilai = str_replace([',', '.'], ['', '.'], $input['nilai_spm']);
		$data = [
			'id_skpd' => $this->session->userdata('login_session')['id_skpd'],
			'no_spm' => $input['no_spm'],
			'tanggal_spm' => InggrisTgl($input['tanggal_spm']),
			'jenis_spm' => $input['jenis_spm'],
			'nilai_spm' => $nilai,
			'status' => 'draft',
			'created_at' => date('Y-m-d H:i:s')
		];
		$this->spm->insert($data);
		echo json_encode(['status' => true]);
	}

	// Final version of simpan_verifikasi()
	public function simpan_verifikasi()
	{
		$id = $this->input->post('id_spm');

		if (!$id) {
			echo json_encode(['status' => false, 'message' => 'ID SPM tidak ditemukan.']);
			return;
		}

		$spm = $this->spm->get_spm_by_id($id);
		if (!$spm) {
			echo json_encode(['status' => false, 'message' => 'Data SPM tidak valid.']);
			return;
		}

		$status = 'valid';

    	// Gunakan waktu validasi saat ini
		$tgl_validasi = date('Y-m-d H:i:s');
		$tgl_only = date('Y-m-d', strtotime($tgl_validasi));
		$jam_only = date('H:i:s', strtotime($tgl_validasi));

    	// QR Code content
		$qr_data =
		"Validasi SPM - {$spm['nm_skpd']}\n" .
		"No SPM : {$spm['no_spm']}\n" .
		"Tgl. Validasi : " . IndonesiaTgl($tgl_only) . "\n" .
		"Waktu  : {$jam_only} WIB";

    	$qr_code_path = generate_qr_code_with_logo($qr_data); // Absolute path

    	$data = [
    		'jurnal_tbp'          => $this->input->post('jurnal_tbp') ? 1 : 0,
    		'jurnal_sp2d'         => $this->input->post('jurnal_sp2d') ? 1 : 0,
    		'jurnal_pengembalian' => $this->input->post('jurnal_pengembalian') ? 1 : 0,
    		'jurnal_umum'         => $this->input->post('jurnal_umum') ? 1 : 0,
    		'jurnal_tna'          => $this->input->post('jurnal_tna') ? 1 : 0,
    		'jurnal_penerimaan'   => $this->input->post('jurnal_penerimaan') ? 1 : 0,
    		'jurnal_setoran'      => $this->input->post('jurnal_setoran') ? 1 : 0,
    		'catatan_verifikasi'  => $this->input->post('catatan_verifikasi'),
    		'qr_code_path'        => $qr_code_path,
    		'status'              => $status,
    		'disahkan_oleh'       => $this->session->userdata('login_session')['nama'],
    		'nomor_resmi'         => $status === 'valid' ? sprintf('%03d/AKLAP/%02d/%04d', $id, date('m'), date('Y')) : null,
    		'tgl_validasi'        => $tgl_validasi
    	];

    	$this->spm->update($id, $data);
    	$this->_log_verifikasi($id, $data, 'verifikasi');

    	echo json_encode(['status' => true]);
    }



    public function validasi_sahkan()
    {
    	$id = $this->input->post('id_spm');
    	$data = [
    		'username' => $this->session->userdata('login_session')['nama'],
    		'nomor_resmi' => sprintf('%03d/AKLAP/%02d/%04d', $id, date('m'), date('Y')),
    		'status' => 'valid'
    	];
    	$this->spm->update($id, $data);
    	$this->_log_verifikasi($id, $data, 'sahkan');
    	echo json_encode(['status' => true]);
    }

    public function tolak_spm()
    {
    	$id = $this->input->post('id_spm');
    	$data = [
    		'jurnal_tbp' 			=> $this->input->post('jurnal_tbp') ? 1 : 0,
    		'jurnal_sp2d' 			=> $this->input->post('jurnal_sp2d') ? 1 : 0,
    		'jurnal_pengembalian' 	=> $this->input->post('jurnal_pengembalian') ? 1 : 0,
    		'jurnal_umum' 			=> $this->input->post('jurnal_umum') ? 1 : 0,
    		'jurnal_tna' 			=> $this->input->post('jurnal_tna') ? 1 : 0,
    		'jurnal_penerimaan' 	=> $this->input->post('jurnal_penerimaan') ? 1 : 0,
    		'jurnal_setoran' 		=> $this->input->post('jurnal_setoran') ? 1 : 0,
    		'catatan_verifikasi' 	=> $this->input->post('catatan_verifikasi'),
    		'status' 				=> 'ditolak'
    	];
    	$this->spm->update($id, $data);
    	$this->_log_verifikasi($id, $data, 'tolak');
    	echo json_encode(['status' => true]);
    }

    public function submit_perbaikan()
    {
    	$id = $this->input->post('id_spm');
    	$data = [
    		'no_spm' 		=> $this->input->post('no_spm'),
    		'tanggal_spm' 	=> InggrisTgl($this->input->post('tanggal_spm')),
    		'nilai_spm' 	=> str_replace('.', '', $this->input->post('nilai_spm')),
    		'status' 		=> 'diajukan_ulang'
    	];
    	$this->spm->update($id, $data);
    	echo json_encode(['status' => true]);
    }

    public function log_verifikasi($id)
    {
    	$data['log'] = $this->db->where('id_spm', $id)->order_by('tgl_log', 'DESC')->get('log_verifikasi_spm')->result_array();
    	$this->load->view('spm/modal_log', $data);
    }

    public function cetak_validasi($id)
    {
	    $this->load->library('tcpdf_lib'); // load TCPDF wrapper

	    $spm = $this->spm->get_spm_by_id($id);
	    if (!$spm) show_404();

	    // Init TCPDF
	    $pdf = new Tcpdf_lib();

	    $pdf = $this->tcpdf_lib;
	    $pdf->SetCreator(PDF_CREATOR);
	    $pdf->SetAuthor('BPPKAD');
	    $pdf->SetTitle('SPM AKLAP');
	    $pdf->SetMargins(10, 40, 10); 
	    $pdf->SetHeaderMargin(10);
	    $pdf->SetFooterMargin(15);
	    $pdf->SetAutoPageBreak(TRUE, 25);
	    $pdf->SetFont('dejavusans', '', 11);

	    $pdf->AddPage();
	    $pdf->SetFont('dejavusans', '', 10); // Unicode support for ✔✘


	    $html = $this->load->view('spm/pdf_validasi', [
	    	'spm' => $spm,
	    	'qr_code_path' => $spm['qr_code_path'] 
	    ], true);

	    $pdf->writeHTML($html, true, false, true, false, '');

	    $pdf->Output('form_validasi_spm.pdf', 'I');

	}

	public function rekap_matriks()
	{
		$this->db->select('skpd.nm_skpd, 
			COUNT(spm.id_spm) AS total,
			SUM(spm.status = "draft") AS draft,
			SUM(spm.status = "ditolak") AS ditolak,
			SUM(spm.status = "diajukan_ulang") AS perbaikan,
			SUM(spm.status = "valid") AS valid');
		$this->db->from('spm');
		$this->db->join('skpd', 'spm.id_skpd = skpd.id_skpd');
		$this->db->group_by('spm.id_skpd');

		$data = [
			'title' => 'Rekap Matriks Pengajuan SPM',
			'result' => $this->db->get()->result()
		];

		$this->template->load('tmpl/layout', 'spm/dashboard', $data);
	}



	public function get_chart_data()
	{
		$jenis_spm = $this->input->get('jenis_spm');
		$start     = $this->input->get('start_date');
		$end       = $this->input->get('end_date');

		$this->db->select('skpd.nm_skpd AS nama_skpd, spm.status, COUNT(*) as jumlah');
		$this->db->from('spm');
		$this->db->join('skpd', 'spm.id_skpd = skpd.id_skpd');

		if ($jenis_spm) {
			$this->db->where('spm.jenis_spm', $jenis_spm);
		}
		if ($start && $end) {
			$this->db->where("spm.tanggal_spm BETWEEN '$start' AND '$end'");
		}

		$this->db->group_by(['spm.id_skpd', 'spm.status']);
		$query = $this->db->get()->result_array();

    	// Organisasi data untuk Chart.js
		$result = [];
		$skpd_list = [];
		$status_list = ['draft', 'ditolak', 'valid'];

		foreach ($query as $row) {
			$result[$row['nama_skpd']][$row['status']] = (int) $row['jumlah'];
			if (!in_array($row['nama_skpd'], $skpd_list)) {
				$skpd_list[] = $row['nama_skpd'];
			}
		}

    	// Siapkan data untuk Chart.js
		$datasets = [];
		foreach ($status_list as $status) {
			$data = [];
			foreach ($skpd_list as $skpd) {
				$data[] = isset($result[$skpd][$status]) ? $result[$skpd][$status] : 0;
			}
			$datasets[] = [
				'label' => ucfirst($status),
				'data' => $data
			];
		}

		echo json_encode([
			'labels'   => $skpd_list,
			'datasets' => $datasets
		]);
	}


	public function export()
	{
		$skpd   = $this->input->get('skpd');
		$jenis  = $this->input->get('jenis');
		$status = $this->input->get('status');

		$this->load->library('excel');

		$data = $this->Spm_model->get_filtered_spm($skpd, $jenis, $status);

  		// Set header
		$sheet = $this->excel->getActiveSheet();
		$sheet->setCellValue('A1', 'No');
		$sheet->setCellValue('B1', 'Nama SKPD');
		$sheet->setCellValue('C1', 'Jenis SPM');
		$sheet->setCellValue('D1', 'Nomor SPM');
		$sheet->setCellValue('E1', 'Tanggal');
		$sheet->setCellValue('F1', 'Status');

		$no = 1; $row = 2;
		foreach ($data as $d) {
			$sheet->setCellValue('A' . $row, $no++);
			$sheet->setCellValue('B' . $row, $d->nm_skpd);
			$sheet->setCellValue('C' . $row, $d->jenis_spm);
			$sheet->setCellValue('D' . $row, $d->nomor_spm);
			$sheet->setCellValue('E' . $row, $d->tanggal);
			$sheet->setCellValue('F' . $row, ucfirst($d->status));
			$row++;
		}

		$filename = 'Laporan_SPM_' . date('YmdHis') . '.xlsx';
		header('Content-Type: application/vnd.ms-excel');
		header("Content-Disposition: attachment;filename=\"$filename\"");
		header('Cache-Control: max-age=0');

		$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel2007');
		$objWriter->save('php://output');
	}

	
	public function export_pdf()
	{
		$skpd   = $this->input->get('skpd');
		$jenis  = $this->input->get('jenis');
		$status = $this->input->get('status');

		$this->db->select('a.*, s.nm_skpd');
		$this->db->from('spm a');
		$this->db->join('skpd s', 's.id_skpd = a.id_skpd');
		if (!empty($skpd))   $this->db->where('a.id_skpd', $skpd);
		if (!empty($jenis))  $this->db->where('a.jenis_spm', $jenis);
		if (!empty($status)) $this->db->where('a.status', $status);

		$result = $this->db->get()->result_array();

		$pdf = new Tcpdf_lib();
		$pdf->SetCreator(PDF_CREATOR);
		$pdf->SetAuthor('BPPKAD');
		$pdf->SetTitle('Laporan SPM AKLAP');
		$pdf->SetMargins(10, 40, 10);
		$pdf->SetHeaderMargin(10);
		$pdf->SetFooterMargin(15);
		$pdf->SetAutoPageBreak(TRUE, 25);
		$pdf->SetPrintHeader(true);

		$pdf->AddPage('L', 'A4');
		$pdf->SetFont('dejavusans', '', 9);

    	// Judul Tabel
		$pdf->SetFillColor(230, 230, 230);
		$pdf->SetFont('', 'B');
		$pdf->Cell(10, 8, 'No', 1, 0, 'C', 1);
		$pdf->Cell(60, 8, 'No. SPM', 1, 0, 'C', 1);
		$pdf->Cell(25, 8, 'Tanggal', 1, 0, 'C', 1);
		$pdf->Cell(75, 8, 'Nama SKPD', 1, 0, 'C', 1);
		$pdf->Cell(20, 8, 'Jenis', 1, 0, 'C', 1);
		$pdf->Cell(30, 8, 'Status', 1, 0, 'C', 1);
		$pdf->Cell(57, 8, 'Verifikator', 1, 1, 'C', 1);

		$pdf->SetFont('', '');

		$no = 1;
		foreach ($result as $row) {
			$pdf->Cell(10, 8, $no++, 1, 0, 'C');
			$pdf->MultiCell(60, 8, $row['no_spm'], 1, 'L', 0, 0);
			$pdf->Cell(25, 8, IndonesiaTgl($row['tanggal_spm']), 1, 0, 'C');
			$pdf->MultiCell(75, 8, $row['nm_skpd'], 1, 'L', 0, 0);
			$pdf->Cell(20, 8, strtoupper($row['jenis_spm']), 1, 0, 'C');
			$pdf->Cell(30, 8, ucfirst($row['status']), 1, 0, 'C');
			$pdf->MultiCell(57, 8, $row['disahkan_oleh'], 1, 'L', 0, 1);

		}

		$nama_file = 'Laporan_SPM_' . date('dmY') . '.pdf';
		$pdf->Output($nama_file, 'I');
	}

}
