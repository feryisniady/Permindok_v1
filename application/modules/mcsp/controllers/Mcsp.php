<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Matriks extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        cek_login();

        // 🔹 Load konfigurasi database MCSP
        $this->load->model('Db_config_model');
        $db_config = $this->Db_config_model->get_db_config('mcsp');
        if (!$db_config) show_error("Konfigurasi DB untuk modul MCSP tidak ditemukan.");

        $db_conn = [
            'hostname' => $db_config->hostname,
            'username' => $db_config->username,
            'password' => $db_config->password,
            'database' => $db_config->database,
            'dbdriver' => 'mysqli',
            'char_set' => 'utf8',
            'dbcollat' => 'utf8_general_ci',
            'pconnect' => FALSE,
            'db_debug' => (ENVIRONMENT !== 'production'),
        ];
        $this->db_mcsp = $this->load->database($db_conn, TRUE);

        // 🔹 Load model utama
        $this->load->model('M_Mcsp', 'mcsp');
        $this->load->library('tcpdf_lib'); // load TCPDF wrapper
        $this->mcsp->set_db($this->db_mcsp);

        // === Ambil session login ===
        $this->login_data     = $this->session->userdata('login_session');
        $this->id_skpd_login  = $this->login_data['id_skpd'] ?? null;
        $this->id_roles_login = $this->login_data['id_roles'] ?? null;
    }

    /**
    * 🔹 Simpan log verifikasi dokumen (MCSP)
     * ---------------------------------------
     * Digunakan oleh Admin Verifikator & Superadmin
     * untuk mencatat setiap aksi verifikasi dokumen.
     *
     * @param int $id_upload
     * @param int $id_dokumen
     * @return void
     */
    private function _log_verifikasi($id_upload, $id_dokumen = null)
    {
        // Ambil data POST
        $status  = $this->input->post('status'); // 1 = diterima, 2 = ditolak
        $catatan = trim($this->input->post('catatan'));
        $rekom   = trim($this->input->post('rekomendasi'));

        // Pastikan id_dokumen valid — ambil dari tabel upload kalau kosong
        if (empty($id_dokumen)) {
            $row = $this->db->get_where('mcsp_upload', ['id_upload' => $id_upload])->row();
            $id_dokumen = $row ? $row->id_dokumen : null;
        }

        // Insert ke log
        $this->db_mcsp->insert('mcsp_verifikasi_log', [
            'id_upload'         => $id_upload,
            'id_dokumen'        => $id_dokumen,
            'id_verifikator'    => $this->session->userdata('login_session')['id_users'],
            'nama_verifikator'  => $this->session->userdata('login_session')['nama'],
            'status_verifikasi' => $status,
            'catatan'           => $catatan ?: null,
            'rekomendasi'       => $rekom ?: null,
            'waktu_verifikasi'  => date('Y-m-d H:i:s'),
            'ip_address'        => $this->input->ip_address(),
            'user_agent'        => $this->input->user_agent()
        ]);
    }


    public function index()
    {
        $tahun = date('Y');
        if (is_global_access($this->id_roles_login)) {
            $data['area'] = $this->mcsp->get_all_area($tahun);
        } else {
            $data['area'] = $this->mcsp->get_area_by_skpd($tahun, $this->id_skpd_login);
        }

        $data['title'] = 'Rekap Matriks MCSP';
        $this->template->load('mcsp/tmpl/layout', 'matriks/index', $data);
    }


    public function ajax_detail_area($id_area)
    {
        $tahun = date('Y');
        $data['detail'] = $this->mcsp->get_hierarki_area(
            $id_area,
            $tahun,
            $this->id_skpd_login,
            $this->id_roles_login
        );

        $this->load->view('matriks/ajax_detail_area', $data);
    }



    public function upload_dokumen()
    {
        $id_dokumen     = $this->input->post('id_dokumen');
        $id_opd         = $this->session->userdata('login_session')['id_skpd'];
        $file           = $_FILES['nama_file'];

        if (!empty($file['name'])) {
            $config['upload_path']   = FCPATH . 'uploads/mcsp/dokumen/';
            $config['allowed_types'] = 'pdf|jpg|jpeg|png|xls|xlsx|doc|docx';
            $config['max_size']      = 10240; // 10 MB
            $config['file_name']     = 'dokumen_' . $id_dokumen . '_' . time();


            $this->load->library('upload', $config);
            if ($this->upload->do_upload('nama_file')) {
                $uploadData = $this->upload->data();
                $data = [
                    'id_dokumen' => $id_dokumen,
                    'id_opd'     => $id_opd,
                    'nama_file'  => $uploadData['client_name'],
                    'path_file'  => 'uploads/mcsp/dokumen/' . $uploadData['file_name'],
                    'status'     => 0,
                    'uploaded_at'=> date('Y-m-d H:i:s')
                ];
                $this->mcsp->save_upload($data);
                echo json_encode(['status' => true, 'msg' => 'File berhasil diunggah']);
            } else {
                echo json_encode(['status' => false, 'msg' => $this->upload->display_errors()]);
            }
        } else {
            echo json_encode(['status' => false, 'msg' => 'File belum dipilih']);
        }
    }

    public function rekap()
    {
        $tahun = date('Y');
        $data['title'] = 'Rekapitulasi Dokumen MCSP per Area';
        $data['rekap'] = $this->mcsp->get_rekap_dokumen(
            $tahun,
            $this->id_skpd_login,
            $this->id_roles_login
        );
        $this->template->load('mcsp/tmpl/layout', 'matriks/rekap', $data);
    }

    public function rekap_grouped()
    {
        $tahun = date('Y');
        $data['title'] = 'Rekapitulasi Dokumen MCSP per SKPD dan Area';
        $data['rekap_grouped'] = $this->mcsp->get_rekap_grouped(
            $tahun,
            $this->id_skpd_login,
            $this->id_roles_login
        );
        $this->template->load('mcsp/tmpl/layout', 'matriks/rekap_grouped', $data);
    }

    public function detail_belum_upload($id_area, $id_skpd = null)
    {
    // fallback ambil dari GET kalau dikirim via AJAX GET parameter
        if ($id_skpd === null) {
            $id_skpd = $this->input->get('id_skpd');
        }

        $data['area'] = $this->mcsp->get_area_name($id_area)['nama_area'] ?? '-';
        $data['list'] = $this->mcsp->get_detail_belum_upload($id_area, $id_skpd);

        $this->load->view('matriks/ajax_detail_belum_upload', $data);
    }

    public function belum_upload_page($id_area, $id_skpd = null)
    {
        $login = $this->session->userdata('login_session');
        if (empty($id_skpd)) {
            $id_skpd = $login['id_skpd'] ?? null;
        }

        $data['area'] = $this->mcsp->get_area_name($id_area)['nama_area'] ?? '-';
        $data['list'] = $this->mcsp->get_detail_belum_upload($id_area, $id_skpd);
        $data['id_area'] = $id_area;
        $data['id_skpd'] = $id_skpd;
        $data['title'] = 'Upload Dokumen Belum Diunggah';

        $this->template->load('mcsp/tmpl/layout', 'matriks/belum_upload_page', $data);
    }

    // Admin: verifikasi dokumen
    public function verifikasi_upload()
    {
        $id_upload  = $this->input->post('id_upload');
        $status     = $this->input->post('status'); // 1 diterima, 2 ditolak
        $catatan    = $this->input->post('catatan');
        $rekom      = $this->input->post('rekomendasi');

        $data = [
            'status'        => $status,
            'catatan_admin' => $catatan,
            'rekomendasi'   => $rekom,
            'verified_by'   => $this->session->userdata('login_session')['id_users'],
            'verified_at'   => date('Y-m-d H:i:s')
        ];

        $this->mcsp->update('mcsp_upload', $data, ['id_upload' => $id_upload]);

        echo json_encode(['status' => true, 'msg' => 'Verifikasi berhasil disimpan.']);
    }


    //SKPD: lihat catatan hasil verifikasi
    public function get_catatan_upload($id_upload)
    {
        $data = $this->mcsp->get_by_id('mcsp_upload', ['id_upload' => $id_upload]);
        echo json_encode($data);
    }

    public function verifikasi_dokumen()
    {
        $id_upload      = $this->input->post('id_upload');
        $id_dokumen     = $this->input->post('id_dokumen');
        $status         = $this->input->post('status'); // 1=terima, 2=tolak
        $catatan        = $this->input->post('catatan');
        $rekomendasi    = $this->input->post('rekomendasi');
        $verifikator    = $this->session->userdata('login_session')['id_users'];

        // Update status utama di mcsp_upload
        $this->db_mcsp->where('id_upload', $id_upload)->update('mcsp_upload', [
            'status'        => $status,
            'verified_by'   => $verifikator,
            'verified_at'   => date('Y-m-d H:i:s')
        ]);

        // Simpan log ke mcsp_upload_log
        $this->_log_verifikasi($id_upload, $id_dokumen);

        echo json_encode(['status' => true, 'msg' => 'Verifikasi berhasil disimpan.']);
    }


    /**
    * Ambil daftar catatan & rekomendasi verifikasi berdasarkan upload
    * Dipakai untuk modal “Lihat Catatan”
    */
    public function get_log_catatan($id_upload = null)
    {
        if (empty($id_upload) || !is_numeric($id_upload)) {
            echo json_encode([
                'status' => false,
                'msg' => 'ID upload tidak valid.'
            ]);
            return;
        }

        $logs = $this->mcsp->get_catatan_by_upload($id_upload);

        if (!empty($logs)) {
            echo json_encode([
                'status' => true,
                'data' => $logs
            ]);
        } else {
            echo json_encode([
                'status' => false,
                'msg' => 'Belum ada catatan verifikasi untuk dokumen ini.'
            ]);
        }
    }

    public function laporan()
    {
        $data['area_list'] = $this->db_mcsp->get('mcsp_area')->result_array();
        $this->template->load('mcsp/tmpl/layout', 'laporan/rekap_filter', $data);

    }

    public function filter_rekap()
    {
        $range      = $this->input->post('range');
        $id_area    = $this->input->post('id_area');

        $dates = explode(' - ', $range);
        $start = $dates[0] ?? null;
        $end   = $dates[1] ?? null;

        $data['rekap']      = $this->mcsp->get_filtered_rekap($start, $end, $id_area);
        $data['area_list']  = $this->db_mcsp->get('mcsp_area')->result_array();

        $this->load->view('laporan/table_rekap_filtered', $data);
    }

    public function export_rekap_pdf()
    {
        $range = $this->input->get('range');
        $id_area = $this->input->get('id_area');

        $dates = explode(' - ', $range);
        $start = $dates[0] ?? null;
        $end   = $dates[1] ?? null;

        $data['rekap'] = $this->mcsp->get_filtered_rekap($start, $end, $id_area);
        $data['start'] = $start;
        $data['end'] = $end;

        // Load TCPDF
        $pdf = new Tcpdf_lib('L', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->SetTitle('Rekapitulasi Dokumen MCSP');
        $pdf->SetMargins(10, 15, 10);
        $pdf->SetAutoPageBreak(true, 10);
        $pdf->AddPage();

        $html = $this->load->view('laporan/pdf_rekap', $data, true);
        $pdf->writeHTML($html, true, false, true, false, '');

        $pdf->Output('Rekap_MCSP_' . date('Ymd_His') . '.pdf', 'I');
    }



}
