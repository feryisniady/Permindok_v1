<?php
defined('BASEPATH') or exit('No direct script access allowed');
date_default_timezone_set('Asia/Jakarta');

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
        $id_dokumen = $this->input->post('id_dokumen');

        // Cek role user
        $session  = $this->session->userdata('login_session');
        $id_role  = $session['id_roles'] ?? '';
        $id_opd   = null;

        // Jika role SKPD → ambil dari session
        if ($id_role === '17' && !empty($session['id_skpd'])) {
            $id_opd = $session['id_skpd'];
        }

        // Jika role admin_evlap / superadmin → ambil dari inputan atau relasi dokumen
        if (in_array($id_role, ['2', '1'])) {
            $id_opd = $this->input->post('id_opd');
            if (empty($id_opd)) {
        // fallback: ambil dari relasi dokumen → area → id_skpd
                $q = $this->db_mcsp->select('a.id_skpd')
                ->from('mcsp_dokumen d')
                ->join('mcsp_penilaian p', 'd.id_penilaian = p.id_penilaian', 'left')
                ->join('mcsp_indikator i', 'p.id_indikator = i.id_indikator', 'left')
                ->join('mcsp_sasaran s', 'i.id_sasaran = s.id_sasaran', 'left')
                ->join('mcsp_aspek asp', 's.id_aspek = asp.id_aspek', 'left')
                ->join('mcsp_area a', 'asp.id_area = a.id_area', 'left')
                ->where('d.id_dokumen', $id_dokumen)
                ->get()->row();
                $id_opd = $q ? $q->id_skpd : null;
            }
        }

        // Jika id_opd tetap kosong → error
        if (empty($id_opd)) {
            echo json_encode(['status' => false, 'msg' => 'ID OPD tidak dapat ditentukan.']);
            return;
        }

        // === lanjutkan logika upload seperti sebelumnya ===
        $file = $_FILES['nama_file'];

        if (!empty($file['name'])) {
            $config['upload_path']   = FCPATH . 'uploads/mcsp/dokumen/';
            $config['allowed_types'] = 'pdf|jpg|jpeg|png|xls|xlsx|doc|docx';
            // $config['max_size']      = 10240; // 10MB
            $config['file_name']     = 'dokumen_' . $id_dokumen . '_' . time();

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('nama_file')) {
                $uploadData = $this->upload->data();
                $data = [
                    'id_dokumen'  => $id_dokumen,
                    'id_opd'      => $id_opd,
                    'nama_file'   => $uploadData['client_name'],
                    'path_file'   => 'uploads/mcsp/dokumen/' . $uploadData['file_name'],
                    'status'      => 0,
                    'uploaded_at' => date('Y-m-d H:i:s')
                ];

                // Cek dulu apakah sudah ada data upload untuk dokumen & OPD ini
                $cek = $this->db_mcsp->get_where('mcsp_upload', [
                    'id_dokumen' => $id_dokumen,
                    'id_opd'     => $id_opd
                ])->row_array();

                if ($cek) {
                    // Update data lama
                    $this->db_mcsp->where('id_upload', $cek['id_upload'])
                    ->update('mcsp_upload', $data);
                    $msg = 'File berhasil diperbarui.';
                } else {
                    // Insert baru
                    $this->db_mcsp->insert('mcsp_upload', $data);
                    $msg = 'File berhasil diunggah.';
                }

                echo json_encode(['status' => true, 'msg' => $msg]);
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
            'verified_by'   => $this->session->userdata('login_session')['nama'],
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

        // 🔹 Kirim notifikasi WA ke PIC SKPD
        $this->_kirim_notif_verifikasi($id_upload, $id_dokumen, $status, $catatan, $rekomendasi);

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
        $data   = [
            'title'     => "Filter Data MCSP KKPK",
            'area_list' => $this->db_mcsp->get('mcsp_area')->result_array()
        ];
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

    private function _kirim_notif_verifikasi($id_upload, $id_dokumen, $status, $catatan = null, $rekomendasi = null)
    {
        $this->load->model('M_Mcsp', 'mcsp');

        // Ambil data dokumen lengkap
        $dok = $this->db_mcsp->select("
            d.nama_dokumen,
            s.nama_sasaran,
            i.nama_indikator,
            sk.id_skpd,
            sk.nm_skpd
            ")
        ->from('mcsp_upload u')
        ->join('mcsp_dokumen d', 'd.id_dokumen = u.id_dokumen', 'left')
        ->join('mcsp_penilaian p', 'd.id_penilaian = p.id_penilaian', 'left')
        ->join('mcsp_indikator i', 'p.id_indikator = i.id_indikator', 'left')
        ->join('mcsp_sasaran s', 'i.id_sasaran = s.id_sasaran', 'left')
        ->join('skpd sk', 'sk.id_skpd = u.id_opd', 'left')
        ->where('u.id_upload', $id_upload)
        ->get()->row_array();

        if (!$dok) return false;

        $pics = $this->mcsp->get_pic_skpd($dok['id_skpd']);
        if (empty($pics)) return false;

        if ($status != 2) return false;

        $status_text = '❌ *DITOLAK*';
        $cat = $catatan ? "\n Catatan :\n {$catatan}" : '';
        $rek = $rekomendasi ? "\n Rekomendasi :\n {$rekomendasi}" : '';

        // Format pesan
        $pesan = "*[NOTIFIKASI VERIFIKASI DOKUMEN MCSP]*\n\n"
        . "*SKPD :* {$dok['nm_skpd']}\n"
        . "*Sasaran :* {$dok['nama_sasaran']}\n"
        . "*Indikator :* {$dok['nama_indikator']}\n"
        . "*Nama Dokumen :* {$dok['nama_dokumen']}\n\n"
        . "Status : {$status_text}{$cat}{$rek}\n\n"
        . "_Segera lakukan tindak lanjut melalui portal MCSP._\n\n"
        . "*Inspektorat Daerah Kabupaten Sampang*";

        // Kirim ke semua PIC
        foreach ($pics as $pic) {
            if (!empty($pic['no_wa'])) {
                $res = kirim_wa($pic['no_wa'], $pesan);
                // Simpan log WA
                $this->_log_wa($pic, $dok, $pesan, $res);
            }
        }
    }

    private function _log_wa($pic, $dok, $pesan, $response)
    {
        $this->db_mcsp->insert('mcsp_wa_log', [
            'nama_pic'   => $pic['nama'],
            'no_wa'      => $pic['no_wa'],
            'skpd'       => $dok['nm_skpd'],
            'dokumen'    => $dok['nama_dokumen'],
            'status_wa'  => isset($response['status']) ? $response['status'] : 'unknown',
            'pesan'      => $pesan,
            'waktu_kirim'=> date('Y-m-d H:i:s')
        ]);
    }



}
