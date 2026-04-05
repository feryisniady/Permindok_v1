<?php 
defined('BASEPATH') or exit('No direct script access allowed');
date_default_timezone_set('Asia/Jakarta');

class Auth extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Admin_model', 'admin');
        $this->load->model('Auth_model', 'auth');
        $this->load->helper(['kirim_wa', 'string']);
        $this->load->helper('upload');
        set_security_headers(); // tambahkan header keamanan global
    }


    private function _generate_captcha()
    {
        $alphabet   = '0812113630271212201701234567893110';
        $captcha    = '';
        for ($i = 0; $i < 5; $i++) {
            $captcha .= $alphabet[rand(0, strlen($alphabet) - 1)];
        }

        // Simpan ke session (lowercase untuk validasi fleksibel)
        $this->session->set_userdata('captcha_code', strtolower($captcha));
        return $captcha;
    }
    
    public function regenerate_captcha()
    {
        $captcha = $this->_generate_captcha();
        echo json_encode(['status' => true, 'captcha' => $captcha]);
    }


    public function login_ajax()
    {
        if (!$this->input->is_ajax_request()) {
            eror_404();
        }

        $input  = $this->input->post(null, true);
        $user   = $this->auth->cek_username($input['username']);

        // ✅ Validasi Captcha
        // === CEK CAPTCHA ===
        $captcha_input = trim($input['captcha']);
        $captcha_code  = $this->session->userdata('captcha_code');

        if ($captcha_input != $captcha_code) {
            output_json(['status' => 'error', 'message' => 'Kode Captcha salah!']);
            return;
        }

        // ✅ Validasi username
        if (!$user) {
            output_json(['status' => 'error', 'message' => 'Username tidak ditemukan!']);
            return;
        }

        if (!password_verify($input['password'], $user['password'])) {
            output_json(['status' => 'error', 'message' => 'Password salah!']);
            return;
        }

        if ($user['is_active'] != 1) {
            output_json(['status' => 'error', 'message' => 'Akun belum aktif!']);
            return;
        }

        // ✅ Siapkan data session user
        $userdata = [
            'id_users'   => $user['id_users'],
            'username'   => $user['username'],
            'id_roles'   => $user['id_roles'],
            'id_skpd'    => $user['id_skpd'],
            'created_at' => $user['created_at'],
        ];

        if ($user['id_roles']) {
            $dataRoles = $this->auth->get_roles($user['id_roles']);
            $userdata['role'] = $dataRoles['nama_role'];
            $userdata['nama'] = $user['nama'];
        }

        if ($user['id_skpd']) {
            $dataSKPD = $this->auth->get_skpd($user['id_skpd']);
            $userdata['nm_skpd'] = $dataSKPD['nm_skpd'];
            $userdata['nama']    = $user['nama'];
        }


        // ✅ Simpan session dan cookie login
        $this->session->set_userdata('login_session', $userdata);
        secure_cookie_config('ci_user_token', md5($user['username'] . date('Ymd')), 3600);

        output_json(['status' => 'success', 'message' => 'Login berhasil!']);
        log_message('debug', 'User berhasil login: ' . json_encode($userdata));
    }



    public function logout() {
        $this->session->unset_userdata('login_session');
        output_json(
            [
                'status' => 'success', 
                'message' => 'Anda Berhasil LogOut', 
                'redirect' => base_url('epermenperin/rekap_matriks')
            ]
        );
    }

    public function simpan_registrasi()
    {
        $nama         = $this->input->post('nama', true);
        $alamat       = $this->input->post('alamat', true);
        $id_sekolah   = $this->input->post('id_sekolah', true);
        $no_wa        = $this->input->post('no_wa', true);
        $username     = $this->input->post('username', true);
        $password     = $this->input->post('password');
        $c_date       = date('Y-m-d H:i:s');
        $otp_code     = random_string('numeric', 6);
        $otp_expired  = date('Y-m-d H:i:s', strtotime('+10 minutes'));

    // Cek username unik
        if ($this->auth->cek_username($username)) {
            return output_json(['status' => false, 'msg' => 'Username sudah digunakan.']);
        }

    // Upload foto peserta
        $upload = upload_foto_peserta('foto');
        if (!$upload['status']) {
            return output_json(['status' => false, 'msg' => $upload['msg']]);
        }

    // Insert ke tabel peserta
        $this->db->insert('peserta', [
            'nama'        => $nama,
            'alamat'      => $alamat,
            'id_sekolah'  => $id_sekolah,
            'no_wa'       => $no_wa,
            'foto'        => $upload['file_name'],
            'status'      => 'pending',
            'created_at'  => $c_date
        ]);
        $id_peserta = $this->db->insert_id();

        // Insert ke tabel users
        $this->db->insert('users', [
            'nama'             => $nama,
            'username'         => $username,
            'password'         => password_hash($password, PASSWORD_BCRYPT),
            'id_roles'         => 6, // role peserta
            'id_peserta'       => $id_peserta,
            'no_wa'            => $no_wa,
            'is_active'        => 0,
            'otp_code'         => $otp_code,
            'otp_expired_at'   => $otp_expired,
            'created_at'       => $c_date
        ]);

        $id_users = $this->db->insert_id();

        // Kirim OTP via WA
        $pesan = "Kode OTP verifikasi akun anda : \n*$otp_code*\nBerlaku hingga 10 menit.";
        kirim_wa($no_wa, $pesan);

        return output_json([
            'status'   => true,
            'msg'      => 'OTP berhasil dikirim.',
            'username' => $username,
            'redirect' => base_url('otp/' . $id_users)
        ]);
    }


    public function otp($id_users = null)
    {
        $data['id_users'] = $id_users;
        $this->load->view('auth/input-otp', $data);
    }

    public function cek_otp()
    {
        $id_users   = $this->input->post('id_users');
        $otp        = $this->input->post('kode_otp');

        $user = $this->db->get_where('users', ['id_users' => $id_users])->row();

        if (!$user) {
            return output_json(['status' => false, 'msg' => 'User tidak ditemukan.']);
        }

        $expired = strtotime($user->otp_expired_at);
        $now = time();

        if ($user->otp_code != $otp || !$expired || $expired < $now) {
            return output_json(['status' => false, 'msg' => 'OTP salah atau sudah kadaluarsa.']);
        }

        // Aktifkan user
        $this->db->update('users', [
            'is_active' => 1,
            'otp_code' => null,
            'otp_expired_at' => null
        ], ['id_users' => $id_users]);

        // Ambil ulang data lengkap user untuk sesi
        $user = $this->auth->cek_username($user->username);

        $userdata = [
            'id_users'   => $user['id_users'],
            'username'   => $user['username'],
            'id_roles'   => $user['id_roles'],
            'id_skpd'    => $user['id_skpd'],
            'id_peserta' => $user['id_peserta'],
            'created_at' => $user['created_at'],
        ];

        if ($user['id_roles']) {
            $dataRoles = $this->auth->get_roles($user['id_roles']);
            $userdata['role'] = $dataRoles['nama_role'];
            $userdata['nama'] = $user['nama'];
        }

        if ($user['id_skpd']) {
            $dataSKPD = $this->auth->get_skpd($user['id_skpd']);
            $userdata['nm_skpd'] = $dataSKPD['nm_skpd'];
            $userdata['nama']    = $user['nama'];
        }

        if ($user['id_peserta']) {
            $dataPeserta = $this->auth->get_peserta($user['id_peserta']);
            $userdata['nama'] = $dataPeserta['nama'];
            $userdata['foto'] = $dataPeserta['foto'];
        }

        $this->session->set_userdata('login_session', $userdata);
        secure_cookie_config('ci_user_token', md5($user['username'] . date('Ymd')), 3600);

        redirect('dashboard');
    }



    private function _set_login_session($user)
    {
        $dataRoles = $this->auth->get_roles($user->id_roles);
        $dataSKPD  = $this->auth->get_skpd($user->id_skpd);

        $userdata = [
            'id_users'   => $user->id_users,
            'id_roles'   => $user->id_roles,
            'role'       => $dataRoles['nama_role'],
            'nama'       => $user->nama,
            'username'   => $user->username,
            'id_skpd'    => $user->id_skpd,
            'nm_skpd'    => $dataSKPD['nm_skpd'] ?? null,
            'created_at' => $user->created_at
        ];

        $this->session->set_userdata('login_session', $userdata);
        secure_cookie_config('ci_user_token', md5($user->username . date('Ymd')), 3600);
    }

    public function kirim_username()
    {
        $wa     = $this->input->post('no_wa');
        $user   = $this->db->get_where('users', ['no_wa' => $wa])->row();

        if ($user) {
            $pesan = "Halo {$user->nama},\n\nUsername Anda adalah:\n*{$user->username}*";
            kirim_wa($wa, $pesan);
            echo json_encode(['status' => true, 'msg' => 'Username berhasil dikirim ke WhatsApp.']);
        } else {
            echo json_encode(['status' => false, 'msg' => 'Nomor tidak ditemukan.']);
        }
    }



    public function block_access()
    {
        $this->load->view('errors/404');
    }
}


