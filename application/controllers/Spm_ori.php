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
	}

	public function index()
	{
		$login = $this->session->userdata('login_session');
		$id_role = $login['id_roles'];
		$id_skpd = $login['id_skpd'];

		$data = [
			'title' => "Data SPM",
			'menu'  => $this->menu->get_menus_by_role($id_role),
            'spm'   => $this->spm->get_spm() // otomatis cek session, tidak perlu kirim $id_skpd
        ];

        $this->template->load('tmpl/layout', 'spm/data', $data);
    }

    public function simpan_spm()
    {

    	$input      = $this->input->post(null, true);
    	$nilai_spm 	= $input['nilai_spm'];
    	$convert 	= str_replace(',','',$nilai_spm); /*Merubah Format MASK ke Desimal Ex : 3050.50*/

    	$data = [
    		'id_skpd'      => $this->session->userdata('login_session')['id_skpd'],
    		'no_spm'       => $this->input->post('no_spm'),
    		'tanggal_spm'  => InggrisTgl($this->input->post('tanggal_spm')),
    		'jenis_spm'    => $this->input->post('jenis_spm'),
    		'nilai_spm'    => $convert,
    		'status'       => 'draft',
    		'created_at'   => date('Y-m-d H:i:s')
    	];

    	$this->spm->insert($data);
    	echo json_encode(['status' => true]);
    }


    public function simpan_verifikasi()
    {
    	$id 			= $this->input->post('id_spm');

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

    	$qr_code_path = generate_qr_code($qr_data); // Absolute path

    	$data = [
    		'jurnal_tbp'          => $this->input->post('jurnal_tbp') ? 1 : 0,
    		'jurnal_sp2d'         => $this->input->post('jurnal_sp2d') ? 1 : 0,
    		'jurnal_pengembalian' => $this->input->post('jurnal_pengembalian') ? 1 : 0,
    		'jurnal_umum'         => $this->input->post('jurnal_umum') ? 1 : 0,
    		'jurnal_tna'          => $this->input->post('jurnal_tna') ? 1 : 0,
    		'jurnal_penerimaan'   => $this->input->post('jurnal_penerimaan') ? 1 : 0,
    		'jurnal_setoran'      => $this->input->post('jurnal_setoran') ? 1 : 0,
    		'catatan_verifikasi'  => $this->input->post('catatan_verifikasi'),
    		'qr_code_path'		  => $qr_code_path,
    		'status'              => $status,
    		'disahkan_oleh'       => $this->session->userdata('login_session')['nama'],
    		'nomor_resmi'         => $status === 'valid' ? sprintf('%03d/AKLAP/%02d/%04d', $id, date('m'), date('Y')) : null,
    		'tgl_validasi'		  => date('Y-m-d H:i:s')
    	];

    	$this->spm->update($id, $data);
    	echo json_encode(['status' => true]);
    }

    public function kirim_ulang()
    {
    	$id = $this->input->post('id_spm');
    	$this->spm->update($id, ['status' => 'resubmit']);
    	echo json_encode(['status' => true]);
    }

    public function validasi_sahkan() {
    	$id = $this->input->post('id_spm');
    	$data = [
    		'status' => 'valid',
    		'disahkan_oleh' => $this->session->userdata('login_session')['nama'],
    		'nomor_resmi' => sprintf('%03d/AKLAP/%02d/%04d', $id, date('m'), date('Y'))
    	];
    	$this->spm->update($id, $data);
    	echo json_encode(['status' => true]);
    }

    public function tolak_spm() {
    	
    	$id = $this->input->post('id_spm');
    	$status = 'ditolak';
    	
    	$data = [
    		'jurnal_tbp'          => $this->input->post('jurnal_tbp') ? 1 : 0,
    		'jurnal_sp2d'         => $this->input->post('jurnal_sp2d') ? 1 : 0,
    		'jurnal_pengembalian' => $this->input->post('jurnal_pengembalian') ? 1 : 0,
    		'jurnal_umum'         => $this->input->post('jurnal_umum') ? 1 : 0,
    		'jurnal_tna'          => $this->input->post('jurnal_tna') ? 1 : 0,
    		'jurnal_penerimaan'   => $this->input->post('jurnal_penerimaan') ? 1 : 0,
    		'jurnal_setoran'      => $this->input->post('jurnal_setoran') ? 1 : 0,
    		'status' 			  => $status,
    		'catatan_verifikasi'  => $this->input->post('catatan_verifikasi')
    	];

    	$this->spm->update($id, $data);
    	echo json_encode(['status' => true]);
    }


    public function submit_perbaikan() {
    	$id = $this->input->post('id_spm');
    	$data = [
    		'no_spm' 		=> $this->input->post('no_spm'),
    		'tanggal_spm' 	=> $this->input->post('tanggal_spm'),
    		'nilai_spm' 	=> str_replace('.', '', $this->input->post('nilai_spm')),
    		'status' 		=> 'diajukan_ulang'
    	];
    	$this->spm->update($id, $data);
    	echo json_encode(['status' => true]);
    }


    public function cetak_validasi($id)
    {
	    $this->load->library('tcpdf_lib'); // load TCPDF wrapper
	    $this->load->helper('qrcode_helper');
	    $spm = $this->spm->get_spm_by_id($id);
	    if (!$spm) show_404();

	    // Generate QR dari data tertentu (mis: SKPD + No SPM)

	    $qr_data = $spm['nm_skpd'] . ' | ' . $spm['no_spm'];
		$qr_code_path = generate_qr_code($qr_data); // hasil: path lokal absolute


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
	    	'qr_code_path' => $qr_code_path, 
	    ], true);

	    $pdf->writeHTML($html, true, false, true, false, '');

	    $pdf->Output('form_validasi_spm.pdf', 'I');

	    // $this->load->view('spm_aklap/spm/pdf_validasi', $data);
	}

	/*public function cetak_validasi($id)
	{
	    $this->load->library('tcpdf_lib');
	    $this->load->helper('qrcode_helper');

	    $spm = $this->spm->get_spm_by_id($id);
	    if (!$spm) show_404();

	    // Generate QR
	    $qr_data = $spm['nm_skpd'] . ' - ' . $spm['no_spm'];
	    $qr_code_path = generate_qr_code($qr_data); // return path to image

	    // Init TCPDF
	    $pdf = new Tcpdf_lib();

	    $pdf = $this->tcpdf_lib;
        $pdf->SetCreator(PDF_CREATOR);
        $pdf->SetAuthor('Inspektorat');
        $pdf->SetTitle('Rencana Aksi TLHP');
        $pdf->SetMargins(10, 40, 10); 
        $pdf->SetHeaderMargin(10);
        $pdf->SetFooterMargin(15);
        $pdf->SetAutoPageBreak(TRUE, 25);
        $pdf->SetFont('helvetica', '', 11);


	    $pdf->AddPage();
	    $pdf->SetFont('dejavusans', '', 10); // Unicode support for ✔✘

	    $html = $this->load->view('spm_aklap/spm/pdf_validasi', [
	        'spm' => $spm,
	        'qr_code' => base_url($qr_code), 
	    ], true);

	    $pdf->writeHTML($html, true, false, true, false, '');
	    $pdf->Output('form_validasi_spm.pdf', 'I');
	}*/



	/*public function cetak_validasi($id)
	{
		$this->load->library('tcpdf_lib');
		$this->load->helper('qrcode_helper');

		$spm = $this->spm->get_spm_by_id($id);
		if (!$spm) show_404();

	    // QR Code
		$qr_data = $spm['nm_skpd'] . ' | ' . $spm['no_spm'];
	    $qr_code_path = generate_qr_code($qr_data); // return full path

	    // Init PDF
	    $pdf = new Tcpdf_lib('P', 'mm', 'A4', true, 'UTF-8', false);
	    $pdf->SetTitle('Form Validasi SPM');
	    $pdf->AddPage();

	    $pdf->SetFont('dejavusans', '', 11);
	    $pdf->Ln(5);
	    $pdf->writeHTML('<h3 align="center">FORMULIR VERIFIKASI & VALIDASI SPM AKLAP</h3>', true, false, true, false, '');

	    // Data SKPD
	    $pdf->SetFont('dejavusans', '', 10);
	    $tbl = '
	    <table border="1" cellpadding="5" height="100%">
	    <tr><td width="30%">Nama SKPD</td><td>: ' . $spm['nm_skpd'] . '</td></tr>
	    <tr><td>No. SPM</td><td>: ' . $spm['no_spm'] . '</td></tr>
	    <tr><td>Tanggal SPM</td><td>: ' . IndonesiaTgl($spm['tanggal_spm']) . '</td></tr>
	    <tr><td>Jenis</td><td>: ' . strtoupper($spm['jenis_spm']) . '</td></tr>
	    <tr><td>Nilai</td><td>: Rp ' . number_format($spm['nilai_spm'], 0, ',', '.') . '</td></tr>
	    </table>';
	    $pdf->writeHTML($tbl, true, false, true, false, '');

	    // Checklist
	    $pdf->Ln(2);
	    $pdf->SetFont('dejavusans', 'B', 10);
	    $pdf->Write(0, 'Checklist Jurnal', '', 0, 'L', true);

	    $pdf->SetFont('dejavusans', '', 10);
	    $check = fn($v) => $v ? '✔' : '✘';

	    $tbl = '
	    <table border="1" cellpadding="5">
	    <tr><th width="75%">Akuntansi Pengeluaran</th><th width="25%" align="center">Status</th></tr>
	    <tr><td>1. POSTING JURNAL BELANJA - TBP</td><td align="center">' . $check($spm['jurnal_tbp']) . '</td></tr>
	    <tr><td>2. POSTING JURNAL BELANJA - SP2D</td><td align="center">' . $check($spm['jurnal_sp2d']) . '</td></tr>
	    <tr><td>3. POSTING JURNAL PENGEMBALIAN BELANJA</td><td align="center">' . $check($spm['jurnal_pengembalian']) . '</td></tr>
	    <tr><td>4. POSTING JURNAL UMUM</td><td align="center">' . $check($spm['jurnal_umum']) . '</td></tr>
	    <tr><td>5. POSTING JURNAL TNA</td><td align="center">' . $check($spm['jurnal_tna']) . '</td></tr>
	    <tr><th>Akuntansi Penerimaan</th><th align="center">Status</th></tr>
	    <tr><td>1. POSTING JURNAL PENDAPATAN - PENERIMAAN</td><td align="center">' . $check($spm['jurnal_penerimaan']) . '</td></tr>
	    <tr><td>2. POSTING JURNAL PENDAPATAN - SETORAN</td><td align="center">' . $check($spm['jurnal_setoran']) . '</td></tr>
	    </table>';
	    $pdf->writeHTML($tbl, true, false, true, false, '');

	    // Catatan
	    $pdf->Ln(2);
	    $pdf->SetFont('helvetica', 'B', 10);
	    $pdf->Write(0, 'Catatan Verifikasi:', '', 0, 'L', true);
	    $pdf->SetFont('helvetica', '', 10);
	    $pdf->Write(0, $spm['catatan_verifikasi'] ?: '-', '', 0, 'L', true);

	    // QR & Pengesahan
	    $pdf->Ln(6);
	    $html = '
	    <table cellspacing="0" cellpadding="5">
	    <tr>
	    <td width="60" align="center">
	    <img src="' . $qr_code_path . '" width="60"><br>
	    <small>' . $spm['nomor_resmi'] . '</small>
	    </td>
	    <td width="340" align="right">
	    Disahkan oleh:<br><br><strong>' . $spm['disahkan_oleh'] . '</strong><br>
	    BPPKAD Kabupaten Sampang
	    </td>
	    </tr>
	    </table>';
	    $pdf->writeHTML($html, true, false, true, false, '');

	    $pdf->Output('form_validasi_spm.pdf', 'I');
	}
*/









}
